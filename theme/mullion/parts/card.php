<?php
/** One plant in a grid. */
$plant = $args['plant'] ?? mullion_plant( get_the_ID() );
if ( ! $plant ) { return; }
?>
<li class="card" data-windows="<?php echo esc_attr( implode( ' ', $plant['windows'] ) ); ?>" data-pets="<?php echo $plant['pets'] ? '1' : '0'; ?>" data-price="<?php echo esc_attr( $plant['price'] ); ?>" data-weeks="<?php echo esc_attr( $plant['weeks'] ); ?>">
	<a href="<?php echo esc_url( $plant['url'] ); ?>">
		<span class="card-pic"><?php foreach ( array_slice( $plant['images'], 0, 2 ) as $image ) { echo wp_get_attachment_image( $image, 'woocommerce_thumbnail', false, array( 'alt' => '', 'sizes' => '(max-width: 640px) 46vw, 24vw' ) ); } ?></span>
		<strong><?php echo esc_html( $plant['name'] ); ?></strong>
		<em><?php echo esc_html( $plant['latin'] ); ?></em>
		<span class="card-foot"><span><?php echo esc_html( mullion_price( $plant ) ); ?></span><?php echo mullion_lights( $plant['windows'] ); // phpcs:ignore -- escaped inside. ?></span>
	</a>
</li>