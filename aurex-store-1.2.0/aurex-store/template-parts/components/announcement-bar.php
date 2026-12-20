<?php
/**
 * Announcement bar. Text and link are editable in the Customizer.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_text = (string) aurex_store_mod( 'aurex_announcement_text' );

if ( ! aurex_store_mod( 'aurex_announcement_enabled' ) || '' === $aurex_text ) {
	return;
}

$aurex_link_text = (string) aurex_store_mod( 'aurex_announcement_link_text' );
$aurex_link_url  = (string) aurex_store_mod( 'aurex_announcement_link_url' );
?>
<div class="aurex-announcement">
	<div class="aurex-container">
		<p>
			<?php echo esc_html( $aurex_text ); ?>
			<?php if ( '' !== $aurex_link_text && '' !== $aurex_link_url ) : ?>
				<a href="<?php echo esc_url( $aurex_link_url ); ?>"><?php echo esc_html( $aurex_link_text ); ?></a>
			<?php endif; ?>
		</p>
	</div>
</div>
