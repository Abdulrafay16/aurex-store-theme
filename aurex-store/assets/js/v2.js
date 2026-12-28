/**
 * AUREX 3.0 interface: sticky header state, smooth 3D scroll reveals,
 * interactive 3D pointer tilt, category tabs, and mobile filter drawer.
 */
( function () {
	'use strict';
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var nav = navigator;
	var lowEnd = ( nav.hardwareConcurrency && nav.hardwareConcurrency <= 2 ) || ( nav.deviceMemory && nav.deviceMemory <= 2 ) || ( nav.connection && nav.connection.saveData );
	if ( lowEnd ) { document.documentElement.classList.add( 'aurex-lite' ); }

	// Sticky header shadow after scroll.
	var header = document.getElementById( 'aurex-header' );
	if ( header ) {
		var onScroll = function () { header.classList.toggle( 'is-scrolled', window.scrollY > 18 ); };
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	// Smooth 3D entrance scroll-reveal for cards, tiles, banners and sections.
	var reveals = document.querySelectorAll( '[data-aurex-reveal]' );
	if ( reveals.length ) {
		if ( reduce || ! ( 'IntersectionObserver' in window ) ) {
			reveals.forEach( function ( el ) { el.classList.add( 'is-visible' ); } );
		} else {
			var io = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						io.unobserve( entry.target );
					}
				} );
			}, { rootMargin: '0px 0px -30px 0px', threshold: 0.05 } );
			reveals.forEach( function ( el, idx ) {
				el.style.setProperty( '--reveal-delay', Math.min( ( idx % 4 ) * 55, 180 ) + 'ms' );
				io.observe( el );
			} );
		}
	}

	// Subtle 3D tilt on pointer devices (desktop hover).
	if ( ! reduce && ! lowEnd && window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
		var raf = 0;
		document.addEventListener( 'pointermove', function ( e ) {
			var card = e.target.closest && e.target.closest( '[data-aurex-tilt]' );
			document.querySelectorAll( '[data-aurex-tilt].is-tilting' ).forEach( function ( c ) {
				if ( c !== card ) { c.classList.remove( 'is-tilting' ); c.style.removeProperty( '--rx' ); c.style.removeProperty( '--ry' ); }
			} );
			if ( ! card || raf ) { return; }
			raf = requestAnimationFrame( function () {
				raf = 0;
				var r = card.getBoundingClientRect();
				var x = ( e.clientX - r.left ) / r.width - 0.5;
				var y = ( e.clientY - r.top ) / r.height - 0.5;
				card.classList.add( 'is-tilting' );
				card.style.setProperty( '--ry', ( x * 5 ).toFixed(2) + 'deg' );
				card.style.setProperty( '--rx', ( -y * 5 ).toFixed(2) + 'deg' );
			} );
		}, { passive: true } );
		document.addEventListener( 'pointerleave', function () {
			document.querySelectorAll( '[data-aurex-tilt].is-tilting' ).forEach( function ( c ) {
				c.classList.remove( 'is-tilting' );
				c.style.removeProperty( '--rx' );
				c.style.removeProperty( '--ry' );
			} );
		} );
	}

	// Category tabs with keyboard support (preserved for custom pages).
	document.querySelectorAll( '[data-aurex-tabs]' ).forEach( function ( root ) {
		var tabs = Array.prototype.slice.call( root.querySelectorAll( '[role="tab"]' ) );
		function select( tab, focus ) {
			tabs.forEach( function ( t ) {
				var on = t === tab;
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.tabIndex = on ? 0 : -1;
				var panel = document.getElementById( t.getAttribute( 'aria-controls' ) );
				if ( panel ) { panel.hidden = ! on; }
			} );
			if ( focus ) { tab.focus(); }
		}
		tabs.forEach( function ( t, i ) {
			t.addEventListener( 'click', function () { select( t, false ); } );
			t.addEventListener( 'keydown', function ( e ) {
				var n = null;
				if ( 'ArrowRight' === e.key ) { n = tabs[ ( i + 1 ) % tabs.length ]; }
				if ( 'ArrowLeft' === e.key ) { n = tabs[ ( i - 1 + tabs.length ) % tabs.length ]; }
				if ( 'Home' === e.key ) { n = tabs[ 0 ]; }
				if ( 'End' === e.key ) { n = tabs[ tabs.length - 1 ]; }
				if ( n ) { e.preventDefault(); select( n, true ); }
			} );
		} );
	} );

	// Mobile filter drawer.
	var drawer = document.getElementById( 'aurex-filters' );
	var backdrop = document.querySelector( '.aurex-filter-backdrop' );
	var toggle = document.querySelector( '[data-aurex-filter-toggle]' );
	if ( drawer && toggle ) {
		var setOpen = function ( open ) {
			drawer.classList.toggle( 'is-open', open );
			if ( backdrop ) { backdrop.classList.toggle( 'is-open', open ); }
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.documentElement.classList.toggle( 'aurex-noscroll', open && window.innerWidth < 768 );
		};
		toggle.addEventListener( 'click', function () { setOpen( ! drawer.classList.contains( 'is-open' ) ); } );
		document.querySelectorAll( '[data-aurex-filter-close]' ).forEach( function ( b ) { b.addEventListener( 'click', function () { setOpen( false ); } ); } );
		document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key ) { setOpen( false ); } } );
	}

	// Micro feedback pop on wishlist / add-to-cart click.
	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest && e.target.closest( '.add_to_cart_button, .aurex-wishlist-btn' );
		if ( btn && ! reduce ) {
			btn.classList.remove( 'tx-pop' );
			void btn.offsetWidth;
			btn.classList.add( 'tx-pop' );
		}
	} );
}() );
