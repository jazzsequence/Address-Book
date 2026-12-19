/**
 * Address Book: switch an address on or off the Christmas card list in place.
 *
 * Each pill is a small form that also works without JavaScript (it posts to
 * admin-post.php and comes back to the list). With JavaScript, the same form
 * fields go to admin-ajax.php and only the pill changes, so several
 * addresses can be switched without the page reloading.
 *
 * @package AddressBook
 */
( function () {
	'use strict';

	var config = window.addressBookChristmasCard || {};
	var live = document.getElementById( 'address-book-card-status' );

	if ( ! config.ajaxUrl ) {
		return;
	}

	function announce( message ) {
		if ( live ) {
			live.textContent = '';
			window.setTimeout( function () {
				live.textContent = message;
			}, 50 );
		}
	}

	function render( form, state ) {
		var button = form.querySelector( 'button' );
		var label = button.querySelector( '.address-book-card-label' );
		var srText = button.querySelector( '.screen-reader-text' );

		button.classList.toggle( 'is-on', !! state.on );
		button.classList.toggle( 'is-off', ! state.on );
		label.textContent = state.label;
		srText.textContent = state.action_text;
		button.title = state.action_text;
		form.elements.status.value = state.next_status;
	}

	document.addEventListener( 'submit', function ( event ) {
		var form = event.target;

		if ( ! form.classList || ! form.classList.contains( 'address-book-card-toggle' ) ) {
			return;
		}

		event.preventDefault();

		var button = form.querySelector( 'button' );

		if ( 'true' === button.getAttribute( 'aria-busy' ) ) {
			return;
		}

		button.setAttribute( 'aria-busy', 'true' );

		window.fetch( config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: new window.FormData( form ),
		} )
			.then( function ( response ) {
				return response.json().catch( function () {
					return { success: false };
				} );
			} )
			.then( function ( result ) {
				if ( ! result || ! result.success ) {
					throw new Error( ( result && result.data && result.data.message ) || config.errorMsg );
				}

				render( form, result.data );
				announce( result.data.label );
			} )
			.catch( function ( error ) {
				var message = ( error && error.message ) || config.errorMsg;
				announce( message );
				window.alert( message );
			} )
			.then( function () {
				button.removeAttribute( 'aria-busy' );
			} );
	} );
}() );
