<?php
/**
 * Security helpers and conservative front-end hardening.
 *
 * Rules for all current and future theme code:
 * - Escape on output, sanitize on input, validate before use.
 * - Custom forms and AJAX actions must verify a nonce and, for admin tasks,
 *   a capability (current_user_can).
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a scalar text value.
 *
 * @param mixed $value Input value.
 */
function aurex_store_sanitize_text( $value ): string {
	if ( ! is_scalar( $value ) ) {
		return '';
	}

	return sanitize_text_field( wp_unslash( (string) $value ) );
}

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Input value.
 */
function aurex_store_sanitize_checkbox( $value ): bool {
	return (bool) $value;
}

/**
 * Sanitize a URL (http/https only). Empty stays empty.
 *
 * @param mixed $value Input value.
 */
function aurex_store_sanitize_url( $value ): string {
	return is_scalar( $value ) ? esc_url_raw( (string) $value, array( 'http', 'https' ) ) : '';
}

/**
 * Sanitize multi-line text.
 *
 * @param mixed $value Input value.
 */
function aurex_store_sanitize_textarea( $value ): string {
	return is_scalar( $value ) ? sanitize_textarea_field( (string) $value ) : '';
}

/**
 * Remove needless information from the page head.
 */
function aurex_store_clean_head(): void {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'aurex_store_clean_head' );

/**
 * Send conservative security headers on front-end responses.
 */
function aurex_store_security_headers(): void {
	if ( headers_sent() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
}
add_action( 'send_headers', 'aurex_store_security_headers' );
