/**
 * Draws a QR code of the current page URL into each .tg-qrcode element.
 */
document.addEventListener( 'DOMContentLoaded', function () {
    document.querySelectorAll( '.tg-qrcode' ).forEach( function ( el ) {
        var size = parseInt( el.dataset.size, 10 ) || 128;

        new QRCode( el, {
            text: simpleQRCodeData.currentUrl,
            width: size,
            height: size,
            colorDark: el.dataset.color || '#000000'
        } );
    } );
} );
