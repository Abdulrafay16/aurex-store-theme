<?php
/**
 * Homepage module: Customizer settings and data helpers.
 *
 * Products and categories always come from WooCommerce. Nothing about a
 * product is hardcoded in a template. Every section can be switched off in
 * Appearance > Customize > AUREX Homepage.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the homepage defaults to the theme defaults.
 *
 * @param array<string, mixed> $defaults Existing defaults.
 * @return array<string, mixed>
 */
function aurex_store_homepage_defaults( $defaults ) {
	$home = array(
		'aurex_home_hero_title'         => __( 'Technology That Moves You Forward.', 'aurex-store' ),
		'aurex_home_hero_text'          => __( 'Explore headphones, smart watches, mobile accessories, speakers and computing essentials.', 'aurex-store' ),
		'aurex_home_hero_cta_primary'   => __( 'Shop the collection', 'aurex-store' ),
		'aurex_home_hero_cta_secondary' => __( 'Browse categories', 'aurex-store' ),
		'aurex_home_hero_product'       => 0,

		'aurex_home_show_trust'         => true,
		'aurex_home_show_categories'    => true,
		'aurex_home_show_bestsellers'   => true,
		'aurex_home_show_showcase'      => true,
		'aurex_home_show_promos'        => true,
		'aurex_home_show_new'           => true,
		'aurex_home_show_story'         => true,
		'aurex_home_show_newsletter'    => true,

		'aurex_home_bestsellers_count'  => 4,
		'aurex_home_new_count'          => 4,

		'aurex_home_promo1_title'       => __( 'Sound that keeps up with you', 'aurex-store' ),
		'aurex_home_promo1_text'        => __( 'Browse headphones and speakers from the AUREX audio range.', 'aurex-store' ),
		'aurex_home_promo1_button'      => __( 'Shop audio', 'aurex-store' ),
		'aurex_home_promo1_url'         => '',
		'aurex_home_promo1_image'       => 0,
		'aurex_home_promo2_title'       => __( 'Wearables and everyday accessories', 'aurex-store' ),
		'aurex_home_promo2_text'        => __( 'Find smart watches and mobile accessories that fit your routine.', 'aurex-store' ),
		'aurex_home_promo2_button'      => __( 'Shop now', 'aurex-store' ),
		'aurex_home_promo2_url'         => '',
		'aurex_home_promo2_image'       => 0,

		'aurex_home_trust1_title'       => __( 'Secure checkout', 'aurex-store' ),
		'aurex_home_trust1_text'        => __( 'Orders are placed through the WooCommerce checkout.', 'aurex-store' ),
		'aurex_home_trust2_title'       => __( 'Order history', 'aurex-store' ),
		'aurex_home_trust2_text'        => __( 'Create an account to see your past orders.', 'aurex-store' ),
		'aurex_home_trust3_title'       => __( 'Help when you need it', 'aurex-store' ),
		'aurex_home_trust3_text'        => __( 'Read the FAQ or get in touch with the team.', 'aurex-store' ),
		'aurex_home_trust4_title'       => __( 'Clear policies', 'aurex-store' ),
		'aurex_home_trust4_text'        => __( 'Shipping, returns and privacy information is on the site.', 'aurex-store' ),

		'aurex_home_story_title'        => __( 'Technology should make the day easier.', 'aurex-store' ),
		'aurex_home_story_text'         => __( 'AUREX brings audio, wearables, mobile accessories, speakers and computing together in one store, with clear product information and a simple path from browsing to checkout.', 'aurex-store' ),

		'aurex_home_news_title'         => __( 'Stay in the loop', 'aurex-store' ),
		'aurex_home_news_text'          => __( 'Product news and offers by email.', 'aurex-store' ),
		'aurex_home_news_note'          => __( 'Demo only: the signup form is not connected, so nothing is sent or stored.', 'aurex-store' ),
	);

	return array_merge( (array) $defaults, $home );
}
add_filter( 'aurex_store_defaults', 'aurex_store_homepage_defaults' );

/* ==========================================================================
   Customizer
   ========================================================================== */

/**
 * Sanitize a whole number between 4 and 8.
 *
 * @param mixed $value Input value.
 */
function aurex_store_sanitize_product_count( $value ): int {
	return max( 4, min( 8, absint( $value ) ) );
}

