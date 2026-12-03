<?php
/**
 * Builds the product catalogue the front end uses (window.KUPE), straight from WooCommerce.
 *
 * How products are set up in WooCommerce (tools/import-products.php does this for a new store):
 *  - One product per family (e.g. "Calf Grip Socks"), each colour a variation of the Colour attribute (pa_colour).
 *  - Products with sizes also use the Size attribute (pa_size). Junior sizes simply have a lower variation price.
 *  - Sale prices are normal WooCommerce sale prices, so the shop, bag, checkout and analytics all see the same number.
 *  - Extra design content (kicker, features, fit …) is in the "Kupe details" box on the product edit screen.
 *
 * The result is cached and rebuilt whenever a product, price, stock level or category changes.
 */

defined( 'ABSPATH' ) || exit;

const KUPE_CATALOGUE_CACHE = 'kupe_catalogue_v1';

function kupe_catalogue() {
	$cached = get_transient( KUPE_CATALOGUE_CACHE );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$data = kupe_build_catalogue();
	set_transient( KUPE_CATALOGUE_CACHE, $data, 12 * HOUR_IN_SECONDS );
	return $data;
}

function kupe_flush_catalogue() {
	delete_transient( KUPE_CATALOGUE_CACHE );
}
foreach ( array(
	'woocommerce_update_product', 'woocommerce_new_product', 'woocommerce_delete_product', 'woocommerce_trash_product',
	'woocommerce_update_product_variation', 'woocommerce_new_product_variation', 'woocommerce_delete_product_variation',
	'woocommerce_product_set_stock', 'woocommerce_variation_set_stock', 'woocommerce_product_set_stock_status', 'woocommerce_variation_set_stock_status',
	'woocommerce_scheduled_sales', 'edited_product_cat', 'created_product_cat', 'delete_product_cat',
	'edited_pa_colour', 'edited_pa_size', 'switch_theme',
) as $kupe_hook ) {
	add_action( $kupe_hook, 'kupe_flush_catalogue' );
}
// Scheduled sales start and end by cron at midnight; make sure the cached prices follow.
add_action( 'woocommerce_scheduled_sales', 'kupe_flush_catalogue', 20 );
add_action( 'save_post_product', 'kupe_flush_catalogue' );

/** Price including VAT if the store shows prices that way (SA stores do). */
function kupe_display_price( $product, $price ) {
	if ( '' === $price || null === $price ) {
		return null;
	}
	return round( (float) wc_get_price_to_display( $product, array( 'price' => (float) $price, 'qty' => 1 ) ), 2 );
}

function kupe_image_set( $attachment_id ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return null;
	}
	$img = wp_get_attachment_image_url( $attachment_id, 'woocommerce_single' );
	if ( ! $img ) {
		return null;
	}
	$big = wp_get_attachment_image_url( $attachment_id, 'large' );
	$th  = wp_get_attachment_image_url( $attachment_id, 'woocommerce_thumbnail' );
	return array( 'img' => $img, 'big' => $big ? $big : $img, 'th' => $th ? $th : $img );
}

/** Attachment IDs from a comma-separated list. */
function kupe_ids( $value ) {
	return array_values( array_filter( array_map( 'absint', explode( ',', (string) $value ) ) ) );
}

function kupe_build_catalogue() {
	$colours  = kupe_colours();
	$products = array();

	$range_cats = wp_list_pluck( kupe_ranges(), 'cat' );
	$query      = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 200,
			'category' => $range_cats,
			'orderby'  => 'menu_order',
			'order'    => 'ASC',
			'type'     => array( 'simple', 'variable' ),
			'visibility' => 'catalog',
		)
	);

	foreach ( $query as $product ) {
		$item = kupe_build_product( $product, $colours );
		if ( $item ) {
			$products[] = $item;
		}
	}

	// Keep the order of the ranges, then the product menu order inside each range.
	$order = array_flip( wp_list_pluck( kupe_ranges(), 'id' ) );
	usort( $products, function ( $a, $b ) use ( $order ) {
		return ( $order[ $a['cat'] ] ?? 99 ) - ( $order[ $b['cat'] ] ?? 99 );
	} );

	$categories = array();
	foreach ( kupe_ranges() as $r ) {
		$categories[] = array(
			'id'    => $r['id'],
			'name'  => $r['name'],
			'short' => $r['name'],
			'nav'   => $r['nav'],
			'blurb' => $r['blurb'],
			'img'   => $r['image'],
			'url'   => $r['url'],
		);
	}

	return array(
		'colours'    => $colours,
		'core'       => kupe_core_colours(),
		'categories' => $categories,
		'products'   => $products,
	);
}

