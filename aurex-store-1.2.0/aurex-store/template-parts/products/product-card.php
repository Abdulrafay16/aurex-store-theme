<?php
/**
 * Product card. Pass the WC_Product as $args['product'].
 *
 * Price, sale state and the add-to-cart button come from WooCommerce, so
 * variable products correctly show "Select options" and out-of-stock
 * products are not purchasable.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_product = isset( $args['product'] ) ? $args['product'] : null;

if ( ! $aurex_product instanceof WC_Product ) {
	return;
}

$aurex_link  = $aurex_product->get_permalink();
$aurex_cats  = wc_get_product_category_list( $aurex_product->get_id(), ', ', '', '' );
$aurex_cat   = '';
$aurex_terms = get_the_terms( $aurex_product->get_id(), 'product_cat' );
if ( is_array( $aurex_terms ) && ! empty( $aurex_terms ) && ! is_wp_error( $aurex_terms ) ) {
	foreach ( $aurex_terms as $aurex_term ) {
		if ( (int) $aurex_term->term_id !== (int) get_option( 'default_product_cat' ) ) {
			$aurex_cat = $aurex_term->name;
			break;
		}
	}
}
unset( $aurex_cats );
?>
<article class="aurex-product-card">
	<a class="aurex-product-card__media" href="<?php echo esc_url( $aurex_link ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo $aurex_product->get_image( 'woocommerce_thumbnail', array( 'class' => 'aurex-product-card__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce. ?>
		<?php if ( $aurex_product->is_on_sale() || ! $aurex_product->is_in_stock() ) : ?>
			<span class="aurex-product-card__badges">
				<?php if ( ! $aurex_product->is_in_stock() ) : ?>
					<span class="aurex-badge"><?php esc_html_e( 'Sold out', 'aurex-store' ); ?></span>
				<?php elseif ( $aurex_product->is_on_sale() ) : ?>
					<span class="aurex-badge aurex-badge--blue"><?php esc_html_e( 'Sale', 'aurex-store' ); ?></span>
				<?php endif; ?>
			</span>
		<?php endif; ?>
	</a>
	<div class="aurex-product-card__body">
		<?php if ( '' !== $aurex_cat ) : ?>
			<p class="aurex-product-card__category"><?php echo esc_html( $aurex_cat ); ?></p>
		<?php endif; ?>
		<h3 class="aurex-product-card__title"><a href="<?php echo esc_url( $aurex_link ); ?>"><?php echo esc_html( $aurex_product->get_name() ); ?></a></h3>
		<div class="aurex-product-card__price"><?php echo wp_kses_post( $aurex_product->get_price_html() ); ?></div>
		<div class="aurex-product-card__action">
			<?php
			if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
				$GLOBALS['product'] = $aurex_product; // WooCommerce's loop button reads the global product.
				woocommerce_template_loop_add_to_cart();
			}
			?>
		</div>
	</div>
</article>
