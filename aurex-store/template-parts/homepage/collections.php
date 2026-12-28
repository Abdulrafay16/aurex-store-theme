<?php
/**
 * Collections: light pastel feature cards with real product images.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_pick = array(
	'audio-headphones'    => array( __( 'Audio Collection', 'aurex-store' ), __( 'Sound built around you.', 'aurex-store' ), 'ice' ),
	'wearable-technology' => array( __( 'Wearable Collection', 'aurex-store' ), __( 'Technology you can wear.', 'aurex-store' ), 'mint' ),
	'gaming-accessories'  => array( __( 'Gaming Collection', 'aurex-store' ), __( 'Gear for long sessions.', 'aurex-store' ), 'peach' ),
);
$aurex_cards = array();
foreach ( $aurex_pick as $aurex_slug => $aurex_copy ) {
	$aurex_term = get_term_by( 'slug', $aurex_slug, 'product_cat' );
	if ( ! $aurex_term || is_wp_error( $aurex_term ) ) {
		continue;
	}
	$aurex_prod    = wc_get_products( array( 'category' => array( $aurex_slug ), 'status' => 'publish', 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC' ) );
	$aurex_cards[] = array( 'term' => $aurex_term, 'copy' => $aurex_copy, 'product' => $aurex_prod ? $aurex_prod[0] : null );
}
if ( ! $aurex_cards ) {
	return;
}
?>
<section class="aurex-section tx-section" aria-labelledby="aurex-collections-title">
	<div class="aurex-container">
		<div class="tx-section-head">
			<h2 id="aurex-collections-title"><?php esc_html_e( 'Curated collections', 'aurex-store' ); ?></h2>
			<a class="tx-view-all" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'EXPLORE ALL', 'aurex-store' ); ?></a>
		</div>
		<div class="tx-collections">
			<?php foreach ( $aurex_cards as $aurex_c ) : ?>
				<a class="tx-collection tx-collection--<?php echo esc_attr( $aurex_c['copy'][2] ); ?>" href="<?php echo esc_url( get_term_link( $aurex_c['term'] ) ); ?>" data-aurex-tilt data-aurex-reveal>
					<span class="tx-collection__copy">
						<strong><?php echo esc_html( $aurex_c['copy'][0] ); ?></strong>
						<span><?php echo esc_html( $aurex_c['copy'][1] ); ?></span>
						<em><?php esc_html_e( 'Shop now', 'aurex-store' ); ?> &rarr;</em>
					</span>
					<span class="tx-collection__stage"><?php echo $aurex_c['product'] ? $aurex_c['product']->get_image( 'woocommerce_single', array( 'loading' => 'lazy' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WC. ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
