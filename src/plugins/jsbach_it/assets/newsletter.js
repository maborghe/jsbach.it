( function () {
    'use strict';

    document.querySelectorAll( '[data-jsbach-newsletter]' ).forEach( function ( form ) {
        var message = form.querySelector( '[class$="__message"]' );
        var button = form.querySelector( 'button[type="submit"]' );

        form.addEventListener( 'submit', function ( event ) {
            event.preventDefault();

            var data = new FormData( form );
            var email = ( data.get( 'email' ) || '' ).toString().trim();

            if ( ! email || ! form.email.checkValidity() ) {
                show( 'Inserisci un indirizzo email valido.', true );
                return;
            }

            button.disabled = true;
            show( '', false );

            fetch( jsbachNewsletter.endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify( { email: email, website: data.get( 'website' ) || '' } ),
            } )
                .then( function ( response ) {
                    return response.json().then( function ( body ) {
                        return { ok: response.ok && body.ok, body: body };
                    } );
                } )
                .then( function ( result ) {
                    if ( result.ok ) {
                        form.reset();
                        show( 'Grazie per esserti iscritto!', false );
                    } else {
                        show( result.body.message || 'Si è verificato un errore. Riprova più tardi.', true );
                    }
                } )
                .catch( function () {
                    show( 'Si è verificato un errore. Riprova più tardi.', true );
                } )
                .finally( function () {
                    button.disabled = false;
                } );
        } );

        function show( text, isError ) {
            message.textContent = text;
            message.classList.toggle( 'is-error', isError );
        }
    } );
} )();
