<?php
/**
 * A payment method for showing the shop to people. It goes through the real WooCommerce payment steps
 * (approve, decline, refund) but never asks for a card and never moves money.
 */
defined( 'ABSPATH' ) || exit;

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
			return;
		}
		class Mullion_Demo_Gateway extends WC_Payment_Gateway {
			public function __construct() {
				$this->id                 = 'mullion_demo';
				$this->method_title       = __( 'Demo payment', 'mullion-shop' );
				$this->method_description = __( 'Test the whole checkout without a card. No money is taken.', 'mullion-shop' );
				$this->has_fields         = true;
				$this->supports           = array( 'products', 'refunds' );
				$this->init_form_fields();
				$this->init_settings();
				$this->title       = $this->get_option( 'title' );
				$this->description = $this->get_option( 'description' );
				add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
			}
			public function init_form_fields() {
				$this->form_fields = array(
					'enabled'     => array( 'title' => __( 'Enable', 'mullion-shop' ), 'type' => 'checkbox', 'label' => __( 'Accept demo payments', 'mullion-shop' ), 'default' => 'yes' ),
					'title'       => array( 'title' => __( 'Title', 'mullion-shop' ), 'type' => 'text', 'default' => __( 'Demo payment', 'mullion-shop' ) ),
					'description' => array( 'title' => __( 'Description', 'mullion-shop' ), 'type' => 'textarea', 'default' => __( 'This is a demo shop. Choose what the bank should answer. No card is needed and no money is taken.', 'mullion-shop' ) ),
				);
			}
			public function payment_fields() {
				echo '<p>' . esc_html( $this->description ) . '</p>';
				echo '<p><label><input type="radio" name="mullion_demo_result" value="approve" checked> ' . esc_html__( 'Approve the payment', 'mullion-shop' ) . '</label></p>';
				echo '<p><label><input type="radio" name="mullion_demo_result" value="decline"> ' . esc_html__( 'Decline the payment', 'mullion-shop' ) . '</label></p>';
			}
			public function process_payment( $order_id ) {
				$order  = wc_get_order( $order_id );
				$answer = isset( $_POST['mullion_demo_result'] ) ? sanitize_key( $_POST['mullion_demo_result'] ) : ''; // phpcs:ignore -- WooCommerce checks the checkout nonce.
				if ( 'approve' !== $answer ) {
					$order->update_status( 'failed', __( 'Demo payment declined.', 'mullion-shop' ) );
					wc_add_notice( __( 'The demo bank declined this payment. Choose "Approve the payment" and place the order again.', 'mullion-shop' ), 'error' );
					return array( 'result' => 'failure' );
				}
				$order->add_order_note( __( 'Demo payment approved. No money was taken.', 'mullion-shop' ) );
				$order->payment_complete( 'DEMO-' . strtoupper( wp_generate_password( 10, false ) ) );
				WC()->cart->empty_cart();
				return array( 'result' => 'success', 'redirect' => $this->get_return_url( $order ) );
			}
			public function process_refund( $order_id, $amount = null, $reason = '' ) {
				wc_get_order( $order_id )->add_order_note( sprintf( __( 'Demo refund of %1$s. %2$s', 'mullion-shop' ), wp_strip_all_tags( wc_price( $amount ) ), $reason ) );
				return true;
			}
		}
		add_filter( 'woocommerce_payment_gateways', function ( $list ) { $list[] = 'Mullion_Demo_Gateway'; return $list; } );
	},
	20
);

/* The same method inside the block checkout. */
add_action(
	'woocommerce_blocks_loaded',
	function () {
		if ( ! class_exists( '\Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType' ) ) {
			return;
		}
		final class Mullion_Demo_Blocks extends \Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType {
			protected $name = 'mullion_demo';
			public function initialize() {
				$this->settings = get_option( 'woocommerce_mullion_demo_settings', array() );
			}
			public function is_active() {
				return 'no' !== $this->get_setting( 'enabled', 'yes' );
			}
			public function get_payment_method_script_handles() {
				$file = 'assets/demo-payment.js';
				wp_register_script( 'mullion-demo-payment', plugins_url( $file, MULLION_FILE ), array( 'wc-blocks-registry', 'wc-settings', 'wp-element' ), (string) filemtime( plugin_dir_path( MULLION_FILE ) . $file ), true );
				return array( 'mullion-demo-payment' );
			}
			public function get_payment_method_data() {
				return array(
					'title'       => $this->get_setting( 'title', __( 'Demo payment', 'mullion-shop' ) ),
					'description' => $this->get_setting( 'description', __( 'This is a demo shop. Choose what the bank should answer. No card is needed and no money is taken.', 'mullion-shop' ) ),
					'supports'    => array( 'products' ),
				);
			}
		}
		add_action( 'woocommerce_blocks_payment_method_type_registration', function ( $registry ) { $registry->register( new Mullion_Demo_Blocks() ); } );
	}
);