<?php
/**
 * Telex-inspired Mega Deals / Technology Range pastel tiles.
 * Desktop: 3 or 6 columns; Mobile: clean 2x2 grid.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_lines = array(
	'audio-headphones'     => array( 'Audio', __( 'Headphones & earbuds', 'aurex-store' ), 'ice' ),
	'chargers-power'       => array( 'Power', __( 'Banks & fast chargers', 'aurex-store' ), 'peach' ),
	'wearable-technology'  => array( 'Wearables', __( 'Smartwatches & bands', 'aurex-store' ), 'mint' ),
	'computer-accessories' => array( 'Computing', __( 'Keyboards & mice', 'aurex-store' ), 'lavender' ),
	'mobile-accessories'   => array( 'Mobile', __( 'Cases & stands', 'aurex-store' ), 'sky' ),
	'gaming-accessories'   => array( 'Gaming', __( 'Controllers & gear', 'aurex-store' ), 'sand' ),
);
$aurex_tiles = array();
foreach ( $aurex_lines as $aurex_slug => $aurex_info ) {
	$aurex_term = get_term_by( 'slug', $aurex_slug, 'product_cat' );
	if ( $aurex_term && ! is_wp_error( $aurex_term ) ) {
		$aurex_prod    = wc_get_products( array( 'category' => array( $aurex_slug ), 'status' => 'publish', 'limit' => 1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
		$aurex_tiles[] = array(
			'term'    => $aurex_term,
			'name'    => $aurex_info[0],
			'text'    => $aurex_info[1],
			'tone'    => $aurex_info[2],
			'product' => $aurex_prod ? $aurex_prod[0] : null,
		);
	}
}
if ( ! $aurex_tiles ) {
	return;
}
?>
<section class="aurex-section tx-section" aria-labelledby="aurex-brands-title">
	<div class="aurex-container">
		<div class="tx-section-head">
			<h2 id="aurex-brands-title"><?php esc_html_e( 'Mega deals by category', 'aurex-store' ); ?></h2>
			<a class="tx-view-all" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'SHOP ALL', 'aurex-store' ); ?></a>
		</div>
		<ul class="tx-deals-grid" role="list">
			<?php foreach ( $aurex_tiles as $aurex_t ) : ?>
				<li data-aurex-reveal>
					<a class="tx-deal-tile tx-deal-tile--<?php echo esc_attr( $aurex_t['tone'] ); ?>" href="<?php echo esc_url( get_term_link( $aurex_t['term'] ) ); ?>" data-aurex-tilt>
						<span class="tx-deal-tile__copy">
							<strong><?php echo esc_html( $aurex_t['name'] ); ?></strong>
							<span><?php echo esc_html( $aurex_t['text'] ); ?></span>
							<em><?php echo esc_html( sprintf( /* translators: %d: product count. */ _n( '%d item', '%d items', (int) $aurex_t['term']->count, 'aurex-store' ), (int) $aurex_t['term']->count ) ); ?> &rarr;</em>
						</span>
						<?php if ( $aurex_t['product'] ) : ?>
							<span class="tx-deal-tile__media"><?php echo $aurex_t['product']->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WC. ?></span>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
