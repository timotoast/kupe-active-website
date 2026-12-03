<?php
/**
 * Product page. Same markup as initProduct() in the prototype, drawn on the server so the name, price,
 * description and photos are in the page for Google. site.js adds the colour, size and gallery behaviour.
 */
defined( 'ABSPATH' ) || exit;
get_header();

the_post();
$kupe_p = kupe_product_by_slug( get_post_field( 'post_name', get_the_ID() ) );

if ( ! $kupe_p ) :
	// A product outside the five ranges (or unavailable): fall back to a simple page.
	?>
	<main id="main"><div class="wrap page-head"><h1 class="display h1"><?php the_title(); ?></h1><div class="policy"><?php the_content(); ?></div>
	<p><a class="btn btn--fire" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <?php echo kupe_icon( 'arrow' ); ?></a></p></div></main>
	<?php
	get_footer();
	return;
endif;

$kupe_range  = kupe_range( $kupe_p['cat'] );
$kupe_want   = isset( $_GET['colour'] ) ? sanitize_title( wp_unslash( $_GET['colour'] ) ) : '';
$kupe_v      = null;
foreach ( $kupe_p['variants'] as $kupe_x ) {
	if ( $kupe_x['c'] === $kupe_want && empty( $kupe_x['out'] ) ) {
		$kupe_v = $kupe_x;
	}
}
if ( ! $kupe_v ) {
	$kupe_v = kupe_pick_variant( $kupe_p, 'black' );
}
$kupe_avail  = array_values( array_filter( $kupe_p['variants'], function ( $x ) { return empty( $x['out'] ); } ) );
$kupe_many   = count( $kupe_avail ) > 1;
$kupe_saving = kupe_saving( $kupe_p );
$kupe_offer  = kupe_offer();
$kupe_from   = kupe_from_price( $kupe_p );
$kupe_price  = kupe_price_html( $kupe_from, kupe_has_range( $kupe_p ) );
$kupe_cname  = kupe_colour( $kupe_v['c'] )['name'];
$kupe_gal    = array_merge( array( array( $kupe_v['big'], $kupe_v['th'] ) ), $kupe_v['gal'] );
$kupe_dark   = 'white' === $kupe_v['c'] || 0 === strpos( $kupe_v['c'], 'white-' );

