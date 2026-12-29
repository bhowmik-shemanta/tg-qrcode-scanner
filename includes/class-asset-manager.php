<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class TG_QRCode_Scanner_Asset_Manager {

    function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
    }

    /**
     * Enqueue plugin assets
     */
    function enqueue_assets() {
        wp_enqueue_script(
            'tg-qrcode-scanner-js',
            TG_QR_CODE_SCANNER_PLUGIN_URL . 'assets/js/qrcode.js',
            array( 'jquery' ),
            TG_QR_CODE_SCANNER_VERSION,
            true
        );

        wp_enqueue_style(
            'tg-qrcode-scanner-css',
            TG_QR_CODE_SCANNER_PLUGIN_URL . 'assets/css/qrcode.css',
            array(),
            TG_QR_CODE_SCANNER_VERSION
        );
    }
}