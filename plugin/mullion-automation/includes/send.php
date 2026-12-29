<?php
/** Webhooks: when an order or a message arrives, WordPress sends it to n8n with the secret key. */
defined( 'ABSPATH' ) || exit;

function ma_addresses() {
	return array(
		'order'  => array( __( 'n8n address for orders', 'mullion-automation' ), 'http://127.0.0.1:5678/webhook/mullion-order' ),
		'letter' => array( __( 'n8n address for messages', 'mullion-automation' ), 'http://127.0.0.1:5678/webhook/mullion-letter' ),
		'unpaid' => array( __( 'n8n address for unpaid orders', 'mullion-automation' ), 'http://127.0.0.1:5678/webhook/mullion-unpaid' ),
	);
}
function ma_url( $event ) {
	return get_option( "ma_{$event}_url", ma_addresses()[ $event ][1] );
}

/* A new order waits until it is paid, so it starts as "On hold", not "Processing". */
add_filter( 'woocommerce_cod_process_payment_order_status', function () { return 'on-hold'; } );

add_action( 'woocommerce_order_status_on-hold', function ( $id ) { ma_send( 'order', $id ); } );
add_action( 'wp_after_insert_post', function ( $id, $post, $update ) { if ( ! $update && 'message' === $post->post_type ) { ma_send( 'letter', $id ); } }, 10, 3 );
add_action( 'ma_retry', 'ma_send', 10, 3 );

/** Only what n8n needs. For an order that is the postcode and the plants, not the customer's name or email. */
function ma_payload( $event, $id ) {
	if ( 'letter' === $event ) {
		$post = get_post( $id );
		if ( ! $post || 'message' !== $post->post_type ) {
			return null;
		}
		$parts = explode( "\n\n", $post->post_content, 2 );
		$line  = function ( $name ) use ( $parts ) { return preg_match( "/^$name: (.+)$/m", $parts[0], $m ) ? trim( $m[1] ) : ''; };
		return array( 'letter_id' => $id, 'name' => $line( 'From' ), 'email' => $line( 'Email' ), 'topic' => $line( 'About' ), 'message' => $parts[1] ?? '' );
	}
	$order = wc_get_order( $id );
	if ( ! $order ) {
		return null;
	}
	return array(
		'order_id' => $order->get_id(),
		'total'    => (float) $order->get_total(),
		'postcode' => $order->get_shipping_postcode() ? $order->get_shipping_postcode() : $order->get_billing_postcode(),
		'items'    => implode( ', ', array_map( function ( $item ) { return $item->get_quantity() . ' x ' . $item->get_name(); }, array_values( $order->get_items() ) ) ),
		'limits'   => function_exists( 'md_limits' ) ? md_limits() : array( 'cold' => 3, 'hot' => 28 ),
	);
}

function ma_send( $event, $id, $try = 1 ) {
	$data = ma_payload( $event, $id );
	$url  = ma_url( $event );
	if ( ! $url || ! $data ) {
		return 0;
	}
	$code = ma_post( $url, $data, (string) get_option( 'ma_secret' ), "$event $id", $try );
	// 400 and 403 are our own mistakes, and trying again changes nothing. No answer, 404, 429 or 5xx may work later.
	if ( ( in_array( $code, array( 0, 404, 429 ), true ) || $code >= 500 ) && $try < 4 ) {
		as_schedule_single_action( time() + $try * 2 * MINUTE_IN_SECONDS, 'ma_retry', array( $event, $id, $try + 1 ), 'mullion-automation' );
	}
	return $code;
}

/** Sends one request and writes the result in the log. Returns the status code, or 0 if nobody answered. */
function ma_post( $url, $data, $secret, $label, $try = 1 ) {
	$answer = wp_remote_post( $url, array( 'timeout' => 5, 'redirection' => 0, 'headers' => array( 'Content-Type' => 'application/json', 'X-Mullion-Secret' => $secret ), 'body' => wp_json_encode( $data ) ) );
	$code   = is_wp_error( $answer ) ? 0 : (int) wp_remote_retrieve_response_code( $answer );
	$log    = get_option( 'ma_log', array() );
	array_unshift( $log, array( 'time' => time(), 'what' => $label, 'try' => $try, 'code' => $code ) );
	update_option( 'ma_log', array_slice( $log, 0, 30 ), false );
	return $code;
}