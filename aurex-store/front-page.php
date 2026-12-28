<?php
/**
 * Front page (telex.pk-inspired marketplace layout, light theme, 2-col mobile).
 *
 * @package Aurex_Store
 */

get_header();

$aurex_woo = aurex_store_is_woocommerce_active();
?>
<div class="aurex-home tx-home">
	<?php
	get_template_part( 'template-parts/homepage/hero' );

	if ( $aurex_woo ) {
		if ( aurex_store_home_enabled( 'catshowcase' ) ) {
			get_template_part( 'template-parts/homepage/category-showcase' );
		}
		if ( aurex_store_home_enabled( 'offers' ) ) {
			get_template_part( 'template-parts/homepage/offers' );
		}
		if ( aurex_store_home_enabled( 'featured' ) ) {
			get_template_part( 'template-parts/homepage/featured' );
		}
		if ( aurex_store_home_enabled( 'brands' ) ) {
			get_template_part( 'template-parts/homepage/brands' );
		}
		if ( aurex_store_home_enabled( 'new' ) ) {
			get_template_part(
				'template-parts/homepage/product-section',
				null,
				array(
					'id'        => 'new-arrivals',
					'title'     => __( 'New arrivals', 'aurex-store' ),
					'products'  => aurex_store_get_new_products( max( 4, absint( aurex_store_mod( 'aurex_home_new_count' ) ) ) ),
					'link_url'  => add_query_arg( 'orderby', 'date', aurex_store_shop_url() ),
					'link_text' => __( 'VIEW ALL', 'aurex-store' ),
					'variant'   => 'grid',
				)
			);
		}
		if ( aurex_store_home_enabled( 'collections' ) ) {
			get_template_part( 'template-parts/homepage/collections' );
		}
		if ( aurex_store_home_enabled( 'bestsellers' ) ) {
			$aurex_best = aurex_store_get_best_sellers( max( 4, absint( aurex_store_mod( 'aurex_home_bestsellers_count' ) ) ) );
			get_template_part(
				'template-parts/homepage/product-section',
				null,
				array(
					'id'        => 'best-sellers',
					'title'     => __( 'Best sellers', 'aurex-store' ),
					'products'  => $aurex_best,
					'link_url'  => aurex_store_shop_url(),
					'link_text' => __( 'VIEW ALL', 'aurex-store' ),
					'variant'   => 'grid',
				)
			);
		}
		if ( aurex_store_home_enabled( 'discovery' ) ) {
			get_template_part( 'template-parts/homepage/discovery' );
		}
	}

	if ( aurex_store_home_enabled( 'trust' ) ) {
		get_template_part( 'template-parts/homepage/trust' );
	}

	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			?>
			<div class="aurex-container aurex-section"><div class="entry-content aurex-prose"><?php the_content(); ?></div></div>
			<?php
		endif;
	endwhile;
	?>
</div>
<?php
get_footer();
