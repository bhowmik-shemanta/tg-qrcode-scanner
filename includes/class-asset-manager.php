<?php
/**
 * Loads the plugin's CSS and JavaScript.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TG_QRCode_Scanner_Asset_Manager {
    
    public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );

        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }
    
    /**
     * Load assets where the QR code is shown.
     */
    public function enqueue_frontend_assets() {
        if ( ! tg_qrcode_should_display() ) {
            return;
        }
        
        wp_enqueue_style(
            'tg-qrcode-styles',
            TG_QR_CODE_SCANNER_PLUGIN_URL . 'assets/css/qrcode.css',
            array(),
            TG_QR_CODE_SCANNER_VERSION,
            'all'
        );
        
        wp_enqueue_script(
            'qrcodejs',
            'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js',
            array(),
            '1.0.0',
            true
        );
        
        wp_enqueue_script(
            'tg-qrcode-script',
            TG_QR_CODE_SCANNER_PLUGIN_URL . 'assets/js/qrcode.js',
            array( 'qrcodejs' ),
            TG_QR_CODE_SCANNER_VERSION,
            true
        );
        
        wp_localize_script(
            'tg-qrcode-script',
            'simpleQRCodeData',
            array(
                'currentUrl' => get_permalink(),
            )
        );
    }
    
    /**
     * Load assets on the settings page only.
     */
    public function enqueue_admin_assets( $hook_suffix ) {
        if ( 'toplevel_page_tg-qrcode-scanner' !== $hook_suffix ) {
            return;
        }
        
        wp_enqueue_style(
            'tg-qrcode-styles',
            TG_QR_CODE_SCANNER_PLUGIN_URL . 'assets/css/qrcode.css',
            array(),
            TG_QR_CODE_SCANNER_VERSION
        );
        
        wp_enqueue_style(
            'tg-qrcode-admin-styles',
            TG_QR_CODE_SCANNER_PLUGIN_URL . 'assets/css/admin.css',
            array( 'tg-qrcode-styles' ),
            TG_QR_CODE_SCANNER_VERSION
        );
        
        wp_enqueue_script(
            'qrcodejs',
            'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js',
            array(),
            '1.0.0',
            true
        );
        
        wp_enqueue_script(
            'tg-qrcode-admin-script',
            TG_QR_CODE_SCANNER_PLUGIN_URL . 'assets/js/admin.js',
            array( 'qrcodejs' ),
            TG_QR_CODE_SCANNER_VERSION,
            true
        );
        
        wp_localize_script(
            'tg-qrcode-admin-script',
            'tgQRCodeAdminData',
            array(
                'previewUrl' => home_url( '/' ),
            )
        );
    }
}