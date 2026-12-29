<?php
/** All plants, with a filter. WooCommerce also uses this file for any collection that has no template of its own. */
defined( 'ABSPATH' ) || exit;
get_header();
$plants = mullion_loop();
$term   = is_product_category() ? get_queried_object() : null;
?>
<div class="page-head"><h1><?php echo esc_html( $term ? $term->name : __( 'All plants', 'mullion' ) ); ?></h1><?php if ( $term && $term->description ) { echo '<p>' . esc_html( $term->description ) . '</p>'; } ?></div>
<?php if ( ! $term ) : ?>
<form class="filter" hidden>
	<fieldset><legend><?php esc_html_e( 'My window faces', 'mullion' ); ?></legend><?php foreach ( array( '' => __( 'Any', 'mullion' ) ) + mullion_windows() as $key => $name ) { printf( '<label class="pick pick-%1$s"><input type="radio" name="window" value="%1$s" %2$s><span>%3$s</span></label>', esc_attr( $key ), checked( '', $key, false ), esc_html( $name ) ); } ?></fieldset>
	<label class="tick"><input type="checkbox" name="pets" value="1"> <?php esc_html_e( 'Safe with pets', 'mullion' ); ?></label>
	<label class="sort"><?php esc_html_e( 'Sort by', 'mullion' ); ?> <select name="sort"><option value=""><?php esc_html_e( 'Our order', 'mullion' ); ?></option><option value="low"><?php esc_html_e( 'Price, low to high', 'mullion' ); ?></option><option value="high"><?php esc_html_e( 'Price, high to low', 'mullion' ); ?></option><option value="easy"><?php esc_html_e( 'Easiest first', 'mullion' ); ?></option></select></label>
	<p class="filter-count" role="status"></p>
</form>
<?php endif; ?>
<div class="band"><ul class="cards cards-4 all"><?php foreach ( $plants as $plant ) { get_template_part( 'parts/card', null, array( 'plant' => $plant ) ); } ?></ul>
<p class="none" <?php echo $plants ? 'hidden' : ''; ?>><?php echo $term ? esc_html__( 'No plants in this collection yet.', 'mullion' ) : esc_html__( 'No plant fits all of that. Try another window, or allow plants that are not safe with pets.', 'mullion' ); ?></p></div>
<?php get_footer(); ?>