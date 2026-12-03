<?php
/**
 * Creates the 18 products of the design (from design-prototype/assets/js/data.js) in a WooCommerce store.
 * For a TEST or STAGING site only. On the live store, products already exist and are migrated by hand
 * (see docs/launch-plan.md), because orders, stock and Takealot links point at the existing products.
 *
 *   node tools/export-catalogue.js > tools/content/catalogue.json
 *   wp eval-file tools/import-products.php
 *
 * Safe to run again: products that already exist (same slug) are skipped.
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WooCommerce' ) ) {
	fwrite( STDERR, "Run with: wp eval-file tools/import-products.php (WooCommerce must be active)\n" );
	return;
}
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$root = dirname( __DIR__ );
$cat  = json_decode( file_get_contents( $root . '/tools/content/catalogue.json' ), true );
if ( ! $cat ) {
	WP_CLI::error( 'tools/content/catalogue.json missing. Run: node tools/export-catalogue.js > tools/content/catalogue.json' );
}
$img_dir = $root . '/design-prototype/assets/img/';

/* ── attributes ── */
function kupe_imp_attribute( $slug, $name ) {
	$id = wc_attribute_taxonomy_id_by_name( $slug );
	if ( ! $id ) {
		$id = wc_create_attribute( array( 'name' => $name, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false ) );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
	}
	$tax = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy( $tax, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
	}
	return array( 'id' => $id, 'tax' => $tax );
}
$colour_attr = kupe_imp_attribute( 'colour', 'Colour' );
$size_attr   = kupe_imp_attribute( 'size', 'Size' );

function kupe_imp_term( $tax, $slug, $name, $order ) {
	$t = get_term_by( 'slug', $slug, $tax );
	if ( ! $t ) {
		$r = wp_insert_term( $name, $tax, array( 'slug' => $slug ) );
		if ( is_wp_error( $r ) ) {
			WP_CLI::error( "$tax $slug: " . $r->get_error_message() );
		}
		$t = get_term( $r['term_id'], $tax );
	}
	update_term_meta( $t->term_id, 'order', $order );
	return $t;
}
$i = 0;
foreach ( $cat['colours'] as $slug => $c ) {
	if ( 'multi' !== $slug ) {
		kupe_imp_term( 'pa_colour', $slug, $c['name'], $i++ );
	}
}
$all_sizes = array( '5-6', '7-9', '10-12', '13-15', 'XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL' );
foreach ( $all_sizes as $i => $s ) {
	kupe_imp_term( 'pa_size', sanitize_title( $s ), $s, $i );
}

/* ── categories (the five ranges) ── */
$range_cat = array();
foreach ( $cat['categories'] as $r ) {
	$slugs = array( 'socks' => 'grip-socks', 'skins' => 'skins', 'headwear' => 'anti-sweat-caps', 'towels' => 'sweat-towels', 'combos' => 'sales-combos' );
	$slug  = $slugs[ $r['id'] ];
	$t     = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $t ) {
		$res = wp_insert_term( $r['nav'], 'product_cat', array( 'slug' => $slug, 'description' => $r['blurb'] ) );
		$t   = get_term( $res['term_id'], 'product_cat' );
	}
	$range_cat[ $r['id'] ] = (int) $t->term_id;
}

/* ── images ── */
$img_cache = array();
function kupe_imp_image( $rel, $post_id = 0 ) {
	global $img_cache, $img_dir;
	if ( isset( $img_cache[ $rel ] ) ) {
		return $img_cache[ $rel ];
	}
	$path = $img_dir . $rel;
	if ( ! file_exists( $path ) ) {
		WP_CLI::warning( "missing image $rel" );
		return 0;
	}
	$tmp = wp_tempnam( basename( $path ) );
	copy( $path, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $path ), 'tmp_name' => $tmp ), $post_id );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "image $rel: " . $id->get_error_message() );
		return 0;
	}
	$img_cache[ $rel ] = $id;
	return $id;
}

