<?php
/**
 * AUREX Store theme bootstrap.
 *
 * This file only defines constants and loads the modules in /inc.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AUREX_STORE_VERSION', '2.3.0' );
define( 'AUREX_STORE_DIR', get_template_directory() );
define( 'AUREX_STORE_URI', get_template_directory_uri() );

/**
 * Load theme modules in dependency order.
 */
$aurex_store_includes = array(
	'/inc/template-functions.php',
	'/inc/security.php',
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/images.php',
	'/inc/customizer.php',
	'/inc/homepage.php',
	'/inc/woocommerce.php',
	'/inc/woocommerce-hooks.php',
	'/inc/wishlist.php',
	'/inc/live-search.php',
	'/inc/v2.php',
	'/inc/account.php',
	'/inc/mail.php',
);

foreach ( $aurex_store_includes as $aurex_store_file ) {
	$aurex_store_path = AUREX_STORE_DIR . $aurex_store_file;

	if ( is_readable( $aurex_store_path ) ) {
		require_once $aurex_store_path;
	}
}

if ( is_admin() ) {
	require_once AUREX_STORE_DIR . '/inc/demo-import.php';
}

unset( $aurex_store_includes, $aurex_store_file, $aurex_store_path );
