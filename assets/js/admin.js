/**
 * Updates the preview on the settings page as the fields change.
 */
document.addEventListener( 'DOMContentLoaded', function () {
    var form = document.querySelector( '.tg-qrcode-admin-form' );
    var preview = document.querySelector( '.tg-qrcode-admin-preview' );

    if ( ! form || ! preview ) {
        return;
    }

    var container = preview.querySelector( '.tg-qrcode-container' );
    var heading = preview.querySelector( '.tg-qrcode-heading' );
    var code = preview.querySelector( '.tg-qrcode' );
    var off = preview.querySelector( '.tg-qrcode-admin-preview-off' );

    function field( key ) {
        return document.getElementById( 'tg-qrcode-' + key );
    }

    function updatePreview() {
        var sizeField = field( 'size' );
        var size = parseInt( sizeField.value, 10 ) || parseInt( sizeField.defaultValue, 10 );
        var postTypes = form.querySelectorAll( 'input[name="tg_qrcode_settings[post_types][]"]:checked' );
        var visible = field( 'enabled' ).checked && postTypes.length > 0;

        size = Math.min( sizeField.max, Math.max( sizeField.min, size ) );

        container.hidden = ! visible;
        off.hidden = visible;
        container.className = 'tg-qrcode-container ' + field( 'position' ).value;
        heading.textContent = field( 'heading' ).value;
        heading.hidden = '' === field( 'heading' ).value.trim();

        // The library can't resize a QR code, so draw a new one
        if ( typeof QRCode !== 'undefined' ) {
            code.innerHTML = '';
            new QRCode( code, {
                text: tgQRCodeAdminData.previewUrl,
                width: size,
                height: size,
                colorDark: field( 'color' ).value
            } );
        }
    }

    form.addEventListener( 'input', updatePreview );
    updatePreview();
} );
