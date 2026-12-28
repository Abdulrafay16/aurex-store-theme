<?php
/**
 * Shared template helpers.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether WooCommerce is active.
 */
function aurex_store_is_woocommerce_active(): bool {
	return class_exists( 'WooCommerce' );
}

/**
 * Default values for the theme's Customizer settings.
 *
 * @return array<string, mixed>
 */
function aurex_store_defaults(): array {
	$defaults = array(
		'aurex_announcement_enabled'   => true,
		'aurex_announcement_text'      => __( 'Technology That Moves You Forward.', 'aurex-store' ),
		'aurex_announcement_link_text' => '',
		'aurex_announcement_link_url'  => '',
		'aurex_header_show_search'     => true,
		'aurex_header_show_account'    => true,
		'aurex_footer_description'     => __( 'Premium electronics and everyday technology: audio, wearables, mobile accessories, speakers and computing.', 'aurex-store' ),
		'aurex_footer_copyright'       => '',
		'aurex_footer_note'            => __( 'AUREX is a demonstration store. Products and offers shown are for portfolio purposes.', 'aurex-store' ),
		'aurex_contact_email'          => '',
		'aurex_contact_phone'          => '',
		'aurex_contact_address'        => '',
		'aurex_contact_whatsapp'       => '',
		'aurex_social_facebook'        => '',
		'aurex_social_instagram'       => '',
		'aurex_social_x'               => '',
		'aurex_social_youtube'         => '',
	);

	/**
	 * Lets feature modules (for example the homepage) add their own defaults.
	 *
	 * @param array<string, mixed> $defaults Default values keyed by setting id.
	 */
	return apply_filters( 'aurex_store_defaults', $defaults );
}

/**
 * Read a theme modification with the theme default as fallback.
 *
 * @param string $key Setting id.
 * @return mixed
 */
function aurex_store_mod( string $key ) {
	$defaults = aurex_store_defaults();

	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

/**
 * Return an inline SVG icon. All markup here is static and trusted.
 */
function aurex_store_icon( string $name, int $size = 22 ): string {
	$paths = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6"/>',
		'bag'       => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'heart'     => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>',
		'whatsapp'  => '<path d="M4 20l1.2-4A8 8 0 1 1 8.2 19L4 20Z"/><path d="M9 9c0 3 3 6 6 6l1-1.5-2-1-1 .7c-1-.4-2-1.4-2.3-2.4l.8-1-1-2L9 9Z"/>',
		'close'     => '<path d="m6 6 12 12M18 6 6 18"/>',
		'shield'    => '<path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
		'box'       => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
		'chat'      => '<path d="M5 5h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-8l-4 3v-3H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/>',
		'file'      => '<path d="M7 3h7l5 5v13H7V3Z"/><path d="M14 3v5h5M10 13h6M10 17h6"/>',
		'chevron'   => '<path d="m6 9 6 6 6-6"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7.5 8 5.5 8-5.5"/>',
		'phone'     => '<path d="M6.5 4h3l1.5 4-2 1.5a11 11 0 0 0 5.5 5.5L16 13l4 1.5v3a2 2 0 0 1-2 2A14 14 0 0 1 4.5 6a2 2 0 0 1 2-2Z"/>',
		'pin'       => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5c0-.3.2-.5.5-.5Z"/>',
		'instagram' => '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r=".6"/>',
		'x'         => '<path d="M4 4h4.5L20 20h-4.5L4 4Z"/><path d="M19.5 4 13 10.8M4.5 20 11 13.2"/>',
		'youtube'   => '<rect x="3" y="6" width="18" height="12" rx="4"/><path d="m10 9.5 5 2.5-5 2.5v-5Z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="aurex-icon aurex-icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		$size,
		$paths[ $name ]
	);
}

/**
 * Print the brand: the custom logo when set, otherwise the AUREX wordmark.
 */
function aurex_store_site_identity( string $class = 'aurex-brand' ): void {
	if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	printf(
		'<a class="%1$s" href="%2$s" rel="home" aria-label="%3$s"><span class="aurex-brand__name" aria-hidden="true">AURE<span class="tx-brand-x">X</span></span></a>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		esc_attr__( 'AUREX, home page', 'aurex-store' )
	);
}

/**
 * Replace the default search form. Searches products when WooCommerce is on.
 *
 * @param string               $form Default markup.
 * @param array<string, mixed> $args Search form arguments.
 */
