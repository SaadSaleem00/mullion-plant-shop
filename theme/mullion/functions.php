<?php
defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 560, 'single_image_width' => 1100 ) );
		add_post_type_support( 'page', 'excerpt' );
		register_nav_menus( array( 'main' => __( 'Header', 'mullion' ), 'help' => __( 'Footer: help', 'mullion' ), 'legal' => __( 'Footer: policies', 'mullion' ) ) );
	}
);
function mullion_asset( $path ) { return get_theme_file_uri( "assets/$path" ) . '?v=' . filemtime( get_theme_file_path( "assets/$path" ) ); }
function mullion_img( $name ) { return get_theme_file_uri( "assets/img/$name.webp" ); }

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'mullion', mullion_asset( 'main.css' ), array(), null );
		if ( is_cart() || is_checkout() || is_account_page() ) {
			wp_enqueue_style( 'mullion-shop', mullion_asset( 'shop.css' ), array( 'mullion' ), null );
		}
		wp_enqueue_script_module( 'mullion', mullion_asset( 'main.js' ), array(), null );
	}
);
add_filter( 'script_module_data_mullion', function ( $data ) { return $data + array( 'api' => esc_url_raw( rest_url( 'wc/store/v1' ) ), 'nonce' => wp_create_nonce( 'wc_store_api' ) ); } );
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_action(
	'wp_head',
	function () {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/familjen-normal.woff2' ) ) );
		printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/icon.svg' ) ) );
		$about = is_tax() ? term_description() : ( is_singular() && ! is_front_page() ? get_the_excerpt( get_queried_object_id() ) : get_bloginfo( 'description' ) );
		$about = wp_trim_words( wp_strip_all_tags( $about ), 28, '' );
		$image = is_singular() && has_post_thumbnail( get_queried_object_id() ) ? get_the_post_thumbnail_url( get_queried_object_id(), 'woocommerce_single' ) : mullion_img( 'sideboard' );
		foreach ( array( 'name="description"' => $about, 'property="og:title"' => wp_get_document_title(), 'property="og:description"' => $about, 'property="og:image"' => $image ) as $key => $value ) {
			printf( "<meta %s content=\"%s\">\n", $key, esc_attr( $value ) ); // phpcs:ignore -- fixed attribute names.
		}
	},
	1
);
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'comments_open', '__return_false' );
add_filter( 'excerpt_more', function () { return '…'; } );
add_filter( 'loop_shop_per_page', function () { return 60; } );

/* All products come in the order set in the admin. */
add_action( 'pre_get_posts', function ( $q ) { if ( ! is_admin() && $q->is_main_query() && ( $q->is_post_type_archive( 'product' ) || $q->is_tax( 'product_cat' ) ) ) { $q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ); } }, 20 );

/* Product page: keep WooCommerce's hooks, but use our own title, price and size buttons. */
add_action(
	'wp',
	function () {
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
		add_action( 'woocommerce_single_product_summary', function () { get_template_part( 'parts/buy' ); }, 30 );
	}
);

/** The four windows, lit where the plant is happy. */
function mullion_lights( $windows ) {
	$out = '';
	foreach ( mullion_windows() as $key => $name ) {
		$out .= sprintf( '<i class="%s">%s</i>', in_array( $key, $windows, true ) ? "on on-$key" : 'off', esc_html( mb_substr( $name, 0, 1 ) ) );
	}
	$names = array_intersect_key( mullion_windows(), array_flip( $windows ) );
	return sprintf( '<span class="lights" role="img" aria-label="%s">%s</span>', esc_attr( sprintf( __( 'Happy at a window facing %s', 'mullion' ), strtolower( implode( ', ', $names ) ) ) ), $out );
}
function mullion_price( $plant ) {
	$price = html_entity_decode( wp_strip_all_tags( wc_price( $plant['price'] ) ) );
	return count( $plant['sizes'] ) > 1 ? sprintf( __( 'from %s', 'mullion' ), $price ) : $price;
}
function mullion_logo() {
	return '<svg viewBox="0 0 24 28" width="24" height="28" aria-hidden="true"><path fill="currentColor" d="M0 0h24v28H0z"/><path fill="#aebfc9" d="M2.500 2.500h8.250v10.250H2.500z"/><path fill="#f6cdb8" d="M13.250 2.500h8.250v10.250h-8.250z"/><path fill="#ee7a45" d="M2.500 15.250h8.250V25.500H2.500z"/><path fill="#ffd02e" d="M13.250 15.250h8.250V25.500h-8.250z"/></svg><span>mullion</span>';
}
/** The plants on this page, read once from the main query. */
function mullion_loop() {
	$plants = array();
	while ( have_posts() ) {
		the_post();
		$plant = mullion_plant( get_the_ID() );
		if ( $plant ) {
			$plants[] = $plant;
		}
	}
	return $plants;
}