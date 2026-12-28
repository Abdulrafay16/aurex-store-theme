<?php
/**
 * Template Name: Contact Us
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Display-only status flag.
$aurex_status = isset( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : '';
// phpcs:enable
?>
<div class="aurex-container aurex-page">
	<header class="aurex-page__head">
		<h1><?php esc_html_e( 'Contact us', 'aurex-store' ); ?></h1>
		<p><?php esc_html_e( 'Questions about a product or an order? Send a message and we will reply by email.', 'aurex-store' ); ?></p>
	</header>

	<?php if ( '1' === $aurex_status ) : ?>
		<div class="woocommerce-message" role="status"><?php esc_html_e( 'Thank you. Your message was sent.', 'aurex-store' ); ?></div>
	<?php elseif ( '0' === $aurex_status ) : ?>
		<div class="woocommerce-error" role="alert"><?php esc_html_e( 'Sorry, the message could not be sent. Please check the fields and try again.', 'aurex-store' ); ?></div>
	<?php endif; ?>

	<div class="aurex-help">
		<div>
			<?php aurex_store_contact_details(); ?>
		</div>
		<form class="aurex-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="aurex_contact">
			<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'aurex_contact', '_aurex_contact_nonce' ); ?>
			<label><?php esc_html_e( 'Your name', 'aurex-store' ); ?><input type="text" name="name" required maxlength="80" autocomplete="name"></label>
			<label><?php esc_html_e( 'Email address', 'aurex-store' ); ?><input type="email" name="email" required maxlength="120" autocomplete="email"></label>
			<label><?php esc_html_e( 'Message', 'aurex-store' ); ?><textarea name="message" rows="6" required maxlength="2000"></textarea></label>
			<label class="aurex-hp" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
			<button class="aurex-button" type="submit"><?php esc_html_e( 'Send message', 'aurex-store' ); ?></button>
		</form>
	</div>
</div>
<?php
get_footer();
