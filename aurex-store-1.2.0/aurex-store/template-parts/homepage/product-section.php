<?php
/**
 * Reusable product grid section.
 *
 * Args: id (string), title (string), products (WC_Product[]), link_url, link_text, grey (bool).
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_products = isset( $args['products'] ) && is_array( $args['products'] ) ? $args['products'] : array();
$aurex_id       = isset( $args['id'] ) ? sanitize_html_class( (string) $args['id'] ) : 'products';
$aurex_title    = isset( $args['title'] ) ? (string) $args['title'] : '';
$aurex_link     = isset( $args['link_url'] ) ? (string) $args['link_url'] : '';
$aurex_link_txt = isset( $args['link_text'] ) ? (string) $args['link_text'] : '';

if ( ! $aurex_products ) {
	return;
}
?>
<section class="aurex-section<?php echo ! empty( $args['grey'] ) ? ' aurex-section--grey' : ''; ?>" id="aurex-<?php echo esc_attr( $aurex_id ); ?>" aria-labelledby="aurex-<?php echo esc_attr( $aurex_id ); ?>-title">
	<div class="aurex-container">
		<div class="aurex-section-head">
			<h2 id="aurex-<?php echo esc_attr( $aurex_id ); ?>-title"><?php echo esc_html( $aurex_title ); ?></h2>
			<?php if ( '' !== $aurex_link && '' !== $aurex_link_txt ) : ?>
				<a class="aurex-text-link" href="<?php echo esc_url( $aurex_link ); ?>"><?php echo esc_html( $aurex_link_txt ); ?></a>
			<?php endif; ?>
		</div>
		<div class="aurex-product-grid">
			<?php
			foreach ( $aurex_products as $aurex_product ) {
				get_template_part( 'template-parts/products/product-card', null, array( 'product' => $aurex_product ) );
			}
			?>
		</div>
	</div>
</section>
