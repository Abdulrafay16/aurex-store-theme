<?php
/**
 * Theme footer: brand, menus, contact, social links and legal line.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_copyright = trim( (string) aurex_store_mod( 'aurex_footer_copyright' ) );
$aurex_note      = trim( (string) aurex_store_mod( 'aurex_footer_note' ) );
?>
</main>

<footer class="aurex-footer">
	<div class="aurex-container">
		<div class="aurex-footer__grid">
			<div class="aurex-footer__brand">
				<?php aurex_store_site_identity( 'aurex-brand aurex-brand--footer' ); ?>
				<?php $aurex_description = trim( (string) aurex_store_mod( 'aurex_footer_description' ) ); ?>
				<?php if ( '' !== $aurex_description ) : ?>
					<p><?php echo esc_html( $aurex_description ); ?></p>
				<?php endif; ?>
				<?php aurex_store_contact_details(); ?>
				<?php aurex_store_social_links(); ?>
			</div>

			<?php if ( aurex_store_menu_has_items( 'footer' ) ) : ?>
				<nav class="aurex-footer__links" aria-labelledby="aurex-footer-explore">
					<h2 id="aurex-footer-explore"><?php esc_html_e( 'Explore', 'aurex-store' ); ?></h2>
					<?php aurex_store_menu( 'footer', 'aurex-footer__menu' ); ?>
				</nav>
			<?php endif; ?>

			<?php if ( aurex_store_menu_has_items( 'support' ) ) : ?>
				<nav class="aurex-footer__links" aria-labelledby="aurex-footer-care">
					<h2 id="aurex-footer-care"><?php esc_html_e( 'Customer care', 'aurex-store' ); ?></h2>
					<?php aurex_store_menu( 'support', 'aurex-footer__menu' ); ?>
				</nav>
			<?php endif; ?>
		</div>

		<div class="aurex-footer__bottom">
			<p>
				<?php
				if ( '' !== $aurex_copyright ) {
					echo esc_html( $aurex_copyright );
				} else {
					printf(
						/* translators: %s: current year. */
						esc_html__( '© %s AUREX. All rights reserved.', 'aurex-store' ),
						esc_html( wp_date( 'Y' ) )
					);
				}
				?>
			</p>
			<?php if ( '' !== $aurex_note ) : ?>
				<p class="aurex-footer__note"><?php echo esc_html( $aurex_note ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="aurex-footer__mark" aria-hidden="true">AUREX</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
