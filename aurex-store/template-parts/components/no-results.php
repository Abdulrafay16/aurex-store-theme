<?php
/**
 * Shown when a loop has no posts.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="aurex-no-results">
	<h2><?php esc_html_e( 'Nothing found', 'aurex-store' ); ?></h2>
	<p><?php echo esc_html( is_search() ? __( 'No results matched your search. Try different words.', 'aurex-store' ) : __( 'There is no content to show here yet.', 'aurex-store' ) ); ?></p>
	<?php get_search_form(); ?>
</section>
