<?php
/**
 * The bag drawer talks to the real WooCommerce cart through three wc-ajax endpoints:
 *   ?wc-ajax=kupe_cart  GET   the cart as the drawer shows it
 *   ?wc-ajax=kupe_add   POST  product (ID), colour, size, qty, opts (JSON object of combo options)
 *   ?wc-ajax=kupe_qty   POST  key (cart item key), qty (0 removes)
 * wc-ajax runs before page caching plugins can serve a cached copy, and it uses the shopper's own
 * WooCommerce session, so the checkout sees exactly what the bag shows.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wc_ajax_kupe_cart', function () {
	kupe_cart_respond();
} );

add_action( 'wc_ajax_kupe_add', function () {
	kupe_require_post();
	$product_id = absint( $_POST['product'] ?? 0 );
	$colour     = sanitize_title( wp_unslash( $_POST['colour'] ?? '' ) );
	$size       = sanitize_text_field( wp_unslash( $_POST['size'] ?? '' ) );
	$qty        = max( 1, min( 20, absint( $_POST['qty'] ?? 1 ) ) );
	$opts_raw   = json_decode( wp_unslash( $_POST['opts'] ?? '' ), true );

	$product = wc_get_product( $product_id );
	if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_purchasable() ) {
		kupe_cart_respond( 'That product isn’t available right now.', 404 );
	}

	$variation_id = 0;
	$variation    = array();
	if ( $product->is_type( 'variable' ) ) {
		$wanted = array();
		if ( $colour && 'multi' !== $colour ) {
			$wanted['attribute_pa_colour'] = $colour;
		}
		if ( '' !== $size ) {
			$wanted['attribute_pa_size'] = kupe_size_slug( $size );
		}
		$variation_id = ( new WC_Product_Data_Store_CPT() )->find_matching_product_variation( $product, $wanted );
		if ( ! $variation_id ) {
			kupe_cart_respond( '' === $size && kupe_attribute_options( $product, 'pa_size' ) ? 'Choose a size to continue.' : 'That colour or size isn’t available.', 422 );
		}
		$variation = $wanted;
		// Fill in attributes the variation leaves as "any" so the order shows them.
		$vobj = wc_get_product( $variation_id );
		foreach ( $vobj->get_variation_attributes() as $k => $v ) {
			if ( '' !== $v ) {
				$variation[ $k ] = $v;
			}
		}
	}

	// Combo options (e.g. "Top size: M"). Only values the product offers are accepted.
	$item_data = array();
	$selects   = json_decode( (string) $product->get_meta( '_kupe_selects' ), true );
	if ( is_array( $selects ) && $selects ) {
		$chosen = array();
		foreach ( kupe_clean_selects( $selects ) as $s ) {
			$val = isset( $opts_raw[ $s['id'] ] ) ? sanitize_text_field( $opts_raw[ $s['id'] ] ) : '';
			if ( ! in_array( $val, $s['values'], true ) ) {
				kupe_cart_respond( sprintf( 'Choose an option for “%s”.', $s['label'] ), 422 );
			}
			$chosen[ $s['label'] ] = $val;
		}
		$item_data['kupe_opts'] = $chosen;
	}

	$before = WC()->cart->get_cart_contents_count();
	try {
		$key = WC()->cart->add_to_cart( $product_id, $qty, $variation_id, $variation, $item_data );
	} catch ( Exception $e ) {
		$key = false;
	}
	if ( ! $key ) {
		// WooCommerce explains why (e.g. not enough stock) in its notices.
		$notices = wc_get_notices( 'error' );
		wc_clear_notices();
		$msg = $notices ? wp_strip_all_tags( is_array( $notices[0] ) ? $notices[0]['notice'] : $notices[0] ) : 'We couldn’t add that to your bag. Please try again.';
		kupe_cart_respond( $msg, 409 );
	}
	wc_clear_notices();
	$added = WC()->cart->get_cart_contents_count() - $before;
	kupe_cart_respond( null, 200, array( 'added' => kupe_cart_line( $key, WC()->cart->get_cart_item( $key ), $added ) ) );
} );

add_action( 'wc_ajax_kupe_qty', function () {
	kupe_require_post();
	$key = sanitize_text_field( wp_unslash( $_POST['key'] ?? '' ) );
	$qty = min( 20, absint( $_POST['qty'] ?? 0 ) );
	$item = WC()->cart->get_cart_item( $key );
	if ( ! $item ) {
		kupe_cart_respond( 'That item is no longer in your bag.', 404 );
	}
	$removed = null;
	if ( 0 === $qty ) {
		$removed = kupe_cart_line( $key, $item, $item['quantity'] );
		WC()->cart->remove_cart_item( $key );
	} else {
		WC()->cart->set_quantity( $key, $qty, true );
	}
	$notices = wc_get_notices( 'error' );
	wc_clear_notices();
	kupe_cart_respond( $notices ? wp_strip_all_tags( is_array( $notices[0] ) ? $notices[0]['notice'] : $notices[0] ) : null, 200, $removed ? array( 'removed' => $removed ) : array() );
} );

function kupe_require_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_send_json( array( 'error' => 'POST only' ), 405 );
	}
}

/** One line of the drawer. */
function kupe_cart_line( $key, $item, $qty = null ) {
	/** @var WC_Product $p */
	$p      = $item['data'];
	$parent = $p->get_parent_id() ? wc_get_product( $p->get_parent_id() ) : $p;
	$attrs  = $p->is_type( 'variation' ) ? $p->get_attributes() : array();
	if ( ! empty( $item['variation'] ) ) {
		foreach ( $item['variation'] as $k => $v ) {
			$attrs[ str_replace( 'attribute_', '', $k ) ] = $v;
		}
	}
	$colour = ! empty( $attrs['pa_colour'] ) ? $attrs['pa_colour'] : 'multi';
	$size   = ! empty( $attrs['pa_size'] ) ? kupe_size_label( $attrs['pa_size'] ) : '';
	$opts   = array();
	if ( ! empty( $item['kupe_opts'] ) ) {
		foreach ( $item['kupe_opts'] as $label => $val ) {
			$opts[] = $label . ': ' . $val;
		}
	}
	$img_id = $p->get_image_id() ? $p->get_image_id() : $parent->get_image_id();
	$qty    = null === $qty ? (int) $item['quantity'] : (int) $qty;
	$unit   = (float) wc_get_price_to_display( $p, array( 'qty' => 1 ) );
	return array(
		'key'    => $key,
		'id'     => $parent->get_slug(),
		'wc'     => $parent->get_id(),
		'sku'    => $p->get_sku(),
		'name'   => $parent->get_name(),
		'url'    => add_query_arg( 'colour', 'multi' !== $colour ? $colour : null, get_permalink( $parent->get_id() ) ),
		'img'    => $img_id ? wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src(),
		'c'      => $colour,
		'size'   => $size,
		'opts'   => implode( ' · ', $opts ),
		'qty'    => $qty,
		'unit'   => round( $unit, 2 ),
		'line'   => round( $unit * $qty, 2 ),
		'cat'    => kupe_range_of_product( $parent->get_id() ),
	);
}

