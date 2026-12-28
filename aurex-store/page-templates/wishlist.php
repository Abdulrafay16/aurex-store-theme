<?php
/**
 * Template Name: Wishlist
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$aurex_ids = aurex_store_is_woocommerce_active() ? aurex_store_wishlist_ids() : array();
?>
<div class="aurex-container aurex-page">
	<header class="aurex-page__head">
		<h1><?php esc_html_e( 'Your wishlist', 'aurex-store' ); ?></h1>
		<p><?php esc_html_e( 'Products you have saved. Log in to keep your list across devices.', 'aurex-store' ); ?></p>
	</header>
	<?php
	$aurex_shown = 0;
	if ( $aurex_ids ) :
		echo '<div class="aurex-grid aurex-grid--4">';
		foreach ( $aurex_ids as $aurex_id ) {
			$aurex_p = wc_get_product( $aurex_id );
			if ( $aurex_p && $aurex_p->is_visible() ) {
				++$aurex_shown;
				echo '<div data-wishlist-item>';
				get_template_part( 'template-parts/products/product-card', null, array( 'product' => $aurex_p ) );
				echo '</div>';
			}
		}
		echo '</div>';
	endif;
	if ( 0 === $aurex_shown ) :
		?>
		<div class="aurex-empty">
			<p><?php esc_html_e( 'Your wishlist is empty. Tap the heart on any product to save it here.', 'aurex-store' ); ?></p>
			<?php if ( aurex_store_is_woocommerce_active() ) : ?>
				<a class="aurex-button" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'Browse the shop', 'aurex-store' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
