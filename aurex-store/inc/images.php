<?php
/**
 * Image helpers for hosts without Imagick (GD only).
 *
 * WordPress chooses the available image editor on its own, so no Imagick
 * code is used. WebP is optional. WordPress default image sizes are left
 * untouched until image generation has been tested on the live host.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check whether the WordPress image editor can handle a MIME type.
 *
 * @param string $mime_type Image MIME type.
 */
function aurex_store_can_edit_image( $mime_type ): bool {
	if ( ! function_exists( 'wp_image_editor_supports' ) ) {
		return false;
	}

	return wp_image_editor_supports( array( 'mime_type' => sanitize_mime_type( (string) $mime_type ) ) );
}

/**
 * Add an admin-only image and environment report to Tools > Site Health > Info.
 * This replaces public diagnostic files such as phpinfo.php.
 *
 * @param array<string, mixed> $info Site Health debug information.
 * @return array<string, mixed>
 */
function aurex_store_site_health_info( array $info ): array {
	$yes = __( 'Yes', 'aurex-store' );
	$no  = __( 'No', 'aurex-store' );

	$info['aurex-store'] = array(
		'label'  => __( 'AUREX Store theme', 'aurex-store' ),
		'fields' => array(
			'version'     => array(
				'label' => __( 'Theme version', 'aurex-store' ),
				'value' => AUREX_STORE_VERSION,
			),
			'gd'          => array(
				'label' => __( 'GD extension loaded', 'aurex-store' ),
				'value' => extension_loaded( 'gd' ) ? $yes : $no,
			),
			'imagick'     => array(
				'label' => __( 'Imagick extension loaded', 'aurex-store' ),
				'value' => extension_loaded( 'imagick' ) ? $yes : $no,
			),
			'jpeg'        => array(
				'label' => __( 'Can create JPEG images', 'aurex-store' ),
				'value' => aurex_store_can_edit_image( 'image/jpeg' ) ? $yes : $no,
			),
			'png'         => array(
				'label' => __( 'Can create PNG images', 'aurex-store' ),
				'value' => aurex_store_can_edit_image( 'image/png' ) ? $yes : $no,
			),
			'webp'        => array(
				'label' => __( 'Can create WebP images (optional)', 'aurex-store' ),
				'value' => aurex_store_can_edit_image( 'image/webp' ) ? $yes : $no,
			),
			'woocommerce' => array(
				'label' => __( 'WooCommerce active', 'aurex-store' ),
				'value' => aurex_store_is_woocommerce_active() ? $yes : $no,
			),
		),
	);

	return $info;
}
add_filter( 'debug_information', 'aurex_store_site_health_info' );
