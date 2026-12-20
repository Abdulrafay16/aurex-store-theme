<?php
/**
 * Homepage hero: headline, buttons and a product from WooCommerce.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_product = aurex_store_is_woocommerce_active() ? aurex_store_get_hero_product() : null;
$aurex_title   = (string) aurex_store_mod( 'aurex_home_hero_title' );
$aurex_text    = (string) aurex_store_mod( 'aurex_home_hero_text' );
$aurex_primary = (string) aurex_store_mod( 'aurex_home_hero_cta_primary' );
$aurex_second  = (string) aurex_store_mod( 'aurex_home_hero_cta_secondary' );
$aurex_has_cat = aurex_store_is_woocommerce_active() && aurex_store_home_enabled( 'categories' ) && aurex_store_get_home_categories( 1 );
?>
<section class="aurex-hero" aria-labelledby="aurex-hero-title">
	<div class="aurex-container aurex-hero__inner">
		<div class="aurex-hero__content">
			<h1 id="aurex-hero-title" class="aurex-display aurex-hero__title"><?php echo esc_html( $aurex_title ); ?></h1>
			<?php if ( '' !== $aurex_text ) : ?>
				<p class="aurex-lead aurex-hero__text"><?php echo esc_html( $aurex_text ); ?></p>
			<?php endif; ?>
			<div class="aurex-hero__actions">
				<?php if ( aurex_store_is_woocommerce_active() && '' !== $aurex_primary ) : ?>
					<a class="aurex-button aurex-button--large" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php echo esc_html( $aurex_primary ); ?></a>
				<?php endif; ?>
				<?php if ( $aurex_has_cat && '' !== $aurex_second ) : ?>
					<a class="aurex-button aurex-button--outline aurex-button--large" href="#aurex-categories"><?php echo esc_html( $aurex_second ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $aurex_product instanceof WC_Product ) : ?>
			<div class="aurex-hero__stage">
				<a class="aurex-hero__media" href="<?php echo esc_url( $aurex_product->get_permalink() ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( 'View %s', 'aurex-store' ), $aurex_product->get_name() ) ); ?>">
					<?php
					echo $aurex_product->get_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce.
						'woocommerce_single',
						array(
							'class'         => 'aurex-hero__image',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'sizes'         => '(min-width: 1024px) 540px, 92vw',
						)
					);
					?>
				</a>
				<div class="aurex-hero__chip aurex-glass">
					<div>
						<p class="aurex-hero__chip-name"><?php echo esc_html( $aurex_product->get_name() ); ?></p>
						<p class="aurex-hero__chip-price"><?php echo wp_kses_post( $aurex_product->get_price_html() ); ?></p>
					</div>
					<a class="aurex-button aurex-button--dark aurex-button--small" href="<?php echo esc_url( $aurex_product->get_permalink() ); ?>"><?php esc_html_e( 'View product', 'aurex-store' ); ?></a>
				</div>
			</div>
		<?php else : ?>
			<div class="aurex-hero__stage aurex-hero__stage--mark" aria-hidden="true">
				<?php echo aurex_store_brand_mark( 220, 1.2, 'aurex-decor-mark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG. ?>
			</div>
			<?php aurex_store_home_hint( __( 'Add a product with a JPG image in WooCommerce (or mark one as featured) to show it here.', 'aurex-store' ) ); ?>
		<?php endif; ?>
	</div>
</section>
