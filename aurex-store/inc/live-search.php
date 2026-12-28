<?php
/**
 * Live product search suggestions (AJAX, read-only, rate-friendly).
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return up to six matching products as JSON.
 */
function aurex_store_ajax_live_search(): void {
	$term = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only search.
	$term = mb_substr( $term, 0, 60 );

	if ( mb_strlen( $term ) < 2 || ! function_exists( 'wc_get_products' ) ) {
		wp_send_json_success( array( 'items' => array() ) );
	}

	$ids = wc_get_products(
		array(
			's'      => $term,
			'status' => 'publish',
			'limit'  => 6,
			'return' => 'ids',
		)
	);

	// Also match by SKU.
	$by_sku = wc_get_product_id_by_sku( $term );
	if ( $by_sku && ! in_array( $by_sku, $ids, true ) ) {
		array_unshift( $ids, $by_sku );
		$ids = array_slice( $ids, 0, 6 );
	}

	$items = array();
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( ! $p || ! $p->is_visible() ) {
			continue;
		}
		$thumb   = wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_gallery_thumbnail' );
		$items[] = array(
			'title' => $p->get_name(),
			'url'   => get_permalink( $id ),
			'img'   => $thumb ? $thumb : '',
			'price' => wp_kses_post( $p->get_price_html() ),
		);
	}

	wp_send_json_success(
		array(
			'items' => $items,
			'all'   => add_query_arg( array( 's' => $term, 'post_type' => 'product' ), home_url( '/' ) ),
		)
	);
}
add_action( 'wp_ajax_aurex_live_search', 'aurex_store_ajax_live_search' );
add_action( 'wp_ajax_nopriv_aurex_live_search', 'aurex_store_ajax_live_search' );
