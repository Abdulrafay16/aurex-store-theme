<?php
/**
 * Newsletter section. Visual only: the controls are disabled and nothing is
 * collected, sent or stored. The note under the form says so.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_title = (string) aurex_store_mod( 'aurex_home_news_title' );
$aurex_text  = (string) aurex_store_mod( 'aurex_home_news_text' );
$aurex_note  = (string) aurex_store_mod( 'aurex_home_news_note' );

if ( '' === $aurex_title ) {
	return;
}
?>
<section class="aurex-section aurex-newsletter-section" aria-labelledby="aurex-newsletter-title">
	<div class="aurex-container">
		<div class="aurex-newsletter">
			<div class="aurex-newsletter__text">
				<h2 id="aurex-newsletter-title"><?php echo esc_html( $aurex_title ); ?></h2>
				<?php if ( '' !== $aurex_text ) : ?>
					<p><?php echo esc_html( $aurex_text ); ?></p>
				<?php endif; ?>
			</div>
			<div class="aurex-newsletter__form-wrap">
				<div class="aurex-newsletter__form" role="group" aria-label="<?php esc_attr_e( 'Newsletter signup (not active)', 'aurex-store' ); ?>">
					<label class="screen-reader-text" for="aurex-newsletter-email"><?php esc_html_e( 'Email address', 'aurex-store' ); ?></label>
					<input type="email" id="aurex-newsletter-email" placeholder="<?php esc_attr_e( 'Your email address', 'aurex-store' ); ?>" disabled>
					<button type="button" class="aurex-button" disabled><?php esc_html_e( 'Subscribe', 'aurex-store' ); ?></button>
				</div>
				<?php if ( '' !== $aurex_note ) : ?>
					<p class="aurex-newsletter__note"><?php echo esc_html( $aurex_note ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
