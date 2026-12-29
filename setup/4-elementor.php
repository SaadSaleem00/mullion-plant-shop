<?php
// One page built in Elementor, with our own "Plants by window" widget on it.
$old = get_page_by_path( 'bedroom' );
$id  = wp_insert_post( array( 'ID' => $old ? $old->ID : 0, 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'bedroom', 'post_title' => 'Plants for a bedroom', 'post_excerpt' => 'Quiet plants for a room that is dark half the day.' ) );
$box = function ( $id, $kids ) { return array( 'id' => $id, 'elType' => 'container', 'settings' => array( 'content_width' => 'full', 'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '40', 'left' => '0', 'isLinked' => false ) ), 'elements' => $kids, 'isInner' => false ); };
$w   = function ( $id, $type, $set ) { return array( 'id' => $id, 'elType' => 'widget', 'widgetType' => $type, 'settings' => $set, 'elements' => array() ); };
$data = array(
	$box( 'b1a2c3d', array( $w( 'c1a2c3d', 'text-editor', array( 'editor' => '<p>Bedrooms are cooler than the rest of the house, and the curtains stay closed until you get up. These plants do not mind either of those things.</p>' ) ) ) ),
	$box( 'b2a2c3d', array( $w( 'c2a2c3d', 'mullion_window', array( 'title' => 'If the window faces north', 'window' => 'north-window', 'count' => 4 ) ) ) ),
	$box( 'b3a2c3d', array( $w( 'c3a2c3d', 'mullion_window', array( 'title' => 'If the window faces west', 'window' => 'west-window', 'count' => 4 ) ) ) ),
);
update_post_meta( $id, '_elementor_edit_mode', 'builder' );
update_post_meta( $id, '_elementor_template_type', 'wp-page' );
update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
foreach ( array( 'elementor_disable_color_schemes' => 'yes', 'elementor_disable_typography_schemes' => 'yes', 'elementor_google_font' => '0', 'elementor_allow_tracking' => 'no' ) as $k => $v ) { update_option( $k, $v ); }
$menu = wp_get_nav_menu_object( 'Help' );
if ( $menu && ! array_filter( wp_get_nav_menu_items( $menu ), function ( $i ) use ( $id ) { return (int) $i->object_id === $id; } ) ) { wp_update_nav_menu_item( $menu->term_id, 0, array( 'menu-item-title' => 'Plants for a bedroom', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $id ) ); }
\Elementor\Plugin::$instance->files_manager->clear_cache();
echo "bedroom page $id\n";