<?php
/**
 * Reusable marketplace product section: strict 2-column vertical grid on mobile
 * (2 cards per row, stacked 2 + 2 + ...) and 4 columns on desktop.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_products = isset( $args['products'] ) && is_array( $args['products'] ) ? $args['products'] : array();
$aurex_id       = isset( $args['id'] ) ? sanitize_html_class( (string) $args['id'] ) : 'products';
$aurex_variant  = isset( $args['variant'] ) ? sanitize_html_class( (string) $args['variant'] ) : 'grid';
$aurex_title    = isset( $args['title'] ) ? (string) $args['title'] : '';
$aurex_link     = isset( $args['link_url'] ) ? (string) $args['link_url'] : '';
$aurex_link_txt = isset( $args['link_text'] ) ? (string) $args['link_text'] : '';

if ( ! $aurex_products ) {
	return;
}
?>
<section class="aurex-section tx-section" id="aurex-<?php echo esc_attr( $aurex_id ); ?>" aria-labelledby="aurex-<?php echo esc_attr( $aurex_id ); ?>-title">
	<div class="aurex-container">
		<div class="tx-section-head">
			<h2 id="aurex-<?php echo esc_attr( $aurex_id ); ?>-title"><?php echo esc_html( $aurex_title ); ?></h2>
			<?php if ( '' !== $aurex_link && '' !== $aurex_link_txt ) : ?>
				<a class="tx-view-all" href="<?php echo esc_url( $aurex_link ); ?>"><?php echo esc_html( $aurex_link_txt ); ?></a>
			<?php endif; ?>
		</div>
		<div class="tx-product-grid tx-product-grid--<?php echo esc_attr( $aurex_variant ); ?>">
			<?php
			foreach ( array_values( $aurex_products ) as $aurex_n => $aurex_product ) {
				get_template_part( 'template-parts/products/product-card', null, array( 'product' => $aurex_product ) );
			}
			?>
		</div>
	</div>
</section>
