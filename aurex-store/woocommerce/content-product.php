<?php
/**
 * Product loop item: reuses the theme product card so the shop grid, search
 * results and the homepage all look identical.
 *
 * Based on WooCommerce template content-product.php (version 9.4.0).
 *
 * @package Aurex_Store
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

echo '<li class="aurex-loop-item">';
get_template_part( 'template-parts/products/product-card', null, array( 'product' => $product ) );
echo '</li>';
