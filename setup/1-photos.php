<?php
// Puts the photos in the media library. Run it with a part number and the number of parts, so several can run side by side.
list( $part, $parts ) = array_map( 'intval', $args );
require_once ABSPATH . 'wp-admin/includes/image.php';
add_filter( 'intermediate_image_sizes_advanced', function ( $sizes ) { return array_intersect_key( $sizes, array_flip( array( 'medium_large', 'woocommerce_thumbnail', 'thumbnail' ) ) ); } );
$files = glob( dirname( __DIR__ ) . '/photos/*.webp' ) ?: glob( getcwd() . '/photos/*.webp' );
$done  = 0;
foreach ( $files as $i => $file ) {
	$name = basename( $file, '.webp' );
	if ( $i % $parts !== $part || get_page_by_path( "photo-$name", OBJECT, 'attachment' ) ) { continue; }
	$up = wp_upload_bits( "$name.webp", null, file_get_contents( $file ) );
	if ( $up['error'] ) { echo "$name: {$up['error']}\n"; continue; }
	$id = wp_insert_attachment( array( 'post_title' => ucfirst( str_replace( '-', ' ', preg_replace( '/-\d$/', '', $name ) ) ), 'post_name' => "photo-$name", 'post_mime_type' => 'image/webp', 'post_status' => 'inherit' ), $up['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	$done++;
}
echo "part $part: $done photos\n";