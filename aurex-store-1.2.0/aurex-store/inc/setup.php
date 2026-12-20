<?php
/**
 * Theme setup: supports, menus and content width.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation menus.
 */
function aurex_store_setup(): void {
	load_theme_textdomain( 'aurex-store', AUREX_STORE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'aurex-store' ),
			'footer'  => __( 'Footer: Explore', 'aurex-store' ),
			'support' => __( 'Footer: Customer Care', 'aurex-store' ),
		)
	);
}
add_action( 'after_setup_theme', 'aurex_store_setup' );

/**
 * Set the content width used for embeds and media.
 */
function aurex_store_content_width(): void {
	$GLOBALS['content_width'] = (int) apply_filters( 'aurex_store_content_width', 1280 );
}
add_action( 'after_setup_theme', 'aurex_store_content_width', 0 );

/**
 * Mark the document as JavaScript-capable as early as possible, so the menu
 * and search keep working without JavaScript (see the "no-js" CSS rules).
 */
function aurex_store_js_class(): void {
	wp_print_inline_script_tag( "document.documentElement.classList.remove('no-js');document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'aurex_store_js_class', 0 );

/**
 * Print the browser theme colour.
 */
function aurex_store_theme_color_meta(): void {
	echo '<meta name="theme-color" content="#101827">' . "\n";
}
add_action( 'wp_head', 'aurex_store_theme_color_meta', 1 );
