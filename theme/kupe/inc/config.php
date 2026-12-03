<?php
/**
 * Store-wide settings the design needs: the five ranges, colour swatches, contact details and page links.
 * Everything here can be changed with the matching filter from a small plugin, without editing the theme.
 */

defined( 'ABSPATH' ) || exit;

/**
 * The five shop ranges, in menu order. `cat` is the WooCommerce product category slug.
 * `img` is used when the category has no thumbnail set in Products → Categories.
 */
function kupe_ranges() {
	static $ranges = null;
	if ( null !== $ranges ) {
		return $ranges;
	}
	$ranges = apply_filters(
		'kupe_ranges',
		array(
			array( 'id' => 'socks',    'cat' => 'grip-socks',     'name' => 'Grip Socks',          'nav' => 'Grip Socks',            'blurb' => 'SA’s No.1 grip sock.',                                                  'img' => 'img/ranges/socks.webp' ),
			array( 'id' => 'skins',    'cat' => 'skins',          'name' => 'Skins & Base Layers', 'nav' => 'Baselayer / Skins',     'blurb' => 'Fitted, sweat-wicking, UV-protective layers with four-way stretch.',   'img' => 'img/ranges/skins.webp' ),
			array( 'id' => 'headwear', 'cat' => 'anti-sweat-caps', 'name' => 'Caps & Visors',      'nav' => 'Anti-Sweat Caps',       'blurb' => 'Anti-sweat caps and visors that keep you cool and focused.',           'img' => 'img/ranges/headwear.webp' ),
			array( 'id' => 'towels',   'cat' => 'sweat-towels',   'name' => 'Sweat Towels',        'nav' => 'Kupe Dry Sweat Towels', 'blurb' => 'Ultra-absorbent, quick-dry towels that pack down small.',              'img' => 'img/ranges/towels.webp' ),
			array( 'id' => 'combos',   'cat' => 'sales-combos',   'name' => 'Combos',              'nav' => 'Sales & Combos',        'blurb' => 'Bundle socks and skins and pay less than buying each piece on its own.', 'img' => 'img/ranges/combos.webp' ),
		)
	);
	foreach ( $ranges as &$r ) {
		$term       = get_term_by( 'slug', $r['cat'], 'product_cat' );
		$r['term']  = $term ? (int) $term->term_id : 0;
		$r['url']   = $term ? get_term_link( $term ) : home_url( '/shop/' );
		$thumb      = $term ? (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0;
		$r['image'] = $thumb ? wp_get_attachment_image_url( $thumb, 'large' ) : kupe_asset( $r['img'] );
		if ( is_wp_error( $r['url'] ) ) {
			$r['url'] = home_url( '/shop/' );
		}
	}
	unset( $r );
	return $ranges;
}

function kupe_range( $id ) {
	foreach ( kupe_ranges() as $r ) {
		if ( $r['id'] === $id ) {
			return $r;
		}
	}
	return null;
}

/** Which range a product belongs to (first match in range order). */
function kupe_range_of_product( $product_id ) {
	$terms = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'slugs' ) );
	if ( is_wp_error( $terms ) ) {
		return null;
	}
	foreach ( kupe_ranges() as $r ) {
		if ( in_array( $r['cat'], $terms, true ) ) {
			return $r['id'];
		}
	}
	return null;
}

/**
 * Swatch colours, keyed by the slug of the Colour attribute term (pa_colour).
 * hex = true product colour · hex2 = second colour for two-tone headwear · tint = pale tile · accent = bright version on black.
 */
