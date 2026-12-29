<?php
/** Our own REST API: the addresses that n8n can call, and only with the secret key. */
defined( 'ABSPATH' ) || exit;

function ma_has_key( WP_REST_Request $request ) {
	$secret = (string) get_option( 'ma_secret' );
	return '' !== $secret && hash_equals( $secret, (string) $request->get_header( 'x_mullion_secret' ) );
}
function ma_plans() {
	return array( 'normal' => __( 'Normal box', 'mullion-automation' ), 'heat_pack' => __( 'Heat pack', 'mullion-automation' ), 'wait' => __( 'Wait, too hot', 'mullion-automation' ), 'check' => __( 'A person must check', 'mullion-automation' ) );
}
function ma_labels() {
	return array( 'advice' => __( 'Choosing a plant', 'mullion-automation' ), 'care' => __( 'Sick plant', 'mullion-automation' ), 'order' => __( 'About an order', 'mullion-automation' ), 'business' => __( 'Office plants', 'mullion-automation' ), 'spam' => __( 'Spam', 'mullion-automation' ), 'unclear' => __( 'A person must check', 'mullion-automation' ) );
}

/** Orders that still wait for payment, with their age in days. */
function ma_unpaid() {
	$list = array();
	foreach ( wc_get_orders( array( 'limit' => 100, 'type' => 'shop_order', 'status' => 'on-hold', 'orderby' => 'date', 'order' => 'ASC' ) ) as $order ) {
		$list[] = array( 'order_id' => $order->get_id(), 'days' => ma_age( $order ), 'reminded' => (bool) $order->get_meta( '_ma_reminded' ) );
	}
	return $list;
}
function ma_age( $order ) {
	return (int) floor( ( time() - $order->get_date_created()->getTimestamp() ) / DAY_IN_SECONDS );
}

add_action(
	'rest_api_init',
	function () {
		$text  = function ( $max ) { return array( 'type' => 'string', 'required' => true, 'maxLength' => $max, 'sanitize_callback' => 'sanitize_textarea_field', 'validate_callback' => 'rest_validate_request_arg' ); };
		$route = function ( $path, $method, $args, $callback ) { register_rest_route( 'mullion-automation/v1', $path, array( 'methods' => $method, 'permission_callback' => 'ma_has_key', 'args' => $args, 'callback' => $callback ) ); };
		$order = function ( $request ) { $order = wc_get_order( (int) $request['id'] ); return $order instanceof WC_Order ? $order : new WP_Error( 'no_order', 'There is no order with this number.', array( 'status' => 404 ) ); };

		// POST /orders/12/packing  how to pack this order.
		$route(
			'/orders/(?P<id>\d+)/packing',
			'POST',
			array( 'plan' => array( 'type' => 'string', 'required' => true, 'enum' => array_keys( ma_plans() ) ), 'note' => $text( 600 ) ),
			function ( $request ) use ( $order ) {
				$order = $order( $request );
				if ( is_wp_error( $order ) ) {
					return $order;
				}
				$new = $order->get_meta( '_ma_note' ) !== $request['note'];
				$order->update_meta_data( '_ma_plan', $request['plan'] );
				$order->update_meta_data( '_ma_note', $request['note'] );
				$order->save();
				if ( $new ) {
					$order->add_order_note( 'n8n: ' . ma_plans()[ $request['plan'] ] . '. ' . $request['note'] );
				}
				return array( 'saved' => true, 'order_id' => $order->get_id(), 'plan' => $request['plan'] );
			}
		);
		// GET /unpaid  orders that wait for payment.
		$route( '/unpaid', 'GET', array(), function () { return array( 'orders' => ma_unpaid() ); } );
		// POST /orders/12/remind  one friendly email. The shop checks the age itself, so n8n can never remind too early or twice.
		$route(
			'/orders/(?P<id>\d+)/remind',
			'POST',
			array(),
			function ( $request ) use ( $order ) {
				$order = $order( $request );
				if ( is_wp_error( $order ) ) {
					return $order;
				}
				if ( ! $order->has_status( 'on-hold' ) || ma_age( $order ) < 1 || $order->get_meta( '_ma_reminded' ) ) {
					return array( 'done' => false, 'why' => 'Nothing to do for this order.' );
				}
				$order->update_meta_data( '_ma_reminded', time() );
				$order->save();
				wp_mail( $order->get_billing_email(), sprintf( 'Your plants are waiting (order %s)', $order->get_order_number() ), sprintf( "Hello %s,\n\nWe have kept your plants for you, but the order is not paid yet. Please use the payment link we sent you.\n\nIf we do not hear from you within three days of your order, we cancel it. That costs you nothing.\n\nMullion", $order->get_billing_first_name() ) );
				$order->add_order_note( 'n8n: not paid after one day. A reminder was sent to the customer.' );
				return array( 'done' => true, 'order_id' => $order->get_id() );
			}
		);
		// POST /orders/12/cancel  only when it is still unpaid after three days. WooCommerce puts the plants back in stock.
		$route(
			'/orders/(?P<id>\d+)/cancel',
			'POST',
			array(),
			function ( $request ) use ( $order ) {
				$order = $order( $request );
				if ( is_wp_error( $order ) ) {
					return $order;
				}
				if ( ! $order->has_status( 'on-hold' ) || ma_age( $order ) < 3 ) {
					return array( 'done' => false, 'why' => 'Nothing to do for this order.' );
				}
				$order->update_status( 'cancelled', 'n8n: not paid after three days. The plants are back in stock.' );
				return array( 'done' => true, 'order_id' => $order->get_id() );
			}
		);
		// POST /letters/12  what the message is about, and a draft answer.
		$route(
			'/letters/(?P<id>\d+)',
			'POST',
			array( 'label' => array( 'type' => 'string', 'required' => true, 'enum' => array_keys( ma_labels() ) ), 'urgent' => array( 'type' => 'boolean', 'required' => true ), 'draft' => $text( 3000 ), 'by' => $text( 40 ) ),
			function ( $request ) {
				$id = (int) $request['id'];
				if ( 'message' !== get_post_type( $id ) ) {
					return new WP_Error( 'no_letter', 'There is no message with this number.', array( 'status' => 404 ) );
				}
				foreach ( array( 'label', 'urgent', 'draft', 'by' ) as $key ) {
					update_post_meta( $id, "_ma_$key", is_bool( $request[ $key ] ) ? (int) $request[ $key ] : wp_slash( $request[ $key ] ) );
				}
				return array( 'saved' => true, 'letter_id' => $id, 'label' => $request['label'] );
			}
		);
		// POST /notify  an email to the shop owner, never to anyone else.
		$route( '/notify', 'POST', array( 'subject' => array_merge( $text( 150 ), array( 'sanitize_callback' => 'sanitize_text_field' ) ), 'message' => $text( 5000 ) ), function ( $request ) { return array( 'sent' => wp_mail( get_option( 'admin_email' ), $request['subject'], $request['message'] ) ); } );
	}
);