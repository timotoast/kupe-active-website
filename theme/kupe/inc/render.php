<?php
/**
 * Server-side HTML that matches what assets/js/site.js draws, so product names, prices and links are in the
 * page for search engines and for the first paint. site.js then adds the interactive parts.
 */

defined( 'ABSPATH' ) || exit;

function kupe_icon( $name ) {
	static $icons = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.3 6.7h.01"/>',
		'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'tiktok'    => '<path d="M14 3v11.2a4.2 4.2 0 1 1-4.2-4.2"/><path d="M14 3c.3 2.9 2.3 4.9 5.2 5.2"/>',
		'youtube'   => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><path d="M9.75 15.02l5.75-3.27-5.75-3.27v6.54z"/>',
		'bag'       => '<path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/>',
		'bagPlus'   => '<path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/><path d="M12 11.5v5M9.5 14h5"/>',
		'menu'      => '<path d="M4 8h16M4 16h16"/>',
		'x'         => '<path d="M6 6l12 12M18 6L6 18"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrowUR'   => '<path d="M7 17L17 7M8 7h9v9"/>',
		'plus'      => '<path d="M12 5v14M5 12h14"/>',
		'minus'     => '<path d="M5 12h14"/>',
		'check'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'chev'      => '<path d="M6 9l6 6 6-6"/>',
		'truck'     => '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="17.5" cy="17.5" r="1.5"/>',
		'swap'      => '<path d="M4 8h13l-3-3M20 16H7l3 3"/>',
		'pin'       => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'alert'     => '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/>',
		'user'      => '<circle cx="12" cy="8.5" r="3.75"/><path d="M4.5 20c1.2-3.6 4-5.5 7.5-5.5s6.3 1.9 7.5 5.5"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( $icons[ $name ] ?? '' ) . '</svg>';
}

function kupe_logo( $gradient_id = '' ) {
	$d    = 'M8.09.06l416.44,212.99L0,429.26h165.3l266.16-136.45s54.62-19.94,54.62-81.21-65.31-82.94-65.31-82.94L170.22.06H8.09ZM505.74,429.26h73.55V.06h-73.55v429.2ZM914.22,0l-250.56,128.6s-65.31,21.67-65.31,82.94,54.62,81.21,54.62,81.21l266.16,136.45h165.3l-424.53-216.21L1076.34,0h-162.13Z';
	$defs = $gradient_id ? '<defs><linearGradient id="' . esc_attr( $gradient_id ) . '" x1="0" x2="1084" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#545eaa"/><stop offset=".25" stop-color="#b44198"/><stop offset=".5" stop-color="#d22730"/><stop offset=".72" stop-color="#fbad18"/><stop offset=".88" stop-color="#dfe32d"/><stop offset="1" stop-color="#61bb46"/></linearGradient></defs>' : '';
	return '<svg viewBox="0 0 1084.43 429.26" aria-hidden="true" focusable="false">' . $defs . '<path fill="' . ( $gradient_id ? 'url(#' . esc_attr( $gradient_id ) . ')' : 'currentColor' ) . '" d="' . $d . '"/></svg>';
}

/** R1,979 · R186.75 (same format as the front end). */
function kupe_money( $n ) {
	$n = round( (float) $n, 2 );
	$s = number_format( $n, 2, '.', ',' );
	return 'R' . preg_replace( '/\.00$/', '', $s );
}

/* ───────── prices (mirrors priceOf / fromPrice / saving in site.js) ───────── */

function kupe_price_for( $p, $size = '' ) {
	$prices = (array) $p['prices'];
	if ( '' !== $size && isset( $prices[ $size ] ) ) {
		$pr = $prices[ $size ];
	} elseif ( 1 === count( $prices ) ) {
		$pr = reset( $prices );
	} else {
		return null;
	}
	return kupe_with_worth( $p, $pr );
}

function kupe_from_price( $p ) {
	$best = null;
	foreach ( (array) $p['prices'] as $pr ) {
		if ( null === $best || $pr['now'] < $best['now'] ) {
			$best = $pr;
		}
	}
	return kupe_with_worth( $p, $best );
}

function kupe_has_range( $p ) {
	$nows = array();
	foreach ( (array) $p['prices'] as $pr ) {
		$nows[ (string) $pr['now'] ] = true;
	}
	return count( $nows ) > 1;
}

/** Combos show what the pieces would cost on their own ("worth"), crossed out. */
function kupe_with_worth( $p, $pr ) {
	if ( ! empty( $p['worth'] ) && $p['worth'] > $pr['now'] ) {
		return array( 'now' => $pr['now'], 'was' => $p['worth'], 'worth' => true );
	}
	return $pr;
}

