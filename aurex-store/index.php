<?php
/**
 * Main fallback template (blog index).
 *
 * @package Aurex_Store
 */

get_header();
?>
<div class="aurex-container aurex-content">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<header class="aurex-archive-header">
			<h1><?php single_post_title(); ?></h1>
		</header>
	<?php endif; ?>
	<?php aurex_store_posts_loop(); ?>
</div>
<?php
get_footer();
