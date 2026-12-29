<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'mullion' ); ?></a>
<header class="top">
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Mullion, home', 'mullion' ); ?>"><?php echo mullion_logo(); // phpcs:ignore -- fixed SVG. ?></a>
	<nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e( 'Main', 'mullion' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'main', 'container' => false, 'depth' => 2, 'fallback_cb' => false ) ); ?></nav>
	<div class="tools">
		<a class="tool-account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Account', 'mullion' ); ?></a>
		<?php $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
		<a class="cart-open" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Basket', 'mullion' ); ?> <span class="cart-count" <?php echo $count ? '' : 'hidden'; ?>><?php echo esc_html( $count ); ?></span></a>
		<button class="menu-button" type="button" aria-expanded="false" aria-controls="main-nav"><?php esc_html_e( 'Menu', 'mullion' ); ?></button>
	</div>
</header>
<dialog class="cart-drawer is-empty" aria-labelledby="cart-title">
	<div class="cart-head"><h2 id="cart-title"><?php esc_html_e( 'Your basket', 'mullion' ); ?></h2><button class="cart-close" type="button"><?php esc_html_e( 'Close', 'mullion' ); ?></button></div>
	<p class="cart-status" role="status"></p>
	<ul class="cart-lines"></ul>
	<div class="cart-none"><p><?php esc_html_e( 'Nothing in here yet.', 'mullion' ); ?></p><a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See all plants', 'mullion' ); ?></a></div>
	<div class="cart-foot"><p><span><?php esc_html_e( 'Plants', 'mullion' ); ?></span><strong class="cart-total"></strong></p><p class="small"><?php esc_html_e( 'Delivery is added at checkout. It is free from £50.', 'mullion' ); ?></p><a class="button" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Go to checkout', 'mullion' ); ?></a><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Open the full basket', 'mullion' ); ?></a></div>
</dialog>
<main id="main">