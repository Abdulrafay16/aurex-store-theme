<?php
/**
 * Customizer settings: announcement bar, header, footer, contact and social.
 *
 * Homepage sections and promotional banners are added in Phase 3.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add one setting and its control.
 *
 * @param WP_Customize_Manager $manager  Customizer manager.
 * @param string               $id       Setting id.
 * @param string               $section  Section id.
 * @param string               $label    Control label.
 * @param string               $type     Control type.
 * @param string               $sanitize Sanitize callback.
 * @param string               $description Optional description.
 */
function aurex_store_add_control( WP_Customize_Manager $manager, string $id, string $section, string $label, string $type, string $sanitize, string $description = '' ): void {
	$defaults = aurex_store_defaults();

	$manager->add_setting(
		$id,
		array(
			'default'           => $defaults[ $id ] ?? '',
			'sanitize_callback' => $sanitize,
		)
	);
	$manager->add_control(
		$id,
		array(
			'section'     => $section,
			'label'       => $label,
			'type'        => $type,
			'description' => $description,
		)
	);
}

/**
 * Register Customizer sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function aurex_store_customize_register( $wp_customize ): void {
	$wp_customize->add_section(
		'aurex_header',
		array(
			'title'    => __( 'AUREX Header', 'aurex-store' ),
			'priority' => 30,
		)
	);
	aurex_store_add_control( $wp_customize, 'aurex_announcement_enabled', 'aurex_header', __( 'Show the announcement bar', 'aurex-store' ), 'checkbox', 'aurex_store_sanitize_checkbox' );
	aurex_store_add_control( $wp_customize, 'aurex_announcement_text', 'aurex_header', __( 'Announcement message', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_announcement_link_text', 'aurex_header', __( 'Announcement link text (optional)', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_announcement_link_url', 'aurex_header', __( 'Announcement link URL (optional)', 'aurex-store' ), 'url', 'aurex_store_sanitize_url' );
	aurex_store_add_control( $wp_customize, 'aurex_header_show_search', 'aurex_header', __( 'Show the search button', 'aurex-store' ), 'checkbox', 'aurex_store_sanitize_checkbox' );
	aurex_store_add_control( $wp_customize, 'aurex_header_show_account', 'aurex_header', __( 'Show the account link', 'aurex-store' ), 'checkbox', 'aurex_store_sanitize_checkbox' );

	$wp_customize->add_section(
		'aurex_footer',
		array(
			'title'    => __( 'AUREX Footer and Contact', 'aurex-store' ),
			'priority' => 120,
		)
	);
	aurex_store_add_control( $wp_customize, 'aurex_footer_description', 'aurex_footer', __( 'Short brand description', 'aurex-store' ), 'textarea', 'aurex_store_sanitize_textarea' );
	aurex_store_add_control( $wp_customize, 'aurex_footer_copyright', 'aurex_footer', __( 'Copyright text', 'aurex-store' ), 'text', 'aurex_store_sanitize_text', __( 'Leave empty to use "(c) year AUREX. All rights reserved."', 'aurex-store' ) );
	aurex_store_add_control( $wp_customize, 'aurex_footer_note', 'aurex_footer', __( 'Footer note', 'aurex-store' ), 'textarea', 'aurex_store_sanitize_textarea' );
	aurex_store_add_control( $wp_customize, 'aurex_contact_email', 'aurex_footer', __( 'Contact email', 'aurex-store' ), 'email', 'sanitize_email' );
	aurex_store_add_control( $wp_customize, 'aurex_contact_phone', 'aurex_footer', __( 'Contact phone', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_contact_whatsapp', 'aurex_footer', __( 'WhatsApp number (digits with country code, e.g. 923001234567)', 'aurex-store' ), 'text', 'aurex_store_sanitize_text' );
	aurex_store_add_control( $wp_customize, 'aurex_contact_address', 'aurex_footer', __( 'Contact address', 'aurex-store' ), 'textarea', 'aurex_store_sanitize_textarea' );

	$networks = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'youtube'   => 'YouTube',
	);

	foreach ( $networks as $key => $label ) {
		aurex_store_add_control(
			$wp_customize,
			'aurex_social_' . $key,
			'aurex_footer',
			/* translators: %s: social network name. */
			sprintf( __( '%s URL', 'aurex-store' ), $label ),
			'url',
			'aurex_store_sanitize_url',
			__( 'Leave empty to show an inactive placeholder icon.', 'aurex-store' )
		);
	}
}
add_action( 'customize_register', 'aurex_store_customize_register' );
