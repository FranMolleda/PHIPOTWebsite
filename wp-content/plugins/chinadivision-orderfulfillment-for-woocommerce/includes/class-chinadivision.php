<?php

defined('ABSPATH') || exit;

/**
 * ChinaDivision orderFulfillment for Woocommerce plugins main class
 */
final class ChinaDivision
{
    /**
     * @var string ChinaDivision orderFulfillment for Woocommerce plugins version
     */
    public $version = '2.4';

    /**
     * The single instance of the class.
     *
     * @var ChinaDivision
     * @since 2.4
     */
    protected static $_instance = null;

    /**
     * @return ChinaDivision
     */
    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __clone()
    {
        return new stdClass();
    }

    public function __wakeup()
    {
        return new stdClass();
    }

    public function __construct()
    {
        $this->define_constants();
        $this->includes();
        $this->load_rest_api();
        $this->hook_actions();
    }

    protected function define_constants()
    {
        $this->define('CHINADIVISION_ABSPATH', CHINADIVISION_PLUGIN_PATH . '/');
        $this->define('CHINADIVISION_VERSION', $this->version);
    }

    protected function includes()
    {
        include_once CHINADIVISION_ABSPATH . 'includes/class-chinadivision-rest-controller.php';
    }

    protected function load_rest_api()
    {
        add_action( 'init', ['ChinaDivision_Rest_Controller', 'check_login']);
        add_action( 'rest_api_init', ['ChinaDivision_Rest_Controller', 'register_routes_init']);
    }

    private function define( $name, $value ) {
        if ( ! defined( $name ) ) {
            define( $name, $value );
        }
    }

    protected function hook_actions()
    {
        add_action('woocommerce_update_order', ['ChinaDivision_Rest_Controller', 'hook_order'], 10, 2);
    }

    public function start()
    {
        // Only woocommerce order page show these plugins.
        if (isset($_GET['post_type']) && $_GET['post_type'] === 'shop_order' || isset($_GET['page']) && $_GET['page'] === 'wc-orders') {
            add_action('admin_head', function () {
                wp_register_script('chinadivision-api.js', plugin_dir_url( CHINADIVISION_PLUGIN_PATH . '/readme.txt' ) . 'assets/js/chinadivision-api.js', ['jquery'], CHINADIVISION_VERSION);
                wp_enqueue_script('chinadivision-api.js');
            });
        }
    }
}