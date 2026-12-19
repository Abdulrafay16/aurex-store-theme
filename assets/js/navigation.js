/**
 * AUREX navigation: mobile menu disclosure, submenu toggles and focus handling.
 * Vanilla JavaScript, no dependencies.
 */
( function () {
	'use strict';

	var header = document.getElementById( 'aurex-header' );
	var nav = document.getElementById( 'aurex-primary-navigation' );
	var toggle = document.querySelector( '[data-aurex-nav-toggle]' );

	if ( ! header || ! nav || ! toggle ) {
		return;
	}

	var root = document.documentElement;
	var desktop = window.matchMedia( '(min-width: 1024px)' );

	function isOpen() {
		return nav.classList.contains( 'is-open' );
	}

	function sizePanel() {
		var room = window.innerHeight - header.getBoundingClientRect().bottom;
		nav.style.maxHeight = Math.max( 180, room ) + 'px';
	}

	function closeSubmenus( except ) {
		var items = nav.querySelectorAll( 'li.is-open' );
		Array.prototype.forEach.call( items, function ( item ) {
			if ( item === except || ( except && item.contains( except ) ) ) {
				return;
			}
			item.classList.remove( 'is-open' );
			var button = item.querySelector( ':scope > .aurex-submenu-toggle' );
			if ( button ) {
				button.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	function openMenu() {
		document.dispatchEvent( new CustomEvent( 'aurex:panel', { detail: { name: 'nav' } } ) );
		sizePanel();
		nav.classList.add( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		root.classList.add( 'aurex-nav-open' );
	}

	function closeMenu( returnFocus ) {
		var wasOpen = isOpen();
		nav.classList.remove( 'is-open' );
		nav.style.maxHeight = '';
		toggle.setAttribute( 'aria-expanded', 'false' );
		root.classList.remove( 'aurex-nav-open' );
		closeSubmenus( null );
		if ( wasOpen && returnFocus ) {
			toggle.focus();
		}
	}

	toggle.addEventListener( 'click', function () {
		if ( isOpen() ) {
			closeMenu( false );
		} else {
			openMenu();
		}
	} );

	// Submenu buttons (event delegation).
	nav.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '.aurex-submenu-toggle' ) : null;
		if ( ! button ) {
			return;
		}
		var item = button.parentNode;
		var open = ! item.classList.contains( 'is-open' );
		closeSubmenus( item );
		item.classList.toggle( 'is-open', open );
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key || 'Esc' === event.key ) {
			var openItem = nav.querySelector( 'li.is-open' );
			if ( openItem && desktop.matches ) {
				var button = openItem.querySelector( ':scope > .aurex-submenu-toggle' );
				closeSubmenus( null );
				if ( button ) {
					button.focus();
				}
				return;
			}
			if ( isOpen() ) {
				closeMenu( true );
			}
			return;
		}

		// Keep Tab inside the open mobile menu.
		if ( 'Tab' === event.key && isOpen() && ! desktop.matches ) {
			var focusable = [ toggle ].concat(
				Array.prototype.slice.call( nav.querySelectorAll( 'a[href], button:not([disabled])' ) )
			).filter( function ( element ) {
				return element.offsetParent !== null;
			} );
			var first = focusable[ 0 ];
			var last = focusable[ focusable.length - 1 ];
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		}
	} );

	// Click outside closes the menu or any open dropdown.
	document.addEventListener( 'click', function ( event ) {
		if ( header.contains( event.target ) ) {
			return;
		}
		if ( isOpen() ) {
			closeMenu( false );
		}
		closeSubmenus( null );
	} );

	// Leaving the mobile layout resets state.
	function onBreakpoint() {
		closeMenu( false );
	}
	if ( desktop.addEventListener ) {
		desktop.addEventListener( 'change', onBreakpoint );
	} else if ( desktop.addListener ) {
		desktop.addListener( onBreakpoint );
	}

	window.addEventListener( 'resize', function () {
		if ( isOpen() ) {
			sizePanel();
		}
	} );

	// Only one panel (menu or search) open at a time.
	document.addEventListener( 'aurex:panel', function ( event ) {
		if ( event.detail && 'nav' !== event.detail.name && isOpen() ) {
			closeMenu( false );
		}
	} );
}() );
