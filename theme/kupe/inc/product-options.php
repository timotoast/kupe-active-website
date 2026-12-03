<?php
/**
 * Combo options (e.g. Mix & Match "Top colour: Navy · Top size: M") travel from the bag into the order,
 * so the packer sees them on the order screen, the packing slip and the customer's emails.
 */

defined( 'ABSPATH' ) || exit;

// Shown under the product name in the checkout summary and the cart.
add_filter( 'woocommerce_get_item_data', function ( $data, $item ) {
	if ( ! empty( $item['kupe_opts'] ) && is_array( $item['kupe_opts'] ) ) {
		foreach ( $item['kupe_opts'] as $label => $val ) {
			$data[] = array( 'key' => $label, 'value' => $val );
		}
	}
	return $data;
}, 10, 2 );

// Saved on the order line (classic and block checkout both run this).
add_action( 'woocommerce_checkout_create_order_line_item', function ( $line, $key, $values ) {
	if ( ! empty( $values['kupe_opts'] ) && is_array( $values['kupe_opts'] ) ) {
		foreach ( $values['kupe_opts'] as $label => $val ) {
			$line->add_meta_data( $label, $val, true );
		}
	}
}, 10, 3 );

// Keep the options when the cart is restored from the session.
add_filter( 'woocommerce_get_cart_item_from_session', function ( $item, $values ) {
	if ( isset( $values['kupe_opts'] ) ) {
		$item['kupe_opts'] = $values['kupe_opts'];
	}
	return $item;
}, 10, 2 );

// "Order again" from My account keeps the options too.
add_filter( 'woocommerce_order_again_cart_item_data', function ( $data, $line, $order ) {
	$product = $line->get_product();
	$parent  = $product && $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	$selects = $parent ? json_decode( (string) $parent->get_meta( '_kupe_selects' ), true ) : null;
	if ( is_array( $selects ) ) {
		$opts = array();
		foreach ( kupe_clean_selects( $selects ) as $s ) {
			$val = $line->get_meta( $s['label'] );
			if ( '' !== $val ) {
				$opts[ $s['label'] ] = $val;
			}
		}
		if ( $opts ) {
			$data['kupe_opts'] = $opts;
		}
	}
	return $data;
}, 10, 3 );

// A combo with options can't be added from a plain shop link (?add-to-cart=ID) without choosing them.
add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id, $qty, $variation_id = 0, $variations = array(), $item_data = array() ) {
	$product = wc_get_product( $product_id );
	$selects = $product ? json_decode( (string) $product->get_meta( '_kupe_selects' ), true ) : null;
	if ( $ok && is_array( $selects ) && $selects && empty( $item_data['kupe_opts'] ) && ! doing_action( 'wc_ajax_kupe_add' ) && ! did_action( 'woocommerce_order_again_cart_item_data' ) ) {
		wc_add_notice( 'Choose the options for this combo on its product page.', 'error' );
		return false;
	}
	return $ok;
}, 10, 6 );
