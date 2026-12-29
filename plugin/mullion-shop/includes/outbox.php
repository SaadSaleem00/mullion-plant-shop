<?php
/**
 * On a local copy there is no mail server, so emails would vanish. Instead they are kept under "Outbox",
 * where you can open them and see exactly what a customer would get.
 */
defined( 'ABSPATH' ) || exit;

if ( 'local' !== wp_get_environment_type() ) {
	return;
}
add_action(
	'init',
	function () {
		register_post_type(
			'outbox',
			array(
				'labels'               => array( 'name' => __( 'Outbox', 'mullion-shop' ), 'singular_name' => __( 'Email', 'mullion-shop' ), 'edit_item' => __( 'Read email', 'mullion-shop' ), 'not_found' => __( 'No emails yet. Place a test order and its emails appear here.', 'mullion-shop' ) ),
				'public'               => false,
				'show_ui'              => true,
				'menu_icon'            => 'dashicons-email',
				'supports'             => array( 'title' ),
				'capability_type'      => 'page',
				'map_meta_cap'         => true,
				'capabilities'         => array( 'create_posts' => 'do_not_allow' ),
				'register_meta_box_cb' => function () {
					add_meta_box(
						'mullion-email',
						__( 'Email', 'mullion-shop' ),
						function ( $post ) {
							printf( '<iframe sandbox title="%s" style="width:100%%;height:75vh;border:0;background:#fff" srcdoc="%s"></iframe>', esc_attr( $post->post_title ), esc_attr( get_post_meta( $post->ID, 'mullion_email', true ) ) );
						},
						'outbox'
					);
				},
			)
		);
	}
);
add_filter(
	'pre_wp_mail',
	function ( $done, $mail ) {
		$to = implode( ', ', (array) $mail['to'] );
		$id = wp_insert_post( array( 'post_type' => 'outbox', 'post_status' => 'private', 'post_title' => wp_slash( $mail['subject'] . ' (to ' . $to . ')' ) ) );
		if ( $id ) {
			update_post_meta( $id, 'mullion_email', wp_slash( $mail['message'] ) );
		}
		return true;
	},
	10,
	2
);