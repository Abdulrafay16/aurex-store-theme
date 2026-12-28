<?php
/**
 * Special offers: crisp royal-blue banner + strict 2-col mobile / 4-col desktop grid.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_ids = array_slice( wc_get_product_ids_on_sale(), 0, 12 );
if ( ! $aurex_ids ) {
	return;
}
$aurex_items = wc_get_products( array( 'include' => $aurex_ids, 'status' => 'publish', 'limit' => 4, 'orderby' => 'rand' ) );
$aurex_max   = aurex_store_max_discount();
?>
<section class="aurex-section tx-section" id="aurex-special-offers" aria-labelledby="aurex-offers-title">
	<div class="aurex-container">
		<div class="tx-offers-banner" data-aurex-reveal>
			<div class="tx-offers-banner__copy">
				<span class="tx-hero__kicker"><?php esc_html_e( 'LIMITED-TIME DEALS', 'aurex-store' ); ?></span>
				<h2 id="aurex-offers-title">
					<?php esc_html_e( 'Special offers', 'aurex-store' ); ?>
					<?php if ( $aurex_max > 0 ) : ?>
						<em><?php echo esc_html( sprintf( /* translators: %d: discount percentage. */ __( 'Up to %d%% off', 'aurex-store' ), $aurex_max ) ); ?></em>
					<?php endif; ?>
				</h2>
				<p><?php esc_html_e( 'Grab discounted electronics and everyday tech essentials while stock lasts.', 'aurex-store' ); ?></p>
			</div>
			<a class="tx-hero__cta" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', aurex_store_shop_url() ) ); ?>"><?php esc_html_e( 'VIEW ALL DEALS', 'aurex-store' ); ?></a>
		</div>
		<div class="tx-product-grid">
			<?php foreach ( $aurex_items as $aurex_p ) : ?>
				<?php get_template_part( 'template-parts/products/product-card', null, array( 'product' => $aurex_p ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
