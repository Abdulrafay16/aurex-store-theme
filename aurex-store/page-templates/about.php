<?php
/**
 * Template Name: About Us
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="aurex-container aurex-page">
	<header class="aurex-page__head">
		<h1><?php esc_html_e( 'About AUREX', 'aurex-store' ); ?></h1>
		<p><?php esc_html_e( 'A demonstration electronics brand built to show a complete WordPress and WooCommerce store.', 'aurex-store' ); ?></p>
	</header>
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="entry-content aurex-prose"><?php the_content(); ?></div>
	<?php endwhile; ?>
	<div class="aurex-cards">
		<div class="aurex-card"><h2><?php esc_html_e( 'Clear product information', 'aurex-store' ); ?></h2><p><?php esc_html_e( 'Every product page lists features, specifications, stock and price in PKR.', 'aurex-store' ); ?></p></div>
		<div class="aurex-card"><h2><?php esc_html_e( 'A real shopping flow', 'aurex-store' ); ?></h2><p><?php esc_html_e( 'Search, filter, wishlist, cart, checkout and customer accounts all run on WooCommerce.', 'aurex-store' ); ?></p></div>
		<div class="aurex-card"><h2><?php esc_html_e( 'Honest by design', 'aurex-store' ); ?></h2><p><?php esc_html_e( 'This is a portfolio project. No real payments are taken and no goods are shipped.', 'aurex-store' ); ?></p></div>
	</div>
</div>
<?php
get_footer();
