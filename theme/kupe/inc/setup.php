<?php
/**
 * Theme supports, scripts, styles and clean-up.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'woocommerce', array( 'product_grid' => array( 'default_columns' => 4 ) ) );
		// The design has its own gallery; WooCommerce's zoom, lightbox and slider scripts are not loaded.
		remove_theme_support( 'wc-product-gallery-zoom' );
		remove_theme_support( 'wc-product-gallery-lightbox' );
		remove_theme_support( 'wc-product-gallery-slider' );
	}
);

/** Which page the front end is on (drives site.js). */
function kupe_page_key() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		return 'product';
	}
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		return 'shop';
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return 'checkout';
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return 'cart';
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return 'account';
	}
	if ( is_page() ) {
		$slugs = array_flip( kupe_page_slugs() );
		$slug  = get_post_field( 'post_name', get_queried_object_id() );
		return isset( $slugs[ $slug ] ) ? $slugs[ $slug ] : 'page';
	}
	return 'page';
}

/** WooCommerce pages that keep WordPress/WooCommerce block styles (checkout, cart and account can be built with blocks). */
function kupe_is_store_flow() {
	return function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_account_page() );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$v = KUPE_VERSION;
		wp_enqueue_style( 'kupe-fonts', 'https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,62..125,100..900;1,62..125,100..900&family=DM+Mono:wght@400;500&display=swap', array(), null );
		wp_enqueue_style( 'kupe-site', kupe_asset( 'css/site.css' ), array(), $v );
		wp_enqueue_style( 'kupe-store', kupe_asset( 'css/store.css' ), array( 'kupe-site' ), $v );

		wp_enqueue_script( 'kupe-site', kupe_asset( 'js/site.js' ), array(), $v, array( 'strategy' => 'defer', 'in_footer' => false ) );
		wp_add_inline_script( 'kupe-site', 'window.KUPE=' . wp_json_encode( kupe_catalogue_for_page() ) . ';', 'before' );

		if ( 'stockists' === kupe_page_key() ) {
			wp_enqueue_script( 'kupe-stockists', kupe_asset( 'js/stockists.js' ), array(), $v, array( 'strategy' => 'defer', 'in_footer' => false ) );
		}

		if ( ! kupe_is_store_flow() ) {
			// Nothing on these pages uses blocks, so skip the block CSS (≈100 KB).
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
			wp_dequeue_style( 'wc-blocks-style' );
		}
	},
	20
);

// Fonts: let the browser connect to Google Fonts early.
add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

// WooCommerce's own front-end CSS is replaced by assets/css/store.css. Layout CSS is kept on the checkout, cart and account pages.
add_filter(
	'woocommerce_enqueue_styles',
	function ( $styles ) {
		unset( $styles['woocommerce-general'] );
		if ( ! kupe_is_store_flow() ) {
			return array();
		}
		return $styles;
	}
);

// Clean head: no emoji script, no RSD/WLW links, no generator tag.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );

// Theme colour for mobile browser chrome.
add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#0A0A0B">' . "\n";
	echo '<link rel="icon" href="' . esc_url( kupe_asset( 'favicon.svg' ) ) . '" type="image/svg+xml">' . "\n";
}, 2 );

// Bigger product listings: the shop shows a whole range on one page (the largest range has 6 products).
add_filter( 'loop_shop_per_page', function () { return 48; } );

/* ───────── Customizer: the current offer ───────── */
add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section( 'kupe_offer', array( 'title' => 'Kupe offer', 'priority' => 30, 'description' => 'The offer shown in the bar at the top of every page and on the home page. Leave the label empty to hide it. Prices themselves come from each product’s sale price in WooCommerce.' ) );
		$fields = array(
			'kupe_offer_label' => array( 'Offer name (e.g. 12 Days of Kupe)', 'text' ),
			'kupe_offer_text'  => array( 'Short line (e.g. A new deal every day until 12 Dec)', 'text' ),
			'kupe_offer_url'   => array( 'Link (optional, e.g. the combos page)', 'url' ),
		);
		foreach ( $fields as $id => $f ) {
			$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'url' === $f[1] ? 'esc_url_raw' : 'sanitize_text_field' ) );
			$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'kupe_offer', 'type' => $f[1] ) );
		}
	}
);
