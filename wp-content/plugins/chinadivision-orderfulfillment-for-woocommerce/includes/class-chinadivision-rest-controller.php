<?php

class ChinaDivision_Rest_Controller extends \WP_REST_Controller
{
    /**
     * check current user auth
     * @var bool|null
     */
    private static $is_auth = false;

    /**
     * config save to option
     * @var string
     */
    private static $option_key = 'chinadivision_setting';

    /**
     * create order to ChinaDivision
     * @var string
     */
    private static $create_order_url = 'https://api.chinadivision.com/order-create';

    /**
     * get tracking number by ChinaDivision
     * @var string
     */
    private static $shipped_url = 'https://api.chinadivision.com/order-getShippedInfos';

    /**
     * Save the domain to ChinaDivision for callback updating order fulfillment information.
     * @var string
     */
    private static $save_domain_url = 'https://stapi.cnstorm.com/api/woocommerce/setting';

    public static function register_routes_init()
    {
        $namespace = 'chinadivision';

        register_rest_route($namespace, 'setting', [
            [
                'methods'             => WP_REST_Server::READABLE,
                'permission_callback' => ['ChinaDivision_Rest_Controller', 'privileged_permission_callback'],
                'callback'            => ['ChinaDivision_Rest_Controller', 'get_setting'],
            ],
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'permission_callback' => ['ChinaDivision_Rest_Controller', 'privileged_permission_callback'],
                'callback'            => ['ChinaDivision_Rest_Controller', 'save_setting'],
            ],
        ]);

