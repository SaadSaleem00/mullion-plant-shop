<?php
/**
 * Plugin Name: Mullion Shop
 * Description: Plant details, collections that fill themselves, care guides, a contact form, a demo payment method and an Elementor widget.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Text Domain: mullion-shop
 */
defined( 'ABSPATH' ) || exit;
define( 'MULLION_FILE', __FILE__ );

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);
foreach ( array( 'plants', 'guides', 'contact', 'payment', 'outbox', 'elementor' ) as $mullion_part ) {
	require __DIR__ . "/includes/$mullion_part.php";
}