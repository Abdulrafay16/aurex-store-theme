<?php
/**
 * Post card used by the blog index, archives and search results.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'aurex-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="aurex-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>
	<div class="aurex-card__body">
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="aurex-meta"><?php aurex_store_posted_on(); ?></p>
		<?php endif; ?>
		<h2 class="aurex-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="aurex-card__excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
