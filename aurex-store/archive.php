<?php
/**
 * Archive template.
 *
 * @package Aurex_Store
 */

get_header();
?>
<div class="aurex-container aurex-content">
	<header class="aurex-archive-header">
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<div class="aurex-archive-description">', '</div>' ); ?>
	</header>
	<?php aurex_store_posts_loop(); ?>
</div>
<?php
get_footer();
