<?php
/**
 * Two promotional banners. Text, link and optional image are set in the Customizer.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_banners = array();

for ( $aurex_i = 1; $aurex_i <= 2; $aurex_i++ ) {
	$aurex_banner_title = (string) aurex_store_mod( "aurex_home_promo{$aurex_i}_title" );
	if ( '' === $aurex_banner_title ) {
		continue;
	}

	$aurex_url = (string) aurex_store_mod( "aurex_home_promo{$aurex_i}_url" );

	$aurex_banners[] = array(
		'title'  => $aurex_banner_title,
		'text'   => (string) aurex_store_mod( "aurex_home_promo{$aurex_i}_text" ),
		'button' => (string) aurex_store_mod( "aurex_home_promo{$aurex_i}_button" ),
		'url'    => '' !== $aurex_url ? $aurex_url : aurex_store_shop_url(),
		'image'  => absint( aurex_store_mod( "aurex_home_promo{$aurex_i}_image" ) ),
		'class'  => 1 === $aurex_i ? 'aurex-promo--navy' : 'aurex-promo--blue',
	);
}

if ( ! $aurex_banners ) {
	return;
}
?>
<section class="aurex-section aurex-promos" aria-labelledby="aurex-promos-title">
	<div class="aurex-container">
		<h2 id="aurex-promos-title" class="screen-reader-text"><?php esc_html_e( 'Featured offers', 'aurex-store' ); ?></h2>
		<div class="aurex-promos__grid">
			<?php foreach ( $aurex_banners as $aurex_banner ) : ?>
				<div class="aurex-promo <?php echo esc_attr( $aurex_banner['class'] ); ?>">
					<?php if ( $aurex_banner['image'] && wp_attachment_is_image( $aurex_banner['image'] ) ) : ?>
						<?php echo wp_get_attachment_image( $aurex_banner['image'], 'large', false, array( 'class' => 'aurex-promo__image', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>
					<?php else : ?>
						<span class="aurex-promo__mark" aria-hidden="true"><?php echo aurex_store_brand_mark( 180, 1, 'aurex-decor-mark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG. ?></span>
					<?php endif; ?>
					<div class="aurex-promo__content">
						<h3><?php echo esc_html( $aurex_banner['title'] ); ?></h3>
						<?php if ( '' !== $aurex_banner['text'] ) : ?>
							<p><?php echo esc_html( $aurex_banner['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $aurex_banner['button'] ) : ?>
							<a class="aurex-button aurex-button--light" href="<?php echo esc_url( $aurex_banner['url'] ); ?>"><?php echo esc_html( $aurex_banner['button'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
