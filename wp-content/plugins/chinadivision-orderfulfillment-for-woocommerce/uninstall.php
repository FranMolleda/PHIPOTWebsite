<?php
/**
 * ChinaDivision WooCommerce Uninstall
 *
 * Uninstalling ChinaDivision WooCommerce deletes setting data.
 *
 * @version 2.4
 */


defined('WP_UNINSTALL_PLUGIN') || exit;

$option_key = 'chinadivision_setting';
$setting    = get_option($option_key);

// delete setting data
delete_option($option_key);

// delete fulfillment callback domain
wp_remote_post('https://stapi.cnstorm.com/api/woocommerce/setting', [
    'headers' => [
        'Content-Type' => 'application/x-www-form-urlencoded',
        'apikey'       => $setting['apikey'],
    ],
    'body'    => http_build_query(['domain' => 'uninstall']),
]);

wp_cache_flush();