function kupe_price_html( $pr, $from = false ) {
	$was = '';
	if ( ! empty( $pr['was'] ) ) {
		$label = ! empty( $pr['worth'] ) ? 'bought separately ' : 'was ';
		$was   = ' <s><span class="sr">' . $label . '</span>' . esc_html( kupe_money( $pr['was'] ) ) . '</s>';
	}
	return '<span class="price">' . ( $from ? '<small>From</small> ' : '' ) . '<b>' . esc_html( kupe_money( $pr['now'] ) ) . '</b>' . $was . '</span>';
}

/** "Save R79" for combos, "−25%" for products on sale, '' otherwise. */
function kupe_saving( $p ) {
	if ( ! empty( $p['worth'] ) ) {
		$from = kupe_from_price( $p );
		return $p['worth'] > $from['now'] ? 'Save ' . kupe_money( $p['worth'] - $from['now'] ) : '';
	}
	$pct = 0;
	foreach ( (array) $p['prices'] as $pr ) {
		if ( ! empty( $pr['was'] ) && $pr['was'] > 0 ) {
			$pct = max( $pct, (int) round( ( $pr['was'] - $pr['now'] ) / $pr['was'] * 100 ) );
		}
	}
	return $pct ? '−' . $pct . '%' : '';
}

/* ───────── product cards ───────── */

function kupe_pick_variant( $p, $pref ) {
	foreach ( $p['variants'] as $v ) {
		if ( $v['c'] === $pref && empty( $v['out'] ) ) {
			return $v;
		}
	}
	foreach ( $p['variants'] as $v ) {
		if ( empty( $v['out'] ) ) {
			return $v;
		}
	}
	return $p['variants'][0];
}

function kupe_colour( $c ) {
	$all = kupe_catalogue()['colours'];
	return isset( $all[ $c ] ) ? $all[ $c ] : $all['multi'];
}

function kupe_swatch_bg( $c ) {
	$k = kupe_colour( $c );
	if ( ! empty( $k['multi'] ) ) {
		return 'conic-gradient(#61bb46,#545eaa,#b44198,#d22730,#fbad18,#dfe32d,#61bb46)';
	}
	return ! empty( $k['hex2'] ) ? 'linear-gradient(135deg, ' . $k['hex'] . ' 50%, ' . $k['hex2'] . ' 50%)' : $k['hex'];
}

function kupe_product_url( $p, $c = '' ) {
	return ( $c && 'multi' !== $c && count( $p['variants'] ) > 1 ) ? add_query_arg( 'colour', $c, $p['url'] ) : $p['url'];
}

function kupe_card_html( $p, $pref = 'black', $i = 0 ) {
	$v         = kupe_pick_variant( $p, $pref );
	$avail     = array_values( array_filter( $p['variants'], function ( $x ) { return empty( $x['out'] ); } ) );
	$show_dots = count( $avail ) > 1 && empty( $p['sameImage'] );
	$max       = 5;
	$saving    = kupe_saving( $p );
	$badges    = ( $saving ? '<span class="pill pill--sale">' . esc_html( $saving ) . '</span>' : '' ) . ( ! empty( $p['badge'] ) ? '<span class="pill">' . esc_html( $p['badge'] ) . '</span>' : '' );
	$label     = ( ! empty( $p['sizes'] ) || ! empty( $p['selects'] ) ) ? 'Choose options for ' . $p['name'] : 'Add ' . $p['name'] . ' to bag';
	$url       = kupe_product_url( $p, $v['c'] );

	$dots = '';
	if ( $show_dots ) {
		usort( $avail, function ( $a, $b ) use ( $v ) { return ( $b['c'] === $v['c'] ) - ( $a['c'] === $v['c'] ); } );
		$dots .= '<div class="card__dots" role="group" aria-label="' . esc_attr( 'Colours for ' . $p['name'] ) . '">';
		foreach ( array_slice( $avail, 0, $max ) as $x ) {
			$name  = kupe_colour( $x['c'] )['name'];
			$dots .= '<button class="dot" type="button" data-c="' . esc_attr( $x['c'] ) . '" aria-pressed="' . ( $x['c'] === $v['c'] ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $name ) . '" title="' . esc_attr( $name ) . '" style="--sw:' . esc_attr( kupe_swatch_bg( $x['c'] ) ) . '"><i></i></button>';
		}
		if ( count( $avail ) > $max ) {
			$dots .= '<span class="card__more num">+' . ( count( $avail ) - $max ) . '</span>';
		}
		$dots .= '</div>';
	}

	$kicker = '';
	if ( 'combos' === $p['cat'] ) {
		$kicker = '<p class="card__kicker">' . esc_html( $p['kicker'] ) . ( ! empty( $p['sameImage'] ) ? ' · ' . count( $avail ) . ' colours' : '' ) . '</p>';
	}

	return '
<article class="card reveal card--flip" data-id="' . esc_attr( $p['id'] ) . '" data-colour="' . esc_attr( $v['c'] ) . '" data-base="' . esc_attr( $v['c'] ) . '" style="--i:' . ( $i % 4 ) . '">
  <div class="card__top">
    <div class="card__media tile" style="--tint:#FFFFFF"><img src="' . esc_url( $v['img'] ) . '" alt="" width="800" height="800" loading="lazy" decoding="async"></div>
    <div class="card__badges">' . $badges . '</div>
    <button class="card__add" type="button" data-quick aria-label="' . esc_attr( $label ) . '">' . kupe_icon( 'bagPlus' ) . '</button>
  </div>
  <div class="card__body">
    <div class="card__row">
      <h3 class="card__name"><a href="' . esc_url( $url ) . '" data-card-link>' . esc_html( $p['name'] ) . '</a></h3>
      ' . kupe_price_html( kupe_from_price( $p ), kupe_has_range( $p ) ) . '
    </div>
    ' . $kicker . $dots . '
  </div>
</article>';
}

