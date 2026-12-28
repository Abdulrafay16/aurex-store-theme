<?php
/**
 * Benefits / Trust strip (telex.pk-inspired): crisp white rounded container
 * card on the #F7F7FA canvas with circular black icon badges.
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
<section class="tx-section tx-benefits-section" aria-label="<?php esc_attr_e( 'Why shop with AUREX', 'aurex-store' ); ?>">
	<div class="aurex-container">
		<div class="tx-benefits" data-aurex-reveal>
			<ul class="tx-benefits__list">
				<?php foreach ( $aurex_items as $aurex_item ) : ?>
					<li class="tx-benefits__item">
						<span class="tx-benefits__icon"><?php echo aurex_store_icon( $aurex_item['icon'], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
						<div>
							<h2 class="tx-benefits__title"><?php echo esc_html( $aurex_item['title'] ); ?></h2>
							<?php if ( '' !== $aurex_item['text'] ) : ?>
								<p><?php echo esc_html( $aurex_item['text'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
