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

/**
 * Contact form handler (nonce, honeypot, sanitisation, wp_mail).
 */
function aurex_store_handle_contact(): void {
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$ok       = isset( $_POST['_aurex_contact_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_aurex_contact_nonce'] ) ), 'aurex_contact' );

	if ( $ok && empty( $_POST['website'] ) ) {
		$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$to      = sanitize_email( (string) aurex_store_mod( 'aurex_contact_email' ) );
		$to      = $to ? $to : get_option( 'admin_email' );

		if ( '' !== $name && is_email( $email ) && '' !== $message ) {
			$sent = wp_mail(
				$to,
				/* translators: %s: sender name. */
				sprintf( __( 'AUREX contact form: %s', 'aurex-store' ), $name ),
				$message,
				array( 'Reply-To: ' . $name . ' <' . $email . '>' )
			);
			wp_safe_redirect( add_query_arg( 'sent', $sent ? '1' : '0', $redirect ) );
			exit;
		}
	}

	wp_safe_redirect( add_query_arg( 'sent', '0', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_aurex_contact', 'aurex_store_handle_contact' );
add_action( 'admin_post_aurex_contact', 'aurex_store_handle_contact' );
