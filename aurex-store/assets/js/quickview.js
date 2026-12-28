/**
 * Quick view: loads a read-only product preview into an accessible dialog.
 */
( function () {
	'use strict';
	var cfg = window.aurexV2;
	if ( ! cfg ) { return; }
	var modal = null, last = null;

	function build() {
		modal = document.createElement( 'div' );
		modal.className = 'aurex-qv';
		modal.setAttribute( 'role', 'dialog' );
		modal.setAttribute( 'aria-modal', 'true' );
		modal.setAttribute( 'aria-labelledby', 'aurex-qv-title' );
		modal.innerHTML = '<div class="aurex-qv__backdrop" data-qv-close></div><div class="aurex-qv__dialog"><button type="button" class="aurex-qv__close" data-qv-close aria-label="Close">&times;</button><div class="aurex-qv__body"></div></div>';
		document.body.appendChild( modal );
		modal.addEventListener( 'click', function ( e ) { if ( e.target.closest( '[data-qv-close]' ) ) { close(); } } );
		document.addEventListener( 'keydown', function ( e ) {
			if ( ! modal.classList.contains( 'is-open' ) ) { return; }
			if ( 'Escape' === e.key ) { close(); }
			if ( 'Tab' === e.key ) {
				var f = modal.querySelectorAll( 'a[href], button:not([disabled]), input, select' );
				if ( ! f.length ) { return; }
				var a = f[ 0 ], z = f[ f.length - 1 ];
				if ( e.shiftKey && document.activeElement === a ) { e.preventDefault(); z.focus(); }
				else if ( ! e.shiftKey && document.activeElement === z ) { e.preventDefault(); a.focus(); }
			}
		} );
	}
	function close() {
		modal.classList.remove( 'is-open' );
		document.documentElement.classList.remove( 'aurex-noscroll' );
		if ( last && last.focus ) { last.focus(); }
	}
	function open( id, trigger ) {
		if ( ! modal ) { build(); }
		last = trigger;
		var body = modal.querySelector( '.aurex-qv__body' );
		body.innerHTML = '<p class="aurex-qv__loading">' + cfg.i18n.loading + '</p>';
		modal.classList.add( 'is-open' );
		document.documentElement.classList.add( 'aurex-noscroll' );
		modal.querySelector( '.aurex-qv__close' ).focus();
		fetch( cfg.ajaxUrl + '?action=aurex_quick_view&product_id=' + encodeURIComponent( id ), { credentials: 'same-origin' } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				if ( res && res.success ) {
					body.style.display = 'contents';
					body.innerHTML = res.data.html; // Server-built from escaped WooCommerce data.
				} else { body.textContent = cfg.i18n.qvError; }
			} )
			.catch( function () { body.textContent = cfg.i18n.qvError; } );
	}
	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-aurex-quickview]' );
		if ( b ) { e.preventDefault(); open( b.getAttribute( 'data-aurex-quickview' ), b ); }
	} );
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'added_to_cart', function () { if ( modal && modal.classList.contains( 'is-open' ) ) { close(); } } );
	}
}() );
