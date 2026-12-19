<?php
/**
 * Single page article. Pass $args['wide'] = true for cart/checkout/account.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurex_wide = ! empty( $args['wide'] );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'aurex-entry aurex-entry--page' ); ?>>
	<header class="aurex-entry__header">
		<h1 class="aurex-entry__title"><?php the_title(); ?></h1>
	</header>
	<div class="aurex-entry__content<?php echo $aurex_wide ? ' aurex-entry__content--wide' : ''; ?>">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="aurex-page-links" aria-label="' . esc_attr__( 'Page parts', 'aurex-store' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>
</article>
