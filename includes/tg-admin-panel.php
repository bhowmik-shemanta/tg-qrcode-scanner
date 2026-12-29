<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * All settings fields. Add an entry here to add a setting.
 */
function tg_qrcode_get_fields() {
    $post_types = array();
    foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $post_type ) {
        $post_types[ $post_type->name ] = $post_type->labels->name;
    }

    return array(
        'enabled'    => array(
            'label'       => __( 'Show QR code', 'tg-qrcode-scanner' ),
            'section'     => 'display',
            'type'        => 'checkbox',
            'default'     => 1,
            'description' => __( 'Display the QR code on the site.', 'tg-qrcode-scanner' ),
        ),
        'post_types' => array(
            'label'   => __( 'Show on', 'tg-qrcode-scanner' ),
            'section' => 'display',
            'type'    => 'checkboxes',
            'default' => array_keys( $post_types ),
            'options' => $post_types,
        ),
        'heading'    => array(
            'label'   => __( 'Heading', 'tg-qrcode-scanner' ),
            'section' => 'appearance',
            'type'    => 'text',
            'default' => 'Scan Me',
        ),
        'position'   => array(
            'label'   => __( 'Position', 'tg-qrcode-scanner' ),
            'section' => 'appearance',
            'type'    => 'select',
            'default' => 'bottom-right',
            'options' => array(
                'bottom-right' => __( 'Bottom right', 'tg-qrcode-scanner' ),
                'bottom-left'  => __( 'Bottom left', 'tg-qrcode-scanner' ),
            ),
        ),
        'size'       => array(
            'label'       => __( 'Size (px)', 'tg-qrcode-scanner' ),
            'section'     => 'appearance',
            'type'        => 'number',
            'default'     => 128,
            'min'         => 64,
            'max'         => 512,
            'description' => __( 'Between 64 and 512.', 'tg-qrcode-scanner' ),
        ),
        'color'      => array(
            'label'       => __( 'Color', 'tg-qrcode-scanner' ),
            'section'     => 'appearance',
            'type'        => 'color',
            'default'     => '#000000',
            'description' => __( 'Use a dark color. Light colors are hard to scan.', 'tg-qrcode-scanner' ),
        ),
    );
}

/**
 * Cards on the settings page.
 */
function tg_qrcode_get_sections() {
    return array(
        'display'    => __( 'Display', 'tg-qrcode-scanner' ),
        'appearance' => __( 'Appearance', 'tg-qrcode-scanner' ),
    );
}

/**
 * Saved settings, with defaults for anything not saved yet.
 */
function tg_qrcode_get_settings() {
    $saved = get_option( 'tg_qrcode_settings', array() );

    return wp_parse_args(
        is_array( $saved ) ? $saved : array(),
        wp_list_pluck( tg_qrcode_get_fields(), 'default' )
    );
}

/**
 * Whether the QR code belongs on the current page.
 */
function tg_qrcode_should_display() {
    $settings = tg_qrcode_get_settings();

    // is_singular() with an empty list matches everything, so check that first.
    return $settings['enabled'] && $settings['post_types'] && is_singular( $settings['post_types'] );
}

/**
 * Add the menu page
 */
function tg_admin_panel() {
    add_menu_page(
        __( 'TG QR Code', 'tg-qrcode-scanner' ),
        __( 'TG QR Code', 'tg-qrcode-scanner' ),
        'manage_options',
        'tg-qrcode-scanner',
        'tg_qrcode_scanner_admin_page',
        'dashicons-smartphone',
        100
    );
}
add_action( 'admin_menu', 'tg_admin_panel' );

/**
 * Register the setting and one form row per field
 */
function tg_qrcode_register_settings() {
    register_setting(
        'tg_qrcode_scanner_settings_group',
        'tg_qrcode_settings',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'tg_qrcode_sanitize_settings',
        )
    );

    foreach ( tg_qrcode_get_sections() as $section => $title ) {
        add_settings_section(
            'tg_qrcode_' . $section,
            $title,
            '__return_empty_string',
            'tg-qrcode-scanner',
            array(
                'before_section' => '<div class="tg-qrcode-admin-card">',
                'after_section'  => '</div>',
            )
        );
    }

    foreach ( tg_qrcode_get_fields() as $key => $field ) {
        $args = array(
            'key'   => $key,
            'field' => $field,
        );
        if ( ! in_array( $field['type'], array( 'checkbox', 'checkboxes' ), true ) ) {
            $args['label_for'] = 'tg-qrcode-' . $key;
        }

        add_settings_field( 'tg-qrcode-' . $key, $field['label'], 'tg_qrcode_render_field', 'tg-qrcode-scanner', 'tg_qrcode_' . $field['section'], $args );
    }
}
add_action( 'admin_init', 'tg_qrcode_register_settings' );

/**
 * Print one field
 */
