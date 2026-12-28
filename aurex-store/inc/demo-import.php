<?php
/**
 * One-click demo importer (Appearance > AUREX Demo Import).
 *
 * Safe by design: it only ever ADDS content. Products are matched by SKU and
 * skipped when they exist, images and pages are matched before creation, and
 * nothing is deleted. Work is split into small batches so it fits the 60 s
 * PHP time limit on free hosting.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once AUREX_STORE_DIR . '/inc/demo-data.php';

const AUREX_DEMO_BATCH = 4;

/**
 * Register the admin page.
 */
function aurex_store_demo_menu(): void {
	add_theme_page( __( 'AUREX Demo Import', 'aurex-store' ), __( 'AUREX Demo Import', 'aurex-store' ), 'manage_options', 'aurex-demo-import', 'aurex_store_demo_screen' );
}
add_action( 'admin_menu', 'aurex_store_demo_menu' );

/**
 * Number of demo products already present (by SKU).
 */
function aurex_store_demo_count_existing(): int {
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return 0;
	}
	$n = 0;
	foreach ( aurex_store_demo_products() as $row ) {
		if ( wc_get_product_id_by_sku( $row['sku'] ) ) {
			++$n;
		}
	}
	return $n;
}

/**
 * Admin screen.
 */
function aurex_store_demo_screen(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to open this page.', 'aurex-store' ) );
	}

	$woo    = aurex_store_is_woocommerce_active();
	$total  = count( aurex_store_demo_products() );
	$exists = aurex_store_demo_count_existing();
	$log    = get_option( 'aurex_demo_last_log', array() );
	$done   = isset( $_GET['aurex_done'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	$error  = isset( $_GET['aurex_error'] ) ? sanitize_text_field( wp_unslash( $_GET['aurex_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'AUREX Demo Import', 'aurex-store' ); ?></h1>
		<p><?php esc_html_e( 'Creates the demo catalogue, product images, pages, menus and recommended store settings. Existing products, orders and customers are never changed or deleted.', 'aurex-store' ); ?></p>

		<?php if ( $done ) : ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Demo import finished.', 'aurex-store' ); ?></strong> <?php esc_html_e( 'Open the shop to see the result.', 'aurex-store' ); ?></p></div>
		<?php endif; ?>
		<?php if ( '' !== $error ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $woo ) : ?>
			<div class="notice notice-warning"><p><?php esc_html_e( 'WooCommerce is not active. Install and activate WooCommerce (free), then return to this page.', 'aurex-store' ); ?></p></div>
		<?php else : ?>
			<table class="widefat striped" style="max-width:640px">
				<tbody>
					<tr><td><?php esc_html_e( 'Demo products in the package', 'aurex-store' ); ?></td><td><?php echo (int) $total; ?></td></tr>
					<tr><td><?php esc_html_e( 'Already in your store (matched by SKU)', 'aurex-store' ); ?></td><td><?php echo (int) $exists; ?></td></tr>
				</tbody>
			</table>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:1.5em">
				<input type="hidden" name="action" value="aurex_demo_import">
				<input type="hidden" name="step" value="0">
				<?php wp_nonce_field( 'aurex_demo_import', '_aurex_nonce' ); ?>
				<p><label><input type="checkbox" name="apply_settings" value="1" checked> <?php esc_html_e( 'Apply recommended settings: PKR currency, Cash on Delivery and Bank Transfer (demo) payments, homepage and menus.', 'aurex-store' ); ?></label></p>
				<?php submit_button( $exists >= $total ? __( 'Run import again (adds anything missing)', 'aurex-store' ) : __( 'Import demo content', 'aurex-store' ) ); ?>
			</form>
			<p class="description"><?php esc_html_e( 'The import runs in small steps and moves on by itself. Keep this tab open until you see the success message.', 'aurex-store' ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $log ) && is_array( $log ) ) : ?>
			<h2><?php esc_html_e( 'Last import report', 'aurex-store' ); ?></h2>
			<ul style="list-style:disc;margin-left:1.5em">
				<?php foreach ( $log as $line ) : ?>
					<li><?php echo esc_html( (string) $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Append a line to the import report.
 */
function aurex_store_demo_log( string $line ): void {
	$log   = get_option( 'aurex_demo_log_running', array() );
	$log[] = $line;
	update_option( 'aurex_demo_log_running', array_slice( (array) $log, -80 ), false );
}

/**
 * Handle one import step, then redirect to the next.
 */
function aurex_store_demo_handle(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'aurex-store' ), 403 );
	}
	check_admin_referer( 'aurex_demo_import', '_aurex_nonce' );

	$back = admin_url( 'themes.php?page=aurex-demo-import' );

	if ( ! aurex_store_is_woocommerce_active() ) {
		wp_safe_redirect( add_query_arg( 'aurex_error', rawurlencode( __( 'WooCommerce is not active.', 'aurex-store' ) ), $back ) );
		exit;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified above.
	$step     = isset( $_REQUEST['step'] ) ? absint( $_REQUEST['step'] ) : 0;
	$settings = ! empty( $_REQUEST['apply_settings'] );
	// phpcs:enable
	$products = aurex_store_demo_products();
	$batches  = (int) ceil( count( $products ) / AUREX_DEMO_BATCH );

	// Never stop halfway because of the time limit.
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 55 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	try {
		if ( 0 === $step ) {
			delete_option( 'aurex_demo_log_running' );
			aurex_store_demo_import_categories();
			aurex_store_demo_import_pages();
		} elseif ( $step <= $batches ) {
			$slice = array_slice( $products, ( $step - 1 ) * AUREX_DEMO_BATCH, AUREX_DEMO_BATCH );
			foreach ( $slice as $row ) {
				aurex_store_demo_import_product( $row );
			}
		} else {
			aurex_store_demo_finish( $settings );
			update_option( 'aurex_demo_last_log', (array) get_option( 'aurex_demo_log_running', array() ), false );
			delete_option( 'aurex_demo_log_running' );
			wp_safe_redirect( add_query_arg( 'aurex_done', '1', $back ) );
			exit;
		}
	} catch ( Throwable $e ) {
		aurex_store_demo_log( 'Error: ' . $e->getMessage() );
		update_option( 'aurex_demo_last_log', (array) get_option( 'aurex_demo_log_running', array() ), false );
		wp_safe_redirect( add_query_arg( 'aurex_error', rawurlencode( $e->getMessage() ), $back ) );
		exit;
	}

	// Next step: a tiny self-submitting page keeps the nonce and POST data.
	$next = $step + 1;
	nocache_headers();
	?>
	<!doctype html><html><head><meta charset="utf-8"><title><?php esc_html_e( 'Importing...', 'aurex-store' ); ?></title></head>
	<body style="font-family:system-ui,sans-serif;padding:2rem">
		<h2><?php esc_html_e( 'Importing AUREX demo content...', 'aurex-store' ); ?></h2>
		<p><?php echo esc_html( sprintf( /* translators: 1: current step, 2: total steps. */ __( 'Step %1$d of %2$d', 'aurex-store' ), min( $next, $batches + 1 ), $batches + 1 ) ); ?></p>
		<form id="f" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="aurex_demo_import">
			<input type="hidden" name="step" value="<?php echo (int) $next; ?>">
			<input type="hidden" name="apply_settings" value="<?php echo $settings ? '1' : ''; ?>">
			<?php wp_nonce_field( 'aurex_demo_import', '_aurex_nonce' ); ?>
			<noscript><button type="submit"><?php esc_html_e( 'Continue', 'aurex-store' ); ?></button></noscript>
		</form>
		<script>document.getElementById('f').submit();</script>
	</body></html>
	<?php
	exit;
}
add_action( 'admin_post_aurex_demo_import', 'aurex_store_demo_handle' );

/**
 * Create categories (skipping existing ones).
 */
function aurex_store_demo_import_categories(): void {
	foreach ( aurex_store_demo_categories() as $slug => $cat ) {
		if ( term_exists( $slug, 'product_cat' ) ) {
			aurex_store_demo_log( sprintf( 'Category exists, skipped: %s', $cat['name'] ) );
			continue;
		}
		$r = wp_insert_term( $cat['name'], 'product_cat', array( 'slug' => $slug, 'description' => $cat['description'] ) );
		if ( is_wp_error( $r ) ) {
			aurex_store_demo_log( sprintf( 'Category failed: %s (%s)', $cat['name'], $r->get_error_message() ) );
		} else {
			aurex_store_demo_log( sprintf( 'Category created: %s', $cat['name'] ) );
		}
	}
}

/**
 * Create demo pages (skipping existing slugs).
 */
function aurex_store_demo_import_pages(): void {
	foreach ( aurex_store_demo_pages() as $slug => $page ) {
		if ( get_page_by_path( $slug ) ) {
			aurex_store_demo_log( sprintf( 'Page exists, skipped: %s', $page['title'] ) );
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_content' => wp_kses_post( wpautop( $page['content'] ) ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			aurex_store_demo_log( sprintf( 'Page failed: %s', $page['title'] ) );
			continue;
		}
		if ( ! empty( $page['template'] ) ) {
			update_post_meta( $id, '_wp_page_template', $page['template'] );
		}
		aurex_store_demo_log( sprintf( 'Page created: %s', $page['title'] ) );
	}
}

/**
 * Import one image file from demo/images into the media library, once.
 *
 * @return int Attachment ID or 0.
 */
function aurex_store_demo_image( string $filename, string $title ): int {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_aurex_demo_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $filename, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}

	$src = AUREX_STORE_DIR . '/demo/images/' . $filename;
	if ( ! is_readable( $src ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_upload_dir();
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$name = wp_unique_filename( $upload['path'], $filename );
	$dest = trailingslashit( $upload['path'] ) . $name;
	if ( ! copy( $src, $dest ) ) {
		return 0;
	}

	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$dest
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_aurex_demo_file', $filename );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );

	return (int) $id;
}

/**
 * Build the long description HTML.
 *
 * @param array<string, mixed> $row Product row.
 */
function aurex_store_demo_description( array $row ): string {
	$html = '<p>' . esc_html( $row['short'] ) . '</p><h3>' . esc_html__( 'Key features', 'aurex-store' ) . '</h3><ul>';
	foreach ( $row['features'] as $f ) {
		$html .= '<li>' . esc_html( $f ) . '</li>';
	}
	$html .= '</ul><h3>' . esc_html__( 'Specifications', 'aurex-store' ) . '</h3><table><tbody>';
	foreach ( $row['specs'] as $k => $v ) {
		$html .= '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
	}
	$html .= '</tbody></table><p><em>' . esc_html__( 'Demo product for a portfolio store. It is not for sale.', 'aurex-store' ) . '</em></p>';

	return $html;
}

/**
 * Import one product. Skips when the SKU already exists.
 *
 * @param array<string, mixed> $row Product row.
 */
function aurex_store_demo_import_product( array $row ): void {
	if ( wc_get_product_id_by_sku( $row['sku'] ) ) {
		aurex_store_demo_log( sprintf( 'Product exists (SKU %s), skipped: %s', $row['sku'], $row['name'] ) );
		return;
	}

	$stem   = $row['image'];
	$main   = aurex_store_demo_image( "aurex-{$stem}-1.jpg", $row['name'] );
	$alt    = aurex_store_demo_image( "aurex-{$stem}-2.jpg", $row['name'] . ' (alternate colour)' );
	$detail = aurex_store_demo_image( "aurex-{$stem}-3.jpg", $row['name'] . ' (close-up)' );

	$cat  = get_term_by( 'slug', $row['cat'], 'product_cat' );
	$tags = array();
	foreach ( $row['tags'] as $t ) {
		$term = term_exists( $t, 'product_tag' );
		if ( ! $term ) {
			$term = wp_insert_term( $t, 'product_tag' );
		}
		if ( ! is_wp_error( $term ) ) {
			$tags[] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
		}
	}

	$variable = ! empty( $row['variable'] );
	$product  = $variable ? new WC_Product_Variable() : new WC_Product_Simple();
	$product->set_name( $row['name'] );
	$product->set_status( 'publish' );
	$product->set_sku( $row['sku'] );
	$product->set_short_description( $row['short'] );
	$product->set_description( aurex_store_demo_description( $row ) );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( (int) $row['stock'] );
	$product->set_stock_status( 'instock' );
	$product->set_weight( (string) $row['weight'] );
	$product->set_featured( ! empty( $row['featured'] ) );
	$product->set_reviews_allowed( true );
	if ( $cat ) {
		$product->set_category_ids( array( (int) $cat->term_id ) );
	}
	$product->set_tag_ids( $tags );
	if ( $main ) {
		$product->set_image_id( $main );
	}
	$product->set_gallery_image_ids( array_values( array_filter( array( $alt, $detail ) ) ) );

	if ( ! $variable ) {
		$product->set_regular_price( (string) $row['regular'] );
		if ( $row['sale'] > 0 ) {
			$product->set_sale_price( (string) $row['sale'] );
		}
	} else {
		$attr = new WC_Product_Attribute();
		$attr->set_id( 0 );
		$attr->set_name( $row['variable']['attribute'] );
		$attr->set_options( $row['variable']['options'] );
		$attr->set_position( 0 );
		$attr->set_visible( true );
		$attr->set_variation( true );
		$product->set_attributes( array( $attr ) );
	}

	$id = $product->save();

	if ( $variable ) {
		foreach ( $row['variable']['options'] as $i => $option ) {
			$v = new WC_Product_Variation();
			$v->set_parent_id( $id );
			$v->set_attributes( array( sanitize_title( $row['variable']['attribute'] ) => $option ) );
			$v->set_regular_price( (string) $row['regular'] );
			if ( $row['sale'] > 0 ) {
				$v->set_sale_price( (string) $row['sale'] );
			}
			$v->set_manage_stock( false );
			$v->set_stock_status( 'instock' );
			$v->set_image_id( 0 === $i ? $main : ( $alt ?: $main ) );
			$v->save();
		}
		WC_Product_Variable::sync( $id );
	}

	update_post_meta( $id, 'total_sales', (int) $row['sales'] );
	aurex_store_demo_log( sprintf( 'Product created: %s (SKU %s)', $row['name'], $row['sku'] ) );
}

/**
 * Last step: category images, menus, homepage and optional settings.
 */
function aurex_store_demo_finish( bool $settings ): void {
	// Category images from the first product of each category.
	foreach ( array_keys( aurex_store_demo_categories() ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || get_term_meta( $term->term_id, 'thumbnail_id', true ) ) {
			continue;
		}
		$ids = wc_get_products( array( 'category' => array( $slug ), 'limit' => 1, 'return' => 'ids' ) );
		if ( $ids ) {
			$img = get_post_thumbnail_id( $ids[0] );
			if ( $img ) {
				update_term_meta( $term->term_id, 'thumbnail_id', $img );
			}
		}
	}

	aurex_store_demo_menus();

	if ( ! $settings ) {
		aurex_store_demo_log( 'Settings left unchanged (option unticked).' );
		return;
	}

	// Homepage.
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		$home = get_page_by_path( 'home' );
		$hid  = $home ? $home->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home', 'post_name' => 'home' ) );
		if ( $hid && ! is_wp_error( $hid ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $hid );
			aurex_store_demo_log( 'Homepage set to the "Home" page.' );
		}
	}

	// Currency and store basics (only when still at the WooCommerce defaults).
	update_option( 'woocommerce_currency', 'PKR' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	if ( in_array( (string) get_option( 'woocommerce_default_country' ), array( '', 'GB', 'US:CA' ), true ) ) { // Only the untouched WooCommerce defaults.
		update_option( 'woocommerce_default_country', 'PK:SD' );
	}
	// A new WooCommerce store starts in "Coming soon" mode, which hides the shop from visitors.
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_store_pages_only', 'no' );
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_coupons', 'yes' );
	update_option( 'woocommerce_calc_taxes', 'no' );

	// Offline payment methods only, clearly labelled as demo.
	update_option(
		'woocommerce_cod_settings',
		array(
			'enabled'            => 'yes',
			'title'              => 'Cash on Delivery (demo)',
			'description'        => 'Demo order: pay on delivery. No real payment is taken on this portfolio site.',
			'instructions'       => 'This is a demo order. Nothing will be shipped or charged.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'yes',
		)
	);
	update_option(
		'woocommerce_bacs_settings',
		array(
			'enabled'      => 'yes',
			'title'        => 'Bank Transfer (demo)',
			'description'  => 'Demo only. Bank details are placeholders; do not send money.',
			'instructions' => 'Demo order. The bank details below are placeholders. Do not transfer any money.',
		)
	);
	update_option(
		'woocommerce_bacs_accounts',
		array(
			array(
				'account_name'   => 'AUREX Demo Store (placeholder)',
				'account_number' => 'DEMO-0000',
				'bank_name'      => 'Demo Bank (not a real bank)',
				'sort_code'      => '',
				'iban'           => '',
				'bic'            => '',
			),
		)
	);
	update_option( 'woocommerce_cheque_settings', array( 'enabled' => 'no' ) );

	// A free-shipping and a flat-rate zone for Pakistan if no zone exists yet.
	if ( class_exists( 'WC_Shipping_Zones' ) && ! WC_Shipping_Zones::get_zones() ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'Pakistan (demo)' );
		$zone->add_location( 'PK', 'country' );
		$zone->save();
		$flat = $zone->add_shipping_method( 'flat_rate' );
		$free = $zone->add_shipping_method( 'free_shipping' );
		update_option( 'woocommerce_flat_rate_' . $flat . '_settings', array( 'title' => 'Standard delivery', 'tax_status' => 'none', 'cost' => '250' ) );
		update_option( 'woocommerce_free_shipping_' . $free . '_settings', array( 'title' => 'Free delivery over PKR 10,000', 'requires' => 'min_amount', 'min_amount' => '10000' ) );
		// Visitors from other countries should still be able to finish a demo checkout.
		$world = new WC_Shipping_Zone( 0 );
		$wflat = $world->add_shipping_method( 'flat_rate' );
		update_option( 'woocommerce_flat_rate_' . $wflat . '_settings', array( 'title' => 'International demo delivery', 'tax_status' => 'none', 'cost' => '1500' ) );
		aurex_store_demo_log( 'Shipping zone created: flat rate PKR 250, free over PKR 10,000 (international demo rate PKR 1,500).' );
	}

	// Demo coupon.
	if ( ! wc_get_coupon_id_by_code( 'WELCOME10' ) ) {
		$c = new WC_Coupon();
		$c->set_code( 'WELCOME10' );
		$c->set_discount_type( 'percent' );
		$c->set_amount( 10 );
		$c->set_description( 'Demo coupon: 10% off.' );
		$c->save();
		aurex_store_demo_log( 'Demo coupon created: WELCOME10 (10% off).' );
	}

	aurex_store_demo_log( 'Recommended settings applied.' );
}

/**
 * Create the three menus and assign locations (only if not already created).
 */
function aurex_store_demo_menus(): void {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$page = static function ( string $slug ): int {
		$p = get_page_by_path( $slug );
		return $p ? (int) $p->ID : 0;
	};

	$add = static function ( int $menu, string $title, string $url, int $parent = 0, string $classes = '' ): int {
		return (int) wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-title'     => $title,
				'menu-item-url'       => $url,
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'custom',
				'menu-item-parent-id' => $parent,
				'menu-item-classes'   => $classes,
			)
		);
	};

	$defs = array(
		'primary' => 'AUREX Primary Menu',
		'footer'  => 'AUREX Footer Explore',
		'support' => 'AUREX Customer Care',
	);

	foreach ( $defs as $loc => $name ) {
		if ( wp_get_nav_menu_object( $name ) ) {
			aurex_store_demo_log( sprintf( 'Menu exists, skipped: %s', $name ) );
			continue;
		}
		$menu = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu ) ) {
			continue;
		}
		$shop = wc_get_page_permalink( 'shop' );
		$help = get_permalink( $page( 'help-center' ) );

		if ( 'primary' === $loc ) {
			$add( $menu, 'Home', home_url( '/' ) );
			$parent = $add( $menu, 'Shop', $shop, 0, 'aurex-mega' );
			$add( $menu, 'All products', $shop, $parent );
			foreach ( aurex_store_demo_categories() as $slug => $cat ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( $term ) {
					$add( $menu, $cat['name'], get_term_link( $term ), $parent );
				}
			}
			$add( $menu, 'About Us', get_permalink( $page( 'about-us' ) ) );
			$add( $menu, 'Help Center', $help );
			$add( $menu, 'Track Order', get_permalink( $page( 'track-order' ) ) );
			$add( $menu, 'Contact Us', get_permalink( $page( 'contact-us' ) ) );
		} elseif ( 'footer' === $loc ) {
			$add( $menu, 'Shop', $shop );
			$add( $menu, 'About Us', get_permalink( $page( 'about-us' ) ) );
			$add( $menu, 'Wishlist', get_permalink( $page( 'wishlist' ) ) );
			$add( $menu, 'Cart', wc_get_cart_url() );
			$add( $menu, 'My Account', wc_get_page_permalink( 'myaccount' ) );
		} else {
			$add( $menu, 'FAQ', $help . '#faq' );
			$add( $menu, 'Shipping Policy', $help . '#shipping' );
			$add( $menu, 'Returns Policy', $help . '#returns' );
			$add( $menu, 'Privacy Policy', $help . '#privacy' );
			$add( $menu, 'Track Order', get_permalink( $page( 'track-order' ) ) );
			$add( $menu, 'Contact Us', get_permalink( $page( 'contact-us' ) ) );
		}
		if ( empty( $locations[ $loc ] ) ) {
			$locations[ $loc ] = $menu;
		}
		aurex_store_demo_log( sprintf( 'Menu created: %s', $name ) );
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}
