<?php

/**
 * Plugin Name: ChinaDivision OrderFulfillment for WooCommerce
 * Plugin URI: https://www.chinadivision.com/woocommerce-order-fulfillment
 * Description: Help more people push woocommerce orders to ChinaDivision for fulfillment.
 * Author: ChinaDivision
 * Version: 2.4
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * License: GPLv3
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'CHINADIVISION_PLUGIN_PATH' ) ) {
    define( 'CHINADIVISION_PLUGIN_PATH', dirname(__FILE__) );
}

// Include the main class.
if ( ! class_exists( 'ChinaDivision', false ) ) {
    include_once CHINADIVISION_PLUGIN_PATH . '/includes/class-chinadivision.php';
}

/**
 * get ChinaDivision orderFulfillment for Woocommerce plugins main class
 * @return ChinaDivision
 */
function ChinaDivision()
{
    return ChinaDivision::instance();
}

// Start and init ChinaDivision orderFulfillment for Woocommerce plugins.
ChinaDivision()->start();