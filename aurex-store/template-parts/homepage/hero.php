<?php
/**
 * Telex-inspired hero grid: large royal-blue flagship promo banner on the left
 * with floating studio JPG headphones (and optional lazy 3D WebGL enhancement)
 * plus two stacked light pastel promo cards on the right.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_woo      = aurex_store_is_woocommerce_active();
$aurex_product  = $aurex_woo ? aurex_store_v2_hero_product() : null;
$aurex_shop_url = aurex_store_shop_url();
$aurex_about    = get_page_by_path( 'about-us' );
$aurex_about    = $aurex_about ? get_permalink( $aurex_about ) : home_url( '/#aurex-story' );
$aurex_hero_jpg = aurex_store_asset_url( 'images/aurex-hero-headphones.jpg' );
$aurex_buds_jpg = aurex_store_asset_url( 'images/promo-earbuds.jpg' );
$aurex_watch_jpg = aurex_store_asset_url( 'images/promo-smartwatch.jpg' );

$aurex_audio_link = $aurex_shop_url;
$aurex_wear_link  = $aurex_shop_url;
if ( $aurex_woo ) {
	$aurex_t_audio = get_term_by( 'slug', 'audio-headphones', 'product_cat' );
	if ( $aurex_t_audio && ! is_wp_error( $aurex_t_audio ) ) {
		$aurex_audio_link = get_term_link( $aurex_t_audio );
	}
	$aurex_t_wear = get_term_by( 'slug', 'wearable-technology', 'product_cat' );
	if ( $aurex_t_wear && ! is_wp_error( $aurex_t_wear ) ) {
		$aurex_wear_link = get_term_link( $aurex_t_wear );
	}
}
?>
<section class="tx-hero" aria-labelledby="aurex-hero-title">
	<div class="aurex-container">
		<div class="tx-hero__grid">
			<!-- Left Main Royal-Blue Banner -->
			<div class="tx-hero__main" data-aurex-tilt>
				<div class="tx-hero__bg" aria-hidden="true"></div>
				<div class="tx-hero__content">
					<span class="tx-hero__kicker"><?php esc_html_e( 'NEW ARRIVALS · UP TO 30% OFF', 'aurex-store' ); ?></span>
					<h1 id="aurex-hero-title" class="tx-hero__title"><?php echo esc_html( (string) aurex_store_mod( 'aurex_home_hero_title' ) ); ?></h1>
					<p class="tx-hero__text"><?php echo esc_html( (string) aurex_store_mod( 'aurex_home_hero_text' ) ); ?></p>
					<div class="tx-hero__actions">
						<a class="tx-hero__cta" href="<?php echo esc_url( $aurex_shop_url ); ?>"><?php esc_html_e( 'SHOP NOW', 'aurex-store' ); ?></a>
						<a class="tx-hero__ghost" href="<?php echo esc_url( $aurex_about ); ?>"><?php echo esc_html( (string) aurex_store_mod( 'aurex_home_hero_cta_secondary' ) ); ?></a>
					</div>
				</div>

				<div class="tx-hero__stage">
					<span class="tx-hero__glow" aria-hidden="true"></span>
					<img class="tx-hero__img" src="<?php echo esc_url( $aurex_hero_jpg ); ?>" width="1000" height="1000" alt="<?php esc_attr_e( 'AUREX wireless over-ear ANC headphones', 'aurex-store' ); ?>" fetchpriority="high" decoding="async">
					<?php if ( $aurex_product ) : ?>
						<a class="tx-hero__badge-card" href="<?php echo esc_url( $aurex_product->get_permalink() ); ?>">
							<span>
								<strong><?php echo esc_html( $aurex_product->get_name() ); ?></strong>
								<span class="tx-hero__price"><?php echo wp_kses_post( $aurex_product->get_price_html() ); ?></span>
							</span>
							<span class="tx-hero__arrow" aria-hidden="true">&rarr;</span>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<!-- Right Stacked Mini Promo Cards (Side-by-side 2-col on mobile!) -->
			<div class="tx-hero__side">
				<a class="tx-mini-promo tx-mini-promo--ice" href="<?php echo esc_url( $aurex_audio_link ); ?>" data-aurex-tilt>
					<span class="tx-mini-promo__copy">
						<span class="tx-mini-promo__eyebrow"><?php esc_html_e( 'SMART EARBUDS', 'aurex-store' ); ?></span>
						<strong><?php esc_html_e( 'Crystal Clear Sound', 'aurex-store' ); ?></strong>
						<span class="tx-mini-promo__price"><?php esc_html_e( 'From Rs. 3,499', 'aurex-store' ); ?></span>
					</span>
					<span class="tx-mini-promo__media">
						<img src="<?php echo esc_url( $aurex_buds_jpg ); ?>" width="800" height="800" alt="<?php esc_attr_e( 'AUREX true wireless earbuds', 'aurex-store' ); ?>" loading="eager">
					</span>
				</a>

				<a class="tx-mini-promo tx-mini-promo--mint" href="<?php echo esc_url( $aurex_wear_link ); ?>" data-aurex-tilt>
					<span class="tx-mini-promo__copy">
						<span class="tx-mini-promo__eyebrow"><?php esc_html_e( 'SMART WATCHES', 'aurex-store' ); ?></span>
						<strong><?php esc_html_e( 'Track Every Beat', 'aurex-store' ); ?></strong>
						<span class="tx-mini-promo__price"><?php esc_html_e( 'From Rs. 4,999', 'aurex-store' ); ?></span>
					</span>
					<span class="tx-mini-promo__media">
						<img src="<?php echo esc_url( $aurex_watch_jpg ); ?>" width="800" height="800" alt="<?php esc_attr_e( 'AUREX AMOLED smartwatch', 'aurex-store' ); ?>" loading="eager">
					</span>
				</a>
			</div>
		</div>
	</div>
</section>