function kupe_cart_state() {
	$lines = array();
	foreach ( WC()->cart->get_cart() as $key => $item ) {
		$lines[] = kupe_cart_line( $key, $item );
	}
	$total = 0;
	foreach ( $lines as $l ) {
		$total += $l['line'];
	}
	return array(
		'items'    => $lines,
		'count'    => WC()->cart->get_cart_contents_count(),
		'subtotal' => round( $total, 2 ),
		'discount' => round( (float) WC()->cart->get_discount_total() + ( wc_prices_include_tax() ? (float) WC()->cart->get_discount_tax() : 0 ), 2 ),
	);
}

function kupe_cart_respond( $error = null, $status = 200, $extra = array() ) {
	nocache_headers();
	$body = array_merge( array( 'cart' => kupe_cart_state() ), $extra );
	if ( $error ) {
		$body['error'] = $error;
	}
	wp_send_json( $body, $error && 200 === $status ? 200 : $status );
}

// The cart page isn't part of the design (the bag drawer replaces it); send people straight to checkout.
add_action( 'template_redirect', function () {
	if ( function_exists( 'is_cart' ) && is_cart() && ! WC()->cart->is_empty() && ! isset( $_GET['keep-cart'] ) ) {
		wp_safe_redirect( wc_get_checkout_url() );
		exit;
	}
} );
