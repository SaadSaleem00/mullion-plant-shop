<?php
/**
 * Plugin Name: Mullion Delivery
 * Description: Checks the postcode and the weather with two external APIs, and tells the customer if a plant can travel safely.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Text Domain: mullion-delivery
 */
defined( 'ABSPATH' ) || exit;

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

/** The rules, in one place. n8n receives the same numbers with every order. */
function md_limits() {
	return apply_filters( 'mullion_delivery_limits', array( 'cold' => 3, 'hot' => 28 ) );
}

/** Ask another website for JSON. Returns the status code and the data. Code 0 means nobody answered. */
function md_get( $url ) {
	$answer = wp_remote_get( $url, array( 'timeout' => 5 ) );
	if ( is_wp_error( $answer ) ) {
		return array( 0, null );
	}
	return array( (int) wp_remote_retrieve_response_code( $answer ), json_decode( wp_remote_retrieve_body( $answer ), true ) );
}

/** External API 1, postcodes.io: where is this postcode? False = it does not exist. Null = the API is down. */
function md_place( $postcode ) {
	$postcode = strtoupper( preg_replace( '/[^a-z0-9]/i', '', (string) $postcode ) );
	if ( ! preg_match( '/^[A-Z]{1,2}\d[A-Z\d]?\d[A-Z]{2}$/', $postcode ) ) {
		return false;
	}
	$saved = get_transient( "md_place_$postcode" );
	if ( false !== $saved ) {
		return $saved ? $saved : false;
	}
	list( $code, $data ) = md_get( 'https://api.postcodes.io/postcodes/' . rawurlencode( $postcode ) );
	if ( 404 === $code ) {
		set_transient( "md_place_$postcode", array(), DAY_IN_SECONDS );
		return false;
	}
	if ( 200 !== $code || ! isset( $data['result']['latitude'], $data['result']['longitude'] ) ) {
		return null;
	}
	$place = array( 'postcode' => $data['result']['postcode'], 'town' => (string) $data['result']['admin_district'], 'lat' => round( $data['result']['latitude'], 1 ), 'lon' => round( $data['result']['longitude'], 1 ) );
	set_transient( "md_place_$postcode", $place, MONTH_IN_SECONDS );
	return $place;
}

/** External API 2, Open-Meteo: the coldest and warmest temperature of each day. Saved for 3 hours. */
function md_weather( $lat, $lon ) {
	$key   = 'md_weather_' . md5( "$lat,$lon" );
	$saved = get_transient( $key );
	if ( $saved ) {
		return $saved;
	}
	list( $code, $data ) = md_get( add_query_arg( array( 'latitude' => $lat, 'longitude' => $lon, 'daily' => 'temperature_2m_min,temperature_2m_max', 'timezone' => 'Europe/London', 'forecast_days' => 14 ), 'https://api.open-meteo.com/v1/forecast' ) );
	if ( 200 !== $code || empty( $data['daily']['time'] ) ) {
		return null;
	}
	$days = array();
	foreach ( $data['daily']['time'] as $i => $date ) {
		if ( isset( $data['daily']['temperature_2m_min'][ $i ], $data['daily']['temperature_2m_max'][ $i ] ) ) {
			$days[ $date ] = array( (float) $data['daily']['temperature_2m_min'][ $i ], (float) $data['daily']['temperature_2m_max'][ $i ] );
		}
	}
	set_transient( $key, $days, 3 * HOUR_IN_SECONDS );
	return $days;
}

/** Plants leave on Monday, Tuesday and Wednesday. After noon, it is the next sending day. */
function md_plan( $days, DateTimeImmutable $now ) {
	$limits = md_limits();
	$day    = (int) $now->format( 'G' ) < 12 ? $now : $now->modify( '+1 day' );
	$first  = null;
	for ( $i = 0; $i < 12; $i++, $day = $day->modify( '+1 day' ) ) {
		if ( (int) $day->format( 'N' ) > 3 ) {
			continue;
		}
		$trip = array();
		for ( $n = 0; $n <= 3; $n++ ) {
			$date = $day->modify( "+$n days" )->format( 'Y-m-d' );
			if ( isset( $days[ $date ] ) ) {
				$trip[] = $days[ $date ];
			}
		}
		if ( count( $trip ) < 4 ) {
			break;
		}
		$min   = min( array_column( $trip, 0 ) );
		$max   = max( array_column( $trip, 1 ) );
		$first = $first ?? array( 'min' => $min, 'max' => $max );
		if ( $max <= $limits['hot'] ) {
			$late = $first['max'] > $limits['hot'];
			return array( 'plan' => $late ? 'wait' : ( $min < $limits['cold'] ? 'heat_pack' : 'normal' ), 'min' => $late ? $first['min'] : $min, 'max' => $late ? $first['max'] : $max, 'send_on' => $day->format( 'Y-m-d' ) );
		}
	}
	return $first ? $first + array( 'plan' => 'wait', 'send_on' => '' ) : null;
}

