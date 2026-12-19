<?php
/**
 * WooCommerce integration. Everything here runs only when WooCommerce is
 * active, so the theme behaves the same without it.
 *
 * Phase 2 covers theme support, the cart count fragment and the page
 * wrapper. Shop, product, cart and checkout presentation are added in later
 * phases through WooCommerce hooks, not template overrides, wherever possible.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! aurex_store_is_woocommerce_active() ) {
	return;
}

/**
 * Declare WooCommerce support. Gallery zoom, lightbox and slider are declared
 * so product galleries work; image sizes are not changed until tested.
 */
function aurex_store_woocommerce_setup(): void {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'aurex_store_woocommerce_setup' );

/**
 * Keep the header cart count in sync through WooCommerce cart fragments.
 *
 * @param array<string, string> $fragments Fragments to refresh.
 * @return array<string, string>
 */
function aurex_store_cart_count_fragment( $fragments ) {
	$fragments['span.aurex-cart-count'] = aurex_store_cart_count_html();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'aurex_store_cart_count_fragment' );

/**
 * Open the theme container around WooCommerce pages.
 */
function aurex_store_woocommerce_wrapper_start(): void {
	echo '<div class="aurex-container aurex-content aurex-shop">';
}

/**
 * Close the theme container around WooCommerce pages.
 */
function aurex_store_woocommerce_wrapper_end(): void {
	echo '</div>';
}

/**
 * Swap WooCommerce's default wrapper for the theme container and drop the
 * default sidebar. The <main> landmark is opened by header.php, so every
 * template (including WooCommerce pages) shares the same one.
 */
function aurex_store_woocommerce_layout(): void {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	add_action( 'woocommerce_before_main_content', 'aurex_store_woocommerce_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'aurex_store_woocommerce_wrapper_end', 10 );
}
add_action( 'init', 'aurex_store_woocommerce_layout' );