function kupe_build_product( WC_Product $product, array &$colours ) {
	$id  = $product->get_id();
	$cat = kupe_range_of_product( $id );
	if ( ! $cat ) {
		return null;
	}
	$meta = function ( $key ) use ( $product ) {
		return trim( (string) $product->get_meta( '_kupe_' . $key ) );
	};

	$parent_image   = kupe_image_set( $product->get_image_id() );
	$parent_gallery = array_values( array_filter( array_map( 'kupe_image_set', $product->get_gallery_image_ids() ) ) );

	$item = array(
		'id'       => $product->get_slug(),
		'wc'       => $id,
		'cat'      => $cat,
		'name'     => $product->get_name(),
		'url'      => get_permalink( $id ),
		'kicker'   => $meta( 'kicker' ),
		'blurb'    => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
		'features' => array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $meta( 'features' ) ) ) ) ),
		'fit'      => $meta( 'fit' ),
		'sign'     => $meta( 'sign' ),
	);
	foreach ( array( 'badge', 'tags' ) as $k ) {
		if ( '' !== $meta( $k ) ) {
			$item[ $k ] = 'tags' === $k ? array_map( 'trim', explode( ',', $meta( $k ) ) ) : $meta( $k );
		}
	}
	if ( (int) $meta( 'pairs' ) ) {
		$item['pairs'] = (int) $meta( 'pairs' );
	}
	if ( 'yes' === $meta( 'same_image' ) ) {
		$item['sameImage'] = true;
	}
	$worth = (float) $meta( 'worth' );

	$selects = json_decode( $meta( 'selects' ), true );
	if ( is_array( $selects ) && $selects ) {
		$item['selects'] = kupe_clean_selects( $selects );
	}

	/* ── prices and variants ── */
	$prices   = array();   // size ('' when no size) → [now, regular]
	$variants = array();   // colour → variant
	$sizes    = array();
	$stock    = array();   // colour → size → in stock

	if ( $product->is_type( 'variable' ) ) {
		$size_terms = kupe_attribute_options( $product, 'pa_size' );
		$sizes      = $size_terms;
		$colour_opt = kupe_attribute_options( $product, 'pa_colour' );

		foreach ( $product->get_children() as $vid ) {
			$v = wc_get_product( $vid );
			if ( ! $v || ! $v->exists() || 'publish' !== $v->get_status() ) {
				continue;
			}
			$attrs = $v->get_attributes(); // e.g. [pa_colour => black, pa_size => m]; '' means "any".
			$c     = isset( $attrs['pa_colour'] ) && '' !== $attrs['pa_colour'] ? $attrs['pa_colour'] : ( $colour_opt ? '*' : 'multi' );
			$s     = isset( $attrs['pa_size'] ) ? kupe_size_label( $attrs['pa_size'] ) : '';
			$now   = kupe_display_price( $v, $v->get_price() );
			$reg   = kupe_display_price( $v, $v->get_regular_price() );
			if ( null === $now ) {
				continue;
			}
			$in = $v->is_in_stock();
			$targets_c = '*' === $c ? $colour_opt : array( $c );
			$targets_s = '' === $s && $sizes ? $sizes : array( $s );
			foreach ( $targets_c as $cc ) {
				foreach ( $targets_s as $ss ) {
					$stock[ $cc ][ $ss ] = ! empty( $stock[ $cc ][ $ss ] ) || $in;
					if ( $in || ! isset( $prices[ $ss ] ) ) {
						$prices[ $ss ] = array( $now, $reg );
					}
				}
				if ( ! isset( $variants[ $cc ] ) || ( empty( $variants[ $cc ]['_img'] ) && $v->get_image_id() ) ) {
					$set  = kupe_image_set( $v->get_image_id() );
					$gal  = array_values( array_filter( array_map( 'kupe_image_set', kupe_ids( $v->get_meta( '_kupe_gallery' ) ) ) ) );
					$variants[ $cc ] = array( 'c' => $cc, '_img' => $set ? $set : $parent_image, '_gal' => $gal );
				}
			}
		}
		// Keep the colour order set on the product's attribute.
		if ( $colour_opt ) {
			$ordered = array();
			foreach ( $colour_opt as $cc ) {
				if ( isset( $variants[ $cc ] ) ) {
					$ordered[ $cc ] = $variants[ $cc ];
				}
			}
			$variants = $ordered;
		}
	} else {
		$now        = kupe_display_price( $product, $product->get_price() );
		$reg        = kupe_display_price( $product, $product->get_regular_price() );
		$prices[''] = array( $now, $reg );
		$colour_opt = kupe_attribute_options( $product, 'pa_colour' );
		$c          = 1 === count( $colour_opt ) ? $colour_opt[0] : 'multi';
		$variants[ $c ] = array( 'c' => $c, '_img' => $parent_image, '_gal' => array() );
		$stock[ $c ][''] = $product->is_in_stock();
	}

	if ( ! $variants || ! $prices ) {
		return null;
	}

	/* variants → front-end shape */
	$out = array();
	foreach ( $variants as $c => $v ) {
		if ( ! isset( $colours[ $c ] ) ) {
			// A colour the theme has no swatch for: still show it, with a neutral swatch.
			$colours_term  = get_term_by( 'slug', $c, 'pa_colour' );
			$colours[ $c ] = array( 'name' => $colours_term ? $colours_term->name : ucwords( str_replace( '-', ' ', $c ) ), 'hex' => '#8D9299', 'tint' => '#E4E2DC' );
		}
		$img = $v['_img'] ? $v['_img'] : array( 'img' => wc_placeholder_img_src( 'woocommerce_single' ), 'big' => wc_placeholder_img_src( 'woocommerce_single' ), 'th' => wc_placeholder_img_src() );
		$gal = $v['_gal'];
		if ( ! $gal && ( 1 === count( $variants ) || ! empty( $item['sameImage'] ) ) ) {
			$gal = $parent_gallery;
		}
		$in_sizes = isset( $stock[ $c ] ) ? $stock[ $c ] : array();
		$row      = array(
			'c'   => $c,
			'img' => $img['img'],
			'big' => $img['big'],
			'th'  => $img['th'],
			'gal' => array_map( function ( $g ) { return array( $g['big'], $g['th'] ); }, $gal ),
		);
		if ( ! in_array( true, $in_sizes, true ) ) {
			$row['out'] = true;
		} elseif ( $sizes ) {
			$sold = array_keys( array_filter( $in_sizes, function ( $x ) { return ! $x; } ) );
			if ( $sold ) {
				$row['soldSizes'] = array_values( $sold );
			}
		}
		$out[] = $row;
	}
	$item['variants'] = $out;

	/* prices → { size: {now, was} }, '' = no size. `was` is only set when the product is really on sale. */
	$p = array();
	foreach ( $prices as $s => $pr ) {
		list( $now, $reg ) = $pr;
		$p[ $s ] = array( 'now' => $now );
		if ( null !== $reg && $reg > $now + 0.004 ) {
			$p[ $s ]['was'] = $reg;
		}
	}
	if ( $sizes ) {
		$sorted = array();
		foreach ( $sizes as $s ) {
			if ( isset( $p[ $s ] ) ) {
				$sorted[ $s ] = $p[ $s ];
			}
		}
		$p = $sorted;
		$item['sizes'] = array_keys( $p );
	}
	$item['prices'] = (object) $p;
	if ( $worth > 0 ) {
		$item['worth'] = round( $worth, 2 );
	}

	return $item;
}

