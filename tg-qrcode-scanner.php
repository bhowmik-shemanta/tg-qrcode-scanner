<?php

/*
 * Plugin Name:       TG QR Code Scanner
 * Plugin URI:        https://wordpress.org/plugins/tg-qrcode-scanner/
 * Description:       A simple QR code scanner plugin for WordPress that allows users to scan QR codes directly from their website.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Shemanta Bhowmik
 * Author URI:        https://shemantabhowmik.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://wordpress.org/plugins/tg-qrcode-scanner/
 * Text Domain:       tg-qrcode-scanner
 * Domain Path:       /languages
 */

defined ( 'ABSPATH' ) || exit;

class TG_QRCode_Scanner {

    function __construct() {
        $this->define_constants();
        $this->load_dependencies();
        $this->dependencies();
    }

    /**
     * Constants definition
     */
    function define_constants() {
        define( 'TG_QR_CODE_SCANNER_VERSION', '1.0.0' );
        define( 'TG_QR_CODE_SCANNER_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
        define( 'TG_QR_CODE_SCANNER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
    }

    /**
     * Load dependencies
     */
    function load_dependencies() {
    
        if ( ! class_exists( 'TG_QRCode_Scanner_Asset_Manager' ) ) {
            require_once TG_QR_CODE_SCANNER_PLUGIN_PATH . 'includes/class-asset-manager.php';
        }

        if ( ! class_exists( 'TG_QRCode_Scanner_Display' ) ) {
            require_once TG_QR_CODE_SCANNER_PLUGIN_PATH . 'includes/class-qrcode-display.php';
        }

        if ( ! function_exists( 'tg_admin_panel' ) ) {
            require_once TG_QR_CODE_SCANNER_PLUGIN_PATH . 'includes/tg-admin-panel.php';
        }
    
    }

    /**
     * Initialize Dependencies
     */
    function dependencies() {
        new TG_QRCode_Scanner_Asset_Manager();
        new TG_QRCode_Scanner_Display();
    }
    
}

/**
 * Initialize the plugin
 */
add_action( 'plugins_loaded', function () {
    new TG_QRCode_Scanner();
} );