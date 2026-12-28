<?php
/**
 * Page template. Cart, checkout and account pages use a wider container.
 *
 * @package Aurex_Store
 */

get_header();

$aurex_wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<div class="aurex-container aurex-content<?php echo $aurex_wide ? ' aurex-content--wide' : ''; ?>">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/components/page-article', null, array( 'wide' => $aurex_wide ) );
	}
	?>
</div>
<?php
get_footer();