function kupe_colours() {
	return apply_filters(
		'kupe_colours',
		array(
			'black'       => array( 'name' => 'Black',      'hex' => '#151516', 'tint' => '#D6D5D0', 'accent' => '#FFFFFF' ),
			'white'       => array( 'name' => 'White',      'hex' => '#FFFFFF', 'tint' => '#E7E5DF', 'accent' => '#FFFFFF' ),
			'grey'        => array( 'name' => 'Grey',       'hex' => '#8D9299', 'tint' => '#DCDEE1', 'accent' => '#C3C7CE' ),
			'navy'        => array( 'name' => 'Navy Blue',  'hex' => '#1C2B52', 'tint' => '#CCD4E8', 'accent' => '#7C9BEA' ),
			'blue'        => array( 'name' => 'Blue',       'hex' => '#1E5BD6', 'tint' => '#CFDDF8', 'accent' => '#5B93FF' ),
			'light-blue'  => array( 'name' => 'Light Blue', 'hex' => '#7FBDEB', 'tint' => '#D8EBF9', 'accent' => '#8ECBFB' ),
			'green'       => array( 'name' => 'Green',      'hex' => '#1FA14C', 'tint' => '#CDEBD6', 'accent' => '#3DD070' ),
			'lime'        => array( 'name' => 'Lime',       'hex' => '#C8F031', 'tint' => '#EBF8B5', 'accent' => '#C8F031' ),
			'yellow'      => array( 'name' => 'Yellow',     'hex' => '#FFD60A', 'tint' => '#FFF1AD', 'accent' => '#FFD60A' ),
			'orange'      => array( 'name' => 'Orange',     'hex' => '#FF7A1A', 'tint' => '#FFDCC3', 'accent' => '#FF8A33' ),
			'red'         => array( 'name' => 'Red',        'hex' => '#E22B2B', 'tint' => '#F8CECE', 'accent' => '#FF5A5A' ),
			'pink'        => array( 'name' => 'Pink',       'hex' => '#FF4FA3', 'tint' => '#FFD3E8', 'accent' => '#FF66B0' ),
			'purple'      => array( 'name' => 'Purple',     'hex' => '#6C3FA3', 'tint' => '#DED1EF', 'accent' => '#B08AF0' ),
			'maroon'      => array( 'name' => 'Maroon',     'hex' => '#7B1E33', 'tint' => '#E9CBD3', 'accent' => '#E0647F' ),
			'pink-white'  => array( 'name' => 'Pink / White',  'hex' => '#FF4FA3', 'hex2' => '#FFFFFF', 'tint' => '#FFD3E8' ),
			'navy-white'  => array( 'name' => 'Navy / White',  'hex' => '#1C2B52', 'hex2' => '#FFFFFF', 'tint' => '#CCD4E8' ),
			'white-black' => array( 'name' => 'White / Black', 'hex' => '#FFFFFF', 'hex2' => '#151516', 'tint' => '#E7E5DF' ),
			'black-pink'  => array( 'name' => 'Black / Pink',  'hex' => '#151516', 'hex2' => '#FF4FA3', 'tint' => '#E4D4DC' ),
			'black-lime'  => array( 'name' => 'Black / Lime',  'hex' => '#151516', 'hex2' => '#C8F031', 'tint' => '#E3E8CC' ),
			'black-white' => array( 'name' => 'Black / White', 'hex' => '#151516', 'hex2' => '#FFFFFF', 'tint' => '#D6D5D0' ),
			'multi'       => array( 'name' => 'Your choice',   'hex' => '#151516', 'tint' => '#E4E2DC', 'multi' => true ),
		)
	);
}

/** The 14 core sock colours in rainbow order (used for combo colour pickers and search). */
function kupe_core_colours() {
	return array( 'black', 'white', 'grey', 'navy', 'blue', 'light-blue', 'green', 'lime', 'yellow', 'orange', 'red', 'pink', 'purple', 'maroon' );
}

function kupe_contact() {
	return apply_filters(
		'kupe_contact',
		array(
			'phone'    => '010 498 6228',
			'tel'      => '+27104986228',
			'whatsapp' => '066 207 1103',
			'wa'       => 'https://wa.me/27662071103',
			'email'    => 'info@kupeactive.com',
			'address'  => '3 Suttie Ave, Halfway House, Midrand, 1685',
			'map'      => 'https://www.google.com/maps/search/?api=1&query=Kupe+Active+3+Suttie+Ave+Halfway+House+Midrand',
			'social'   => array(
				'Instagram' => 'https://www.instagram.com/kupe_active/',
				'Facebook'  => 'https://www.facebook.com/KupeActive',
				'TikTok'    => 'https://www.tiktok.com/@kupe_active',
				'YouTube'   => 'https://www.youtube.com/@Kupe_Active',
			),
		)
	);
}

/**
 * Site pages by key → page slug. The page with that slug must exist (tools/setup-pages.php creates them).
 * shop, cart, checkout and account come from WooCommerce's own settings.
 */
