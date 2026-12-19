<?php
/**
 * Comments template.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="aurex-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="aurex-comments__title">
			<?php
			printf(
				/* translators: %s: number of comments. */
				esc_html( _n( '%s comment', '%s comments', (int) get_comments_number(), 'aurex-store' ) ),
				esc_html( number_format_i18n( (int) get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="aurex-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p><?php esc_html_e( 'Comments are closed.', 'aurex-store' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