function aurex_store_search_form( $form, $args = array() ): string {
	$id          = wp_unique_id( 'aurex-search-' );
	$is_store    = aurex_store_is_woocommerce_active();
	$placeholder = $is_store ? __( 'What are you looking for?', 'aurex-store' ) : __( 'Search', 'aurex-store' );
	$label       = ! empty( $args['aria_label'] ) ? (string) $args['aria_label'] : __( 'Site search', 'aurex-store' );

	$html  = '<form role="search" method="get" class="aurex-search-form" action="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $label ) . '">';
	$html .= '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Search for:', 'aurex-store' ) . '</label>';
	$html .= '<input type="search" id="' . esc_attr( $id ) . '" class="aurex-search-form__field" name="s" value="' . esc_attr( get_search_query() ) . '" placeholder="' . esc_attr( $placeholder ) . '" autocomplete="off">';
	if ( $is_store ) {
		$html .= '<input type="hidden" name="post_type" value="product">';
	}
	$html .= '<button type="submit" class="aurex-search-form__submit"><span class="screen-reader-text">' . esc_html__( 'Search', 'aurex-store' ) . '</span>' . aurex_store_icon( 'search', 20 ) . '</button>';
	$html .= '</form>';

	return $html;
}
add_filter( 'get_search_form', 'aurex_store_search_form', 10, 2 );

/**
 * URL for the account link.
 */
function aurex_store_account_url(): string {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'myaccount' );
		if ( $url ) {
			return $url;
		}
	}

	return is_user_logged_in() ? admin_url( 'profile.php' ) : wp_login_url();
}

/**
 * Current WooCommerce cart item count (0 when WooCommerce is absent).
 */
function aurex_store_cart_count(): int {
	if ( ! function_exists( 'WC' ) || ! WC() || empty( WC()->cart ) ) {
		return 0;
	}

	return (int) WC()->cart->get_cart_contents_count();
}

/**
 * Cart count badge. Also used as a WooCommerce cart fragment.
 */
function aurex_store_cart_count_html(): string {
	$count = aurex_store_cart_count();

	return sprintf(
		'<span class="aurex-cart-count%1$s" data-cart-count="%2$d"><span aria-hidden="true">%2$d</span><span class="screen-reader-text">%3$s</span></span>',
		0 === $count ? ' is-empty' : '',
		$count,
		esc_html(
			sprintf(
				/* translators: %d: number of items in the cart. */
				_n( '%d item in cart', '%d items in cart', $count, 'aurex-store' ),
				$count
			)
		)
	);
}

/**
 * Render the cart link when WooCommerce is active.
 */
function aurex_store_cart_link(): void {
	if ( ! aurex_store_is_woocommerce_active() || ! function_exists( 'wc_get_cart_url' ) ) {
		return;
	}

	printf(
		'<a class="aurex-icon-button aurex-cart-link" href="%1$s"><span class="screen-reader-text">%2$s</span>%3$s%4$s</a>',
		esc_url( wc_get_cart_url() ),
		esc_html__( 'Cart', 'aurex-store' ),
		aurex_store_icon( 'bag' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG.
		aurex_store_cart_count_html() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	);
}

/**
 * First published page found for a list of possible slugs.
 *
 * @param string[] $slugs Candidate page slugs.
 */
function aurex_store_find_page_url( array $slugs ): string {
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			return (string) get_permalink( $page );
		}
	}

	return '';
}

/**
 * Pages a fallback menu can link to when no menu is assigned.
 *
 * Only pages that exist are returned, so the theme never prints a link that
 * leads nowhere.
 *
 * @return array<int, array{0:string,1:string}> List of [url, label].
 */