// Junior sizes cost less: list them in Fit & sizing.
$kupe_prices = (array) $kupe_p['prices'];
$kupe_junior = array();
if ( ! empty( $kupe_p['sizes'] ) && kupe_has_range( $kupe_p ) ) {
	$kupe_max = max( wp_list_pluck( $kupe_prices, 'now' ) );
	foreach ( $kupe_prices as $kupe_s => $kupe_pr ) {
		if ( $kupe_pr['now'] < $kupe_max ) {
			$kupe_junior[] = $kupe_s;
		}
	}
}
?>
<main id="main" data-pdp data-product="<?php echo esc_attr( $kupe_p['id'] ); ?>" style="min-height:70vh">
<div class="wrap">
	<nav aria-label="Breadcrumb" style="padding-block:20px"><ol class="crumbs"><li><a href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop</a></li><li><a href="<?php echo esc_url( $kupe_range['url'] ); ?>"><?php echo esc_html( $kupe_range['nav'] ); ?></a></li><li aria-current="page"><?php echo esc_html( $kupe_p['name'] ); ?></li></ol></nav>
	<div class="pdp<?php echo $kupe_dark ? ' is-dark' : ''; ?>">
		<div class="pdp__gallery">
			<div class="pdp__main tile" data-main style="--tint:<?php echo $kupe_dark ? '#0A0A0B' : '#FFFFFF'; ?>"><img src="<?php echo esc_url( $kupe_v['big'] ); ?>" alt="<?php echo esc_attr( $kupe_p['name'] . ( count( $kupe_p['variants'] ) > 1 ? ' in ' . $kupe_cname : '' ) ); ?>" width="1000" height="1000" fetchpriority="high"><div class="pdp__badges"><?php echo $kupe_saving ? '<span class="pill pill--sale">' . esc_html( $kupe_saving ) . '</span>' : ''; ?><?php echo ! empty( $kupe_p['badge'] ) ? '<span class="pill">' . esc_html( $kupe_p['badge'] ) . '</span>' : ''; ?></div></div>
			<div class="pdp__thumbs" data-thumbs><?php
			if ( count( $kupe_gal ) > 1 ) {
				foreach ( $kupe_gal as $kupe_i => $kupe_g ) {
					echo '<button class="pdp__thumb tile" type="button" data-full="' . esc_url( $kupe_g[0] ) . '" aria-pressed="' . ( 0 === $kupe_i ? 'true' : 'false' ) . '" aria-label="View image ' . ( $kupe_i + 1 ) . ' of ' . count( $kupe_gal ) . '"><img src="' . esc_url( $kupe_g[1] ) . '" alt="" loading="lazy"></button>';
				}
			}
			?></div>
		</div>
		<div class="pdp__info">
			<?php if ( $kupe_p['kicker'] ) : ?><p class="eyebrow"><?php echo esc_html( $kupe_p['kicker'] ); ?></p><?php endif; ?>
			<h1 class="pdp__title display"><?php echo esc_html( $kupe_p['name'] ); ?></h1>
			<div class="pdp__price-row"><span class="pdp__price" data-price><?php echo $kupe_price; ?></span><span data-stock></span></div>
			<?php if ( $kupe_saving ) : ?>
				<p class="pdp__save"><?php echo ! empty( $kupe_p['worth'] ) ? '<b>Combo saving:</b> ' . esc_html( $kupe_saving ) . ' vs buying separately' : '<b>' . esc_html( $kupe_offer['label'] ? $kupe_offer['label'] : 'On sale' ) . ':</b> ' . esc_html( ltrim( $kupe_saving, '−' ) ) . ' off — price already reduced'; ?></p>
			<?php endif; ?>
			<p class="pdp__blurb"><?php echo esc_html( $kupe_p['blurb'] ); ?></p>
			<form class="pdp__form" data-buy novalidate style="display:grid;gap:inherit">
				<?php if ( $kupe_many ) : ?>
					<fieldset class="opt"><legend>Colour <b data-colour-name><?php echo esc_html( $kupe_cname ); ?></b></legend><div class="swatches">
						<?php foreach ( $kupe_avail as $kupe_x ) : ?>
							<label class="swatch" style="--sw:<?php echo esc_attr( kupe_swatch_bg( $kupe_x['c'] ) ); ?>" title="<?php echo esc_attr( kupe_colour( $kupe_x['c'] )['name'] ); ?>"><input type="radio" name="colour" value="<?php echo esc_attr( $kupe_x['c'] ); ?>"<?php checked( $kupe_x['c'], $kupe_v['c'] ); ?>><i></i><span class="sr"><?php echo esc_html( kupe_colour( $kupe_x['c'] )['name'] ); ?></span></label>
						<?php endforeach; ?>
					</div></fieldset>
				<?php endif; ?>
				<?php if ( ! empty( $kupe_p['sizes'] ) ) : ?>
					<fieldset class="opt" data-size-group><legend>Size <b data-size-name>Select a size</b></legend><div class="chips on-dark">
						<?php foreach ( $kupe_p['sizes'] as $kupe_s ) : ?>
							<label class="chip"><input type="radio" name="size" value="<?php echo esc_attr( $kupe_s ); ?>" required><span><?php echo esc_html( $kupe_s ); ?></span></label>
						<?php endforeach; ?>
					</div><p class="opt__err" data-size-err hidden><?php echo kupe_icon( 'alert' ); ?><span>Choose a size to continue.</span></p>
					<p class="hint mono" style="margin-top:10px"><a href="<?php echo esc_url( kupe_link( 'sizes' ) ); ?>" style="text-decoration:underline">Size guide</a></p></fieldset>
				<?php endif; ?>
				<?php if ( ! empty( $kupe_p['selects'] ) ) : ?>
					<div class="opt-grid">
						<?php foreach ( $kupe_p['selects'] as $kupe_s ) : ?>
							<div class="opt"><label for="sel-<?php echo esc_attr( $kupe_s['id'] ); ?>"><?php echo esc_html( $kupe_s['label'] ); ?></label><span class="select select--block"><select id="sel-<?php echo esc_attr( $kupe_s['id'] ); ?>" name="<?php echo esc_attr( $kupe_s['id'] ); ?>" required><option value="">Choose…</option>
								<?php foreach ( $kupe_s['values'] as $kupe_val ) : ?><option><?php echo esc_html( $kupe_val ); ?></option><?php endforeach; ?>
							</select><?php echo kupe_icon( 'chev' ); ?></span></div>
						<?php endforeach; ?>
					</div>
					<p class="opt__err" data-sel-err hidden><?php echo kupe_icon( 'alert' ); ?><span>Choose an option for each piece to continue.</span></p>
				<?php endif; ?>
				<div class="pdp__buy">
					<div class="qty" role="group" aria-label="Quantity"><button type="button" data-step="-1" aria-label="Decrease quantity"><?php echo kupe_icon( 'minus' ); ?></button><output class="num" data-qty-out>1</output><button type="button" data-step="1" aria-label="Increase quantity"><?php echo kupe_icon( 'plus' ); ?></button></div>
					<button class="btn btn--fire btn--block" type="submit" data-add>Add to bag</button>
				</div>
			</form>
			<ul class="perks">
				<li><?php echo kupe_icon( 'truck' ); ?><span>Free SA shipping on orders over <?php echo esc_html( kupe_money( kupe_free_ship_threshold() ) ); ?></span></li>
				<li><?php echo kupe_icon( 'swap' ); ?><span><?php echo 'skins' === $kupe_p['cat'] || 'headwear' === $kupe_p['cat'] ? 'Wrong size? See the' : 'Questions about returns? See the'; ?> <a href="<?php echo esc_url( kupe_link( 'exchange' ) ); ?>">exchange policy</a></span></li>
				<li><?php echo kupe_icon( 'pin' ); ?><span>Rather try it on? <a href="<?php echo esc_url( kupe_link( 'stockists' ) ); ?>">Find a store</a> near you</span></li>
			</ul>
			<div>
				<?php if ( $kupe_p['features'] ) : ?>
				<details class="acc" open><summary>Why you’ll love it <?php echo kupe_icon( 'plus' ); ?></summary><div class="acc__body"><ul class="ticks">
					<?php foreach ( $kupe_p['features'] as $kupe_f ) : ?><li><?php echo kupe_icon( 'check' ); ?><span><?php echo esc_html( $kupe_f ); ?></span></li><?php endforeach; ?>
				</ul><?php if ( $kupe_p['sign'] ) : ?><p><strong style="color:var(--text)"><?php echo esc_html( $kupe_p['sign'] ); ?></strong></p><?php endif; ?></div></details>
				<?php endif; ?>
				<?php if ( $kupe_p['fit'] ) : ?>
				<details class="acc"><summary>Fit &amp; sizing <?php echo kupe_icon( 'plus' ); ?></summary><div class="acc__body"><p><?php echo esc_html( rtrim( $kupe_p['fit'], '.' ) ); ?>.</p>
					<?php if ( $kupe_junior ) : ?>
						<table class="size-table"><thead><tr><th scope="col">Size</th><th scope="col">Price</th></tr></thead><tbody>
							<tr><td>Junior (<?php echo esc_html( implode( ', ', $kupe_junior ) ); ?>)</td><td><?php echo esc_html( kupe_money( $kupe_prices[ $kupe_junior[0] ]['now'] ) ); ?></td></tr>
							<tr><td>All other sizes</td><td><?php echo esc_html( kupe_money( max( wp_list_pluck( $kupe_prices, 'now' ) ) ) ); ?></td></tr>
						</tbody></table>
					<?php endif; ?>
					<?php if ( 'skins' === $kupe_p['cat'] ) : ?><p>Skins are cut to fit close to the body. Between sizes? Go up for a more relaxed fit. <a href="<?php echo esc_url( kupe_link( 'sizes' ) ); ?>" style="text-decoration:underline">See the size guide</a>.</p><?php endif; ?>
				</div></details>
				<?php endif; ?>
				<details class="acc"><summary>Shipping &amp; exchanges <?php echo kupe_icon( 'plus' ); ?></summary><div class="acc__body"><p>Free shipping on South African orders over <?php echo esc_html( kupe_money( kupe_free_ship_threshold() ) ); ?>. Full details are in the <a href="<?php echo esc_url( kupe_link( 'shipping' ) ); ?>" style="text-decoration:underline">shipping policy</a> and <a href="<?php echo esc_url( kupe_link( 'exchange' ) ); ?>" style="text-decoration:underline">exchange policy</a>.</p></div></details>
			</div>
		</div>
	</div>
