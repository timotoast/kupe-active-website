<?php
/** Searches always look through products (the search box sends post_type=product, handled by WooCommerce's archive). */
defined( 'ABSPATH' ) || exit;
wc_get_template( 'archive-product.php' );