/**
 * Sanitize an attachment ID. Returns 0 unless it is an existing image.
 *
 * @param mixed $value Input value.
 */
function aurex_store_sanitize_image_id( $value ): int {
	$id = absint( $value );

	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * Register the AUREX Homepage Customizer panel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function aurex_store_homepage_customize_register( $wp_customize ): void {
	$defaults = aurex_store_defaults();

	$wp_customize->add_panel(
		'aurex_homepage',
		array(
			'title'       => __( 'AUREX Homepage', 'aurex-store' ),
			'description' => __( 'Products, categories and prices come from WooCommerce. These settings control the wording and which sections appear.', 'aurex-store' ),
			'priority'    => 35,
		)
	);

	// Hero.
	$wp_customize->add_section( 'aurex_home_hero', array( 'title' => __( 'Hero', 'aurex-store' ), 'panel' => 'aurex_homepage' ) );
	aurex_store_add_control( $wp_customize, 'aurex_home_hero_title', 'aurex_home_hero', __( 'Headline', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_home_hero_text', 'aurex_home_hero', __( 'Supporting text', 'aurex-store' ), 'textarea', 'aurex_store_sanitize_textarea' );
	aurex_store_add_control( $wp_customize, 'aurex_home_hero_cta_primary', 'aurex_home_hero', __( 'Primary button text (links to the shop)', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_home_hero_cta_secondary', 'aurex_home_hero', __( 'Secondary button text (links to categories)', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );

	$wp_customize->add_setting( 'aurex_home_hero_product', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'aurex_home_hero_product',
		array(
			'section'     => 'aurex_home_hero',
			'label'       => __( 'Hero product ID (optional)', 'aurex-store' ),
			'description' => __( 'Enter a WooCommerce product ID. Leave at 0 to use a featured product, or the newest product with an image.', 'aurex-store' ),
			'type'        => 'number',
			'input_attrs' => array( 'min' => 0, 'step' => 1 ),
		)
	);

	// Sections on or off, and counts.
	$wp_customize->add_section( 'aurex_home_sections', array( 'title' => __( 'Sections', 'aurex-store' ), 'panel' => 'aurex_homepage' ) );
	$toggles = array(
		'trust'       => __( 'Trust indicators', 'aurex-store' ),
		'categories'  => __( 'Shop by category', 'aurex-store' ),
		'bestsellers' => __( 'Best sellers', 'aurex-store' ),
		'showcase'    => __( 'Featured product showcase', 'aurex-store' ),
		'promos'      => __( 'Promotional banners', 'aurex-store' ),
		'new'         => __( 'New arrivals', 'aurex-store' ),
		'story'       => __( 'Brand story', 'aurex-store' ),
		'newsletter'  => __( 'Newsletter (visual only)', 'aurex-store' ),
	);
	foreach ( $toggles as $key => $label ) {
		/* translators: %s: section name. */
		aurex_store_add_control( $wp_customize, 'aurex_home_show_' . $key, 'aurex_home_sections', sprintf( __( 'Show: %s', 'aurex-store' ), $label ), 'checkbox', 'aurex_store_sanitize_checkbox' );
	}

	foreach ( array( 'bestsellers' => __( 'Best sellers: number of products', 'aurex-store' ), 'new' => __( 'New arrivals: number of products', 'aurex-store' ) ) as $key => $label ) {
		$wp_customize->add_setting( 'aurex_home_' . $key . '_count', array( 'default' => $defaults[ 'aurex_home_' . $key . '_count' ], 'sanitize_callback' => 'aurex_store_sanitize_product_count' ) );
		$wp_customize->add_control(
			'aurex_home_' . $key . '_count',
			array(
				'section'     => 'aurex_home_sections',
				'label'       => $label,
				'type'        => 'number',
				'input_attrs' => array( 'min' => 4, 'max' => 8, 'step' => 1 ),
			)
		);
	}

	// Trust indicators.
	$wp_customize->add_section( 'aurex_home_trust', array( 'title' => __( 'Trust indicators', 'aurex-store' ), 'panel' => 'aurex_homepage', 'description' => __( 'Only state things that are true for your store. Leave a title empty to hide an item.', 'aurex-store' ) ) );
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: item number. */
		aurex_store_add_control( $wp_customize, "aurex_home_trust{$i}_title", 'aurex_home_trust', sprintf( __( 'Item %d title', 'aurex-store' ), $i ), 'text', 'aurex_store_sanitize_text' );
		/* translators: %d: item number. */
		aurex_store_add_control( $wp_customize, "aurex_home_trust{$i}_text", 'aurex_home_trust', sprintf( __( 'Item %d text', 'aurex-store' ), $i ), 'text', 'aurex_store_sanitize_text' );
	}

	// Promotional banners.
	$wp_customize->add_section( 'aurex_home_promos', array( 'title' => __( 'Promotional banners', 'aurex-store' ), 'panel' => 'aurex_homepage', 'description' => __( 'Leave the link empty to link to the shop. Use JPG images under 500 KB.', 'aurex-store' ) ) );
	for ( $i = 1; $i <= 2; $i++ ) {
		/* translators: %d: banner number. */
		aurex_store_add_control( $wp_customize, "aurex_home_promo{$i}_title", 'aurex_home_promos', sprintf( __( 'Banner %d heading', 'aurex-store' ), $i ), 'text', 'aurex_store_sanitize_text' );
		/* translators: %d: banner number. */
		aurex_store_add_control( $wp_customize, "aurex_home_promo{$i}_text", 'aurex_home_promos', sprintf( __( 'Banner %d text', 'aurex-store' ), $i ), 'text', 'aurex_store_sanitize_text' );
		/* translators: %d: banner number. */
		aurex_store_add_control( $wp_customize, "aurex_home_promo{$i}_button", 'aurex_home_promos', sprintf( __( 'Banner %d button text', 'aurex-store' ), $i ), 'text', 'aurex_store_sanitize_text' );
		/* translators: %d: banner number. */
		aurex_store_add_control( $wp_customize, "aurex_home_promo{$i}_url", 'aurex_home_promos', sprintf( __( 'Banner %d link URL', 'aurex-store' ), $i ), 'url', 'aurex_store_sanitize_url' );

		$wp_customize->add_setting( "aurex_home_promo{$i}_image", array( 'default' => 0, 'sanitize_callback' => 'aurex_store_sanitize_image_id' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				"aurex_home_promo{$i}_image",
				array(
					'section'   => 'aurex_home_promos',
					/* translators: %d: banner number. */
					'label'     => sprintf( __( 'Banner %d image (optional)', 'aurex-store' ), $i ),
					'mime_type' => 'image',
				)
			)
		);
	}

	// Brand story.
	$wp_customize->add_section( 'aurex_home_story', array( 'title' => __( 'Brand story', 'aurex-store' ), 'panel' => 'aurex_homepage' ) );
	aurex_store_add_control( $wp_customize, 'aurex_home_story_title', 'aurex_home_story', __( 'Heading', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_home_story_text', 'aurex_home_story', __( 'Text', 'aurex-store' ), 'textarea', 'aurex_store_sanitize_textarea' );

	// Newsletter (visual only).
	$wp_customize->add_section( 'aurex_home_news', array( 'title' => __( 'Newsletter (visual only)', 'aurex-store' ), 'panel' => 'aurex_homepage', 'description' => __( 'This section is a design element only. It does not collect or send anything.', 'aurex-store' ) ) );
	aurex_store_add_control( $wp_customize, 'aurex_home_news_title', 'aurex_home_news', __( 'Heading', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_home_news_text', 'aurex_home_news', __( 'Text', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_home_news_note', 'aurex_home_news', __( 'Note shown under the form', 'aurex-store' ), 'text', 'aurex_store_sanitize_text', __( 'Keep a note so visitors know the form is not active.', 'aurex-store' ) );
}
add_action( 'customize_register', 'aurex_store_homepage_customize_register' );

/* ==========================================================================
   Data helpers (WooCommerce)
   ========================================================================== */

/**
 * Whether a homepage section is switched on.
 */
function aurex_store_home_enabled( string $key ): bool {
	return (bool) aurex_store_mod( 'aurex_home_show_' . $key );
}

/**
 * Query visible products through WooCommerce.
 *
 * @param array<string, mixed> $args wc_get_products() arguments.
 * @return WC_Product[]
 */
function aurex_store_query_products( array $args = array() ): array {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$args = wp_parse_args(
		$args,
		array(
			'status'     => 'publish',
			'limit'      => 4,
			'visibility' => 'catalog',
			'orderby'    => 'date',
			'order'      => 'DESC',
		)
	);

	$products = wc_get_products( $args );

	return array_values(
		array_filter(
			is_array( $products ) ? $products : array(),
			static function ( $product ): bool {
				return $product instanceof WC_Product;
			}
		)
	);
}

/**
 * Keep only products that have an image.
 *
 * @param WC_Product[] $products Products.
 * @return WC_Product[]
 */
function aurex_store_with_images( array $products ): array {
	return array_values(
		array_filter(
			$products,
			static function ( $product ): bool {
				return (bool) $product->get_image_id();
			}
		)
	);
}

/**
 * Newest products.
 *
 * @return WC_Product[]
 */
function aurex_store_get_new_products( int $limit ): array {
	return aurex_store_query_products( array( 'limit' => $limit ) );
}

/**
 * Products marked as featured in WooCommerce.
 *
 * @return WC_Product[]
 */
function aurex_store_get_featured_products( int $limit = 4 ): array {
	return aurex_store_query_products(
		array(
			'limit'    => $limit,
			'featured' => true,
		)
	);
}

/**
 * Best sellers.
 *
 * Uses real sales data first (WooCommerce's total_sales). When the store has
 * no sales yet, it falls back to products the owner tagged "best-seller". If
 * neither exists, nothing is returned and the section stays hidden, so the
 * label "Best sellers" is never shown for products that have not sold.
 *
 * @return WC_Product[]
 */
function aurex_store_get_best_sellers( int $limit ): array {
	$query = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => 'total_sales',
					'value'   => 0,
					'compare' => '>',
					'type'    => 'NUMERIC',
				),
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => array( 'exclude-from-catalog' ),
					'operator' => 'NOT IN',
				),
			),
		)
	);

	$products = array();
	foreach ( $query->posts as $product_id ) {
		$product = wc_get_product( (int) $product_id );
		if ( $product instanceof WC_Product ) {
			$products[] = $product;
		}
	}

	if ( $products ) {
		return $products;
	}

	return aurex_store_query_products(
		array(
			'limit' => $limit,
			'tag'   => array( 'best-seller' ),
		)
	);
}

/**
 * Product shown in the hero: the chosen ID, else a featured product, else the
 * newest product that has an image. Returns null when none qualifies.
 */
function aurex_store_get_hero_product(): ?WC_Product {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}

	$chosen = absint( aurex_store_mod( 'aurex_home_hero_product' ) );
	if ( $chosen ) {
		$product = wc_get_product( $chosen );
		if ( $product instanceof WC_Product && 'publish' === $product->get_status() && $product->is_visible() && $product->get_image_id() ) {
			return $product;
		}
	}

	$candidates = aurex_store_with_images( aurex_store_get_featured_products( 6 ) );
	if ( ! $candidates ) {
		$candidates = aurex_store_with_images( aurex_store_get_new_products( 8 ) );
	}

	return $candidates ? $candidates[0] : null;
}

/**
 * Product for the showcase section. Prefers a featured product other than the
 * hero product, then the newest product with an image.
 */
function aurex_store_get_showcase_product( int $exclude_id = 0 ): ?WC_Product {
	$pools = array(
		aurex_store_with_images( aurex_store_get_featured_products( 6 ) ),
		aurex_store_with_images( aurex_store_get_new_products( 8 ) ),
	);

	foreach ( $pools as $pool ) {
		foreach ( $pool as $product ) {
			if ( $product->get_id() !== $exclude_id ) {
				return $product;
			}
		}
	}

	return null;
}

/**
 * Top-level product categories that contain products.
 *
 * @return WP_Term[]
 */
function aurex_store_get_home_categories( int $limit = 5 ): array {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => $limit,
			'orderby'    => 'menu_order',
			'order'      => 'ASC',
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);

	return is_array( $terms ) ? array_values( array_filter( $terms, static function ( $term ): bool {
		return $term instanceof WP_Term;
	} ) ) : array();
}

/**
 * Print a short note that only users who can edit the theme will see, so an
 * empty section is explained to the owner instead of failing silently.
 */
function aurex_store_home_hint( string $message ): void {
	if ( current_user_can( 'edit_theme_options' ) ) {
		echo '<p class="aurex-home-hint">' . esc_html( $message ) . '</p>';
	}
}
