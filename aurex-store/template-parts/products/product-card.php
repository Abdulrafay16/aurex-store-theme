<?php
/**
 * Product card (telex.pk-inspired): crisp white rounded card, clean white JPG
 * media stage, green savings percentage, subtle wishlist & non-overlapping
 * quick-view button, stock indicator, and full-width Add to Cart button.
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

$aurex_pct = 0;
if ( $aurex_product->is_on_sale() ) {
	if ( $aurex_product->is_type( 'simple' ) && (float) $aurex_product->get_regular_price() > 0 ) {
		$aurex_pct = (int) round( ( 1 - (float) $aurex_product->get_sale_price() / (float) $aurex_product->get_regular_price() ) * 100 );
	} elseif ( $aurex_product->is_type( 'variable' ) && (float) $aurex_product->get_variation_regular_price( 'max' ) > 0 ) {
		$aurex_pct = (int) round( ( 1 - (float) $aurex_product->get_variation_sale_price( 'max' ) / (float) $aurex_product->get_variation_regular_price( 'max' ) ) * 100 );
	}
}
?>
<article class="aurex-product-card tx-card" data-aurex-tilt data-aurex-reveal>
	<div class="tx-card__media-wrap">
		<a class="aurex-product-card__media tx-card__media" href="<?php echo esc_url( $aurex_link ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo $aurex_product->get_image( 'woocommerce_thumbnail', array( 'class' => 'aurex-product-card__image tx-card__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce. ?>
		</a>

		<?php if ( ! $aurex_product->is_in_stock() ) : ?>
			<span class="tx-card__soldout"><?php esc_html_e( 'Sold out', 'aurex-store' ); ?></span>
		<?php elseif ( $aurex_pct > 0 ) : ?>
			<span class="tx-card__off-badge">-<?php echo (int) $aurex_pct; ?>%</span>
		<?php endif; ?>

		<?php echo aurex_store_wishlist_button( $aurex_product->get_id(), 'aurex-wishlist-btn--card tx-card__wish' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>

		<?php if ( empty( $args['no_quickview'] ) ) : ?>
			<button type="button" class="aurex-qv-btn tx-card__qv" data-aurex-quickview="<?php echo (int) $aurex_product->get_id(); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product title. */ __( 'Quick view %s', 'aurex-store' ), $aurex_product->get_name() ) ); ?>">
				<?php esc_html_e( 'Quick view', 'aurex-store' ); ?>
			</button>
		<?php endif; ?>
	</div>

	<div class="aurex-product-card__body tx-card__body">
		<?php if ( '' !== $aurex_cat ) : ?>
			<p class="aurex-product-card__category tx-card__cat"><?php echo esc_html( $aurex_cat ); ?></p>
		<?php endif; ?>
		<h3 class="aurex-product-card__title tx-card__title"><a href="<?php echo esc_url( $aurex_link ); ?>"><?php echo esc_html( $aurex_product->get_name() ); ?></a></h3>

		<div class="tx-card__price-row">
			<div class="aurex-product-card__price tx-card__price"><?php echo wp_kses_post( $aurex_product->get_price_html() ); ?></div>
			<?php if ( $aurex_pct > 0 ) : ?>
				<span class="tx-card__save"><?php echo (int) $aurex_pct; ?>% off</span>
			<?php endif; ?>
		</div>

		<?php
		if ( ! $aurex_product->is_in_stock() ) {
			echo '<p class="aurex-stock is-out">' . esc_html__( 'Out of stock', 'aurex-store' ) . '</p>';
		} elseif ( $aurex_product->get_stock_quantity() && $aurex_product->get_stock_quantity() <= 10 ) {
			/* translators: %d: units left. */
			echo '<p class="aurex-stock is-low">' . esc_html( sprintf( __( 'Only %d left', 'aurex-store' ), $aurex_product->get_stock_quantity() ) ) . '</p>';
		} else {
			echo '<p class="aurex-stock is-in">' . esc_html__( 'In stock', 'aurex-store' ) . '</p>';
		}
		?>

		<div class="aurex-product-card__action tx-card__action">
			<?php
			if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
				$GLOBALS['product'] = $aurex_product;
				woocommerce_template_loop_add_to_cart();
			}
			?>
		</div>
	</div>
</article>
