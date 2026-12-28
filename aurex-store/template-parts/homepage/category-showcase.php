<?php
/**
 * Telex-inspired "Shop by category" clean white rounded square tiles.
 * Desktop: 8-across grid; Mobile: smooth horizontal swipe strip.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_cats = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 8,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
if ( is_wp_error( $aurex_cats ) || ! $aurex_cats ) {
	return;
}
?>
<section class="aurex-section tx-section" id="aurex-categories" aria-labelledby="aurex-catshow-title">
	<div class="aurex-container">
		<div class="tx-section-head">
			<h2 id="aurex-catshow-title"><?php esc_html_e( 'Shop by category', 'aurex-store' ); ?></h2>
			<a class="tx-view-all" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'VIEW ALL', 'aurex-store' ); ?></a>
		</div>
		<ul class="tx-cat-grid" role="list">
			<?php
			foreach ( $aurex_cats as $aurex_cat ) :
				$aurex_thumb_id = (int) get_term_meta( $aurex_cat->term_id, 'thumbnail_id', true );
				$aurex_img_html = '';
				if ( $aurex_thumb_id ) {
					$aurex_img_html = wp_get_attachment_image( $aurex_thumb_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy' ) );
				} else {
					$aurex_first = wc_get_products( array( 'category' => array( $aurex_cat->slug ), 'limit' => 1, 'status' => 'publish' ) );
					if ( $aurex_first ) {
						$aurex_img_html = $aurex_first[0]->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) );
					}
				}
				?>
				<li class="tx-cat-item" data-aurex-reveal>
					<a class="tx-cat-card" href="<?php echo esc_url( get_term_link( $aurex_cat ) ); ?>">
						<span class="tx-cat-card__media"><?php echo $aurex_img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WP/WC. ?></span>
						<span class="tx-cat-card__name"><?php echo esc_html( $aurex_cat->name ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
