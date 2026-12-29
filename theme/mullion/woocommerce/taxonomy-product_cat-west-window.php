<?php
/** West window: long evening light. Two uneven columns with large pictures. */
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
?>
<div class="west">
	<header><img src="<?php echo esc_url( mullion_img( 'win-warm' ) ); ?>" alt="<?php esc_attr_e( 'Plants on a sill in warm evening light', 'mullion' ); ?>"><div><h1><?php echo esc_html( $term->name ); ?></h1><p><?php echo esc_html( $term->description ); ?></p></div></header>
	<ul class="west-wall"><?php foreach ( mullion_loop() as $plant ) { get_template_part( 'parts/card', null, array( 'plant' => $plant ) ); } ?></ul>
</div>
<?php get_footer(); ?>