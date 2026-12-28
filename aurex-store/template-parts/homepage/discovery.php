<?php
/**
 * Product discovery: real shortcuts into the filtered shop.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_shop  = aurex_store_shop_url();
$aurex_links = array(
	__( 'By budget', 'aurex-store' )   => array(
		__( 'Under PKR 3,000', 'aurex-store' )      => add_query_arg( array( 'max_price' => 3000, 'orderby' => 'price' ), $aurex_shop ),
		__( 'PKR 3,000 to 10,000', 'aurex-store' )  => add_query_arg( array( 'min_price' => 3000, 'max_price' => 10000, 'orderby' => 'price' ), $aurex_shop ),
		__( 'Over PKR 10,000', 'aurex-store' )      => add_query_arg( array( 'min_price' => 10000, 'orderby' => 'price' ), $aurex_shop ),
	),
	__( 'By availability', 'aurex-store' ) => array(
		__( 'In stock now', 'aurex-store' )         => add_query_arg( 'in_stock', '1', $aurex_shop ),
		__( 'On sale', 'aurex-store' )              => add_query_arg( 'on_sale', '1', $aurex_shop ),
		__( 'Newest first', 'aurex-store' )         => add_query_arg( 'orderby', 'date', $aurex_shop ),
	),
);
$aurex_tags = get_terms( array( 'taxonomy' => 'product_tag', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 8 ) );
if ( ! is_wp_error( $aurex_tags ) && $aurex_tags ) {
	$aurex_links[ __( 'By need', 'aurex-store' ) ] = array();
	foreach ( $aurex_tags as $aurex_tag ) {
		$aurex_links[ __( 'By need', 'aurex-store' ) ][ $aurex_tag->name ] = get_term_link( $aurex_tag );
	}
}
?>
<section class="aurex-section aurex-discovery" aria-labelledby="aurex-discovery-title">
	<div class="aurex-container">
		<div class="aurex-section-head"><h2 id="aurex-discovery-title"><?php esc_html_e( 'Find your next gadget', 'aurex-store' ); ?></h2></div>
		<div class="aurex-discovery__grid">
			<?php foreach ( $aurex_links as $aurex_group => $aurex_items ) : ?>
				<div class="aurex-discovery__group">
					<h3><?php echo esc_html( $aurex_group ); ?></h3>
					<p class="aurex-discovery__chips">
						<?php foreach ( $aurex_items as $aurex_label => $aurex_url ) : ?>
							<a class="aurex-chip" href="<?php echo esc_url( $aurex_url ); ?>"><?php echo esc_html( $aurex_label ); ?></a>
						<?php endforeach; ?>
					</p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
