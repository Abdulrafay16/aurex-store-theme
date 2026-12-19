<?php
/**
 * Search results template.
 *
 * @package Aurex_Store
 */

get_header();
?>
<div class="aurex-container aurex-content">
	<header class="aurex-archive-header">
		<h1>
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search results for "%s"', 'aurex-store' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<?php get_search_form(); ?>
	</header>
	<?php aurex_store_posts_loop(); ?>
</div>
<?php
get_footer();