function aurex_store_menu_fallback_items( string $location ): array {
	$items = array();

	$add_page = static function ( array $slugs, string $label ) use ( &$items ): void {
		$url = aurex_store_find_page_url( $slugs );
		if ( '' !== $url ) {
			$items[] = array( $url, $label );
		}
	};

	$add_woo = static function ( string $page_key, string $label ) use ( &$items ): void {
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			$url = wc_get_page_permalink( $page_key );
			if ( $url ) {
				$items[] = array( $url, $label );
			}
		}
	};

	if ( 'support' === $location ) {
		$add_page( array( 'faq' ), __( 'FAQ', 'aurex-store' ) );
		$add_page( array( 'shipping-and-returns', 'shipping-returns', 'shipping' ), __( 'Shipping and Returns', 'aurex-store' ) );
		$privacy = function_exists( 'get_privacy_policy_url' ) ? get_privacy_policy_url() : '';
		if ( $privacy ) {
			$items[] = array( $privacy, __( 'Privacy Policy', 'aurex-store' ) );
		} else {
			$add_page( array( 'privacy-policy' ), __( 'Privacy Policy', 'aurex-store' ) );
		}
		$add_page( array( 'contact-us', 'contact' ), __( 'Contact Us', 'aurex-store' ) );
		$add_woo( 'myaccount', __( 'My Account', 'aurex-store' ) );
		return $items;
	}

	$items[] = array( home_url( '/' ), __( 'Home', 'aurex-store' ) );
	$add_woo( 'shop', __( 'Shop', 'aurex-store' ) );
	$add_page( array( 'about-us', 'about' ), __( 'About Us', 'aurex-store' ) );
	if ( 'primary' === $location ) {
		$add_page( array( 'faq' ), __( 'FAQ', 'aurex-store' ) );
	}
	$add_page( array( 'contact-us', 'contact' ), __( 'Contact Us', 'aurex-store' ) );

	return $items;
}

/**
 * Fallback callback for wp_nav_menu() when a location has no menu.
 *
 * @param array<string, mixed> $args wp_nav_menu() arguments.
 */
function aurex_store_fallback_menu( $args ): void {
	$args  = is_array( $args ) ? $args : array();
	$items = aurex_store_menu_fallback_items( (string) ( $args['theme_location'] ?? '' ) );

	if ( ! $items ) {
		return;
	}

	$id = ! empty( $args['menu_id'] ) ? ' id="' . esc_attr( (string) $args['menu_id'] ) . '"' : '';
	echo '<ul' . $id . ' class="' . esc_attr( (string) ( $args['menu_class'] ?? 'menu' ) ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $id is escaped above.

	foreach ( $items as $item ) {
		echo '<li class="menu-item"><a href="' . esc_url( $item[0] ) . '">' . esc_html( $item[1] ) . '</a></li>';
	}

	echo '</ul>';
}

/**
 * Print a menu location with the page-based fallback.
 */
function aurex_store_menu( string $location, string $menu_class, int $depth = 1, string $menu_id = '' ): void {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'menu_class'     => $menu_class,
			'menu_id'        => $menu_id,
			'container'      => false,
			'depth'          => $depth,
			'fallback_cb'    => 'aurex_store_fallback_menu',
		)
	);
}

/**
 * Whether a menu location would print any links.
 */
function aurex_store_menu_has_items( string $location ): bool {
	return has_nav_menu( $location ) || ! empty( aurex_store_menu_fallback_items( $location ) );
}

/**
 * Add a submenu toggle button after parent items of the primary menu.
 *
 * @param string $item_output Menu item HTML.
 * @param object $item        Menu item.
 * @param int    $depth       Depth of the item.
 * @param object $args        wp_nav_menu() arguments.
 */
function aurex_store_submenu_toggle( $item_output, $item, $depth, $args ): string {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return (string) $item_output;
	}

	if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$item_output .= sprintf(
			'<button type="button" class="aurex-submenu-toggle" aria-expanded="false"><span class="screen-reader-text">%s</span>%s</button>',
			esc_html(
				sprintf(
					/* translators: %s: menu item title. */
					__( 'Show submenu for %s', 'aurex-store' ),
					wp_strip_all_tags( (string) $item->title )
				)
			),
			aurex_store_icon( 'chevron', 16 )
		);
	}

	return (string) $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'aurex_store_submenu_toggle', 10, 4 );

/**
 * Print the footer social links. Networks without a URL show an inactive
 * placeholder that is hidden from assistive technology.
 */