/** GET /wp-json/mullion/v1/travel?postcode=LS1 4AP. The box on the plant page asks this. */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'mullion/v1',
			'/travel',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array( 'postcode' => array( 'type' => 'string', 'required' => true, 'maxLength' => 12 ) ),
				'callback'            => function ( $request ) {
					$key   = 'md_rate_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
					$asked = (int) get_transient( $key );
					if ( $asked >= 40 ) {
						return new WP_Error( 'slow_down', __( 'That is a lot of postcodes. Try again in ten minutes.', 'mullion-delivery' ), array( 'status' => 429 ) );
					}
					set_transient( $key, $asked + 1, 10 * MINUTE_IN_SECONDS );
					$place = md_place( $request['postcode'] );
					if ( false === $place ) {
						return new WP_Error( 'no_postcode', __( 'We cannot find this postcode. Use a full UK postcode, like LS1 4AP.', 'mullion-delivery' ), array( 'status' => 404 ) );
					}
					$days = $place ? md_weather( $place['lat'], $place['lon'] ) : null;
					$plan = $days ? md_plan( $days, new DateTimeImmutable( 'now', new DateTimeZone( 'Europe/London' ) ) ) : null;
					if ( ! $plan ) {
						return new WP_Error( 'no_weather', __( 'We cannot see the weather right now. You can still order: we check it before we pack.', 'mullion-delivery' ), array( 'status' => 503 ) );
					}
					return $plan + array( 'town' => $place['town'] );
				},
			)
		);
	}
);

/** At the checkout: stop a postcode that does not exist. If the API is down, let the order through. */
add_action(
	'woocommerce_checkout_validate_order_before_payment',
	function ( $order, $errors ) {
		$postcode = $order->get_shipping_postcode() ? $order->get_shipping_postcode() : $order->get_billing_postcode();
		if ( 'GB' === ( $order->get_shipping_country() ? $order->get_shipping_country() : $order->get_billing_country() ) && false === md_place( $postcode ) ) {
			$errors->add( 'mullion_postcode', __( 'We cannot find this postcode. Please check it, so your plants reach you.', 'mullion-delivery' ) );
		}
	},
	10,
	2
);

/** The box on the plant page. */
add_action(
	'woocommerce_single_product_summary',
	function () {
		?>
		<form class="travel" data-url="<?php echo esc_url( rest_url( 'mullion/v1/travel' ) ); ?>" novalidate>
			<label for="travel-postcode"><?php esc_html_e( 'Can it travel to you this week?', 'mullion-delivery' ); ?></label>
			<div><input id="travel-postcode" name="postcode" autocomplete="postal-code" maxlength="12" placeholder="<?php esc_attr_e( 'Your postcode', 'mullion-delivery' ); ?>"><button type="submit"><?php esc_html_e( 'Check the weather', 'mullion-delivery' ); ?></button></div>
			<p class="travel-answer" role="status" hidden></p>
			<p class="travel-source"><?php esc_html_e( 'Weather data by', 'mullion-delivery' ); ?> <a href="https://open-meteo.com/" rel="nofollow">Open-Meteo.com</a></p>
		</form>
		<?php
	},
	35
);
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_product() ) {
			foreach ( array( 'css', 'js' ) as $type ) {
				$file = "assets/travel.$type";
				$args = array( 'mullion-delivery', plugins_url( $file, __FILE__ ), array(), (string) filemtime( __DIR__ . "/$file" ) );
				'css' === $type ? wp_enqueue_style( ...$args ) : wp_enqueue_script( ...array_merge( $args, array( true ) ) );
			}
		}
	}
);