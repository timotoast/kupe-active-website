<?php
defined( 'ABSPATH' ) || exit;
$kupe_page = kupe_page_key();
$kupe_offer = kupe_offer();
$kupe_on_gear = in_array( $kupe_page, array( 'gear', 'shop', 'product' ), true );
$kupe_current_cat = is_product_category() ? get_queried_object() : null;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-page="<?php echo esc_attr( $kupe_page ); ?>">
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>

<div class="announce<?php echo $kupe_offer['label'] ? ' announce--sale' : ''; ?>" role="region" aria-label="Current offers">
	<?php if ( $kupe_offer['label'] ) : ?>
		<span><?php echo $kupe_offer['url'] ? '<a href="' . esc_url( $kupe_offer['url'] ) . '">' : ''; ?><b><?php echo esc_html( $kupe_offer['label'] ); ?></b><?php echo $kupe_offer['text'] ? ' — ' . esc_html( $kupe_offer['text'] ) : ''; ?><?php echo $kupe_offer['url'] ? '</a>' : ''; ?></span>
	<?php endif; ?>
	<span>Free SA shipping over <?php echo esc_html( kupe_money( kupe_free_ship_threshold() ) ); ?></span>
</div>

<header class="site-header" id="top">
	<div class="wrap site-header__in">
		<a class="brand" href="<?php echo esc_url( kupe_link( 'home' ) ); ?>" aria-label="Kupe Active — home"><?php echo kupe_logo( 'lg-head' ); ?><span>Kupe Active</span></a>
		<nav class="nav" aria-label="Main">
			<ul>
				<li><a href="<?php echo esc_url( kupe_link( 'home' ) ); ?>"<?php echo 'home' === $kupe_page ? ' aria-current="page"' : ''; ?>>Home</a></li>
				<li class="has-gear" data-gear>
					<a class="nav__btn" href="<?php echo esc_url( kupe_link( 'gear' ) ); ?>"<?php echo $kupe_on_gear ? ' data-current' : ''; ?>>Gear <?php echo kupe_icon( 'chev' ); ?></a>
					<div class="gear" id="gear-menu">
						<ul class="gear__list"><?php kupe_gear_items( $kupe_current_cat ); ?></ul>
						<a class="gear__all" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <?php echo kupe_icon( 'arrow' ); ?></a>
					</div>
				</li>
				<li><a href="<?php echo esc_url( kupe_link( 'about' ) ); ?>"<?php echo 'about' === $kupe_page ? ' aria-current="page"' : ''; ?>>Story</a></li>
				<li><a href="<?php echo esc_url( kupe_link( 'contact' ) ); ?>"<?php echo 'contact' === $kupe_page ? ' aria-current="page"' : ''; ?>>Contact</a></li>
			</ul>
		</nav>
		<div class="header-tools">
			<button class="icon-btn" type="button" data-open="search" aria-label="Search products"><?php echo kupe_icon( 'search' ); ?></button>
			<a class="icon-btn" href="<?php echo esc_url( kupe_link( 'account' ) ); ?>" aria-label="My account"<?php echo 'account' === $kupe_page ? ' aria-current="page"' : ''; ?>><?php echo kupe_icon( 'user' ); ?></a>
			<button class="icon-btn" type="button" data-open="cart" data-cart-btn aria-label="Open bag"><?php echo kupe_icon( 'bag' ); ?><span class="cart-count num" data-count="0" aria-hidden="true">0</span></button>
			<button class="icon-btn burger" type="button" data-open="menu" aria-label="Open menu"><?php echo kupe_icon( 'menu' ); ?></button>
		</div>
	</div>
</header>