function tg_qrcode_render_field( $args ) {
    $field       = $args['field'];
    $settings    = tg_qrcode_get_settings();
    $value       = $settings[ $args['key'] ];
    $id          = 'tg-qrcode-' . $args['key'];
    $name        = 'tg_qrcode_settings[' . $args['key'] . ']';
    $description = isset( $field['description'] ) ? $field['description'] : '';

    switch ( $field['type'] ) {
        case 'checkbox':
            printf(
                '<label><input type="checkbox" class="tg-qrcode-toggle" id="%s" name="%s" value="1" %s> %s</label>',
                esc_attr( $id ),
                esc_attr( $name ),
                checked( $value, 1, false ),
                esc_html( $description )
            );
            return;

        case 'checkboxes':
            echo '<fieldset><legend class="screen-reader-text">' . esc_html( $field['label'] ) . '</legend>';
            foreach ( $field['options'] as $option => $label ) {
                printf(
                    '<label><input type="checkbox" name="%s[]" value="%s" %s> %s</label><br>',
                    esc_attr( $name ),
                    esc_attr( $option ),
                    checked( in_array( $option, $value, true ), true, false ),
                    esc_html( $label )
                );
            }
            echo '</fieldset>';
            break;

        case 'select':
            printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
            foreach ( $field['options'] as $option => $label ) {
                printf(
                    '<option value="%s" %s>%s</option>',
                    esc_attr( $option ),
                    selected( $value, $option, false ),
                    esc_html( $label )
                );
            }
            echo '</select>';
            break;

        case 'number':
            printf(
                '<input type="number" class="small-text" id="%s" name="%s" value="%s" min="%d" max="%d">',
                esc_attr( $id ),
                esc_attr( $name ),
                esc_attr( $value ),
                (int) $field['min'],
                (int) $field['max']
            );
            break;

        default:
            printf(
                '<input type="%s" class="%s" id="%s" name="%s" value="%s">',
                esc_attr( $field['type'] ),
                'text' === $field['type'] ? 'regular-text' : '',
                esc_attr( $id ),
                esc_attr( $name ),
                esc_attr( $value )
            );
    }

    if ( $description ) {
        echo '<p class="description">' . esc_html( $description ) . '</p>';
    }
}

/**
 * Clean submitted values. Invalid ones fall back to the field's default.
 */
function tg_qrcode_sanitize_settings( $input ) {
    $input = is_array( $input ) ? $input : array();
    $clean = array();

    foreach ( tg_qrcode_get_fields() as $key => $field ) {
        $value = isset( $input[ $key ] ) ? $input[ $key ] : null;

        if ( 'checkboxes' === $field['type'] ) {
            $clean[ $key ] = array_values( array_intersect( array_keys( $field['options'] ), (array) $value ) );
            continue;
        }

        $value = is_scalar( $value ) ? (string) $value : '';

        switch ( $field['type'] ) {
            case 'checkbox':
                $clean[ $key ] = $value ? 1 : 0;
                break;
            case 'select':
                $clean[ $key ] = isset( $field['options'][ $value ] ) ? $value : $field['default'];
                break;
            case 'number':
                $clean[ $key ] = is_numeric( $value )
                    ? min( $field['max'], max( $field['min'], (int) $value ) )
                    : $field['default'];
                break;
            case 'color':
                $color         = sanitize_hex_color( $value );
                $clean[ $key ] = $color ? $color : $field['default'];
                break;
            default:
                $clean[ $key ] = sanitize_text_field( $value );
        }
    }

    return $clean;
}

/**
 * Settings page markup
 */
function tg_qrcode_scanner_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap tg-qrcode-admin">
        <h1><?php esc_html_e( 'TG QR Code Scanner Settings', 'tg-qrcode-scanner' ); ?></h1>
        <p class="tg-qrcode-admin-intro"><?php esc_html_e( 'Choose where the QR code appears and how it looks.', 'tg-qrcode-scanner' ); ?></p>
        <hr class="wp-header-end">
        <?php settings_errors(); ?>

        <div class="tg-qrcode-admin-layout">
            <form class="tg-qrcode-admin-form" method="post" action="options.php">
                <?php
                settings_fields( 'tg_qrcode_scanner_settings_group' );
                do_settings_sections( 'tg-qrcode-scanner' );
                submit_button();
                ?>
            </form>

            <div class="tg-qrcode-admin-card tg-qrcode-admin-preview">
                <h2><?php esc_html_e( 'Preview', 'tg-qrcode-scanner' ); ?></h2>
                <div class="tg-qrcode-admin-preview-page">
                    <div class="tg-qrcode-admin-preview-line"></div>
                    <div class="tg-qrcode-admin-preview-line"></div>
                    <div class="tg-qrcode-admin-preview-line"></div>
                    <div class="tg-qrcode-container bottom-right" hidden>
                        <div class="tg-qrcode-heading"></div>
                        <div class="tg-qrcode"></div>
                    </div>
                    <p class="tg-qrcode-admin-preview-off" hidden><?php esc_html_e( 'The QR code is hidden with these settings.', 'tg-qrcode-scanner' ); ?></p>
                </div>
                <p class="description"><?php esc_html_e( 'Shown at half size. Save to update the site.', 'tg-qrcode-scanner' ); ?></p>
            </div>
        </div>
    </div>
    <?php
}
