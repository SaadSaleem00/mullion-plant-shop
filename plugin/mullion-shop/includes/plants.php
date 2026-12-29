<?php
/** What a plant needs: a "Plant" tab on every product, and collections that fill themselves from it. */
defined( 'ABSPATH' ) || exit;

function mullion_windows() {
	return array( 'n' => __( 'North', 'mullion-shop' ), 'e' => __( 'East', 'mullion-shop' ), 's' => __( 'South', 'mullion-shop' ), 'w' => __( 'West', 'mullion-shop' ) );
}

/** Everything a template needs to know about one plant. */
function mullion_plant( $post = null ) {
	$product = wc_get_product( $post );
	if ( ! $product ) {
		return null;
	}
	$sizes = array();
	foreach ( $product->is_type( 'variable' ) ? $product->get_children() : array() as $id ) {
		$size = wc_get_product( $id );
		if ( $size && $size->is_purchasable() ) {
			$sizes[] = array( 'id' => $id, 'name' => $size->get_attribute( 'pa_size' ), 'pot' => $size->get_description(), 'price' => (float) $size->get_price(), 'stock' => $size->is_in_stock(), 'max' => max( 1, min( 20, (int) ( $size->get_stock_quantity() ?? 20 ) ) ) );
		}
	}
	return array(
		'id'      => $product->get_id(),
		'product' => $product,
		'name'    => $product->get_name(),
		'url'     => $product->get_permalink(),
		'latin'   => $product->get_meta( 'mullion_latin' ),
		'windows' => array_values( array_filter( explode( ',', (string) $product->get_meta( 'mullion_windows' ) ) ) ),
		'water'   => (int) $product->get_meta( 'mullion_water' ),
		'weeks'   => (int) $product->get_meta( 'mullion_weeks' ),
		'grows'   => $product->get_meta( 'mullion_grows' ),
		'pets'    => 'yes' === $product->get_meta( 'mullion_pets' ),
		'sizes'   => $sizes,
		'price'   => (float) $product->get_price(),
		'max'     => max( 1, min( 20, (int) ( $product->get_stock_quantity() ?? 20 ) ) ),
		'images'  => array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ),
	);
}

/* The "Plant" tab in the product editor. */
add_filter( 'woocommerce_product_data_tabs', function ( $tabs ) { $tabs['mullion'] = array( 'label' => __( 'Plant', 'mullion-shop' ), 'target' => 'mullion_plant', 'class' => array(), 'priority' => 15 ); return $tabs; } );
add_action(
	'woocommerce_product_data_panels',
	function () {
		$product = wc_get_product( get_the_ID() );
		$now     = $product ? explode( ',', (string) $product->get_meta( 'mullion_windows' ) ) : array();
		echo '<div id="mullion_plant" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		woocommerce_wp_text_input( array( 'id' => 'mullion_latin', 'label' => __( 'Latin name', 'mullion-shop' ) ) );
		echo '<fieldset class="form-field"><legend>' . esc_html__( 'Happy at a window facing', 'mullion-shop' ) . '</legend>';
		foreach ( mullion_windows() as $key => $name ) {
			printf( '<label style="float:none;width:auto;margin:0 1em 0 0"><input type="checkbox" name="mullion_windows[]" value="%s" %s> %s</label>', esc_attr( $key ), checked( in_array( $key, $now, true ), true, false ), esc_html( $name ) );
		}
		echo '</fieldset>';
		woocommerce_wp_text_input( array( 'id' => 'mullion_water', 'label' => __( 'Water every (days)', 'mullion-shop' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 1, 'max' => 90 ) ) );
		woocommerce_wp_text_input( array( 'id' => 'mullion_weeks', 'label' => __( 'Can be forgotten for (weeks)', 'mullion-shop' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'max' => 12 ) ) );
		woocommerce_wp_text_input( array( 'id' => 'mullion_grows', 'label' => __( 'Grows to', 'mullion-shop' ), 'placeholder' => '1.5 m' ) );
		woocommerce_wp_checkbox( array( 'id' => 'mullion_pets', 'label' => __( 'Safe with pets', 'mullion-shop' ), 'description' => __( 'Not poisonous to cats and dogs', 'mullion-shop' ) ) );
		echo '</div></div>';
	}
);
add_action(
	'woocommerce_admin_process_product_object', // WooCommerce has already checked the nonce and the user's permission here.
	function ( $product ) {
		// phpcs:disable WordPress.Security.NonceVerification
		foreach ( array( 'latin', 'grows' ) as $key ) {
			$product->update_meta_data( "mullion_$key", sanitize_text_field( wp_unslash( $_POST[ "mullion_$key" ] ?? '' ) ) );
		}
		$product->update_meta_data( 'mullion_water', min( 90, absint( $_POST['mullion_water'] ?? 0 ) ) );
		$product->update_meta_data( 'mullion_weeks', min( 12, absint( $_POST['mullion_weeks'] ?? 0 ) ) );
		$product->update_meta_data( 'mullion_pets', isset( $_POST['mullion_pets'] ) ? 'yes' : 'no' );
		$chosen = array_map( 'sanitize_key', (array) ( $_POST['mullion_windows'] ?? array() ) );
		$product->update_meta_data( 'mullion_windows', implode( ',', array_intersect( array_keys( mullion_windows() ), $chosen ) ) );
		// phpcs:enable
	}
);

/* Automatic collections: WooCommerce has none, so this puts each plant in the right ones whenever it is saved. */
function mullion_sort_plant( $id ) {
	$product = wc_get_product( $id );
	if ( ! $product || $product->is_type( 'variation' ) || ! $product->get_meta( 'mullion_latin' ) ) {
		return;
	}
	$plant = mullion_plant( $product );
	$rules = array( 'safe-with-pets' => $plant['pets'], 'hard-to-kill' => $plant['weeks'] >= 3 );
	foreach ( array( 'n' => 'north', 'e' => 'east', 's' => 'south', 'w' => 'west' ) as $key => $name ) {
		$rules[ "$name-window" ] = in_array( $key, $plant['windows'], true );
	}
	foreach ( $rules as $slug => $fits ) {
		if ( term_exists( $slug, 'product_cat' ) ) {
			$fits ? wp_set_object_terms( $id, $slug, 'product_cat', true ) : wp_remove_object_terms( $id, $slug, 'product_cat' );
		}
	}
}
add_action( 'woocommerce_update_product', 'mullion_sort_plant' );
add_action( 'woocommerce_new_product', 'mullion_sort_plant' );