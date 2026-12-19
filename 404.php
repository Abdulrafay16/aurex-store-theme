<?php
/**
 * 404 template.
 *
 * @package Aurex_Store
 */

get_header();
?>
<div class="aurex-container aurex-content aurex-not-found">
	<h1><?php esc_html_e( 'This page could not be found', 'aurex-store' ); ?></h1>
	<p><?php esc_html_e( 'The page may have moved, or the address may be incorrect. Try a search or go back to the homepage.', 'aurex-store' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="aurex-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'aurex-store' ); ?></a></p>
</div>
<?php
get_footer();
