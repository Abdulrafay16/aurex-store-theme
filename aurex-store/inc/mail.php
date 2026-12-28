<?php
/**
 * Email delivery: optional SMTP from wp-config.php constants, a test screen,
 * the last delivery error, and AUREX colours on WooCommerce emails.
 * No credentials are stored in the theme or the database.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Whether the required SMTP constants exist. */
function aurex_store_smtp_configured(): bool {
	return defined( 'AUREX_SMTP_HOST' ) && defined( 'AUREX_SMTP_USER' ) && defined( 'AUREX_SMTP_PASS' ) && defined( 'AUREX_SMTP_FROM' );
}

/**
 * Route wp_mail() through SMTP when configured.
 *
 * @param PHPMailer\PHPMailer\PHPMailer $mailer Mailer.
 */
function aurex_store_smtp( $mailer ): void {
	if ( ! aurex_store_smtp_configured() ) {
		return;
	}
	$mailer->isSMTP();
	$mailer->Host       = AUREX_SMTP_HOST;
	$mailer->Port       = defined( 'AUREX_SMTP_PORT' ) ? (int) AUREX_SMTP_PORT : 587;
	$mailer->SMTPSecure = 465 === $mailer->Port ? 'ssl' : 'tls';
	$mailer->SMTPAuth   = true;
	$mailer->Username   = AUREX_SMTP_USER;
	$mailer->Password   = AUREX_SMTP_PASS;
	$mailer->Timeout    = 15;
	$mailer->setFrom( AUREX_SMTP_FROM, defined( 'AUREX_SMTP_FROM_NAME' ) ? AUREX_SMTP_FROM_NAME : get_bloginfo( 'name' ), false );
}
add_action( 'phpmailer_init', 'aurex_store_smtp', 20 );

/** The From address must match the verified sender, or providers reject it. */
function aurex_store_smtp_from( $from ) {
	return aurex_store_smtp_configured() ? AUREX_SMTP_FROM : $from;
}
add_filter( 'wp_mail_from', 'aurex_store_smtp_from', 20 );

/**
 * Keep the last failure (message only: no recipients, content or credentials).
 *
 * @param WP_Error $error Error.
 */
function aurex_store_mail_failed( $error ): void {
	update_option( 'aurex_last_mail_error', array( 'time' => time(), 'message' => sanitize_text_field( $error->get_error_message() ) ), false );
}
add_action( 'wp_mail_failed', 'aurex_store_mail_failed' );

/** Register Tools > AUREX Email Test. */
function aurex_store_mail_menu(): void {
	add_management_page( __( 'AUREX Email Test', 'aurex-store' ), __( 'AUREX Email Test', 'aurex-store' ), 'manage_options', 'aurex-email-test', 'aurex_store_mail_screen' );
}
add_action( 'admin_menu', 'aurex_store_mail_menu' );

/** Test screen. */
function aurex_store_mail_screen(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to open this page.', 'aurex-store' ) );
	}
	$user = wp_get_current_user();
	$last = get_option( 'aurex_last_mail_error' );
	$sent = isset( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	echo '<div class="wrap"><h1>' . esc_html__( 'AUREX Email Test', 'aurex-store' ) . '</h1>';
	if ( '' !== $sent ) {
		echo '<div class="notice notice-' . ( '1' === $sent ? 'success' : 'error' ) . '"><p>' . esc_html( '1' === $sent ? __( 'The server accepted the message. This is not proof of delivery: check the inbox and spam folder.', 'aurex-store' ) : __( 'Sending failed.', 'aurex-store' ) ) . '</p></div>';
	}
	echo '<p>' . esc_html( aurex_store_smtp_configured() ? __( 'SMTP constants found in wp-config.php.', 'aurex-store' ) : __( 'No AUREX SMTP constants in wp-config.php, so the server default (or an SMTP plugin) is used.', 'aurex-store' ) ) . '</p>';
	if ( is_array( $last ) ) {
		echo '<p><strong>' . esc_html__( 'Last failure:', 'aurex-store' ) . '</strong> ' . esc_html( wp_date( 'Y-m-d H:i', (int) $last['time'] ) . ' - ' . $last['message'] ) . '</p>';
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="aurex_test_mail">';
	wp_nonce_field( 'aurex_test_mail' );
	/* translators: %s: email address. */
	submit_button( sprintf( __( 'Send a test email to %s', 'aurex-store' ), $user->user_email ) );
	echo '</form></div>';
}

/** Send the test email to the current administrator only. */
function aurex_store_mail_test(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'aurex-store' ), 403 );
	}
	check_admin_referer( 'aurex_test_mail' );
	$sent = wp_mail( wp_get_current_user()->user_email, __( 'AUREX test email', 'aurex-store' ), __( 'If you can read this, your store can deliver email.', 'aurex-store' ) );
	wp_safe_redirect( add_query_arg( 'sent', $sent ? '1' : '0', admin_url( 'tools.php?page=aurex-email-test' ) ) );
	exit;
}
add_action( 'admin_post_aurex_test_mail', 'aurex_store_mail_test' );

/**
 * AUREX colours on WooCommerce emails (saved email settings are not changed).
 *
 * @param string $css Email CSS.
 */
function aurex_store_email_styles( $css ) {
	return $css . "\n#template_header { background-color: #000000; } #template_header h1 { color: #ffffff; text-shadow: none; } #body_content a, .link { color: #3866df; }";
}
add_filter( 'woocommerce_email_styles', 'aurex_store_email_styles', 20 );
