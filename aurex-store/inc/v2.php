<?php
/**
 * AUREX 2.0 additions: defaults, quick view, Buy Now, filters, 3D model support
 * and the optional "AUREX v2 Setup" screen. Nothing here deletes or rewrites data.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * v2 defaults (override the v1 homepage defaults).
 *
 * @param array<string, mixed> $defaults Defaults.
 * @return array<string, mixed>
 */
function aurex_store_v2_defaults( $defaults ) {
	return array_merge(
		(array) $defaults,
		array(
			'aurex_announcement_enabled'    => false,
			'aurex_home_hero_title'         => __( 'BIG TECH SALE. UP TO 30% OFF.', 'aurex-store' ),
			'aurex_home_hero_text'          => __( 'Premium headphones, smartwatches, earbuds, power banks and computing gear delivered nationwide.', 'aurex-store' ),
			'aurex_home_hero_cta_primary'   => __( 'SHOP NOW', 'aurex-store' ),
			'aurex_home_hero_cta_secondary' => __( 'EXPLORE RANGE', 'aurex-store' ),
			'aurex_hero_model_url'          => '',
			'aurex_home_show_featured'      => true,
			'aurex_home_show_offers'        => true,
			'aurex_home_show_brands'        => true,
			'aurex_home_show_collections'   => true,
			'aurex_home_show_discovery'     => true,
			'aurex_home_show_catshowcase'   => true,
		)
	);
}
add_filter( 'aurex_store_defaults', 'aurex_store_v2_defaults', 30 );

/**
 * Customizer: new section toggles and the optional hero model URL.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function aurex_store_v2_customize( $wp_customize ): void {
	$toggles = array(
		'catshowcase' => __( 'Show category showcase', 'aurex-store' ),
		'featured'    => __( 'Show featured products', 'aurex-store' ),
		'brands'      => __( 'Show brand showcase', 'aurex-store' ),
		'offers'      => __( 'Show special offers', 'aurex-store' ),
		'collections' => __( 'Show collection cards', 'aurex-store' ),
		'discovery'   => __( 'Show product discovery', 'aurex-store' ),
	);
	foreach ( $toggles as $key => $label ) {
		$wp_customize->add_setting( 'aurex_home_show_' . $key, array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		$wp_customize->add_control( 'aurex_home_show_' . $key, array( 'section' => 'aurex_home_sections', 'label' => $label, 'type' => 'checkbox' ) );
	}
	$wp_customize->add_setting( 'aurex_hero_model_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		'aurex_hero_model_url',
		array(
			'section'     => 'aurex_home_hero',
			'label'       => __( 'Hero 3D model URL (GLB, optional)', 'aurex-store' ),
			'description' => __( 'Leave empty to use the bundled AUREX headphones. Keep the file under 1 MB for free hosting.', 'aurex-store' ),
			'type'        => 'url',
		)
	);
}
add_action( 'customize_register', 'aurex_store_v2_customize', 20 );

/**
 * Header scroll state and 3D loader settings for the scripts.
 */
