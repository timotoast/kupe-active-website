<?php
/**
 * GA4 ecommerce events in the dataLayer, for Google Tag Manager (GTM-FX3HW2SQ) to forward to GA4 and Meta.
 *
 *   view_item, add_to_cart, remove_from_cart, view_cart   pushed by site.js
 *   begin_checkout                                        checkout page (below)
 *   purchase                                              order received page, once per order (below)
 *
 * Every value is the price the shopper actually pays (sale prices included, VAT included), which fixes the old
 * site sending the regular R249 instead of the sale price. The theme does not load GTM itself: keep the GTM
 * snippet where it is (a plugin or Site Kit), and switch off any other plugin that sends the same events
 * (e.g. Pixel Manager), or purchases are counted twice.
 */

defined( 'ABSPATH' ) || exit;

function kupe_tracking_enabled() {
	return (bool) apply_filters( 'kupe_datalayer_enabled', true );
}

/** GA4 item for an order or cart line. */
function kupe_ga_item( WC_Product $product, $qty, $unit_price, $index = 0 ) {
	$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	$attrs  = $product->is_type( 'variation' ) ? $product->get_attributes() : array();
	$variant = array();
	if ( ! empty( $attrs['pa_colour'] ) ) {
		$t = get_term_by( 'slug', $attrs['pa_colour'], 'pa_colour' );
		$variant[] = $t ? $t->name : $attrs['pa_colour'];
	}
	if ( ! empty( $attrs['pa_size'] ) ) {
		$variant[] = kupe_size_label( $attrs['pa_size'] );
	}
	$range = kupe_range_of_product( $parent->get_id() );
	$r     = $range ? kupe_range( $range ) : null;
	return array_filter(
		array(
			'item_id'       => $parent->get_sku() ? $parent->get_sku() : (string) $parent->get_id(),
			'item_name'     => $parent->get_name(),
			'item_variant'  => implode( ' / ', $variant ),
			'item_category' => $r ? $r['name'] : '',
			'item_brand'    => 'Kupe Active',
			'price'         => round( (float) $unit_price, 2 ),
			'quantity'      => (int) $qty,
			'index'         => $index,
		),
		function ( $v ) { return '' !== $v && null !== $v; }
	);
}

function kupe_push( $event, $ecommerce ) {
	echo "<script>window.dataLayer=window.dataLayer||[];dataLayer.push({ecommerce:null});dataLayer.push(" . wp_json_encode( array( 'event' => $event, 'ecommerce' => $ecommerce ) ) . ");</script>\n";
}

// begin_checkout
add_action( 'wp_footer', function () {
	if ( ! kupe_tracking_enabled() || ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() || WC()->cart->is_empty() ) {
		return;
	}
	$items = array();
	$value = 0;
	$i     = 0;
	foreach ( WC()->cart->get_cart() as $line ) {
		$unit    = (float) wc_get_price_to_display( $line['data'], array( 'qty' => 1 ) );
		$items[] = kupe_ga_item( $line['data'], $line['quantity'], $unit, $i++ );
		$value  += $unit * $line['quantity'];
	}
	kupe_push( 'begin_checkout', array( 'currency' => get_woocommerce_currency(), 'value' => round( $value, 2 ), 'items' => $items ) );
} );

// purchase (once per order). Payfast sends shoppers here only after a successful payment, sometimes before its
// payment notice has marked the order as paid, so 'pending' still counts. Failed and cancelled orders never do.
add_action( 'woocommerce_thankyou', function ( $order_id ) {
	if ( ! kupe_tracking_enabled() || ! $order_id ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_kupe_ga_purchase' ) || $order->has_status( array( 'failed', 'cancelled' ) ) ) {
		return;
	}
	$items = array();
	$i     = 0;
	foreach ( $order->get_items() as $line ) {
		$product = $line->get_product();
		if ( ! $product ) {
			continue;
		}
		$qty     = max( 1, $line->get_quantity() );
		$unit    = ( (float) $line->get_total() + (float) $line->get_total_tax() ) / $qty;   // after coupons, VAT included
		$items[] = kupe_ga_item( $product, $qty, $unit, $i++ );
	}
	kupe_push(
		'purchase',
		array(
			'transaction_id' => (string) $order->get_order_number(),
			'currency'       => $order->get_currency(),
			'value'          => round( (float) $order->get_total() - (float) $order->get_shipping_total() - (float) $order->get_shipping_tax(), 2 ),
			'tax'            => round( (float) $order->get_total_tax(), 2 ),
			'shipping'       => round( (float) $order->get_shipping_total() + (float) $order->get_shipping_tax(), 2 ),
			'coupon'         => implode( ',', $order->get_coupon_codes() ),
			'items'          => $items,
		)
	);
	$order->update_meta_data( '_kupe_ga_purchase', time() );
	$order->save();
} );
