/**
 * Mini cart drawer and automatic quantity updates on the classic cart form.
 */
( function () {
	'use strict';
	var drawer = document.getElementById( 'aurex-minicart' );
	var lastFocus = null;

	function open() {
		if ( ! drawer ) { return; }
		lastFocus = document.activeElement;
		drawer.classList.add( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'false' );
		var close = drawer.querySelector( 'button[data-aurex-minicart-close]' );
		if ( close ) { close.focus(); }
	}
	function close() {
		if ( ! drawer ) { return; }
		drawer.classList.remove( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'true' );
		if ( lastFocus && lastFocus.focus ) { lastFocus.focus(); }
	}

	if ( drawer ) {
		document.addEventListener( 'click', function ( e ) {
			var link = e.target.closest( '.aurex-cart-link' );
			if ( link ) { e.preventDefault(); open(); return; }
			if ( e.target.closest( '[data-aurex-minicart-close]' ) ) { close(); }
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && drawer.classList.contains( 'is-open' ) ) { close(); }
		} );
		// WooCommerce triggers this jQuery event after an AJAX add to cart.
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'added_to_cart', open );
		}
	}

	// Classic cart form: update totals shortly after the quantity changes.
	var form = document.querySelector( '.woocommerce-cart-form' );
	if ( form ) {
		var t = 0;
		form.addEventListener( 'change', function ( e ) {
			if ( ! e.target.matches( 'input.qty' ) ) { return; }
			window.clearTimeout( t );
			t = window.setTimeout( function () {
				var b = form.querySelector( '[name="update_cart"]' );
				if ( b ) { b.disabled = false; b.click(); }
			}, 600 );
		} );
	}
}() );
