<?php
/**
 * Theme header: telex.pk-inspired dual-row header (black top utility bar with
 * logo, location, wide white search bar, account/orders/wishlist/cart + crisp
 * white secondary category navigation bar).
 *
 * AUREX v2.2 fix: the mobile/all-categories navigation drawer and its backdrop
 * are rendered OUTSIDE <header> (direct children of <body>) so sticky header
 * stacking contexts, backdrop-filter, or overflow rules can NEVER clip them.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_is_store = aurex_store_is_woocommerce_active();
$aurex_cats     = $aurex_is_store ? get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'number'     => 12,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
) : array();
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="aurex-skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'aurex-store' ); ?></a>

<?php get_template_part( 'template-parts/components/announcement-bar' ); ?>

<header class="aurex-header tx-header" id="aurex-header">
	<!-- Row 1: Black Marketplace Top Bar -->
	<div class="tx-header__top">
		<div class="aurex-container tx-header__top-inner">
			<button
				class="aurex-menu-toggle tx-menu-toggle"
				type="button"
				aria-expanded="false"
				aria-controls="aurex-primary-navigation"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'aurex-store' ); ?>"
				data-aurex-nav-toggle
			>
				<span class="aurex-menu-toggle__lines" aria-hidden="true"></span>
			</button>

			<div class="aurex-header__brand tx-header__brand">
				<?php aurex_store_site_identity( 'aurex-brand tx-brand' ); ?>
			</div>

			<div class="tx-deliver" aria-label="<?php esc_attr_e( 'Delivery location', 'aurex-store' ); ?>">
				<?php echo aurex_store_icon( 'pin', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
				<span class="tx-deliver__text">
					<small><?php esc_html_e( 'Deliver to', 'aurex-store' ); ?></small>
					<strong><?php esc_html_e( 'Pakistan', 'aurex-store' ); ?></strong>
				</span>
			</div>

			<?php if ( aurex_store_mod( 'aurex_header_show_search' ) ) : ?>
				<div class="tx-search tx-search--desktop">
					<?php get_search_form( array( 'aria_label' => __( 'What are you looking for?', 'aurex-store' ) ) ); ?>
					<div class="aurex-suggest tx-suggest" id="aurex-suggest" role="listbox" aria-label="<?php esc_attr_e( 'Search suggestions', 'aurex-store' ); ?>" hidden></div>
				</div>
			<?php endif; ?>

			<div class="aurex-header__actions tx-header__actions">
				<?php if ( aurex_store_mod( 'aurex_header_show_account' ) ) : ?>
					<a class="tx-action-link" href="<?php echo esc_url( aurex_store_account_url() ); ?>" aria-label="<?php echo esc_attr( is_user_logged_in() ? __( 'My account', 'aurex-store' ) : __( 'Log in or register', 'aurex-store' ) ); ?>">
						<span class="tx-action-label"><?php echo esc_html( is_user_logged_in() ? __( 'Account', 'aurex-store' ) : __( 'Log in', 'aurex-store' ) ); ?></span>
						<?php echo aurex_store_icon( 'user', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
					</a>
				<?php endif; ?>

				<?php if ( $aurex_is_store ) : ?>
					<a class="tx-action-link tx-action-link--hide-mobile" href="<?php echo esc_url( aurex_store_find_page_url( array( 'track-order' ) ) ?: aurex_store_account_url() ); ?>">
						<span class="tx-action-label"><?php esc_html_e( 'Orders', 'aurex-store' ); ?></span>
						<?php echo aurex_store_icon( 'box', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
					</a>
					<?php aurex_store_wishlist_header_link(); ?>
				<?php endif; ?>

				<?php aurex_store_cart_link(); ?>
			</div>
		</div>

		<?php if ( aurex_store_mod( 'aurex_header_show_search' ) ) : ?>
			<!-- Mobile persistent full-width search bar -->
			<div class="tx-search-mobile-wrap">
				<div class="aurex-container">
					<?php get_search_form( array( 'aria_label' => __( 'Search the store', 'aurex-store' ) ) ); ?>
				</div>
			</div>
		<?php endif; ?>
	</div>

	<!-- Row 2: Crisp White Category Nav Strip -->
	<div class="tx-header__subnav">
		<div class="aurex-container tx-header__subnav-inner">
			<button
				class="tx-all-cats"
				type="button"
				aria-expanded="false"
				aria-controls="aurex-primary-navigation"
				data-aurex-nav-toggle
			>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
				<span><?php esc_html_e( 'ALL CATEGORIES', 'aurex-store' ); ?></span>
			</button>

			<div class="tx-subnav-cats" aria-label="<?php esc_attr_e( 'Quick categories', 'aurex-store' ); ?>">
				<?php if ( ! is_wp_error( $aurex_cats ) && $aurex_cats ) : ?>
					<?php foreach ( $aurex_cats as $aurex_cat ) : ?>
						<a class="tx-subnav-cat" href="<?php echo esc_url( get_term_link( $aurex_cat ) ); ?>"><?php echo esc_html( $aurex_cat->name ); ?></a>
					<?php endforeach; ?>
				<?php else : ?>
					<a class="tx-subnav-cat" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'Shop All', 'aurex-store' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>

<!-- Navigation drawer & backdrop intentionally rendered OUTSIDE <header> so fixed
     positioning is always relative to the viewport, never clipped by sticky header. -->
<div class="tx-nav-backdrop" data-aurex-nav-close aria-hidden="true"></div>
<nav
	id="aurex-primary-navigation"
	class="aurex-navigation tx-navigation"
	role="dialog"
	aria-modal="true"
	aria-hidden="true"
	aria-label="<?php esc_attr_e( 'Store navigation and categories', 'aurex-store' ); ?>"
>
	<div class="tx-drawer-head">
		<strong class="tx-drawer-title"><?php esc_html_e( 'Menu & Categories', 'aurex-store' ); ?></strong>
		<button
			type="button"
			class="tx-drawer-close"
			data-aurex-nav-close
			aria-label="<?php esc_attr_e( 'Close navigation menu', 'aurex-store' ); ?>"
		>&times;</button>
	</div>

	<div class="tx-drawer-body">
		<?php if ( aurex_store_mod( 'aurex_header_show_account' ) || $aurex_is_store ) : ?>
			<div class="tx-drawer-quick">
				<a href="<?php echo esc_url( aurex_store_account_url() ); ?>">
					<?php echo aurex_store_icon( 'user', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
					<span><?php echo esc_html( is_user_logged_in() ? __( 'My Account', 'aurex-store' ) : __( 'Log in', 'aurex-store' ) ); ?></span>
				</a>
				<?php if ( $aurex_is_store ) : ?>
					<a href="<?php echo esc_url( aurex_store_find_page_url( array( 'wishlist' ) ) ?: aurex_store_account_url() ); ?>">
						<?php echo aurex_store_icon( 'heart', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
						<span><?php esc_html_e( 'Wishlist', 'aurex-store' ); ?></span>
					</a>
					<a href="<?php echo esc_url( wc_get_cart_url() ); ?>">
						<?php echo aurex_store_icon( 'bag', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
						<span><?php esc_html_e( 'Cart', 'aurex-store' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="tx-drawer-section">
			<p class="tx-drawer-label"><?php esc_html_e( 'Menu', 'aurex-store' ); ?></p>
			<?php aurex_store_menu( 'primary', 'aurex-navigation__list', 2, 'aurex-primary-menu' ); ?>
		</div>

		<?php if ( ! is_wp_error( $aurex_cats ) && $aurex_cats ) : ?>
			<div class="tx-drawer-section">
				<p class="tx-drawer-label"><?php esc_html_e( 'Shop by Category', 'aurex-store' ); ?></p>
				<ul class="tx-drawer-cats">
					<li><a href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'All Products', 'aurex-store' ); ?></a></li>
					<?php foreach ( $aurex_cats as $aurex_cat ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $aurex_cat ) ); ?>"><?php echo esc_html( $aurex_cat->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( $aurex_is_store ) : ?>
			<div class="tx-drawer-section tx-drawer-footer">
				<a class="tx-drawer-track" href="<?php echo esc_url( aurex_store_find_page_url( array( 'track-order' ) ) ?: aurex_store_account_url() ); ?>">
					<?php echo aurex_store_icon( 'box', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
					<span><?php esc_html_e( 'Track Your Order', 'aurex-store' ); ?></span>
				</a>
			</div>
		<?php endif; ?>
	</div>
</nav>

<main id="primary" class="aurex-main">
