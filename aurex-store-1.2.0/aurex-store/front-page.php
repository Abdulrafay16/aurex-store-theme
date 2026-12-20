<?php
/**
 * Front page: the AUREX homepage.
 *
 * Sections are template parts in template-parts/homepage/. Product data comes
 * from WooCommerce. Without WooCommerce the product sections are skipped and
 * the page still shows the hero, trust indicators, banners and brand story.
 * Content written in a static front page is shown after the sections.
 *
 * @package Aurex_Store
 */

get_header();

$aurex_woo      = aurex_store_is_woocommerce_active();
$aurex_hero_id  = 0;

if ( $aurex_woo ) {
	$aurex_hero = aurex_store_get_hero_product();
	$aurex_hero_id = $aurex_hero instanceof WC_Product ? $aurex_hero->get_id() : 0;
}
?>
<div class="aurex-home">
	<?php get_template_part( 'template-parts/homepage/hero' ); ?>

	<?php
	if ( aurex_store_home_enabled( 'trust' ) ) {
		get_template_part( 'template-parts/homepage/trust' );
	}

	if ( $aurex_woo && aurex_store_home_enabled( 'categories' ) ) {
		get_template_part( 'template-parts/homepage/categories' );
	}

	if ( $aurex_woo && aurex_store_home_enabled( 'bestsellers' ) ) {
		$aurex_best = aurex_store_get_best_sellers( absint( aurex_store_mod( 'aurex_home_bestsellers_count' ) ) );
		if ( $aurex_best ) {
			get_template_part(
				'template-parts/homepage/product-section',
				null,
				array(
					'id'        => 'best-sellers',
					'title'     => __( 'Best sellers', 'aurex-store' ),
					'products'  => $aurex_best,
					'link_url'  => aurex_store_shop_url(),
					'link_text' => __( 'View all products', 'aurex-store' ),
				)
			);
		} else {
			aurex_store_home_hint( __( 'Best sellers appear after the first sales. Until then, tag products "best-seller" to show them here.', 'aurex-store' ) );
		}
	}

	if ( $aurex_woo && aurex_store_home_enabled( 'showcase' ) ) {
		get_template_part( 'template-parts/homepage/showcase', null, array( 'exclude' => $aurex_hero_id ) );
	}

	if ( aurex_store_home_enabled( 'promos' ) ) {
		get_template_part( 'template-parts/homepage/promos' );
	}

	if ( $aurex_woo && aurex_store_home_enabled( 'new' ) ) {
		$aurex_new = aurex_store_get_new_products( absint( aurex_store_mod( 'aurex_home_new_count' ) ) );
		get_template_part(
			'template-parts/homepage/product-section',
			null,
			array(
				'id'        => 'new-arrivals',
				'title'     => __( 'New arrivals', 'aurex-store' ),
				'products'  => $aurex_new,
				'link_url'  => aurex_store_shop_url(),
				'link_text' => __( 'Shop all new products', 'aurex-store' ),
				'grey'      => true,
			)
		);
	}

	if ( aurex_store_home_enabled( 'story' ) ) {
		get_template_part( 'template-parts/homepage/story' );
	}

	if ( aurex_store_home_enabled( 'newsletter' ) ) {
		get_template_part( 'template-parts/homepage/newsletter' );
	}

	if ( is_page() ) {
		while ( have_posts() ) {
			the_post();
			if ( '' !== trim( get_the_content() ) ) {
				echo '<section class="aurex-section"><div class="aurex-container aurex-content--narrow"><div class="aurex-entry__content">';
				the_content();
				echo '</div></div></section>';
			}
		}
	}
	?>
</div>
<?php
get_footer();
