<?php
/** East window: morning. The first plant gets the sun, and the others stand around it. */
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
?>
<div class="east">
	<header><h1><?php echo esc_html( $term->name ); ?></h1><p><?php echo esc_html( $term->description ); ?></p></header>
	<div class="east-clock" aria-hidden="true"><i></i><span>6:00</span><span>8:00</span><span>10:00</span><span>12:00</span></div>
	<ul class="cards"><?php foreach ( mullion_loop() as $plant ) { get_template_part( 'parts/card', null, array( 'plant' => $plant ) ); } ?></ul>
</div>
<?php get_footer(); ?>