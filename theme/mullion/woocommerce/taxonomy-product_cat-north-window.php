<?php
/** North window: a quiet, dark page. One plant per row, because these plants are about their leaves. */
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
?>
<div class="north">
	<header><h1><?php echo esc_html( $term->name ); ?></h1><p><?php echo esc_html( $term->description ); ?></p><img src="<?php echo esc_url( mullion_img( 'win-spider' ) ); ?>" alt="<?php esc_attr_e( 'A plant on a grey window sill', 'mullion' ); ?>"></header>
	<ol><?php foreach ( mullion_loop() as $plant ) : ?>
		<li><a href="<?php echo esc_url( $plant['url'] ); ?>"><?php echo wp_get_attachment_image( $plant['images'][2] ?? $plant['images'][1] ?? $plant['images'][0], 'woocommerce_single', false, array( 'alt' => '', 'sizes' => '(max-width: 800px) 100vw, 60vw', 'class' => 'north-leaf' ) ); ?><?php echo wp_get_attachment_image( $plant['images'][0], 'woocommerce_thumbnail', false, array( 'alt' => '', 'class' => 'north-plant' ) ); ?>
		<span><strong><?php echo esc_html( $plant['name'] ); ?></strong><em><?php echo esc_html( $plant['latin'] ); ?></em><span><?php echo esc_html( sprintf( __( 'Water every %d days', 'mullion' ), $plant['water'] ) ); ?></span><b><?php echo esc_html( mullion_price( $plant ) ); ?></b></span></a></li>
	<?php endforeach; ?></ol>
</div>
<?php get_footer(); ?>