function aurex_store_social_links(): void {
	$networks = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'youtube'   => 'YouTube',
	);

	echo '<ul class="aurex-social">';

	foreach ( $networks as $key => $label ) {
		$url = (string) aurex_store_mod( 'aurex_social_' . $key );

		if ( '' !== $url ) {
			printf(
				'<li><a class="aurex-social__item" href="%1$s" rel="noopener" aria-label="%2$s">%3$s</a></li>',
				esc_url( $url ),
				esc_attr( $label ),
				aurex_store_icon( $key, 20 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG.
			);
		} else {
			printf(
				'<li><span class="aurex-social__item is-placeholder" aria-hidden="true">%s</span></li>',
				aurex_store_icon( $key, 20 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG.
			);
		}
	}

	echo '</ul>';
}

/**
 * Print the footer contact details that have been filled in.
 */
function aurex_store_contact_details(): void {
	$email   = sanitize_email( (string) aurex_store_mod( 'aurex_contact_email' ) );
	$phone   = (string) aurex_store_mod( 'aurex_contact_phone' );
	$address = (string) aurex_store_mod( 'aurex_contact_address' );

	if ( '' === $email && '' === $phone && '' === $address ) {
		return;
	}

	echo '<ul class="aurex-contact">';

	if ( '' !== $email ) {
		printf(
			'<li>%1$s<a href="mailto:%2$s">%3$s</a></li>',
			aurex_store_icon( 'mail', 18 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG.
			esc_attr( antispambot( $email ) ),
			esc_html( antispambot( $email ) )
		);
	}

	if ( '' !== $phone ) {
		$tel = preg_replace( '/[^0-9+]/', '', $phone );
		printf(
			'<li>%1$s<a href="tel:%2$s">%3$s</a></li>',
			aurex_store_icon( 'phone', 18 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG.
			esc_attr( (string) $tel ),
			esc_html( $phone )
		);
	}

	if ( '' !== $address ) {
		printf(
			'<li>%1$s<span>%2$s</span></li>',
			aurex_store_icon( 'pin', 18 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, trusted SVG.
			nl2br( esc_html( $address ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped, then <br> added.
		);
	}

	echo '</ul>';
}

/**
 * Print the posts loop with pagination, or the no-results block.
 */
function aurex_store_posts_loop(): void {
	if ( have_posts() ) {
		echo '<div class="aurex-post-grid">';
		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/components/post-card' );
		}
		echo '</div>';

		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'aurex-store' ),
				'next_text' => __( 'Next', 'aurex-store' ),
			)
		);
	} else {
		get_template_part( 'template-parts/components/no-results' );
	}
}

/**
 * Print the post date and author.
 */
function aurex_store_posted_on(): void {
	printf(
		'<span class="aurex-meta__item"><time datetime="%1$s">%2$s</time></span><span class="aurex-meta__item">%3$s</span>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html( get_the_author() )
	);
}

/**
 * Shorten excerpts for post cards.
 */
function aurex_store_excerpt_length(): int {
	return 24;
}
add_filter( 'excerpt_length', 'aurex_store_excerpt_length' );

/**
 * Use an ellipsis for trimmed excerpts.
 */
function aurex_store_excerpt_more(): string {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'aurex_store_excerpt_more' );

/**
 * Add theme-specific body classes.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function aurex_store_body_classes( $classes ) {
	$classes[] = 'aurex-theme';
	$classes[] = aurex_store_is_woocommerce_active() ? 'aurex-has-woocommerce' : 'aurex-no-woocommerce';
	return $classes;
}
add_filter( 'body_class', 'aurex_store_body_classes' );

/**
 * Return the AUREX "A" brand mark as an inline decorative SVG.
 */
function aurex_store_brand_mark( int $size = 26, float $stroke = 3, string $class = 'aurex-brand__mark' ): string {
	return sprintf(
		'<svg class="%3$s" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="%2$s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 20 12 4l8.5 16"/><path d="M8 14.5h8"/></svg>',
		$size,
		esc_attr( (string) $stroke ),
		esc_attr( $class )
	);
}

/**
 * URL of the WooCommerce shop page, or the homepage when WooCommerce is off.
 */
function aurex_store_shop_url(): string {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}

	return home_url( '/' );
}

/**
 * Floating WhatsApp contact button, shown only when a number is set in the Customizer.
 */
function aurex_store_whatsapp_button(): void {
	$number = preg_replace( '/\D/', '', (string) aurex_store_mod( 'aurex_contact_whatsapp' ) );
	if ( '' === $number ) {
		return;
	}
	printf(
		'<a class="aurex-whatsapp" href="%1$s" target="_blank" rel="noopener"><span class="screen-reader-text">%2$s</span>%3$s</a>',
		esc_url( 'https://wa.me/' . $number ),
		esc_html__( 'Chat on WhatsApp', 'aurex-store' ),
		aurex_store_icon( 'whatsapp', 26 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
	);
}
add_action( 'wp_footer', 'aurex_store_whatsapp_button', 20 );
