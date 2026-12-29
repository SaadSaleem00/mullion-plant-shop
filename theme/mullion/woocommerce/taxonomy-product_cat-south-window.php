<?php
/** South window: full sun. The plants stand in a row on a long sill, and you walk along it. */
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
?>
<div class="south">
	<header><h1><?php echo esc_html( $term->name ); ?></h1><p><?php echo esc_html( $term->description ); ?></p></header>
	<ul class="sill" tabindex="0" aria-label="<?php esc_attr_e( 'Plants on the sill, scroll sideways', 'mullion' ); ?>"><?php foreach ( mullion_loop() as $plant ) { get_template_part( 'parts/card', null, array( 'plant' => $plant ) ); } ?></ul>
	<div class="south-note"><img src="<?php echo esc_url( mullion_img( 'win-cactus' ) ); ?>" alt="<?php esc_attr_e( 'A cactus at a sunny window', 'mullion' ); ?>" loading="lazy"><p><?php esc_html_e( 'New plants can burn, even the ones that love sun. For the first two weeks, stand them one metre back from the glass. Then move them forward.', 'mullion' ); ?></p></div>
</div>
<?php get_footer(); ?>