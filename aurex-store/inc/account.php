<?php
/**
 * Customer account behaviour, added through WooCommerce hooks only.
 * Authentication, account creation and password reset stay native.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! aurex_store_is_woocommerce_active() ) {
	return;
}

/** Minimum length for a password chosen on the registration form. */
const AUREX_MIN_PASSWORD_LENGTH = 8;

/**
 * Customizer switch: customers choose a password while registering.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function aurex_store_account_customize( $wp_customize ): void {
	$wp_customize->add_section( 'aurex_account', array( 'title' => __( 'AUREX customer accounts', 'aurex-store' ) ) );
	$wp_customize->add_setting( 'aurex_choose_password', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control(
		'aurex_choose_password',
		array(
			'section'     => 'aurex_account',
			'type'        => 'checkbox',
			'label'       => __( 'Let customers choose a password on My Account', 'aurex-store' ),
			'description' => __( 'Recommended while store email is not reliable. When off, the WooCommerce setting applies.', 'aurex-store' ),
		)
	);
}
add_action( 'customize_register', 'aurex_store_account_customize', 30 );

/**
 * Show the password field on My Account without changing the saved WooCommerce
 * setting. Checkout and wp-admin keep the saved value.
 *
 * @param mixed $pre Short-circuit value.
 * @return mixed
 */
function aurex_store_choose_password( $pre ) {
	if ( is_admin() || ! get_theme_mod( 'aurex_choose_password', true ) ) {
		return $pre;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only detects the request type; WooCommerce verifies the nonce.
	$registering = isset( $_POST['woocommerce-register-nonce'] );
	$on_account  = did_action( 'wp' ) && is_account_page();

	return ( $registering || $on_account ) ? 'no' : $pre;
}
add_filter( 'pre_option_woocommerce_registration_generate_password', 'aurex_store_choose_password' );

/**
 * Server-side minimum length (the strength meter alone runs only in the browser).
 *
 * @param WP_Error $errors Errors.
 * @return WP_Error
 */
function aurex_store_password_length( $errors ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- WooCommerce verified the nonce; the password is only measured.
	if ( isset( $_POST['woocommerce-register-nonce'], $_POST['password'] ) ) {
		$password = (string) wp_unslash( $_POST['password'] );
		if ( '' !== $password && strlen( $password ) < AUREX_MIN_PASSWORD_LENGTH ) {
			/* translators: %d: number of characters. */
			$errors->add( 'aurex_weak_password', sprintf( __( 'Please use a password of at least %d characters.', 'aurex-store' ), AUREX_MIN_PASSWORD_LENGTH ) );
		}
	}
	// phpcs:enable
	return $errors;
}
add_filter( 'woocommerce_process_registration_errors', 'aurex_store_password_length' );

/**
 * WooCommerce silently ignores a form whose security token has expired (for
 * example on a page served from a cache). Tell the visitor what happened.
 */
function aurex_store_expired_form_notice(): void {
	if ( is_admin() || is_user_logged_in() || ! function_exists( 'wc_add_notice' ) ) {
		return;
	}
	$forms = array(
		'register'          => array( 'woocommerce-register-nonce', 'woocommerce-register' ),
		'login'             => array( 'woocommerce-login-nonce', 'woocommerce-login' ),
		'wc_reset_password' => array( 'woocommerce-lost-password-nonce', 'lost_password' ),
	);
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- This is the nonce check.
	foreach ( $forms as $button => $nonce ) {
		if ( ! isset( $_POST[ $button ], $_POST[ $nonce[0] ] ) ) {
			continue;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce[0] ] ) ), $nonce[1] ) ) {
			wc_add_notice( __( 'This page had expired, so nothing was submitted. Please reload the page and try again.', 'aurex-store' ), 'error' );
		}
		return;
	}
	// phpcs:enable
}
add_action( 'wp_loaded', 'aurex_store_expired_form_notice', 15 );

/**
 * Jump links between the two forms on small screens (both stay on the page).
 */
function aurex_store_auth_switch(): void {
	if ( 'yes' !== get_option( 'woocommerce_enable_myaccount_registration' ) ) {
		return;
	}
	echo '<nav class="aurex-auth-switch" aria-label="' . esc_attr__( 'Account forms', 'aurex-store' ) . '">';
	echo '<a href="#aurex-login">' . esc_html__( 'Log in', 'aurex-store' ) . '</a>';
	echo '<a href="#aurex-register">' . esc_html__( 'Create account', 'aurex-store' ) . '</a></nav>';
}
add_action( 'woocommerce_before_customer_login_form', 'aurex_store_auth_switch', 20 );
add_action( 'woocommerce_login_form_start', static function (): void { echo '<span id="aurex-login" class="aurex-anchor"></span>'; } );
add_action( 'woocommerce_register_form_start', static function (): void { echo '<span id="aurex-register" class="aurex-anchor"></span>'; } );
