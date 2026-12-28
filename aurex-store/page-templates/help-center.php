<?php
/**
 * Template Name: Help Center
 *
 * FAQ, Shipping Policy, Returns Policy and Privacy Policy on one page.
 * All text is demo content; edit it in this file or replace it with page content.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$aurex_faq = array(
	array( __( 'Is AUREX a real store?', 'aurex-store' ), __( 'No. AUREX is a demonstration store built for a portfolio. Products are samples, no real payments are taken and no goods are shipped.', 'aurex-store' ) ),
	array( __( 'How do I place a demo order?', 'aurex-store' ), __( 'Add products to the cart, open checkout, fill in your details and choose Cash on Delivery or Bank Transfer (demo). Use any sample details.', 'aurex-store' ) ),
	array( __( 'Can I create an account?', 'aurex-store' ), __( 'Yes. Open My Account and register with an email address. You can then see your orders and edit your addresses.', 'aurex-store' ) ),
	array( __( 'How can I track an order?', 'aurex-store' ), __( 'Use the Track Order page with your order number and billing email.', 'aurex-store' ) ),
	array( __( 'Which payment methods are available?', 'aurex-store' ), __( 'Cash on Delivery and Bank Transfer, both clearly labelled as demo. A card gateway can be connected in WooCommerce settings in test mode.', 'aurex-store' ) ),
);
?>
<div class="aurex-container aurex-page">
	<header class="aurex-page__head">
		<h1><?php esc_html_e( 'Help Center', 'aurex-store' ); ?></h1>
		<p><?php esc_html_e( 'Answers about orders, delivery, returns and privacy.', 'aurex-store' ); ?></p>
	</header>
	<div class="aurex-help">
		<nav class="aurex-help__nav" aria-label="<?php esc_attr_e( 'Help topics', 'aurex-store' ); ?>">
			<a class="aurex-chip" href="#faq"><?php esc_html_e( 'FAQ', 'aurex-store' ); ?></a>
			<a class="aurex-chip" href="#shipping"><?php esc_html_e( 'Shipping Policy', 'aurex-store' ); ?></a>
			<a class="aurex-chip" href="#returns"><?php esc_html_e( 'Returns Policy', 'aurex-store' ); ?></a>
			<a class="aurex-chip" href="#privacy"><?php esc_html_e( 'Privacy Policy', 'aurex-store' ); ?></a>
		</nav>
		<div>
			<section id="faq" class="aurex-faq">
				<h2><?php esc_html_e( 'Frequently asked questions', 'aurex-store' ); ?></h2>
				<?php foreach ( $aurex_faq as $aurex_item ) : ?>
					<details><summary><?php echo esc_html( $aurex_item[0] ); ?></summary><p><?php echo esc_html( $aurex_item[1] ); ?></p></details>
				<?php endforeach; ?>
			</section>
			<section id="shipping" class="aurex-policy">
				<h2><?php esc_html_e( 'Shipping Policy', 'aurex-store' ); ?></h2>
				<p><?php esc_html_e( 'Demo policy. Standard delivery in Pakistan costs PKR 250 and takes 3 to 5 working days. Orders over PKR 10,000 ship free. Delivery times are examples only because this store does not ship real goods.', 'aurex-store' ); ?></p>
			</section>
			<section id="returns" class="aurex-policy">
				<h2><?php esc_html_e( 'Returns Policy', 'aurex-store' ); ?></h2>
				<p><?php esc_html_e( 'Demo policy. Unused products in original packaging can be returned within 7 days of delivery for a refund or exchange. Items must be undamaged and include all accessories.', 'aurex-store' ); ?></p>
			</section>
			<section id="privacy" class="aurex-policy">
				<h2><?php esc_html_e( 'Privacy Policy', 'aurex-store' ); ?></h2>
				<p><?php esc_html_e( 'Demo policy. When you create an account or place a demo order, WooCommerce stores the details you enter (name, email, address) so the store can show your order history. Details are not sold or shared. You can ask the site owner to export or erase your data from the WordPress privacy tools.', 'aurex-store' ); ?></p>
			</section>
		</div>
	</div>
</div>
<?php
get_footer();