function aurex_store_v2_localize(): void {
	wp_localize_script(
		'aurex-navigation',
		'aurexV2',
		array(
			'bundle'  => aurex_store_asset_url( 'js/vendor/aurex-3d.js' ),
			'heroGlb' => aurex_store_hero_model_url(),
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'i18n'    => array(
				'view3d'   => __( 'View in 3D', 'aurex-store' ),
				'close3d'  => __( 'Back to photos', 'aurex-store' ),
				'loading'  => __( 'Loading...', 'aurex-store' ),
				'qvError'  => __( 'Sorry, the preview could not be loaded.', 'aurex-store' ),
				'drag'     => __( 'Drag to rotate, scroll or pinch to zoom', 'aurex-store' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aurex_store_v2_localize', 25 );

/**
 * Enqueue the v2 stylesheet last, and scripts only where they are needed.
 */
function aurex_store_v2_enqueue(): void {
	$deps = array();
	foreach ( wp_styles()->queue as $handle ) {
		if ( 0 === strpos( $handle, 'aurex-' ) ) {
			$deps[] = $handle;
		}
	}
	wp_enqueue_style( 'aurex-v2', aurex_store_asset_url( 'css/v2.css' ), $deps, aurex_store_asset_version( 'css/v2.css' ) );

	$defer = array( 'strategy' => 'defer', 'in_footer' => true );
	wp_enqueue_script( 'aurex-v2', aurex_store_asset_url( 'js/v2.js' ), array(), aurex_store_asset_version( 'js/v2.js' ), $defer );
	if ( is_front_page() ) {
		wp_enqueue_script( 'aurex-hero3d', aurex_store_asset_url( 'js/hero3d.js' ), array(), aurex_store_asset_version( 'js/hero3d.js' ), $defer );
	}
	if ( aurex_store_is_woocommerce_active() ) {
		wp_enqueue_script( 'aurex-quickview', aurex_store_asset_url( 'js/quickview.js' ), array(), aurex_store_asset_version( 'js/quickview.js' ), $defer );
		if ( is_product() && aurex_store_product_glb( wc_get_product( get_queried_object_id() ) ) ) {
			wp_enqueue_script( 'aurex-viewer', aurex_store_asset_url( 'js/viewer.js' ), array(), aurex_store_asset_version( 'js/viewer.js' ), $defer );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'aurex_store_v2_enqueue', 30 );

/* --- 3D model helpers --------------------------------------------------- */

/**
 * URL of the hero model: the Customizer value or the bundled GLB.
 */
function aurex_store_hero_model_url(): string {
	$custom = (string) get_theme_mod( 'aurex_hero_model_url', '' );
	if ( '' !== $custom ) {
		return esc_url_raw( $custom );
	}

	return aurex_store_asset_exists( 'models/aurex-headphones.glb' ) ? aurex_store_asset_url( 'models/aurex-headphones.glb' ) : '';
}

/**
 * GLB URL for a product (meta `_aurex_glb`: a URL or "theme:file.glb"), or ''.
 *
 * @param WC_Product|false|null $product Product.
 */
function aurex_store_product_glb( $product ): string {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}
	$val = trim( (string) $product->get_meta( '_aurex_glb' ) );
	if ( '' === $val ) {
		return '';
	}
	if ( 0 === strpos( $val, 'theme:' ) ) {
		$file = sanitize_file_name( substr( $val, 6 ) );
		return aurex_store_asset_exists( 'models/' . $file ) ? aurex_store_asset_url( 'models/' . $file ) : '';
	}

	return esc_url_raw( $val );
}

/**
 * Product edit screen: 3D model field.
 */
function aurex_store_glb_field(): void {
	woocommerce_wp_text_input(
		array(
			'id'          => '_aurex_glb',
			'label'       => __( '3D model (GLB)', 'aurex-store' ),
			'description' => __( 'Optional. Paste the URL of a .glb file from your Media Library, or "theme:aurex-headphones.glb" for the bundled model.', 'aurex-store' ),
			'desc_tip'    => true,
			'type'        => 'text',
		)
	);
}
add_action( 'woocommerce_product_options_general_product_data', 'aurex_store_glb_field' );

/**
 * Save the 3D model field (WooCommerce verifies its own nonce and capability before this hook).
 *
 * @param int $post_id Product ID.
 */
function aurex_store_glb_save( $post_id ): void {
	if ( ! current_user_can( 'edit_product', $post_id ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked by WooCommerce in woocommerce_process_product_meta.
	$val = isset( $_POST['_aurex_glb'] ) ? sanitize_text_field( wp_unslash( $_POST['_aurex_glb'] ) ) : '';
	if ( '' !== $val && 0 !== strpos( $val, 'theme:' ) ) {
		$val = esc_url_raw( $val );
		if ( ! preg_match( '/\.glb(\?.*)?$/i', $val ) ) {
			$val = '';
		}
	}
	update_post_meta( $post_id, '_aurex_glb', $val );
}
add_action( 'woocommerce_process_product_meta', 'aurex_store_glb_save' );

/**
 * "View in 3D" button on products that have a model.
 */
function aurex_store_3d_button(): void {
	global $product;
	$glb = aurex_store_product_glb( $product );
	if ( '' === $glb ) {
		return;
	}
	printf(
		'<button type="button" class="aurex-3d-toggle" data-aurex-3d="%s" hidden>%s<span>%s</span></button>',
		esc_url( $glb ),
		'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 3 8v8l9 5 9-5V8l-9-5Z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>',
		esc_html__( 'View in 3D', 'aurex-store' )
	);
}
add_action( 'woocommerce_single_product_summary', 'aurex_store_3d_button', 6 );

/* --- Buy Now ------------------------------------------------------------ */

/**
 * Buy Now button next to Add to cart.
 */
function aurex_store_buy_now_button(): void {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	printf(
		'<button type="submit" name="add-to-cart" value="%1$d" formaction="%2$s" class="single_add_to_cart_button button aurex-buy-now">%3$s</button>',
		(int) $product->get_id(),
		esc_url( add_query_arg( 'aurex_buy_now', '1', $product->get_permalink() ) ),
		esc_html__( 'Buy now', 'aurex-store' )
	);
}
add_action( 'woocommerce_after_add_to_cart_button', 'aurex_store_buy_now_button' );

/**
 * Send Buy Now customers straight to checkout.
 *
 * @param string $url Redirect URL.
 */
function aurex_store_buy_now_redirect( $url ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only chooses where WooCommerce redirects after its own add-to-cart handler.
	if ( isset( $_REQUEST['aurex_buy_now'] ) ) {
		return wc_get_checkout_url();
	}

	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'aurex_store_buy_now_redirect', 20 );

/**
 * SKU under the title.
 */
function aurex_store_sku_line(): void {
	global $product;
	if ( $product instanceof WC_Product && $product->get_sku() ) {
		echo '<p class="aurex-sku">' . esc_html__( 'SKU:', 'aurex-store' ) . ' <span>' . esc_html( $product->get_sku() ) . '</span></p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'aurex_store_sku_line', 7 );

/* --- Quick view ---------------------------------------------------------- */

/**
 * AJAX: product preview markup (read-only).
 */
function aurex_store_ajax_quick_view(): void {
	$id = isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only preview.
	$p  = $id ? wc_get_product( $id ) : false;
	if ( ! $p instanceof WC_Product || ! $p->is_visible() ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'aurex-store' ) ), 404 );
	}

	$GLOBALS['product'] = $p;
	ob_start();
	?>
	<div class="aurex-qv__media"><?php echo $p->get_image( 'woocommerce_single', array( 'class' => 'aurex-qv__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce. ?></div>
	<div class="aurex-qv__info">
		<h2 id="aurex-qv-title"><?php echo esc_html( $p->get_name() ); ?></h2>
		<?php if ( $p->get_sku() ) : ?><p class="aurex-sku"><?php esc_html_e( 'SKU:', 'aurex-store' ); ?> <span><?php echo esc_html( $p->get_sku() ); ?></span></p><?php endif; ?>
		<?php if ( $p->get_rating_count() > 0 ) : ?><div class="aurex-qv__rating"><?php echo wc_get_rating_html( $p->get_average_rating(), $p->get_rating_count() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce. ?></div><?php endif; ?>
		<div class="aurex-qv__price"><?php echo wp_kses_post( $p->get_price_html() ); ?></div>
		<?php aurex_store_stock_indicator(); ?>
		<div class="aurex-qv__text"><?php echo wp_kses_post( wpautop( $p->get_short_description() ) ); ?></div>
		<div class="aurex-qv__actions">
			<?php woocommerce_template_loop_add_to_cart(); ?>
			<a class="button aurex-qv__more" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php esc_html_e( 'Full details', 'aurex-store' ); ?></a>
		</div>
	</div>
	<?php
	wp_send_json_success( array( 'html' => ob_get_clean() ) );
}
add_action( 'wp_ajax_aurex_quick_view', 'aurex_store_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_aurex_quick_view', 'aurex_store_ajax_quick_view' );

/* --- Shop filters --------------------------------------------------------- */

/**
 * In-stock and on-sale filters for the main shop queries.
 *
 * @param WP_Query $q Query.
 */
function aurex_store_filter_query( $q ): void {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( ! ( $q->is_post_type_archive( 'product' ) || $q->is_tax( get_object_taxonomies( 'product' ) ) || ( $q->is_search() && 'product' === $q->get( 'post_type' ) ) ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public, read-only filters.
	if ( ! empty( $_GET['in_stock'] ) ) {
		$meta   = (array) $q->get( 'meta_query' );
		$meta[] = array( 'key' => '_stock_status', 'value' => 'instock' );
		$q->set( 'meta_query', $meta );
	}
	if ( ! empty( $_GET['on_sale'] ) ) {
		$ids = wc_get_product_ids_on_sale();
		$q->set( 'post__in', $ids ? $ids : array( 0 ) );
	}
	// phpcs:enable
}
add_action( 'pre_get_posts', 'aurex_store_filter_query' );

remove_action( 'woocommerce_before_shop_loop', 'aurex_store_shop_filters', 5 );

/**
 * Filter bar: category chips, price, stock and sale. On phones it opens as a drawer.
 */
function aurex_store_shop_filters_v2(): void {
	$cats    = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
	$current = is_product_category() ? (int) get_queried_object_id() : 0;
	$shop    = wc_get_page_permalink( 'shop' );
	$action  = $current ? get_term_link( $current, 'product_cat' ) : $shop;
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public, read-only filter state.
	$min   = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : '';
	$max   = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : '';
	$ord   = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
	$stock = ! empty( $_GET['in_stock'] );
	$sale  = ! empty( $_GET['on_sale'] );
	$s     = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	// phpcs:enable
	$active = ( '' !== $min || '' !== $max || $stock || $sale );
	?>
	<div class="aurex-shopbar">
		<button type="button" class="aurex-filter-toggle" data-aurex-filter-toggle aria-expanded="false" aria-controls="aurex-filters">
			<?php esc_html_e( 'Filters', 'aurex-store' ); ?><?php echo $active ? ' <span class="aurex-dot" aria-hidden="true"></span>' : ''; ?>
		</button>
	</div>
	<div class="aurex-filters aurex-filter-drawer" id="aurex-filters" aria-label="<?php esc_attr_e( 'Product filters', 'aurex-store' ); ?>">
		<div class="aurex-filter-drawer__head"><strong><?php esc_html_e( 'Filters', 'aurex-store' ); ?></strong><button type="button" class="aurex-icon-button" data-aurex-filter-close><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'aurex-store' ); ?></span>&times;</button></div>
		<?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
			<nav class="aurex-filters__cats" aria-label="<?php esc_attr_e( 'Categories', 'aurex-store' ); ?>">
				<a class="aurex-chip<?php echo 0 === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'All', 'aurex-store' ); ?></a>
				<?php foreach ( $cats as $cat ) : ?>
					<a class="aurex-chip<?php echo (int) $cat->term_id === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<form class="aurex-filters__price" method="get" action="<?php echo esc_url( $action ); ?>">
			<?php if ( '' !== $s ) : ?><input type="hidden" name="s" value="<?php echo esc_attr( $s ); ?>"><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<label for="aurex-min"><?php esc_html_e( 'Price (PKR)', 'aurex-store' ); ?></label>
			<input id="aurex-min" type="number" name="min_price" min="0" step="100" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'aurex-store' ); ?>" value="<?php echo esc_attr( (string) $min ); ?>">
			<span aria-hidden="true">&ndash;</span>
			<label class="screen-reader-text" for="aurex-max"><?php esc_html_e( 'Maximum price', 'aurex-store' ); ?></label>
			<input id="aurex-max" type="number" name="max_price" min="0" step="100" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'aurex-store' ); ?>" value="<?php echo esc_attr( (string) $max ); ?>">
			<label class="aurex-check"><input type="checkbox" name="in_stock" value="1" <?php checked( $stock ); ?>> <?php esc_html_e( 'In stock', 'aurex-store' ); ?></label>
			<label class="aurex-check"><input type="checkbox" name="on_sale" value="1" <?php checked( $sale ); ?>> <?php esc_html_e( 'On sale', 'aurex-store' ); ?></label>
			<?php if ( $ord ) : ?><input type="hidden" name="orderby" value="<?php echo esc_attr( $ord ); ?>"><?php endif; ?>
			<button type="submit" class="aurex-button aurex-button--small"><?php esc_html_e( 'Apply', 'aurex-store' ); ?></button>
			<?php if ( $active ) : ?>
				<a class="aurex-filters__clear" href="<?php echo esc_url( remove_query_arg( array( 'min_price', 'max_price', 'in_stock', 'on_sale' ) ) ); ?>"><?php esc_html_e( 'Clear', 'aurex-store' ); ?></a>
			<?php endif; ?>
		</form>
	</div>
	<div class="aurex-filter-backdrop" data-aurex-filter-close></div>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'aurex_store_shop_filters_v2', 5 );

/* --- Homepage helpers ----------------------------------------------------- */

/**
 * The product shown in the hero card: the headphones (SKU AUR-AH-101), else the first audio product.
 */
function aurex_store_v2_hero_product(): ?WC_Product {
	$id = absint( get_theme_mod( 'aurex_home_hero_product', 0 ) );
	if ( ! $id ) {
		$id = (int) wc_get_product_id_by_sku( 'AUR-AH-101' );
	}
	if ( ! $id ) {
		$list = wc_get_products( array( 's' => 'headphones', 'limit' => 1, 'status' => 'publish', 'return' => 'ids' ) );
		$id   = $list ? (int) $list[0] : 0;
	}
	$p = $id ? wc_get_product( $id ) : null;

	return ( $p instanceof WC_Product && $p->is_visible() ) ? $p : null;
}

/**
 * Highest discount percentage among on-sale simple products (for the offers banner).
 */
function aurex_store_max_discount(): int {
	$best = 0;
	foreach ( wc_get_products( array( 'include' => array_slice( wc_get_product_ids_on_sale(), 0, 40 ), 'limit' => 40, 'status' => 'publish' ) ) as $p ) {
		if ( $p->is_type( 'simple' ) && (float) $p->get_regular_price() > 0 ) {
			$best = max( $best, (int) round( ( 1 - (float) $p->get_sale_price() / (float) $p->get_regular_price() ) * 100 ) );
		}
	}

	return $best;
}

/* --- Optional setup screen (menu + 3D models). Adds only; never deletes. --- */

/**
 * Register Appearance > AUREX v2 Setup.
 */
function aurex_store_v2_menu(): void {
	add_theme_page( __( 'AUREX v2 Setup', 'aurex-store' ), __( 'AUREX v2 Setup', 'aurex-store' ), 'manage_options', 'aurex-v2-setup', 'aurex_store_v2_screen' );
}
add_action( 'admin_menu', 'aurex_store_v2_menu' );

/**
 * Setup screen.
 */
function aurex_store_v2_screen(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to open this page.', 'aurex-store' ) );
	}
	$msg = isset( $_GET['aurex_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['aurex_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'AUREX v2 Setup', 'aurex-store' ); ?></h1>
		<p><?php esc_html_e( 'Optional one-time helpers after upgrading from v1.3.0. Both actions only add data. Your existing menus, products, orders, customers and settings are not changed or deleted.', 'aurex-store' ); ?></p>
		<?php if ( '' !== $msg ) : ?><div class="notice notice-success"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>

		<h2><?php esc_html_e( '1. v2 navigation menu', 'aurex-store' ); ?></h2>
		<p><?php esc_html_e( 'Creates a new menu named "AUREX v2 Primary" (Home, Shop, New Arrivals, Categories with a mega menu, About Us, Contact Us) and assigns it to the Primary location. Your old menu stays saved and can be re-assigned in Appearance > Menus.', 'aurex-store' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="aurex_v2_menu"><?php wp_nonce_field( 'aurex_v2_setup', '_aurex_nonce' ); ?>
			<?php submit_button( __( 'Create and assign v2 menu', 'aurex-store' ), 'secondary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( '2. Attach the bundled 3D headphones model', 'aurex-store' ); ?></h2>
		<p><?php esc_html_e( 'Adds the "View in 3D" viewer to headphone products (SKU AUR-AH-101 and AUR-HP-001) that do not already have a model. You can set a model on any product in its General tab.', 'aurex-store' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="aurex_v2_models"><?php wp_nonce_field( 'aurex_v2_setup', '_aurex_nonce' ); ?>
			<?php submit_button( __( 'Attach 3D model', 'aurex-store' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/**
 * Create the v2 menu (once) and assign it.
 */
function aurex_store_v2_do_menu(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'aurex-store' ), 403 );
	}
	check_admin_referer( 'aurex_v2_setup', '_aurex_nonce' );

	$name = 'AUREX v2 Primary';
	$menu = wp_get_nav_menu_object( $name );
	if ( ! $menu && aurex_store_is_woocommerce_active() ) {
		$id   = wp_create_nav_menu( $name );
		$shop = wc_get_page_permalink( 'shop' );
		$page = static function ( string $slug ): string {
			$p = get_page_by_path( $slug );
			return $p ? (string) get_permalink( $p ) : home_url( '/' );
		};
		$add = static function ( string $title, string $url, int $parent = 0, string $cls = '' ) use ( $id ): int {
			return (int) wp_update_nav_menu_item( $id, 0, array( 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent, 'menu-item-classes' => $cls ) );
		};
		$add( 'Home', home_url( '/' ) );
		$add( 'Shop', $shop );
		$add( 'New Arrivals', add_query_arg( 'orderby', 'date', $shop ) );
		$cats = $add( 'Categories', $shop, 0, 'aurex-mega' );
		foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) ) as $t ) {
			$add( $t->name, get_term_link( $t ), $cats );
		}
		$add( 'About Us', $page( 'about-us' ) );
		$add( 'Contact Us', $page( 'contact-us' ) );
		$menu = wp_get_nav_menu_object( $name );
	}
	if ( $menu ) {
		$loc            = get_theme_mod( 'nav_menu_locations', array() );
		$loc['primary'] = (int) $menu->term_id;
		set_theme_mod( 'nav_menu_locations', $loc );
	}
	wp_safe_redirect( add_query_arg( 'aurex_msg', rawurlencode( __( 'The v2 menu is ready and assigned.', 'aurex-store' ) ), admin_url( 'themes.php?page=aurex-v2-setup' ) ) );
	exit;
}
add_action( 'admin_post_aurex_v2_menu', 'aurex_store_v2_do_menu' );

/**
 * Attach the bundled GLB to headphone products that have no model yet.
 */
function aurex_store_v2_do_models(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'aurex-store' ), 403 );
	}
	check_admin_referer( 'aurex_v2_setup', '_aurex_nonce' );
	$n = 0;
	if ( aurex_store_is_woocommerce_active() ) {
		foreach ( array( 'AUR-AH-101', 'AUR-HP-001' ) as $sku ) {
			$id = (int) wc_get_product_id_by_sku( $sku );
			if ( $id && '' === (string) get_post_meta( $id, '_aurex_glb', true ) ) {
				update_post_meta( $id, '_aurex_glb', 'theme:aurex-headphones.glb' );
				++$n;
			}
		}
	}
	/* translators: %d: number of products. */
	wp_safe_redirect( add_query_arg( 'aurex_msg', rawurlencode( sprintf( __( '3D model attached to %d product(s).', 'aurex-store' ), $n ) ), admin_url( 'themes.php?page=aurex-v2-setup' ) ) );
	exit;
}
add_action( 'admin_post_aurex_v2_models', 'aurex_store_v2_do_models' );

/**
 * Discount badge markup for a product card.
 *
 * @param WC_Product $product Product.
 */
function aurex_store_card_discount_badge( WC_Product $product ): string {
	$pct = 0;
	if ( $product->is_type( 'simple' ) && (float) $product->get_regular_price() > 0 ) {
		$pct = (int) round( ( 1 - (float) $product->get_sale_price() / (float) $product->get_regular_price() ) * 100 );
	} elseif ( $product->is_type( 'variable' ) && (float) $product->get_variation_regular_price( 'max' ) > 0 ) {
		$pct = (int) round( ( 1 - (float) $product->get_variation_sale_price( 'max' ) / (float) $product->get_variation_regular_price( 'max' ) ) * 100 );
	}
	$label = $pct > 0 ? '-' . $pct . '%' : __( 'Sale', 'aurex-store' );

	return '<span class="aurex-badge aurex-badge--blue">' . esc_html( $label ) . '</span>';
}

/**
 * Account dashboard shortcut cards.
 */
function aurex_store_account_dash(): void {
	$links = array(
		'orders'          => array( __( 'Orders', 'aurex-store' ), __( 'Track and review past orders', 'aurex-store' ) ),
		'edit-address'    => array( __( 'Addresses', 'aurex-store' ), __( 'Billing and shipping details', 'aurex-store' ) ),
		'edit-account'    => array( __( 'Account details', 'aurex-store' ), __( 'Name, email and password', 'aurex-store' ) ),
	);
	echo '<div class="aurex-dash">';
	foreach ( $links as $endpoint => $info ) {
		printf( '<a href="%s">%s<span>%s</span></a>', esc_url( wc_get_account_endpoint_url( $endpoint ) ), esc_html( $info[0] ), esc_html( $info[1] ) );
	}
	$wl = get_page_by_path( 'wishlist' );
	if ( $wl ) {
		printf( '<a href="%s">%s<span>%s</span></a>', esc_url( get_permalink( $wl ) ), esc_html__( 'Wishlist', 'aurex-store' ), esc_html__( 'Products you saved', 'aurex-store' ) );
	}
	echo '</div>';
}
add_action( 'woocommerce_account_dashboard', 'aurex_store_account_dash' );
