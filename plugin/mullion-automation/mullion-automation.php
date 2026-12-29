<?php
/**
 * Plugin Name: Mullion Automation
 * Description: Sends new orders and messages to n8n, and shows what n8n decided: how to pack an order, and what a message is about.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce, mullion-shop
 * Text Domain: mullion-automation
 */
defined( 'ABSPATH' ) || exit;

/* The secret key is made once, when the plugin is switched on. n8n and WordPress both keep a copy. */
register_activation_hook(
	__FILE__,
	function () {
		if ( ! get_option( 'ma_secret' ) ) {
			add_option( 'ma_secret', wp_generate_password( 40, false ), '', false );
		}
	}
);
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);
add_action(
	'plugins_loaded',
	function () {
		if ( class_exists( 'WooCommerce' ) ) {
			require __DIR__ . '/includes/send.php';    // 1. Webhooks: WordPress tells n8n.
			require __DIR__ . '/includes/receive.php'; // 2. REST API: n8n answers WordPress.
			require __DIR__ . '/includes/admin.php';   // 3. What you see in the admin.
		}
	}
);