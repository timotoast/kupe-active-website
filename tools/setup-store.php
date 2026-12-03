<?php
/**
 * Sets up a TEST or STAGING WooCommerce store for the Kupe theme: pages, permalinks, store settings,
 * South Africa shipping with free delivery over R799, and the policy pages' text.
 * Never run this on the live store: it changes settings.
 *
 *   wp eval-file tools/setup-store.php
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WooCommerce' ) ) {
	fwrite( STDERR, "Run with: wp eval-file tools/setup-store.php\n" );
	return;
}
$root = dirname( __DIR__ );

/* store basics: South Africa, rand, prices include VAT (15%) */
update_option( 'woocommerce_default_country', 'ZA:GP' );
update_option( 'woocommerce_currency', 'ZAR' );
update_option( 'woocommerce_price_thousand_sep', ',' );
update_option( 'woocommerce_price_decimal_sep', '.' );
update_option( 'woocommerce_allowed_countries', 'specific' );
update_option( 'woocommerce_specific_allowed_countries', array( 'ZA' ) );
update_option( 'woocommerce_ship_to_countries', '' );
update_option( 'woocommerce_calc_taxes', 'yes' );
update_option( 'woocommerce_prices_include_tax', 'yes' );
update_option( 'woocommerce_tax_display_shop', 'incl' );
update_option( 'woocommerce_tax_display_cart', 'incl' );
update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
update_option( 'woocommerce_registration_generate_password', 'yes' );
update_option( 'woocommerce_enable_guest_checkout', 'yes' );
update_option( 'permalink_structure', '/%postname%/' );

global $wpdb;
if ( ! $wpdb->get_var( $wpdb->prepare( "SELECT tax_rate_id FROM {$wpdb->prefix}woocommerce_tax_rates WHERE tax_rate_country = %s", 'ZA' ) ) ) {
	WC_Tax::_insert_tax_rate( array( 'tax_rate_country' => 'ZA', 'tax_rate' => '15.0000', 'tax_rate_name' => 'VAT', 'tax_rate_priority' => 1, 'tax_rate_compound' => 0, 'tax_rate_shipping' => 1, 'tax_rate_order' => 0, 'tax_rate_class' => '' ) );
}

/* shipping: South Africa zone, flat rate R120 (placeholder: use Kupe's real courier rates), free over R799 */
$zone = null;
foreach ( WC_Shipping_Zones::get_zones() as $z ) {
	if ( 'South Africa' === $z['zone_name'] ) {
		$zone = new WC_Shipping_Zone( $z['id'] );
	}
}
if ( ! $zone ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'South Africa' );
	$zone->add_location( 'ZA', 'country' );
	$zone->save();
	$flat = $zone->add_shipping_method( 'flat_rate' );
	update_option( 'woocommerce_flat_rate_' . $flat . '_settings', array( 'title' => 'Courier Guy (2–5 business days)', 'tax_status' => 'taxable', 'cost' => '120' ) );
	$free = $zone->add_shipping_method( 'free_shipping' );
	update_option( 'woocommerce_free_shipping_' . $free . '_settings', array( 'title' => 'Free delivery', 'requires' => 'min_amount', 'min_amount' => '799', 'ignore_discounts' => 'no' ) );
}
delete_transient( 'kupe_free_ship' );

/* pages */
function kupe_setup_page( $slug, $title, $content = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		if ( $content ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_content' => $content ) );
		}
		return $page->ID;
	}
	return wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content ) );
}
$home = kupe_setup_page( 'home', 'Home' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
foreach ( array( 'gear' => 'Gear', 'about' => 'Our story', 'contact' => 'Contact', 'become-a-reseller' => 'Become a reseller', 'find-a-store' => 'Find a store', 'size-guide' => 'Size guide' ) as $slug => $title ) {
	kupe_setup_page( $slug, $title );
}
WC_Install::create_pages();   // shop, cart, checkout, my account

foreach ( array( 'shipping-policy', 'exchange-policy', 'terms-of-service', 'privacy-policy' ) as $slug ) {
	$file = $root . "/tools/content/$slug.html";
	if ( ! file_exists( $file ) ) {
		continue;
	}
	$html  = file_get_contents( $file );
	preg_match( '/<!-- title: (.*?) -->/', $html, $m );
	$html  = preg_replace( '/<!-- title: .*? -->\n?/', '', $html );
	$id    = kupe_setup_page( $slug, $m ? $m[1] : ucwords( str_replace( '-', ' ', $slug ) ), '' );
	$html  = preg_replace_callback( '/\{\{link:(\w+)\}\}/', function ( $mm ) { return function_exists( 'kupe_link' ) ? kupe_link( $mm[1] ) : home_url( '/' ); }, $html );
	wp_update_post( array( 'ID' => $id, 'post_content' => $html ) );
	if ( 'privacy-policy' === $slug ) {
		update_option( 'wp_page_for_privacy_policy', $id );
	}
	if ( 'terms-of-service' === $slug ) {
		update_option( 'woocommerce_terms_page_id', $id );
	}
}
flush_rewrite_rules();
WP_CLI::success( 'Store set up.' );
