<?php
/**
 * Brand story. Heading and text are editable in the Customizer.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_title = (string) aurex_store_mod( 'aurex_home_story_title' );
$aurex_text  = (string) aurex_store_mod( 'aurex_home_story_text' );

if ( '' === $aurex_title && '' === $aurex_text ) {
	return;
}

$aurex_about = aurex_store_find_page_url( array( 'about-us', 'about' ) );
?>
<section class="aurex-section aurex-story" id="aurex-story" aria-labelledby="aurex-story-title">
	<div class="aurex-container aurex-story__inner">
		<h2 id="aurex-story-title" class="aurex-story__title"><?php echo esc_html( $aurex_title ); ?></h2>
		<div class="aurex-story__body">
			<?php if ( '' !== $aurex_text ) : ?>
				<p class="aurex-lead"><?php echo esc_html( $aurex_text ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $aurex_about ) : ?>
				<a class="aurex-text-link" href="<?php echo esc_url( $aurex_about ); ?>"><?php esc_html_e( 'About AUREX', 'aurex-store' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
