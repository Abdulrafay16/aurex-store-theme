/**
 * AUREX v2.2 navigation drawer: reliable viewport-locked slide-over drawer
 * for mobile hamburger AND desktop "ALL CATEGORIES" trigger.
 *
 * Fixes:
 * - Multiple open triggers ([data-aurex-nav-toggle]) and dedicated close targets ([data-aurex-nav-close]).
 * - Proper scroll lock (html + body) preserving exact scroll position on iOS/Android.
 * - Full focus trap, Escape key support, and focus return to opening button.
 * - Clean aria-expanded, aria-hidden, and submenu accordion toggles.
 * - Zero double-fire conflicts on touch devices.
 */
( function () {
	'use strict';

	var nav = document.getElementById( 'aurex-primary-navigation' );
	var openButtons = Array.prototype.slice.call( document.querySelectorAll( '[data-aurex-nav-toggle]' ) );
	var closeButtons = Array.prototype.slice.call( document.querySelectorAll( '[data-aurex-nav-close]' ) );
	var backdrop = document.querySelector( '.tx-nav-backdrop' );

	if ( ! nav || ! openButtons.length ) {
		return;
	}

	var root = document.documentElement;
	var body = document.body;
	var lastTrigger = openButtons[ 0 ];
	var savedScrollY = 0;

	function isOpen() {
		return nav.classList.contains( 'is-open' );
	}

	function setExpanded( open ) {
		openButtons.forEach( function ( btn ) {
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
		nav.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
		if ( backdrop ) {
			backdrop.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
		}
	}

	function closeSubmenus( except ) {
		Array.prototype.forEach.call( nav.querySelectorAll( 'li.is-open' ), function ( item ) {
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

	function lockScroll() {
		savedScrollY = window.scrollY || window.pageYOffset || 0;
		root.classList.add( 'aurex-nav-open' );
		body.classList.add( 'aurex-nav-open' );
		body.style.top = '-' + savedScrollY + 'px';
	}

	function unlockScroll() {
		root.classList.remove( 'aurex-nav-open' );
		body.classList.remove( 'aurex-nav-open' );
		body.style.top = '';
		if ( savedScrollY > 0 ) {
			window.scrollTo( 0, savedScrollY );
		}
	}

	function openMenu( trigger ) {
		if ( isOpen() ) {
			return;
		}
		lastTrigger = trigger || openButtons[ 0 ];
		document.dispatchEvent( new CustomEvent( 'aurex:panel', { detail: { name: 'nav' } } ) );
		nav.scrollTop = 0;
		nav.classList.add( 'is-open' );
		if ( backdrop ) {
			backdrop.classList.add( 'is-open' );
		}
		setExpanded( true );
		lockScroll();

		var closeBtn = nav.querySelector( '.tx-drawer-close' );
		if ( closeBtn && closeBtn.focus ) {
			window.setTimeout( function () {
				try { closeBtn.focus( { preventScroll: true } ); } catch ( e ) { closeBtn.focus(); }
			}, 60 );
		}
	}

	function closeMenu( returnFocus ) {
		if ( ! isOpen() ) {
			return;
		}
		nav.classList.remove( 'is-open' );
		if ( backdrop ) {
			backdrop.classList.remove( 'is-open' );
		}
		setExpanded( false );
		closeSubmenus( null );
		unlockScroll();
		if ( returnFocus && lastTrigger && lastTrigger.focus ) {
			try { lastTrigger.focus( { preventScroll: true } ); } catch ( e ) { lastTrigger.focus(); }
		}
	}

	// Open / toggle triggers (hamburger + ALL CATEGORIES).
	openButtons.forEach( function ( btn ) {
		btn.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			if ( isOpen() ) {
				closeMenu( true );
			} else {
				openMenu( btn );
			}
		} );
	} );

	// Dedicated close triggers (close X button + overlay backdrop).
	closeButtons.forEach( function ( el ) {
		el.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			closeMenu( true );
		} );
	} );

	// Submenu accordions inside the drawer.
	nav.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '.aurex-submenu-toggle' ) : null;
		if ( ! button ) {
			return;
		}
		event.preventDefault();
		var item = button.parentNode;
		var open = ! item.classList.contains( 'is-open' );
		closeSubmenus( item );
		item.classList.toggle( 'is-open', open );
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	} );

	// Close drawer when following an in-page anchor link.
	nav.addEventListener( 'click', function ( event ) {
		var link = event.target.closest ? event.target.closest( 'a[href]' ) : null;
		if ( ! link ) {
			return;
		}
		var href = link.getAttribute( 'href' ) || '';
		if ( href.indexOf( '#' ) === 0 && href.length > 1 ) {
			closeMenu( false );
		}
	} );

	// Keyboard handling: Escape closes, Tab stays inside open drawer.
	document.addEventListener( 'keydown', function ( event ) {
		if ( ! isOpen() ) {
			return;
		}
		if ( 'Escape' === event.key || 'Esc' === event.key ) {
			event.preventDefault();
			closeMenu( true );
			return;
		}
		if ( 'Tab' === event.key ) {
			var focusable = Array.prototype.slice.call(
				nav.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])' )
			).filter( function ( el ) {
				return el.offsetParent !== null;
			} );
			if ( ! focusable.length ) {
				return;
			}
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

	// Close drawer if another overlay panel (mini cart, quick view, filters) opens.
	document.addEventListener( 'aurex:panel', function ( event ) {
		if ( event.detail && 'nav' !== event.detail.name && isOpen() ) {
			closeMenu( false );
		}
	} );

	// Initial closed state for accessibility tools.
	setExpanded( false );
}() );