/** Term slugs of a taxonomy attribute, in the order set on the product. */
function kupe_attribute_options( WC_Product $product, $taxonomy ) {
	$attrs = $product->get_attributes();
	if ( ! isset( $attrs[ $taxonomy ] ) ) {
		return array();
	}
	$attr = $attrs[ $taxonomy ];
	if ( ! $attr->is_taxonomy() ) {
		return array_map( 'sanitize_title', $attr->get_options() );
	}
	$slugs = array();
	foreach ( $attr->get_options() as $term_id ) {
		$term = get_term( $term_id, $taxonomy );
		if ( $term && ! is_wp_error( $term ) ) {
			$slugs[] = 'pa_size' === $taxonomy ? kupe_size_label( $term->slug ) : $term->slug;
		}
	}
	return $slugs;
}

/** Size term slug → label shown on the chips ("xxl" → "XXL", "5-6" stays "5-6"). */
function kupe_size_label( $slug ) {
	$term = get_term_by( 'slug', $slug, 'pa_size' );
	return $term ? $term->name : strtoupper( $slug );
}

/** Size label → term slug. */
function kupe_size_slug( $label ) {
	$term = get_term_by( 'name', $label, 'pa_size' );
	return $term ? $term->slug : sanitize_title( $label );
}

/** Combo options: [{id, label, values:[…]}]. Keeps only safe characters. */
function kupe_clean_selects( array $selects ) {
	$clean = array();
	foreach ( $selects as $s ) {
		if ( empty( $s['id'] ) || empty( $s['label'] ) || empty( $s['values'] ) || ! is_array( $s['values'] ) ) {
			continue;
		}
		$clean[] = array(
			'id'     => sanitize_key( $s['id'] ),
			'label'  => sanitize_text_field( $s['label'] ),
			'values' => array_values( array_map( 'sanitize_text_field', $s['values'] ) ),
		);
	}
	return $clean;
}

/** The catalogue plus what this page needs (links, bag endpoints, free delivery threshold). */
function kupe_catalogue_for_page() {
	$data = kupe_catalogue();
	$offer = kupe_offer();
	$data['offer']    = $offer['label'] ? $offer : null;
	$data['freeShip'] = kupe_free_ship_threshold();
	$data['links']    = array(
		'home'      => kupe_link( 'home' ),
		'shop'      => kupe_link( 'shop' ),
		'gear'      => kupe_link( 'gear' ),
		'checkout'  => kupe_link( 'checkout' ),
		'stockists' => kupe_link( 'stockists' ),
		'exchange'  => kupe_link( 'exchange' ),
		'shipping'  => kupe_link( 'shipping' ),
		'sizes'     => kupe_link( 'sizes' ),
	);
	$data['ajax']    = array(
		'cart' => WC_AJAX::get_endpoint( 'kupe_cart' ),
		'add'  => WC_AJAX::get_endpoint( 'kupe_add' ),
		'qty'  => WC_AJAX::get_endpoint( 'kupe_qty' ),
		'form' => admin_url( 'admin-ajax.php?action=kupe_form' ),
	);
	$data['contact'] = kupe_contact();
	return $data;
}