function kupe_product_by_slug( $slug ) {
	foreach ( kupe_catalogue()['products'] as $p ) {
		if ( $p['id'] === $slug ) {
			return $p;
		}
	}
	return null;
}

function kupe_products_in( $range_id ) {
	return array_values( array_filter( kupe_catalogue()['products'], function ( $p ) use ( $range_id ) { return ! $range_id || $p['cat'] === $range_id; } ) );
}

/** "From R186.75" for the Gear menu. */
function kupe_range_from( $range_id ) {
	$min = null;
	foreach ( kupe_products_in( $range_id ) as $p ) {
		$f = kupe_from_price( $p );
		if ( null === $min || $f['now'] < $min ) {
			$min = $f['now'];
		}
	}
	return $min;
}

/** Largest combo saving, for the "Save up to …" pill. */
function kupe_max_combo_saving() {
	$max = 0;
	foreach ( kupe_catalogue()['products'] as $p ) {
		if ( ! empty( $p['worth'] ) ) {
			$f   = kupe_from_price( $p );
			$max = max( $max, $p['worth'] - $f['now'] );
		}
	}
	return $max;
}

/** Gear menu items (header dropdown and mobile menu). */
function kupe_gear_items( $current = null ) {
	foreach ( kupe_ranges() as $r ) {
		$from    = kupe_range_from( $r['id'] );
		$is_here = $current && (int) $current->term_id === $r['term'];
		echo '<li><a class="gear__item" href="' . esc_url( $r['url'] ) . '"' . ( $is_here ? ' aria-current="page"' : '' ) . '>
			<span class="gear__thumb"><img src="' . esc_url( $r['image'] ) . '" alt="" loading="lazy"></span>
			<span class="gear__text"><b>' . esc_html( $r['nav'] ) . '</b>' . ( null !== $from ? '<small>From ' . esc_html( kupe_money( $from ) ) . '</small>' : '' ) . '</span>
			' . ( 'combos' === $r['id'] ? '<span class="pill pill--sale">Save</span>' : '' ) . '
		</a></li>';
	}
}

function kupe_range_url( $id ) {
	$r = kupe_range( $id );
	return $r ? $r['url'] : kupe_link( 'shop' );
}

/** Range tiles (home "Shop by gear" and the Gear page). Same markup as initTiles() in site.js. */
function kupe_range_tiles() {
	$max_saving = kupe_max_combo_saving();
	foreach ( kupe_ranges() as $i => $r ) {
		$pill = '';
		if ( 'combos' === $r['id'] && $max_saving > 0 ) {
			$pill = '<span class="pill pill--sale">Save up to ' . esc_html( kupe_money( $max_saving ) ) . '</span>';
		}
		echo '<li class="reveal" style="--i:' . (int) $i . '"><a class="tile-link' . ( 'combos' === $r['id'] ? ' tile-link--sale' : '' ) . '" href="' . esc_url( $r['url'] ) . '">
			<img src="' . esc_url( $r['image'] ) . '" alt="" loading="lazy">
			' . $pill . '
			<span class="tile-link__text"><b>' . esc_html( $r['nav'] ) . '</b></span>
		</a></li>';
	}
}
