<?php
/**
 * "Kupe details" on the product edit screen: the extra design content the shop pages show.
 * Plus an "Extra images" field on each variation, and a check that every combo is cheaper than its pieces.
 */

defined( 'ABSPATH' ) || exit;

function kupe_detail_fields() {
	return array(
		'kicker'     => array( 'Kicker', 'text', 'Short line above the product name, e.g. “SA’s No.1 grip sock”.' ),
		'badge'      => array( 'Badge', 'text', 'Optional label on the photo, e.g. “Bestseller” or “New”.' ),
		'features'   => array( 'Why you’ll love it', 'textarea', 'One point per line.' ),
		'fit'        => array( 'Fit', 'text', 'e.g. “One size fits most (UK4–UK12)”.' ),
		'sign'       => array( 'Sign-off line', 'text', 'e.g. “Stay locked in. Stay ahead.”' ),
		'worth'      => array( 'Combos: price of the pieces bought separately (R)', 'number', 'Shown crossed out next to the combo price, with “Save R…”. Leave empty for other products.' ),
		'pairs'      => array( 'Combos: number of pairs', 'number', 'Shown large on the home page combo cards.' ),
		'same_image' => array( 'Combos: one photo for every colour', 'checkbox', 'Tick when the combo photo is the same whatever colour is chosen.' ),
		'selects'    => array( 'Combos: options to choose (JSON)', 'textarea', 'For combos where the shopper picks each piece, e.g. [{"id":"top-size","label":"Top size","values":["S","M","L"]}]. Leave empty otherwise.' ),
		'tags'       => array( 'Search words', 'text', 'Extra words people might search for, comma-separated (e.g. kidz).' ),
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'kupe-details', 'Kupe details', 'kupe_details_box', 'product', 'normal', 'high' );
} );

function kupe_details_box( $post ) {
	wp_nonce_field( 'kupe_details', 'kupe_details_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( kupe_detail_fields() as $key => $f ) {
		list( $label, $type, $help ) = $f;
		$name  = 'kupe_' . $key;
		$value = get_post_meta( $post->ID, '_kupe_' . $key, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'textarea' === $type ) {
			echo '<textarea class="large-text" rows="4" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'checkbox' === $type ) {
			echo '<input type="checkbox" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="yes"' . checked( 'yes', $value, false ) . '>';
		} else {
			echo '<input class="regular-text" type="' . esc_attr( $type ) . '" step="0.01" min="0" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '<p class="description">' . esc_html( $help ) . '</p></td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! isset( $_POST['kupe_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kupe_details_nonce'] ) ), 'kupe_details' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( kupe_detail_fields() as $key => $f ) {
		$name = 'kupe_' . $key;
		$raw  = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : '';
		switch ( $f[1] ) {
			case 'textarea':
				$val = 'selects' === $key ? kupe_sanitize_selects_json( $raw ) : sanitize_textarea_field( $raw );
				break;
			case 'checkbox':
				$val = 'yes' === $raw ? 'yes' : '';
				break;
			case 'number':
				$val = '' === trim( $raw ) ? '' : (string) round( (float) $raw, 2 );
				break;
			default:
				$val = sanitize_text_field( $raw );
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, '_kupe_' . $key );
		} else {
			update_post_meta( $post_id, '_kupe_' . $key, $val );
		}
	}
	kupe_flush_catalogue();
}, 20 );

function kupe_sanitize_selects_json( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) ) {
		add_filter( 'redirect_post_location', function ( $loc ) { return add_query_arg( 'kupe_selects_error', 1, $loc ); } );
		return '';
	}
	return wp_json_encode( kupe_clean_selects( $data ) );
}

add_action( 'admin_notices', function () {
	if ( isset( $_GET['kupe_selects_error'] ) ) {
		echo '<div class="notice notice-error"><p><b>Kupe details:</b> the combo options weren’t valid JSON, so they were cleared. Check the example under the field and save again.</p></div>';
	}
} );

/* ───────── Extra images per variation (colour) ───────── */

add_action( 'woocommerce_product_after_variable_attributes', function ( $loop, $data, $variation ) {
	$val = get_post_meta( $variation->ID, '_kupe_gallery', true );
	echo '<div class="form-row form-row-full"><label>Extra images for this colour (attachment IDs, comma-separated)</label>';
	echo '<input type="text" name="kupe_gallery[' . (int) $loop . ']" value="' . esc_attr( $val ) . '" placeholder="e.g. 123, 124, 125"></div>';
}, 10, 3 );

add_action( 'woocommerce_save_product_variation', function ( $variation_id, $i ) {
	if ( isset( $_POST['kupe_gallery'][ $i ] ) ) {
		$ids = implode( ',', kupe_ids( sanitize_text_field( wp_unslash( $_POST['kupe_gallery'][ $i ] ) ) ) );
		update_post_meta( $variation_id, '_kupe_gallery', $ids );
	}
}, 10, 2 );

/* ───────── Combo price check ─────────
   A combo must always cost less than buying its pairs one by one at today's price (sale prices included).
   The old site got this wrong during Black November. This warns on the Products screen when it happens. */

function kupe_combo_problems() {
	$problems = array();
	$single   = null;
	foreach ( kupe_catalogue()['products'] as $p ) {
		if ( 'calf-grip-socks' === $p['id'] ) {
			$single = kupe_from_price( $p )['now'];
		}
	}
	foreach ( kupe_catalogue()['products'] as $p ) {
		$now = kupe_from_price( $p )['now'];
		if ( ! empty( $p['pairs'] ) && $single && $now >= $p['pairs'] * $single - 0.004 ) {
			$problems[] = sprintf( '%s costs %s, but %d single pairs cost %s today.', $p['name'], kupe_money( $now ), $p['pairs'], kupe_money( $p['pairs'] * $single ) );
		}
		if ( ! empty( $p['worth'] ) && $now >= $p['worth'] ) {
			$problems[] = sprintf( '%s costs %s, which is not less than its pieces (%s).', $p['name'], kupe_money( $now ), kupe_money( $p['worth'] ) );
		}
	}
	return $problems;
}

add_action( 'admin_notices', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'edit-product', 'product', 'dashboard' ), true ) || ! current_user_can( 'edit_products' ) ) {
		return;
	}
	$problems = kupe_combo_problems();
	if ( $problems ) {
		echo '<div class="notice notice-warning"><p><b>Combo prices to check:</b> a combo should always cost less than buying the same items separately.</p><ul style="list-style:disc;margin-left:20px">';
		foreach ( $problems as $p ) {
			echo '<li>' . esc_html( $p ) . '</li>';
		}
		echo '</ul></div>';
	}
} );
