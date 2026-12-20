<?php
/**
 * Shop by category. Categories, links, counts and images come from WooCommerce.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_terms = aurex_store_get_home_categories( 5 );

if ( ! $aurex_terms ) {
	aurex_store_home_hint( __( 'Add product categories with products to show them here.', 'aurex-store' ) );
	return;
}

$aurex_bento = 5 === count( $aurex_terms );
?>
<section class="aurex-section aurex-categories-section" id="aurex-categories" aria-labelledby="aurex-categories-title">
	<div class="aurex-container">
		<div class="aurex-section-head">
			<h2 id="aurex-categories-title"><?php esc_html_e( 'Shop by category', 'aurex-store' ); ?></h2>
			<a class="aurex-text-link" href="<?php echo esc_url( aurex_store_shop_url() ); ?>"><?php esc_html_e( 'View all products', 'aurex-store' ); ?></a>
		</div>
		<ul class="aurex-categories<?php echo $aurex_bento ? ' aurex-categories--bento' : ''; ?>">
			<?php foreach ( $aurex_terms as $aurex_index => $aurex_term ) : ?>
				<?php
				$aurex_link  = get_term_link( $aurex_term );
				$aurex_thumb = (int) get_term_meta( $aurex_term->term_id, 'thumbnail_id', true );
				$aurex_size  = ( $aurex_bento && 0 === $aurex_index ) ? 'woocommerce_single' : 'woocommerce_thumbnail';
				if ( is_wp_error( $aurex_link ) ) {
					continue;
				}
				?>
				<li class="aurex-categories__item">
					<a class="aurex-category" href="<?php echo esc_url( $aurex_link ); ?>">
						<?php if ( $aurex_thumb && wp_attachment_is_image( $aurex_thumb ) ) : ?>
							<?php echo wp_get_attachment_image( $aurex_thumb, $aurex_size, false, array( 'class' => 'aurex-category__image', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>
						<?php endif; ?>
						<span class="aurex-category__name"><?php echo esc_html( $aurex_term->name ); ?></span>
						<span class="aurex-category__count">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %s: number of products. */
									_n( '%s product', '%s products', (int) $aurex_term->count, 'aurex-store' ),
									number_format_i18n( (int) $aurex_term->count )
								)
							);
							?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
