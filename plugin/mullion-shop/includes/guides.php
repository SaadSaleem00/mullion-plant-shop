<?php
/** Care guides: their own type of content, with their own place in the admin and their own pages under /care/. */
defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'care_guide',
			array(
				'labels'       => array( 'name' => __( 'Care guides', 'mullion-shop' ), 'singular_name' => __( 'Care guide', 'mullion-shop' ), 'add_new_item' => __( 'Add a care guide', 'mullion-shop' ), 'edit_item' => __( 'Edit care guide', 'mullion-shop' ) ),
				'public'       => true,
				'has_archive'  => 'care',
				'rewrite'      => array( 'slug' => 'care', 'with_front' => false ),
				'menu_icon'    => 'dashicons-carrot',
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
				'show_in_rest' => true,
			)
		);
	}
);
/* One extra field: how long the job takes. */
add_action(
	'add_meta_boxes_care_guide',
	function () {
		add_meta_box(
			'mullion-guide',
			__( 'Time', 'mullion-shop' ),
			function ( $post ) {
				wp_nonce_field( 'mullion_guide', 'mullion_guide_nonce' );
				printf( '<label>%s<input type="text" name="mullion_time" value="%s" class="widefat" maxlength="40"></label>', esc_html__( 'How long it takes', 'mullion-shop' ), esc_attr( get_post_meta( $post->ID, 'mullion_time', true ) ) );
			},
			'care_guide',
			'side'
		);
	}
);
add_action(
	'save_post_care_guide',
	function ( $id ) {
		if ( ! isset( $_POST['mullion_guide_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['mullion_guide_nonce'] ), 'mullion_guide' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		update_post_meta( $id, 'mullion_time', sanitize_text_field( wp_unslash( $_POST['mullion_time'] ?? '' ) ) );
	}
);
/* Guides are shown in the order set in the admin, all on one page. */
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'care_guide' ) ) {
			$query->set( 'posts_per_page', 50 );
			$query->set( 'orderby', array( 'menu_order' => 'ASC' ) );
		}
	}
);