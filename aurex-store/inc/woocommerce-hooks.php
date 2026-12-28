<?php
/**
 * WooCommerce presentation through hooks: shop toolbar, filters, product page
 * extras, recently viewed, mini cart and honest demo-payment notices.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! aurex_store_is_woocommerce_active() ) {
	return;
}

add_filter( 'loop_shop_columns', static fn() => 4 );
add_filter( 'loop_shop_per_page', static fn() => 12 );
add_filter( 'woocommerce_output_related_products_args', static fn( $a ) => array_merge( (array) $a, array( 'posts_per_page' => 4, 'columns' => 4 ) ) );
add_filter( 'woocommerce_upsell_display_args', static fn( $a ) => array_merge( (array) $a, array( 'posts_per_page' => 4, 'columns' => 4 ) ) );

/**
 * Sale badge as a percentage.
 *
 * @param string     $html    Default badge.
 * @param WP_Post    $post    Post.
 * @param WC_Product $product Product.
 */
function aurex_store_sale_flash( $html, $post, $product ): string {
	unset( $post, $html );
	$pct = 0;
	if ( $product->is_type( 'simple' ) && (float) $product->get_regular_price() > 0 ) {
		$pct = (int) round( ( 1 - (float) $product->get_sale_price() / (float) $product->get_regular_price() ) * 100 );
	} elseif ( $product->is_type( 'variable' ) && (float) $product->get_variation_regular_price( 'max' ) > 0 ) {
		$pct = (int) round( ( 1 - (float) $product->get_variation_sale_price( 'max' ) / (float) $product->get_variation_regular_price( 'max' ) ) * 100 );
	}

	/* translators: %d: discount percentage. */
	$label = $pct > 0 ? sprintf( __( '-%d%%', 'aurex-store' ), $pct ) : __( 'Sale', 'aurex-store' );

	return '<span class="onsale aurex-badge aurex-badge--blue">' . esc_html( $label ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'aurex_store_sale_flash', 10, 3 );

/* --- Shop toolbar and filters ------------------------------------------ */

/**
 * Category and price filter bar above the product grid.
 */
function aurex_store_shop_filters(): void {
	$cats    = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
	$current = is_product_category() ? (int) get_queried_object_id() : 0;
	$shop    = wc_get_page_permalink( 'shop' );
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public, read-only filter state.
	$min = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : '';
	$max = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : '';
	$ord = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
	// phpcs:enable
	?>
	<div class="aurex-filters" aria-label="<?php esc_attr_e( 'Product filters', 'aurex-store' ); ?>">
		<?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
			<nav class="aurex-filters__cats" aria-label="<?php esc_attr_e( 'Categories', 'aurex-store' ); ?>">
				<a class="aurex-chip<?php echo 0 === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'All', 'aurex-store' ); ?></a>
				<?php foreach ( $cats as $cat ) : ?>
					<a class="aurex-chip<?php echo (int) $cat->term_id === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<form class="aurex-filters__price" method="get" action="<?php echo esc_url( is_product_category() ? get_term_link( $current, 'product_cat' ) : $shop ); ?>">
			<label for="aurex-min"><?php esc_html_e( 'Price (PKR)', 'aurex-store' ); ?></label>
			<input id="aurex-min" type="number" name="min_price" min="0" step="100" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'aurex-store' ); ?>" value="<?php echo esc_attr( (string) $min ); ?>">
			<span aria-hidden="true">&ndash;</span>
			<label class="screen-reader-text" for="aurex-max"><?php esc_html_e( 'Maximum price', 'aurex-store' ); ?></label>
			<input id="aurex-max" type="number" name="max_price" min="0" step="100" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'aurex-store' ); ?>" value="<?php echo esc_attr( (string) $max ); ?>">
			<?php if ( $ord ) : ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( $ord ); ?>">
			<?php endif; ?>
			<button type="submit" class="aurex-button aurex-button--small"><?php esc_html_e( 'Apply', 'aurex-store' ); ?></button>
			<?php if ( '' !== $min || '' !== $max ) : ?>
				<a class="aurex-filters__clear" href="<?php echo esc_url( remove_query_arg( array( 'min_price', 'max_price' ) ) ); ?>"><?php esc_html_e( 'Clear', 'aurex-store' ); ?></a>
			<?php endif; ?>
		</form>
	</div>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'aurex_store_shop_filters', 5 );

/* --- Single product extras --------------------------------------------- */

/**
 * Stock indicator under the price.
 */
