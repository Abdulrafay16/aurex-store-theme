<?php
/**
 * Theme footer: telex.pk-inspired sleek black footer with columns, outlined
 * category pills, social links and payment badges. (Oversized AUREX watermark removed.)
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_copyright   = trim( (string) aurex_store_mod( 'aurex_footer_copyright' ) );
$aurex_note        = trim( (string) aurex_store_mod( 'aurex_footer_note' ) );
$aurex_description = trim( (string) aurex_store_mod( 'aurex_footer_description' ) );
$aurex_cats        = aurex_store_is_woocommerce_active() ? get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'number'     => 16,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
) : array();
?>
</main>

<footer class="aurex-footer tx-footer">
	<div class="aurex-container">
		<div class="aurex-footer__grid tx-footer__grid">
			<div class="aurex-footer__brand">
				<?php aurex_store_site_identity( 'aurex-brand aurex-brand--footer tx-brand' ); ?>
				<?php if ( '' !== $aurex_description ) : ?>
					<p class="tx-footer__desc"><?php echo esc_html( $aurex_description ); ?></p>
				<?php endif; ?>
				<?php aurex_store_contact_details(); ?>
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

			<div class="tx-footer__social-col">
				<h2><?php esc_html_e( 'Connect with us', 'aurex-store' ); ?></h2>
				<?php aurex_store_social_links(); ?>
			</div>
		</div>

		<?php if ( ! is_wp_error( $aurex_cats ) && $aurex_cats ) : ?>
			<div class="tx-footer__pills">
				<span class="tx-footer__pills-label"><?php esc_html_e( 'Shop by Category', 'aurex-store' ); ?></span>
				<div class="tx-footer__chips">
					<?php foreach ( $aurex_cats as $aurex_cat ) : ?>
						<a class="tx-footer__chip" href="<?php echo esc_url( get_term_link( $aurex_cat ) ); ?>"><?php echo esc_html( $aurex_cat->name ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="aurex-footer__bottom tx-footer__bottom">
			<div class="tx-footer__copy">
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

			<ul class="tx-payments" aria-label="<?php esc_attr_e( 'Supported payment methods', 'aurex-store' ); ?>">
				<li class="tx-pay">COD</li>
				<li class="tx-pay">Bank Transfer</li>
				<li class="tx-pay tx-pay--ep">easypaisa</li>
				<li class="tx-pay tx-pay--jc">JazzCash</li>
				<li class="tx-pay tx-pay--visa">VISA</li>
				<li class="tx-pay tx-pay--mc">Mastercard</li>
			</ul>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
