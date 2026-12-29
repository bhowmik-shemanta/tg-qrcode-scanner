<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class TG_QRCode_Scanner_Display {
    function __construct() {
        add_filter('the_content', [$this, 'add_qrcode_to_content']);
    }

    function add_qrcode_to_content($content) {
        // Sample markup:
        // <div class="tg-qrcode-container bottom-right">
        //     <div class="tg-qrcode-heading">Scan to Share</div>
        //     <div class="tg-qrcode" data-size="128" data-color="#000000"></div>
        // </div>
        if ( ! is_singular() ) {
            return $content;
        }

        $position  = apply_filters('tg_qrcode_position','bottom-right');
        $size = apply_filters('tg_qrcode_size',128);
        $color = apply_filters('tg_qrcode_color',"#000000");
        $heading = apply_filters('tg_qrcode_heading',"Scan Me");

        $content .= "<div class='tg-qrcode-container $position'>"; //we need to escape
        $content .= "<div class='tg-qrcode-heading'>$heading</div>"; //escape html
        $content .= "<div class='tg-qrcode' data-size='$size' data-color='$color'></div>"; //escape please

        return $content;
    }
}