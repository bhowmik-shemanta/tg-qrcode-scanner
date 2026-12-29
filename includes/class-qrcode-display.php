<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TG_QRCode_Scanner_Display {
    function __construct() {
        add_filter('the_content', [$this, 'add_qrcode_to_content']);
    }

    function add_qrcode_to_content($content) {
        if ( ! tg_qrcode_should_display() ) {
            return $content;
        }

        $settings = tg_qrcode_get_settings();
        $position = apply_filters('tg_qrcode_position', $settings['position']);
        $size = apply_filters('tg_qrcode_size', $settings['size']);
        $color = apply_filters('tg_qrcode_color', $settings['color']);
        $heading = apply_filters('tg_qrcode_heading', $settings['heading']);

        $content .= "<div class='tg-qrcode-container " . esc_attr( $position ) . "'>";
        if ( '' !== $heading ) {
            $content .= "<div class='tg-qrcode-heading'>" . esc_html( $heading ) . "</div>";
        }
        $content .= "<div class='tg-qrcode' data-size='" . esc_attr( $size ) . "' data-color='" . esc_attr( $color ) . "'></div></div>";

        return $content;
    }
}