/**
 * Product 3D viewer: opens a GLB model over the gallery. Photos remain the default.
 */
( function () {
	'use strict';
	var btn = document.querySelector( '[data-aurex-3d]' );
	var cfg = window.aurexV2;
	if ( ! btn || ! cfg ) { return; }
	var gallery = document.querySelector( '.woocommerce-product-gallery' );
	var weak = navigator.connection && navigator.connection.saveData;
	if ( ! gallery || weak ) { return; }
	btn.hidden = false;
	var viewer = null;

	function load( src, ok, fail ) {
		if ( window.AUREX3D ) { ok(); return; }
		var s = document.createElement( 'script' ); s.src = src; s.async = true; s.onload = ok; s.onerror = fail; document.head.appendChild( s );
	}
	function close() { if ( viewer ) { viewer.remove(); viewer = null; } btn.focus(); }

	btn.addEventListener( 'click', function () {
		if ( viewer ) { return; }
		viewer = document.createElement( 'div' );
		viewer.className = 'aurex-viewer';
		viewer.innerHTML = '<p class="aurex-viewer__msg">' + cfg.i18n.loading + '</p><div class="aurex-viewer__bar"><span>' + cfg.i18n.drag + '</span><button type="button" class="aurex-viewer__close">' + cfg.i18n.close3d + '</button></div>';
		gallery.appendChild( viewer );
		viewer.querySelector( '.aurex-viewer__close' ).addEventListener( 'click', close );
		viewer.querySelector( '.aurex-viewer__close' ).focus();
		var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var fail = function () { var m = viewer && viewer.querySelector( '.aurex-viewer__msg' ); if ( m ) { m.textContent = cfg.i18n.qvError; } };
		load( cfg.bundle, function () {
			if ( ! window.AUREX3D.webglAvailable() ) { fail(); return; }
			var host = document.createElement( 'div' ); host.style.cssText = 'position:absolute;inset:0'; viewer.insertBefore( host, viewer.firstChild );
			window.AUREX3D.mountViewer( host, btn.getAttribute( 'data-aurex-3d' ), {
				reduced: reduced,
				onReady: function () { var m = viewer && viewer.querySelector( '.aurex-viewer__msg' ); if ( m ) { m.remove(); } },
				onError: fail,
			} );
		}, fail );
	} );
	document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key && viewer ) { close(); } } );
}() );
