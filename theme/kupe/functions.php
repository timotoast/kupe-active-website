<?php
/**
 * Kupe Active theme.
 *
 * inc/config.php     ranges, colours, contact details, page links
 * inc/setup.php      theme supports, scripts and styles, clean-up
 * inc/catalogue.php  builds window.KUPE (the product catalogue the front end uses) from WooCommerce
 * inc/render.php     server-side HTML for product cards, prices and icons (same markup as the JS)
 * inc/cart.php       the bag drawer: add, change and read the WooCommerce cart over wc-ajax
 * inc/product-options.php  combo options (e.g. "Top size") carried from the bag into the order
 * inc/forms.php      contact, reseller and VIP forms
 * inc/tracking.php   GA4 ecommerce events in the dataLayer, with the prices people actually pay
 * inc/admin.php      product fields for the extra design content (kicker, features, fit …)
 */

defined( 'ABSPATH' ) || exit;

define( 'KUPE_VERSION', '1.0.0' );
define( 'KUPE_DIR', get_template_directory() );
define( 'KUPE_URI', get_template_directory_uri() );

foreach ( array( 'config', 'setup', 'catalogue', 'render', 'cart', 'product-options', 'forms', 'tracking', 'admin' ) as $kupe_file ) {
	require_once KUPE_DIR . '/inc/' . $kupe_file . '.php';
}
