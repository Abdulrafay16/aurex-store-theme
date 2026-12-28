/**
 * Live product search suggestions attached to the persistent desktop search bar.
 */
( function () {
	'use strict';
	var cfg = window.aurexStore;
	var box = document.getElementById( 'aurex-suggest' );
	var wrap = box ? box.closest( '.tx-search' ) : null;
	if ( ! cfg || ! box || ! wrap ) { return; }
	var input = wrap.querySelector( 'input[type="search"]' );
	if ( ! input ) { return; }
	var timer = 0, controller = null;

	function clear() { box.hidden = true; box.textContent = ''; }

	function el( tag, cls, text ) {
		var n = document.createElement( tag );
		if ( cls ) { n.className = cls; }
		if ( text ) { n.textContent = text; }
		return n;
	}

	function render( data ) {
		box.textContent = '';
		if ( ! data.items.length ) {
			box.appendChild( el( 'p', 'aurex-suggest__empty', cfg.i18n.noResults ) );
		} else {
			data.items.forEach( function ( it ) {
				var a = el( 'a' );
				a.href = it.url;
				a.setAttribute( 'role', 'option' );
				if ( it.img ) { var im = el( 'img' ); im.src = it.img; im.alt = ''; im.width = 48; im.height = 48; im.loading = 'lazy'; a.appendChild( im ); }
				var t = el( 'span' );
				t.appendChild( el( 'span', 'aurex-suggest__title', it.title ) );
				var p = el( 'span', 'aurex-suggest__price' );
				p.innerHTML = it.price;
				t.appendChild( p );
				a.appendChild( t );
				box.appendChild( a );
			} );
			var all = el( 'a', 'aurex-suggest__all', cfg.i18n.viewAll );
			all.href = data.all;
			box.appendChild( all );
		}
		box.hidden = false;
	}

	function search( q ) {
		if ( controller ) { controller.abort(); }
		controller = 'AbortController' in window ? new AbortController() : null;
		var url = cfg.ajaxUrl + '?action=aurex_live_search&q=' + encodeURIComponent( q );
		fetch( url, controller ? { signal: controller.signal, credentials: 'same-origin' } : { credentials: 'same-origin' } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) { if ( res && res.success ) { render( res.data ); } } )
			.catch( function () {} );
	}

	input.addEventListener( 'input', function () {
		window.clearTimeout( timer );
		var q = input.value.trim();
		if ( q.length < 2 ) { clear(); return; }
		timer = window.setTimeout( function () { search( q ); }, 220 );
	} );
	input.addEventListener( 'focus', function () {
		if ( input.value.trim().length >= 2 && box.childNodes.length ) { box.hidden = false; }
	} );
	document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key ) { clear(); } } );
	document.addEventListener( 'click', function ( e ) { if ( ! wrap.contains( e.target ) ) { clear(); } } );
}() );