/* ── products ── */
$featured = array( 'calf-grip-socks', 'long-sleeve-skins', 'short-skins', 'secret-grip-socks', 'anti-sweat-cap', 'quick-dry-sweat-towel', 'knee-grip-socks', 'three-quarter-skins' );
$order    = 0;
foreach ( $cat['products'] as $p ) {
	$order++;
	if ( get_page_by_path( $p['id'], OBJECT, 'product' ) ) {
		WP_CLI::log( "skip {$p['id']} (exists)" );
		continue;
	}
	$colours = array_values( array_filter( array_map( function ( $v ) { return $v['c']; }, $p['variants'] ), function ( $c ) { return 'multi' !== $c; } ) );
	$sizes   = isset( $p['sizes'] ) ? $p['sizes'] : array();
	$variable = count( $colours ) > 1 || $sizes;

	$product = $variable ? new WC_Product_Variable() : new WC_Product_Simple();
	$product->set_name( $p['name'] );
	$product->set_slug( $p['id'] );
	$product->set_status( 'publish' );
	$product->set_menu_order( $order );
	$product->set_short_description( $p['blurb'] );
	$product->set_category_ids( array( $range_cat[ $p['cat'] ] ) );
	$product->set_featured( in_array( $p['id'], $featured, true ) );
	$product->set_sku( 'KUPE-' . strtoupper( substr( md5( $p['id'] ), 0, 6 ) ) );

	$attrs = array();
	if ( $colours ) {
		$a = new WC_Product_Attribute();
		$a->set_id( $colour_attr['id'] );
		$a->set_name( 'pa_colour' );
		$a->set_options( array_map( function ( $c ) { return get_term_by( 'slug', $c, 'pa_colour' )->term_id; }, $colours ) );
		$a->set_visible( true );
		$a->set_variation( $variable && count( $colours ) > 1 );
		$attrs[] = $a;
	}
	if ( $sizes ) {
		$a = new WC_Product_Attribute();
		$a->set_id( $size_attr['id'] );
		$a->set_name( 'pa_size' );
		$a->set_options( array_map( function ( $s ) { return get_term_by( 'slug', sanitize_title( $s ), 'pa_size' )->term_id; }, $sizes ) );
		$a->set_visible( true );
		$a->set_variation( true );
		$attrs[] = $a;
	}
	$product->set_attributes( $attrs );
	if ( ! $variable ) {
		$product->set_regular_price( (string) $p['price'] );
	}
	$pid = $product->save();

	$main = kupe_imp_image( $p['variants'][0]['img'], $pid );
	$product->set_image_id( $main );
	if ( ! $variable || ! empty( $p['sameImage'] ) || 1 === count( $p['variants'] ) ) {
		$gal = array();
		foreach ( (array) ( $p['variants'][0]['gal'] ?? array() ) as $g ) {
			$gal[] = kupe_imp_image( $g, $pid );
		}
		$product->set_gallery_image_ids( array_filter( $gal ) );
	}

	$meta = array(
		'kicker'   => $p['kicker'] ?? '',
		'features' => implode( "\n", $p['features'] ?? array() ),
		'fit'      => $p['fit'] ?? '',
		'sign'     => $p['sign'] ?? '',
		'badge'    => $p['badge'] ?? '',
		'pairs'    => $p['pairs'] ?? '',
		'worth'    => $p['was'] ?? '',
		'same_image' => ! empty( $p['sameImage'] ) ? 'yes' : '',
		'selects'  => ! empty( $p['selects'] ) ? wp_json_encode( $p['selects'] ) : '',
		'tags'     => ! empty( $p['tags'] ) ? implode( ',', $p['tags'] ) : '',
	);
	foreach ( $meta as $k => $v ) {
		if ( '' !== (string) $v ) {
			$product->update_meta_data( '_kupe_' . $k, (string) $v );
		}
	}
	if ( ! $variable && ! empty( $p['variants'][0]['out'] ) ) {
		$product->set_stock_status( 'outofstock' );
	}
	$product->save();

	if ( $variable ) {
		$vi = 0;
		foreach ( $p['variants'] as $v ) {
			$c = $v['c'];
			foreach ( ( $sizes ? $sizes : array( '' ) ) as $s ) {
				$var = new WC_Product_Variation();
				$var->set_parent_id( $pid );
				$va = array();
				if ( count( $colours ) > 1 ) {
					$va['pa_colour'] = $c;
				}
				if ( '' !== $s ) {
					$va['pa_size'] = sanitize_title( $s );
				}
				$var->set_attributes( $va );
				$price = ( '' !== $s && ! empty( $p['kidsSizes'] ) && in_array( $s, $p['kidsSizes'], true ) ) ? $p['kidsPrice'] : $p['price'];
				$var->set_regular_price( (string) $price );
				$var->set_menu_order( $vi++ );
				$var->set_stock_status( ! empty( $v['out'] ) ? 'outofstock' : 'instock' );
				$var->set_image_id( kupe_imp_image( $v['img'], $pid ) );
				$vid = $var->save();
				if ( ! empty( $v['gal'] ) && empty( $p['sameImage'] ) ) {
					$ids = array_filter( array_map( function ( $g ) use ( $pid ) { return kupe_imp_image( $g, $pid ); }, $v['gal'] ) );
					update_post_meta( $vid, '_kupe_gallery', implode( ',', $ids ) );
				}
			}
		}
		WC_Product_Variable::sync( $pid );
	}
	WP_CLI::log( "created {$p['id']} (#$pid)" );
}

delete_transient( 'kupe_catalogue_v1' );
WP_CLI::success( 'Products imported.' );
