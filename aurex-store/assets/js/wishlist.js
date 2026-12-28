/**
 * Wishlist toggle (nonce-protected AJAX) and live header counter.
 */
( function () {
	'use strict';
	var cfg = window.aurexStore;
	if ( ! cfg ) { return; }

	function setCount( n ) {
		document.querySelectorAll( '[data-wishlist-count]' ).forEach( function ( c ) {
			c.setAttribute( 'data-wishlist-count', n );
			c.classList.toggle( 'is-empty', 0 === n );
			var s = c.querySelector( 'span' ); if ( s ) { s.textContent = n; }
		} );
	}

	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest( '[data-aurex-wishlist]' );
		if ( ! btn ) { return; }
		e.preventDefault();
		if ( btn.disabled ) { return; }
		btn.disabled = true;
		var body = new FormData();
		body.append( 'action', 'aurex_wishlist_toggle' );
		body.append( 'nonce', cfg.wishlistNonce );
		body.append( 'product_id', btn.getAttribute( 'data-aurex-wishlist' ) );
		fetch( cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				if ( ! res || ! res.success ) { return; }
				var added = res.data.added;
				btn.classList.toggle( 'is-active', added );
				btn.setAttribute( 'aria-pressed', added ? 'true' : 'false' );
				btn.setAttribute( 'aria-label', added ? cfg.i18n.remove : cfg.i18n.add );
				setCount( res.data.count );
				var card = btn.closest( '[data-wishlist-item]' );
				if ( card && ! added ) { card.remove(); }
			} )
			.catch( function () {} )
			.then( function () { btn.disabled = false; } );
	} );
}() );
