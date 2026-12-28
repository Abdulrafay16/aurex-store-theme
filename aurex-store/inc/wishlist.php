<?php
/**
 * Wishlist: user meta for logged-in customers, a cookie for visitors.
 * Toggled over a nonce-protected AJAX request; listed on the Wishlist page.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const AUREX_WISHLIST_COOKIE = 'aurex_wishlist';

/**
 * Product IDs in the current visitor's wishlist.
 *
 * @return int[]
 */
function aurex_store_wishlist_ids(): array {
	if ( is_user_logged_in() ) {
		$ids = get_user_meta( get_current_user_id(), 'aurex_wishlist', true );
		$ids = is_array( $ids ) ? $ids : array();
	} else {
		$raw = isset( $_COOKIE[ AUREX_WISHLIST_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ AUREX_WISHLIST_COOKIE ] ) ) : '';
		$ids = '' === $raw ? array() : explode( ',', $raw );
	}

	return array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
}

/**
 * Persist the wishlist.
 *
 * @param int[] $ids Product IDs.
 */
function aurex_store_wishlist_save( array $ids ): void {
	$ids = array_slice( array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) ), 0, 100 );

	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), 'aurex_wishlist', $ids );
	} elseif ( ! headers_sent() ) {
		setcookie( AUREX_WISHLIST_COOKIE, implode( ',', $ids ), time() + 30 * DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), false );
	}
	$_COOKIE[ AUREX_WISHLIST_COOKIE ] = implode( ',', $ids );
}

/**
 * Merge a visitor wishlist into the account on login.
 *
 * @param string  $user_login Login.
 * @param WP_User $user       User.
 */
function aurex_store_wishlist_merge_on_login( $user_login, $user ): void {
	unset( $user_login );
	$raw = isset( $_COOKIE[ AUREX_WISHLIST_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ AUREX_WISHLIST_COOKIE ] ) ) : '';
	if ( '' === $raw ) {
		return;
	}
	$saved = get_user_meta( $user->ID, 'aurex_wishlist', true );
	$ids   = array_merge( is_array( $saved ) ? $saved : array(), array_map( 'absint', explode( ',', $raw ) ) );
	update_user_meta( $user->ID, 'aurex_wishlist', array_slice( array_values( array_unique( array_filter( $ids ) ) ), 0, 100 ) );
}
add_action( 'wp_login', 'aurex_store_wishlist_merge_on_login', 10, 2 );

/**
 * Wishlist heart button markup.
 */
function aurex_store_wishlist_button( int $product_id, string $class = '' ): string {
	$active = in_array( $product_id, aurex_store_wishlist_ids(), true );

	return sprintf(
		'<button type="button" class="aurex-wishlist-btn %1$s%2$s" data-aurex-wishlist="%3$d" aria-pressed="%4$s" aria-label="%5$s">%6$s</button>',
		esc_attr( $class ),
		$active ? ' is-active' : '',
		$product_id,
		$active ? 'true' : 'false',
		esc_attr( $active ? __( 'Remove from wishlist', 'aurex-store' ) : __( 'Add to wishlist', 'aurex-store' ) ),
		aurex_store_icon( 'heart', 20 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
	);
}

/**
 * AJAX: toggle a product in the wishlist.
 */
function aurex_store_ajax_wishlist_toggle(): void {
	check_ajax_referer( 'aurex_wishlist', 'nonce' );

	$id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $id || 'product' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'aurex-store' ) ), 404 );
	}

	$ids = aurex_store_wishlist_ids();
	if ( in_array( $id, $ids, true ) ) {
		$ids   = array_values( array_diff( $ids, array( $id ) ) );
		$added = false;
	} else {
		$ids[] = $id;
		$added = true;
	}
	aurex_store_wishlist_save( $ids );

	wp_send_json_success(
		array(
			'added' => $added,
			'count' => count( $ids ),
		)
	);
}
add_action( 'wp_ajax_aurex_wishlist_toggle', 'aurex_store_ajax_wishlist_toggle' );
add_action( 'wp_ajax_nopriv_aurex_wishlist_toggle', 'aurex_store_ajax_wishlist_toggle' );

/**
 * Header link with a live count.
 */
function aurex_store_wishlist_header_link(): void {
	$page = get_page_by_path( 'wishlist' );
	if ( ! $page ) {
		return;
	}
	$count = count( aurex_store_wishlist_ids() );
	printf(
		'<a class="aurex-icon-button aurex-wishlist-link" href="%1$s"><span class="screen-reader-text">%2$s</span>%3$s<span class="aurex-cart-count aurex-wishlist-count%4$s" data-wishlist-count="%5$d"><span aria-hidden="true">%5$d</span></span></a>',
		esc_url( get_permalink( $page ) ),
		esc_html__( 'Wishlist', 'aurex-store' ),
		aurex_store_icon( 'heart' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
		0 === $count ? ' is-empty' : '',
		$count
	);
}