</div>
<section class="section section--tight" aria-labelledby="rel-h" style="border-top:1px solid var(--line)">
	<div class="wrap"><div class="section__head"><p class="eyebrow">Complete the kit</p><h2 class="display h2" id="rel-h">Pairs well with</h2></div><div class="grid-products" data-related data-server><?php
		$kupe_all = kupe_catalogue()['products'];
		$kupe_rel = array_merge(
			array_filter( $kupe_all, function ( $x ) use ( $kupe_p ) { return $x['id'] !== $kupe_p['id'] && $x['cat'] === $kupe_p['cat']; } ),
			array_filter( $kupe_all, function ( $x ) use ( $kupe_p ) { return $x['cat'] !== $kupe_p['cat'] && ! empty( $x['badge'] ); } )
		);
		foreach ( array_slice( array_values( $kupe_rel ), 0, 4 ) as $kupe_i => $kupe_x ) {
			echo kupe_card_html( $kupe_x, $kupe_v['c'], $kupe_i );
		}
	?></div></div>
</section>
<div class="buybar" data-buybar><div><b><?php echo esc_html( $kupe_p['name'] ); ?></b><span data-bar-price><?php echo $kupe_price; ?></span></div><button class="btn btn--ink btn--sm" type="button" data-bar-add>Add to bag</button></div>
<?php
// WooCommerce's structured data (name, price, stock) for Google, then the usual hook for plugins (e.g. reviews).
$GLOBALS['product'] = wc_get_product( get_the_ID() );
if ( isset( WC()->structured_data ) ) {
	WC()->structured_data->generate_product_data( $GLOBALS['product'] );
}
do_action( 'woocommerce_after_single_product' );
?>
</main>
<?php
get_footer();
