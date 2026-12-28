/**
 * Hero 3D: lazy-loads Three.js only when the device and browser can handle it.
 * The static hero image stays in place if anything fails.
 */
( function () {
	'use strict';
	var stage = document.querySelector( '[data-aurex-hero3]' );
	var cfg = window.aurexV2;
	if ( ! stage || ! cfg || ! cfg.bundle ) { return; }

	var nav = navigator;
	var saveData = nav.connection && nav.connection.saveData;
	var weak = ( nav.hardwareConcurrency && nav.hardwareConcurrency < 4 ) || ( nav.deviceMemory && nav.deviceMemory < 4 );
	if ( saveData || weak ) { return; }
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function load( src, cb, fail ) {
		var s = document.createElement( 'script' );
		s.src = src; s.async = true; s.onload = cb; s.onerror = fail;
		document.head.appendChild( s );
	}

	function start() {
		load( cfg.bundle, function () {
			var api = window.AUREX3D;
			if ( ! api || ! api.webglAvailable() ) { return; }
			try {
				api.mountHero( stage, {
					glb: stage.getAttribute( 'data-glb' ) || '',
					reduced: reduced,
					onReady: function () { stage.classList.add( 'is-3d' ); },
				} );
			} catch ( e ) {
				var c = stage.querySelector( '.aurex-hero3__canvas' );
				if ( c ) { c.remove(); }
			}
		}, function () {} );
	}

	var go = function () { if ( 'requestIdleCallback' in window ) { window.requestIdleCallback( start, { timeout: 2500 } ); } else { window.setTimeout( start, 800 ); } };
	if ( 'IntersectionObserver' in window ) {
		var io = new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) { io.disconnect(); if ( document.readyState === 'complete' ) { go(); } else { window.addEventListener( 'load', go ); } }
		}, { rootMargin: '200px' } );
		io.observe( stage );
	} else {
		window.addEventListener( 'load', go );
	}
}() );