function aurex_store_stock_indicator(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	if ( ! $product->is_in_stock() ) {
		echo '<p class="aurex-stock is-out">' . esc_html__( 'Out of stock', 'aurex-store' ) . '</p>';
		return;
	}
	$qty = $product->get_stock_quantity();
	if ( null !== $qty && $qty > 0 && $qty <= 10 ) {
		/* translators: %d: units left. */
		echo '<p class="aurex-stock is-low">' . esc_html( sprintf( _n( 'Only %d left in stock', 'Only %d left in stock', $qty, 'aurex-store' ), $qty ) ) . '</p>';
	} else {
		echo '<p class="aurex-stock is-in">' . esc_html__( 'In stock', 'aurex-store' ) . '</p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'aurex_store_stock_indicator', 11 );

/**
 * Wishlist button and service notes after add to cart.
 */
function aurex_store_single_extras(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	echo '<div class="aurex-single-extras">';
	echo aurex_store_wishlist_button( $product->get_id(), 'aurex-wishlist-btn--text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper.
	echo '<ul class="aurex-service-list"><li>' . esc_html__( 'Free delivery on orders over PKR 10,000', 'aurex-store' ) . '</li><li>' . esc_html__( '7-day easy returns', 'aurex-store' ) . '</li><li>' . esc_html__( 'Demo store: items are not for sale', 'aurex-store' ) . '</li></ul>';
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'aurex_store_single_extras', 36 );

/**
 * Remember viewed products in a cookie (no plugin, no widget needed).
 */
function aurex_store_track_recent(): void {
	if ( ! is_singular( 'product' ) || headers_sent() ) {
		return;
	}
	$id  = get_queried_object_id();
	$raw = isset( $_COOKIE['aurex_recent'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['aurex_recent'] ) ) : '';
	$ids = array_values( array_diff( array_filter( array_map( 'absint', explode( ',', $raw ) ) ), array( $id ) ) );
	array_unshift( $ids, $id );
	$ids = array_slice( $ids, 0, 8 );
	setcookie( 'aurex_recent', implode( ',', $ids ), time() + 30 * DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
}
add_action( 'template_redirect', 'aurex_store_track_recent' );

/**
 * Recently viewed products (excluding the current one).
 */
function aurex_store_recently_viewed(): void {
	$raw = isset( $_COOKIE['aurex_recent'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['aurex_recent'] ) ) : '';
	$ids = array_diff( array_filter( array_map( 'absint', explode( ',', $raw ) ) ), array( get_the_ID() ) );
	$ids = array_slice( array_values( $ids ), 0, 4 );
	if ( ! $ids ) {
		return;
	}
	echo '<section class="aurex-recent"><h2>' . esc_html__( 'Recently viewed', 'aurex-store' ) . '</h2><div class="aurex-grid aurex-grid--4">';
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( $p && $p->is_visible() ) {
			get_template_part( 'template-parts/products/product-card', null, array( 'product' => $p ) );
		}
	}
	echo '</div></section>';
}
add_action( 'woocommerce_after_single_product_summary', 'aurex_store_recently_viewed', 25 );

/* --- Mini cart drawer --------------------------------------------------- */

/**
 * Mini cart markup (also refreshed as a WooCommerce fragment).
 */
function aurex_store_minicart_html(): string {
	ob_start();
	echo '<div class="aurex-minicart__content">';
	woocommerce_mini_cart();
	echo '</div>';
	return (string) ob_get_clean();
}

/**
 * Refresh the drawer through cart fragments.
 *
 * @param array<string, string> $fragments Fragments.
 * @return array<string, string>
 */
function aurex_store_minicart_fragment( $fragments ) {
	$fragments['div.aurex-minicart__content'] = aurex_store_minicart_html();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'aurex_store_minicart_fragment' );

/**
 * Print the drawer once, in the footer.
 */
function aurex_store_minicart_drawer(): void {
	if ( is_cart() || is_checkout() ) {
		return;
	}
	?>
	<div class="aurex-minicart" id="aurex-minicart" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Shopping cart', 'aurex-store' ); ?>">
		<div class="aurex-minicart__backdrop" data-aurex-minicart-close></div>
		<aside class="aurex-minicart__panel">
			<div class="aurex-minicart__head">
				<h2><?php esc_html_e( 'Your cart', 'aurex-store' ); ?></h2>
				<button type="button" class="aurex-icon-button" data-aurex-minicart-close><span class="screen-reader-text"><?php esc_html_e( 'Close cart', 'aurex-store' ); ?></span>&times;</button>
			</div>
			<?php echo aurex_store_minicart_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce template output. ?>
		</aside>
	</div>
	<?php
}
add_action( 'wp_footer', 'aurex_store_minicart_drawer', 5 );

/* --- Honest demo-payment messaging ------------------------------------- */

/**
 * Notice above the payment methods.
 */
function aurex_store_checkout_demo_notice(): void {
	echo '<p class="aurex-demo-note">' . esc_html__( 'Demo store: orders are for demonstration only. No real payment is taken and nothing will be shipped. Never enter real card details here.', 'aurex-store' ) . '</p>';
}
add_action( 'woocommerce_review_order_before_payment', 'aurex_store_checkout_demo_notice' );

/**
 * Notice on the order confirmation page.
 *
 * @param int $order_id Order ID.
 */
function aurex_store_thankyou_demo_notice( $order_id ): void {
	unset( $order_id );
	echo '<p class="aurex-demo-note">' . esc_html__( 'This was a demo order. No payment was collected and no goods will be delivered.', 'aurex-store' ) . '</p>';
}
add_action( 'woocommerce_thankyou', 'aurex_store_thankyou_demo_notice', 5 );

/**
 * Pass script data (AJAX URL, nonces) to the theme scripts.
 */
function aurex_store_localize(): void {
	wp_localize_script(
		'aurex-navigation',
		'aurexStore',
		array(
			'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
			'wishlistNonce' => wp_create_nonce( 'aurex_wishlist' ),
			'i18n'          => array(
				'noResults' => __( 'No products found.', 'aurex-store' ),
				'viewAll'   => __( 'View all results', 'aurex-store' ),
				'add'       => __( 'Add to wishlist', 'aurex-store' ),
				'remove'    => __( 'Remove from wishlist', 'aurex-store' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aurex_store_localize', 20 );