function kupe_page_slugs() {
	return apply_filters(
		'kupe_page_slugs',
		array(
			'gear'      => 'gear',
			'about'     => 'about',
			'contact'   => 'contact',
			'reseller'  => 'become-a-reseller',
			'stockists' => 'find-a-store',
			'sizes'     => 'size-guide',
			'shipping'  => 'shipping-policy',
			'exchange'  => 'exchange-policy',
			'terms'     => 'terms-of-service',
			'privacy'   => 'privacy-policy',
		)
	);
}

function kupe_link( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	switch ( $key ) {
		case 'home':
			$url = home_url( '/' );
			break;
		case 'shop':
			$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
			break;
		case 'account':
			$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
			break;
		case 'checkout':
			$url = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
			break;
		case 'privacy':
			$pid = (int) get_option( 'wp_page_for_privacy_policy' );
			$url = $pid && 'publish' === get_post_status( $pid ) ? get_permalink( $pid ) : '';
			if ( $url ) {
				break;
			}
			// fall through to the slug lookup.
		default:
			$slugs = kupe_page_slugs();
			$url   = home_url( '/' );
			if ( isset( $slugs[ $key ] ) ) {
				$page = get_page_by_path( $slugs[ $key ] );
				$url  = $page ? get_permalink( $page ) : home_url( '/' . $slugs[ $key ] . '/' );
			}
	}
	$cache[ $key ] = $url;
	return $url;
}

/** Help links in the footer, in order. */
function kupe_help_links() {
	return array(
		'Size guide'       => kupe_link( 'sizes' ),
		'Exchange policy'  => kupe_link( 'exchange' ),
		'Shipping policy'  => kupe_link( 'shipping' ),
		'Find a store'     => kupe_link( 'stockists' ),
		'Privacy policy'   => kupe_link( 'privacy' ),
		'Terms of service' => kupe_link( 'terms' ),
	);
}

/**
 * Free delivery threshold, read from WooCommerce so the banner, bag and checkout can never disagree.
 * It uses the "Free shipping" method's minimum order amount in the zone that covers South Africa.
 */
function kupe_free_ship_threshold() {
	$cached = get_transient( 'kupe_free_ship' );
	if ( false !== $cached ) {
		return (float) $cached;
	}
	$min = 0;
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		$zone = WC_Shipping_Zones::get_zone_matching_package(
			array( 'destination' => array( 'country' => 'ZA', 'state' => 'ZA-GP', 'postcode' => '1685' ) )
		);
		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' === $method->id && in_array( $method->get_option( 'requires' ), array( 'min_amount', 'either', 'both' ), true ) ) {
				$min = (float) $method->get_option( 'min_amount' );
				break;
			}
		}
	}
	$min = (float) apply_filters( 'kupe_free_ship_threshold', $min ? $min : 799 );
	set_transient( 'kupe_free_ship', $min, DAY_IN_SECONDS );
	return $min;
}
add_action( 'woocommerce_update_options_shipping', function () { delete_transient( 'kupe_free_ship' ); } );
add_action( 'woocommerce_shipping_zone_method_status_toggled', function () { delete_transient( 'kupe_free_ship' ); } );
add_action( 'woocommerce_shipping_zone_method_added', function () { delete_transient( 'kupe_free_ship' ); } );
add_action( 'woocommerce_shipping_zone_method_deleted', function () { delete_transient( 'kupe_free_ship' ); } );
add_action( 'update_option', function ( $option ) {
	if ( 0 === strpos( $option, 'woocommerce_free_shipping_' ) ) {
		delete_transient( 'kupe_free_ship' );
	}
} );

/**
 * The offer shown in the announcement bar and the home page sale strip.
 * Set it in Appearance → Customize → Kupe offer. Empty label = no offer shown.
 */
function kupe_offer() {
	return array(
		'label' => trim( (string) get_theme_mod( 'kupe_offer_label', '' ) ),
		'text'  => trim( (string) get_theme_mod( 'kupe_offer_text', '' ) ),
		'url'   => trim( (string) get_theme_mod( 'kupe_offer_url', '' ) ),
	);
}

function kupe_asset( $path ) {
	return KUPE_URI . '/assets/' . ltrim( $path, '/' );
}
