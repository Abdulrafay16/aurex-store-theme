<?php
/**
 * Front page template.
 *
 * Phase 2 baseline: shows the page content when a static front page is set,
 * or the latest posts otherwise. The premium homepage sections are built in
 * Phase 3 and will replace this body.
 *
 * @package Aurex_Store
 */

get_header();
?>
<div class="aurex-container aurex-content">
	<?php
	if ( is_page() ) {
		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/components/page-article' );
		}
	} else {
		echo '<h1 class="screen-reader-text">' . esc_html( get_bloginfo( 'name' ) ) . '</h1>';
		aurex_store_posts_loop();
	}
	?>
</div>
<?php
get_footer();