        register_rest_route($namespace, 'shipping', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'permission_callback' => ['ChinaDivision_Rest_Controller', 'privileged_permission_callback'],
                'callback'            => ['ChinaDivision_Rest_Controller', 'update_shipping_info'],
            ],
        ]);

        register_rest_route($namespace, 'shipping-callback', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => ['ChinaDivision_Rest_Controller', 'callback_update_shipping_info'],
            ],
        ]);

        register_rest_route($namespace, 'order', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'permission_callback' => ['ChinaDivision_Rest_Controller', 'privileged_permission_callback'],
                'callback'            => ['ChinaDivision_Rest_Controller', 'sync_order_to_cd'],
            ],
        ]);

        register_rest_route($namespace, 'order/generate-nonce', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'permission_callback' => ['ChinaDivision_Rest_Controller', 'privileged_permission_callback'],
                'callback'            => ['ChinaDivision_Rest_Controller', 'generate_order_nonce'],
            ],
        ]);
    }

    public static function check_login()
    {
        if (current_user_can('edit_shop_orders') || current_user_can('manage_woocommerce') || current_user_can('administrator')) {
            self::$is_auth = true;
        }
    }

    public static function privileged_permission_callback()
    {
        if (self::$is_auth === true) {
            return true;
        }

        return false;
    }

    public static function get_setting()
    {
        $options = get_option(self::$option_key);
        return rest_ensure_response(['data' => ($options ?: []) + ['nonce' => wp_create_nonce('chinadivision_setting')]]);
    }

    public static function save_setting($request)
    {
        $params = [
            'apikey' => trim(sanitize_text_field(strval($request->get_param('apikey')))),
            'prefix' => trim(sanitize_text_field(strval($request->get_param('prefix')))),
        ];
        if (!wp_verify_nonce(wp_unslash($request->get_param('nonce')), 'chinadivision_setting')) {
            return rest_ensure_response(['error' => 'invalid nonce']);
        }

        delete_option(self::$option_key);
        $ret = add_option(self::$option_key, $params, '', false);

        // Save the domain to ChinaDivision for callback updating order fulfillment information.
        $response = wp_remote_post(self::$save_domain_url, [
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
                'apikey'       => $params['apikey'],
            ],
            'body'    => http_build_query(['domain' => get_home_url()]),
        ]);
        if (!empty($response['body'])) {
            $result = json_decode($response['body'], true);
            if (!empty($result['code'])) {
                return rest_ensure_response(['error' => 'save setting failed, ChinaDivision response: ' . $result['msg'] ?? $response['body']]);
            }
        }

        return rest_ensure_response($ret ? [] : ['error' => 'save setting failed, please try again.']);
    }

    public static function update_shipping_info($request)
    {
        if (!wp_verify_nonce(wp_unslash($request->get_param('nonce')), 'chinadivision_shipping_order')) {
            return rest_ensure_response(['error' => 'invalid nonce, please refresh the page and try again']);
        }

        $order_ids = sanitize_text_field($request->get_param('order_ids'));
        if (empty($order_ids)) {
            return rest_ensure_response(['error' => 'order ids required']);
        }
        $setting = get_option(self::$option_key);
        if (empty($setting)) {
            return rest_ensure_response(['error' => 'You need set ChinaDivision apikey on Setting page.']);
        }
        $order_id_arr = array_filter(explode(',', $order_ids));
        foreach ($order_id_arr as &$v) {
            $v = $setting['prefix'] . $v;
        }
        unset($v);

        $response = wp_remote_post(self::$shipped_url, [
            'headers' => [
                'Content-Type' => 'application/json',
                'apikey'       => $setting['apikey'],
            ],
            'body'    => wp_json_encode(['order_ids' => implode(',', $order_id_arr)]),
        ]);

        if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
            return rest_ensure_response(['error' => 'get shipping info failed, please try again later.']);
        }
        $result = json_decode($response['body'], true);
        if (!empty($result['code'])) {
            return  rest_ensure_response(['error' => 'ChinaDivision response: ' . $result['msg'] ?? $response['body']]);
        }

        $success = $failed = [];

        $shipped_orders = array_column($result['data'], null, 'order_id');
        foreach ($order_id_arr as $id) {
            $order_id = intval(str_replace($setting['prefix'], '', $id));
            if (!isset($shipped_orders[$id])) {
                $failed[] = "$order_id does not exist or not shipped on ChinaDivision";
                continue;
            }
            try {
                $result = self::update_wc_shipping($order_id, $shipped_orders[$id]);
                if (is_string($result)) {
                    $failed[] = $result;
                } else {
                    $success[] = $order_id;
                }
            } catch (\Exception $e) {
                $failed[] = "$order_id update failed:".$e->getMessage();
            }
        }

        $msg = '';
        if (!empty($success)) {
            $msg .= 'update success order:' . implode(",", $success) . "\n";
        }
        if (!empty($failed)) {
            $msg .= 'update failed order:' . implode(",", $failed);
        }
        return rest_ensure_response(['msg' => $msg]);
    }

    public static function callback_update_shipping_info($request)
    {
        $apikey = sanitize_text_field($request->get_header('apikey'));
        $setting = get_option(self::$option_key);
        if (empty($setting) || $apikey !== $setting['apikey']) {
            return rest_ensure_response(['error' => 'Apikey validation failed']);
        }
        $body = $request->get_body();
        $data = json_decode($body, true);
        if (empty($data) || empty($data['tracking'])) {
            return rest_ensure_response(['error' => 'shipping data was empty']);
        }

        $success = $failed = [];

        foreach ($data['tracking'] as $v) {
            try {
                $order_id = intval(str_replace($setting['prefix'], '', $v['order_id']));
                $result = self::update_wc_shipping($order_id, $v);
                if (is_string($result)) {
                    $failed[] = $result;
                } else {
                    $success[] = $order_id;
                }
            } catch (\Exception $e) {
                $failed[] = "$order_id update failed:".$e->getMessage();
            }
        }
        $msg = '';
        if (!empty($success)) {
            $msg .= 'update success order:' . implode(",", $success) . "\n";
        }
        if (!empty($failed)) {
            $msg .= 'update failed order:' . implode(",", $failed);
        }
        return rest_ensure_response(['msg' => $msg]);
    }

    public static function update_wc_shipping($order_id, $shipping_info)
    {
        $order = wc_get_order($order_id);
        if (empty($order)) {
            return "$order_id not exist";
        }

        $fulfillment_sku = is_array($shipping_info['info']) ? $shipping_info['info'] : json_decode($shipping_info['info'], true);
        $fulfillment_sku = array_column($fulfillment_sku, 'sku');

        $order_sku = [];
        $items      = $order->get_items();
        foreach ($items as $item) {
            $row          = $item->get_data();
            $order_sku[] = self::get_sku($item, $row['product_id']);
        }
        $diff = array_diff($fulfillment_sku, $order_sku);
        if (!empty($diff)) {
            return "$order_id fulfillment sku (" .implode(',', $diff). ") not exist";
        }

        $shipping = $order->get_shipping_methods();
        foreach ($shipping as $item) {
            $shipping_method = wp_unslash($shipping_info['shipping_method']);
            $item->set_name($shipping_method);
            $item->set_method_title($shipping_method);
            if (!empty($shipping_info['tracking_number'])) {
                if ($item->meta_exists('tracking_number')) {
                    $item->delete_meta_data('tracking_number');
                }
                $item->add_meta_data('tracking_number', wp_unslash($shipping_info['tracking_number']));
            }
            break;
        }
        $order->save();
        return true;
    }

    /**
     * sync order to ChinaDivision
     * @param $request
     * @return WP_Error|WP_HTTP_Response|WP_REST_Response
     */
    public static function sync_order_to_cd($request)
    {
        if (!wp_verify_nonce(wp_unslash($request->get_param('nonce')), 'chinadivision_create_order')) {
            return rest_ensure_response(['error' => 'invalid nonce, please refresh the page and try again']);
        }
        $order_ids = sanitize_text_field($request->get_param('order_ids'));
        if (empty($order_ids)) {
            return rest_ensure_response(['error' => 'order ids required']);
        }
        $order_id_arr = array_filter(explode(',', $order_ids));

        $setting = get_option(self::$option_key);
        if (empty($setting)) {
            return rest_ensure_response(['error' => 'You need set ChinaDivision apikey on Setting page.']);
        }

        $success = $failed = [];

        foreach ($order_id_arr as $order_id) {
            $result = self::hook_order($order_id);
            if (is_string($result)) {
                $failed[] = $result;
            } else {
                $success[] = $order_id;
            }
        }
        $msg = '';
        if (!empty($success)) {
            $msg .= 'success order:' . implode(",", $success) . "\n";
        }
        if (!empty($failed)) {
            $msg .= 'failed order:' . implode(",", $failed);
        }
        return rest_ensure_response(['msg' => $msg]);
    }

    public static function generate_order_nonce()
    {
        return rest_ensure_response([
            'order_nonce' => wp_create_nonce('chinadivision_create_order'),
            'shipping_nonce' => wp_create_nonce('chinadivision_shipping_order'),
        ]);
    }

    /**
     * woocommerce order hook
     * @param $order_id
     * @param $origin_order
     * @param array $setting
     * @return bool|string
     */
    public static function hook_order($order_id, $origin_order = null, $setting = [])
    {
        if (empty($order_id)) {
            return 'order id require';
        }
        if (empty($setting)) {
            $setting = get_option(self::$option_key);
            if (empty($setting)) {
                return 'You need set ChinaDivision apikey on Setting page.';
            }
        }

        if (empty($origin_order)) {
            $origin_order = wc_get_order($order_id);
        }
        if (empty($origin_order)) {
            return "$order_id not exist";
        }
        $order_status = $origin_order->get_status();
        if (!in_array($order_status, ['processing', 'completed'])) {
            return "$order_id status is not processing or completed";
        }

        $order = $origin_order->get_data();

        $shipping_method      = '';
        $shipping_method_list = $origin_order->get_shipping_methods();
        foreach ($shipping_method_list as $item) {
            $shipping_method = $item->get_method_title();
        }

        $address = $order['shipping'];
        if (empty($address['first_name']) && empty($address['last_name']) && empty($address['address_1']) && empty($address['city'])) {
            $address = $order['billing'];
        }
        if (empty($address['first_name']) && empty($address['last_name']) && empty($address['address_1']) && empty($address['city'])) {
            $address = [
                'first_name' => $origin_order->get_shipping_first_name(),
                'last_name'  => $origin_order->get_shipping_last_name(),
                'address_1'  => $origin_order->get_shipping_address_1(),
                'address_2'  => $origin_order->get_shipping_address_2(),
                'city'       => $origin_order->get_shipping_city(),
                'state'      => $origin_order->get_shipping_state(),
                'postcode'   => $origin_order->get_shipping_postcode(),
                'country'    => $origin_order->get_shipping_country(),
                'phone'      => $origin_order->get_shipping_phone(),
                'email'      => $origin_order->get_billing_email(),
            ];
        }


        $new_order  = [
            'order_id'        => trim(($setting['prefix'] ?? '') . $order_id),
            'first_name'      => $address['first_name'],
            'last_name'       => $address['last_name'],
            'ship_address1'   => $address['address_1'],
            'ship_address2'   => $address['address_2'],
            'ship_city'       => $address['city'],
            'ship_state'      => $address['state'],
            'ship_zip'        => $address['postcode'],
            'ship_country'    => $address['country'],
            'ship_phone'      => !empty($address['phone']) ? $address['phone'] : $order['billing']['phone'],
            'ship_email'      => !empty($address['email']) ? $address['email'] : $order['billing']['email'],
            'shipping_method' => $shipping_method,
            'inspection'      => 1,
            'business_type'   => 1,
            'plug_in_name'    => 'WOOCOMMERCE',
            'remark'          => $order['customer_note'],
        ];
        $line_items = [];
        $quantity   = 0;
        $items      = $origin_order->get_items();
        foreach ($items as $item) {
            $product = $item->get_product();
            if (empty($product)) {
                continue;
            }
            $qty          = $item->get_quantity();
            $pid          = $product->get_id();
            $line_items[] = [
                'product_name' => $product->get_name(),
                'product_id'   => $pid,
                'quantity'     => $qty,
                'sku'          => self::get_sku($item, $pid),
            ];
            $quantity     += $qty;
        }
        $new_order['info']     = $line_items;
        $new_order['quantity'] = $quantity;

        $response = wp_remote_post(self::$create_order_url, [
            'headers' => [
                'Content-Type' => 'application/json',
                'apikey'       => $setting['apikey'],
                'User-Agent'   => sprintf('WordPress/%s; Woocommerce/%s; ChinaDivision-Woocommerce/%s', get_bloginfo('version'), WC()->version, ChinaDivision()->version),
            ],
            'body'    => wp_json_encode($new_order),
        ]);
        if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
            return  'sync order to ChinaDivision failed, please try again later.';
        }
        $result = json_decode($response['body'], true);
        if (!empty($result['code'])) {
            return  $result['msg'] ?? $response['body'];
        }
        return true;
    }

    protected static function get_sku($item, $product_id)
    {
        $sku = '';
        if (!empty($item->legacy_values) && !empty($item->legacy_values['data'])) {
            $data = $item->legacy_values['data']->get_data();
            $sku  = $data['sku'] ?? '';
        }
        if (empty($sku)) {
            $product = wc_get_product($product_id);
            if (!empty($product)) {
                $data = $product->get_data();
                $sku  = $data['sku'] ?? '';
            }
        }
        return $sku;
    }

}