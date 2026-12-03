<?php
defined( 'ABSPATH' ) || exit;
$kupe_ct = kupe_contact();
?>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer__grid">
			<div class="footer__lead">
				<a class="brand" href="<?php echo esc_url( kupe_link( 'home' ) ); ?>" aria-label="Kupe Active — home"><?php echo kupe_logo( 'lg-foot' ); ?><span>Kupe Active</span></a>
				<div class="footer__social">
					<p class="mono footer__follow">Follow us on social</p>
					<ul class="socials">
						<?php foreach ( $kupe_ct['social'] as $kupe_n => $kupe_u ) : ?>
							<li><a class="social" href="<?php echo esc_url( $kupe_u ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $kupe_n ); ?>" aria-label="<?php echo esc_attr( $kupe_n ); ?> (opens in a new tab)"><?php echo kupe_icon( strtolower( $kupe_n ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
			<nav aria-label="Shop links"><h2>Shop</h2><ul>
				<li><a href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">All gear</a></li>
			</ul></nav>
			<nav aria-label="Company links"><h2>Company</h2><ul>
				<li><a href="<?php echo esc_url( kupe_link( 'about' ) ); ?>">Story</a></li>
				<li><a href="<?php echo esc_url( kupe_link( 'reseller' ) ); ?>">Become a reseller</a></li>
			</ul></nav>
			<nav aria-label="Help links"><h2>Help</h2><ul>
				<?php foreach ( kupe_help_links() as $kupe_n => $kupe_u ) : ?>
					<li><a href="<?php echo esc_url( $kupe_u ); ?>"><?php echo esc_html( $kupe_n ); ?></a></li>
				<?php endforeach; ?>
			</ul></nav>
			<div><h2>Talk to us</h2><address>
				<a href="<?php echo esc_url( kupe_link( 'contact' ) ); ?>">Contact</a>
				<a href="tel:<?php echo esc_attr( $kupe_ct['tel'] ); ?>"><?php echo esc_html( $kupe_ct['phone'] ); ?></a>
				<a href="mailto:<?php echo esc_attr( $kupe_ct['email'] ); ?>"><?php echo esc_html( $kupe_ct['email'] ); ?></a>
				<a href="<?php echo esc_url( $kupe_ct['map'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $kupe_ct['address'] ); ?></a>
			</address></div>
		</div>
	</div>
	<div class="footer__wordwrap" aria-hidden="true"><span class="footer__word display">Kupe Active</span></div>
	<div class="wrap footer__base">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Kupe Active. All rights reserved.</span>
		<span>Believe in your fire.®</span>
	</div>
</footer>

<dialog class="drawer" id="cart" aria-labelledby="cart-title">
	<div class="drawer__head">
		<h2 class="drawer__title" id="cart-title">Your bag</h2>
		<button class="icon-btn" type="button" data-close aria-label="Close bag"><?php echo kupe_icon( 'x' ); ?></button>
	</div>
	<div class="ship-meter" data-ship></div>
	<div class="drawer__body" data-cart-items></div>
	<div class="drawer__foot" data-cart-foot hidden></div>
</dialog>

<dialog class="menu" id="menu" aria-label="Menu">
	<div class="menu__head">
		<a class="brand" href="<?php echo esc_url( kupe_link( 'home' ) ); ?>" aria-label="Kupe Active — home"><?php echo kupe_logo( 'lg-menu' ); ?><span>Kupe Active</span></a>
		<button class="icon-btn" type="button" data-close aria-label="Close menu"><?php echo kupe_icon( 'x' ); ?></button>
	</div>
	<div class="menu__body">
		<nav class="menu__main" aria-label="Main">
			<a class="display" href="<?php echo esc_url( kupe_link( 'home' ) ); ?>">Home</a>
			<a class="display" href="<?php echo esc_url( kupe_link( 'gear' ) ); ?>">Gear</a>
			<ul class="gear__list gear__list--menu"><?php kupe_gear_items(); ?></ul>
			<a class="display" href="<?php echo esc_url( kupe_link( 'about' ) ); ?>">Story</a>
			<a class="display" href="<?php echo esc_url( kupe_link( 'contact' ) ); ?>">Contact</a>
		</nav>
		<nav class="menu__sub" aria-label="Account">
			<a href="<?php echo esc_url( kupe_link( 'account' ) ); ?>"><?php echo kupe_icon( 'user' ); ?> My account</a><a href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear</a>
		</nav>
	</div>
</dialog>

<dialog class="search" id="search" aria-label="Search products">
	<form class="search__bar" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php echo kupe_icon( 'search' ); ?>
		<label class="sr" for="q">Search products</label>
		<input id="q" name="s" type="search" placeholder="Search socks, skins, colours…" autocomplete="off" enterkeyhint="search">
		<input type="hidden" name="post_type" value="product">
		<button class="icon-btn" type="button" data-close aria-label="Close search"><?php echo kupe_icon( 'x' ); ?></button>
	</form>
	<div class="search__results" data-results aria-live="polite"></div>
</dialog>

<dialog class="sheet" id="quick" aria-labelledby="quick-title"></dialog>
<div class="toasts" aria-live="polite" aria-atomic="false"></div>

<?php wp_footer(); ?>
</body>
</html>
