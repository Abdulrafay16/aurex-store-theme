<?php
/**
 * Trust indicators. Text is editable and defaults to plain facts about the site.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_icons = array( 1 => 'shield', 2 => 'box', 3 => 'chat', 4 => 'file' );
$aurex_items = array();

foreach ( $aurex_icons as $aurex_i => $aurex_icon ) {
	$aurex_item_title = (string) aurex_store_mod( "aurex_home_trust{$aurex_i}_title" );
	if ( '' !== $aurex_item_title ) {
		$aurex_items[] = array(
			'icon'  => $aurex_icon,
			'title' => $aurex_item_title,
			'text'  => (string) aurex_store_mod( "aurex_home_trust{$aurex_i}_text" ),
		);
	}
}

if ( ! $aurex_items ) {
	return;
}
?>
<section class="aurex-trust" aria-label="<?php esc_attr_e( 'Why shop with AUREX', 'aurex-store' ); ?>">
	<div class="aurex-container">
		<ul class="aurex-trust__list">
			<?php foreach ( $aurex_items as $aurex_item ) : ?>
				<li class="aurex-trust__item">
					<span class="aurex-trust__icon"><?php echo aurex_store_icon( $aurex_item['icon'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG. ?></span>
					<div>
						<h2 class="aurex-trust__title"><?php echo esc_html( $aurex_item['title'] ); ?></h2>
						<?php if ( '' !== $aurex_item['text'] ) : ?>
							<p><?php echo esc_html( $aurex_item['text'] ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
