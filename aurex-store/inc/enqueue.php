<?php
/**
 * Front-end assets.
 *
 * Phase 2 loads the design system, header, footer and responsive styles.
 * Page-specific files from later phases are loaded only on the pages that
 * need them, and only when the file exists, so the theme never requests a
 * missing asset.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a file inside /assets.
 */
function aurex_store_asset_url( string $path ): string {
	return AUREX_STORE_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Cache-busting version for a file inside /assets (file modified time).
 */
function aurex_store_asset_version( string $path ): string {
	$file = AUREX_STORE_DIR . '/assets/' . ltrim( $path, '/' );

	return is_readable( $file ) ? (string) filemtime( $file ) : AUREX_STORE_VERSION;
}

/**
 * Whether an asset file exists.
 */
function aurex_store_asset_exists( string $path ): bool {
	return is_readable( AUREX_STORE_DIR . '/assets/' . ltrim( $path, '/' ) );
}

/**
 * Enqueue styles and scripts.
 */
function aurex_store_enqueue_assets(): void {
	$defer = array(
		'strategy'  => 'defer',
		'in_footer' => true,
	);

	// Core styles, in cascade order. responsive.css always comes last.
	$core     = array( 'global', 'header', 'footer', 'product-card', 'responsive' );
	$previous = array();
	foreach ( $core as $name ) {
		$handle = 'aurex-' . $name;
		wp_enqueue_style( $handle, aurex_store_asset_url( "css/{$name}.css" ), $previous, aurex_store_asset_version( "css/{$name}.css" ) );
		$previous = array( $handle );
	}

	$woo         = aurex_store_is_woocommerce_active();
	$is_shop     = $woo && ( is_shop() || is_search() || is_product_taxonomy() || is_product_category() || is_product_tag() );
	$is_product  = $woo && is_product();
	$is_cart     = $woo && is_cart();
	$is_checkout = $woo && is_checkout();
	$is_account  = $woo && is_account_page();

	// Later-phase page styles. Each is loaded only where it is needed.
	$page_styles = array(
		'homepage' => is_front_page(),
		'shop'     => $is_shop,
		'product'  => $is_product,
		'cart'     => $is_cart,
		'checkout' => $is_checkout,
		'account'  => $is_account || is_page_template( 'page-templates/track-order.php' ),
		'pages'    => is_page() || is_404(),
	);

	foreach ( $page_styles as $name => $needed ) {
		if ( $needed && aurex_store_asset_exists( "css/{$name}.css" ) ) {
			wp_enqueue_style( "aurex-{$name}", aurex_store_asset_url( "css/{$name}.css" ), array( 'aurex-responsive' ), aurex_store_asset_version( "css/{$name}.css" ) );
		}
	}

	// Animations stylesheet (later phase) is optional and shared.
	if ( aurex_store_asset_exists( 'css/animations.css' ) ) {
		wp_enqueue_style( 'aurex-animations', aurex_store_asset_url( 'css/animations.css' ), array( 'aurex-responsive' ), aurex_store_asset_version( 'css/animations.css' ) );
	}

	wp_enqueue_script( 'aurex-navigation', aurex_store_asset_url( 'js/navigation.js' ), array(), aurex_store_asset_version( 'js/navigation.js' ), $defer );
	wp_enqueue_script( 'aurex-interactions', aurex_store_asset_url( 'js/interactions.js' ), array(), aurex_store_asset_version( 'js/interactions.js' ), $defer );

	// Later-phase scripts, loaded only where needed and only if present.
	$page_scripts = array(
		'animations'      => aurex_store_asset_exists( 'css/animations.css' ),
		'search'          => $woo,
		'wishlist'        => $woo,
		'cart'            => $woo,
		'product-gallery' => $is_product,
	);

	foreach ( $page_scripts as $name => $needed ) {
		if ( $needed && aurex_store_asset_exists( "js/{$name}.js" ) ) {
			wp_enqueue_script( "aurex-{$name}", aurex_store_asset_url( "js/{$name}.js" ), array(), aurex_store_asset_version( "js/{$name}.js" ), $defer );
		}
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'aurex_store_enqueue_assets' );

/**
 * Preload the two self-hosted variable fonts used above the fold.
 */
function aurex_store_preload_fonts(): void {
	$fonts = array( 'fonts/sora-latin-wght-normal.woff2', 'fonts/inter-latin-wght-normal.woff2' );

	foreach ( $fonts as $font ) {
		if ( aurex_store_asset_exists( $font ) ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( aurex_store_asset_url( $font ) ) );
		}
	}
}
add_action( 'wp_head', 'aurex_store_preload_fonts', 2 );
