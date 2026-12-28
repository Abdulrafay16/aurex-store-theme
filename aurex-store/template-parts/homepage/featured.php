<?php
/**
 * Featured products: clean marketplace 4-col desktop / strict 2-col mobile grid.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_items = wc_get_products( array( 'featured' => true, 'status' => 'publish', 'limit' => 4, 'orderby' => 'date', 'order' => 'DESC' ) );
if ( count( $aurex_items ) < 2 ) {
	$aurex_items = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'date', 'order' => 'DESC' ) );
}
if ( ! $aurex_items ) {
	return;
}
?>
<section class="aurex-section tx-section" id="aurex-featured" aria-labelledby="aurex-featured-title">
	<div class="aurex-container">
		<div class="tx-section-head">
			<h2 id="aurex-featured-title"><?php esc_html_e( 'Recommended for you', 'aurex-store' ); ?></h2>
			<a class="tx-view-all" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'VIEW ALL', 'aurex-store' ); ?></a>
		</div>
		<div class="tx-product-grid">
			<?php foreach ( $aurex_items as $aurex_p ) : ?>
				<?php get_template_part( 'template-parts/products/product-card', null, array( 'product' => $aurex_p ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
