<?php
/**
 * Template Name: Track Order
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="aurex-container aurex-page">
	<header class="aurex-page__head">
		<h1><?php esc_html_e( 'Track your order', 'aurex-store' ); ?></h1>
		<p><?php esc_html_e( 'Enter the order number from your confirmation and the billing email you used at checkout.', 'aurex-store' ); ?></p>
	</header>
	<?php echo do_shortcode( '[woocommerce_order_tracking]' ); ?>
	<p class="aurex-demo-note"><?php esc_html_e( 'Demo store: orders are for demonstration, so statuses only change when the store admin changes them.', 'aurex-store' ); ?></p>
</div>
<?php
get_footer();
