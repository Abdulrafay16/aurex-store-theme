<?php
/**
 * Theme header: announcement bar, sticky header and the opening <main>.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_is_store = aurex_store_is_woocommerce_active();
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="aurex-skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'aurex-store' ); ?></a>

<?php get_template_part( 'template-parts/components/announcement-bar' ); ?>

<header class="aurex-header" id="aurex-header">
	<div class="aurex-container aurex-header__inner">
		<button class="aurex-menu-toggle" type="button" aria-expanded="false" aria-controls="aurex-primary-navigation" data-aurex-nav-toggle>
			<span class="aurex-menu-toggle__lines" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'aurex-store' ); ?></span>
		</button>

		<div class="aurex-header__brand">
			<?php aurex_store_site_identity(); ?>
		</div>

		<nav id="aurex-primary-navigation" class="aurex-navigation" aria-label="<?php esc_attr_e( 'Primary', 'aurex-store' ); ?>">
			<?php aurex_store_menu( 'primary', 'aurex-navigation__list', 2, 'aurex-primary-menu' ); ?>
		</nav>

		<div class="aurex-header__actions">
			<?php if ( aurex_store_mod( 'aurex_header_show_search' ) ) : ?>
				<button class="aurex-icon-button aurex-search-toggle" type="button" aria-expanded="false" aria-controls="aurex-search-panel" data-aurex-search-toggle>
					<span class="screen-reader-text"><?php esc_html_e( 'Search', 'aurex-store' ); ?></span>
					<?php echo aurex_store_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG. ?>
				</button>
			<?php endif; ?>

			<?php if ( aurex_store_mod( 'aurex_header_show_account' ) ) : ?>
				<a class="aurex-icon-button" href="<?php echo esc_url( aurex_store_account_url() ); ?>">
					<span class="screen-reader-text"><?php echo esc_html( is_user_logged_in() ? __( 'My account', 'aurex-store' ) : __( 'Log in or register', 'aurex-store' ) ); ?></span>
					<?php echo aurex_store_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG. ?>
				</a>
			<?php endif; ?>

			<?php aurex_store_cart_link(); ?>
		</div>
	</div>

	<?php if ( aurex_store_mod( 'aurex_header_show_search' ) ) : ?>
		<div id="aurex-search-panel" class="aurex-search-panel">
			<div class="aurex-container">
				<?php get_search_form( array( 'aria_label' => __( 'Search the store', 'aurex-store' ) ) ); ?>
			</div>
		</div>
	<?php endif; ?>
</header>

<main id="primary" class="aurex-main">
