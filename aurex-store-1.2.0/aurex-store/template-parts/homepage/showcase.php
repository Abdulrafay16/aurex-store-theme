<?php
/**
 * Featured product showcase: one product, larger, with its short description.
 * Pass $args['exclude'] (product ID) to avoid repeating the hero product.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_product = aurex_store_get_showcase_product( isset( $args['exclude'] ) ? absint( $args['exclude'] ) : 0 );

if ( ! $aurex_product instanceof WC_Product ) {
	return;
}

$aurex_short = apply_filters( 'woocommerce_short_description', $aurex_product->get_short_description() );
?>
<section class="aurex-section aurex-section--dark aurex-showcase" aria-labelledby="aurex-showcase-title">
	<div class="aurex-container aurex-showcase__inner">
		<a class="aurex-showcase__stage" href="<?php echo esc_url( $aurex_product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo $aurex_product->get_image( 'woocommerce_single', array( 'class' => 'aurex-showcase__image', 'sizes' => '(min-width: 1024px) 560px, 92vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce. ?>
		</a>
		<div class="aurex-showcase__content">
			<p class="aurex-showcase__label"><?php esc_html_e( 'Featured product', 'aurex-store' ); ?></p>
			<h2 id="aurex-showcase-title"><a href="<?php echo esc_url( $aurex_product->get_permalink() ); ?>"><?php echo esc_html( $aurex_product->get_name() ); ?></a></h2>
			<?php if ( '' !== trim( wp_strip_all_tags( (string) $aurex_short ) ) ) : ?>
				<div class="aurex-showcase__text"><?php echo wp_kses_post( $aurex_short ); ?></div>
			<?php endif; ?>
			<p class="aurex-showcase__price"><?php echo wp_kses_post( $aurex_product->get_price_html() ); ?></p>
			<div class="aurex-showcase__actions">
				<div class="aurex-showcase__cart">
					<?php
					if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
						$GLOBALS['product'] = $aurex_product;
						woocommerce_template_loop_add_to_cart();
					}
					?>
				</div>
				<a class="aurex-button aurex-button--outline-light" href="<?php echo esc_url( $aurex_product->get_permalink() ); ?>"><?php esc_html_e( 'View details', 'aurex-store' ); ?></a>
			</div>
		</div>
	</div>
</section>
