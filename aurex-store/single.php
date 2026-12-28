<?php
/**
 * Single post template.
 *
 * @package Aurex_Store
 */

get_header();
?>
<div class="aurex-container aurex-content aurex-content--narrow">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'aurex-entry' ); ?>>
			<header class="aurex-entry__header">
				<p class="aurex-meta"><?php aurex_store_posted_on(); ?></p>
				<h1 class="aurex-entry__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="aurex-entry__image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="aurex-entry__content"><?php the_content(); ?></div>
		</article>

		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="screen-reader-text">' . esc_html__( 'Previous post:', 'aurex-store' ) . '</span> %title',
				'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next post:', 'aurex-store' ) . '</span> %title',
			)
		);

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
