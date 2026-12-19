/**
 * AUREX interactions: header scroll state and the search panel.
 * Vanilla JavaScript, no dependencies.
 */
( function () {
	'use strict';

	var header = document.getElementById( 'aurex-header' );

	if ( ! header ) {
		return;
	}

	// Header gains a soft shadow once the page has scrolled.
	var ticking = false;

	function updateScrollState() {
		header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		ticking = false;
	}

	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( updateScrollState );
		}
	}, { passive: true } );
	updateScrollState();

	// Search panel.
	var toggle = header.querySelector( '[data-aurex-search-toggle]' );
	var panel = document.getElementById( 'aurex-search-panel' );

	if ( ! toggle || ! panel ) {
		return;
	}

	function isOpen() {
		return panel.classList.contains( 'is-open' );
	}

	function openPanel() {
		document.dispatchEvent( new CustomEvent( 'aurex:panel', { detail: { name: 'search' } } ) );
		panel.classList.add( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		var field = panel.querySelector( 'input[type="search"]' );
		if ( field ) {
			window.setTimeout( function () {
				field.focus();
			}, 50 );
		}
	}

	function closePanel( returnFocus ) {
		var wasOpen = isOpen();
		panel.classList.remove( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		if ( wasOpen && returnFocus ) {
			toggle.focus();
		}
	}

	toggle.addEventListener( 'click', function () {
		if ( isOpen() ) {
			closePanel( false );
		} else {
			openPanel();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( ( 'Escape' === event.key || 'Esc' === event.key ) && isOpen() ) {
			closePanel( true );
		}
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( isOpen() && ! header.contains( event.target ) ) {
			closePanel( false );
		}
	} );

	document.addEventListener( 'aurex:panel', function ( event ) {
		if ( event.detail && 'search' !== event.detail.name && isOpen() ) {
			closePanel( false );
		}
	} );
}() );
