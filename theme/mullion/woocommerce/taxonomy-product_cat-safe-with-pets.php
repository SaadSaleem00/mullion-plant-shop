<?php
/** Safe with pets: the safe plants, and just as important, the list of the ones to keep away. */
defined( 'ABSPATH' ) || exit;
get_header();
$term  = get_queried_object();
$safe  = mullion_loop();
$risky = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 40, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true, 'meta_query' => array( array( 'key' => 'mullion_pets', 'value' => 'no' ) ) ) );
?>
<div class="pets">
	<header><img src="<?php echo esc_url( mullion_img( 'cat' ) ); ?>" alt="<?php esc_attr_e( 'A cat with closed eyes beside a spider plant', 'mullion' ); ?>"><div><h1><?php echo esc_html( $term->name ); ?></h1><p><?php echo esc_html( $term->description ); ?></p></div></header>
	<ul class="cards"><?php foreach ( $safe as $plant ) { get_template_part( 'parts/card', null, array( 'plant' => $plant ) ); } ?></ul>
	<section><h2><?php esc_html_e( 'Keep these out of reach', 'mullion' ); ?></h2><p><?php esc_html_e( 'We sell these too, but they can make a cat or dog ill if they chew them, or have sharp spines. If your pet has eaten one, call your vet and take a photo of the plant.', 'mullion' ); ?></p>
	<ul class="risky"><?php while ( $risky->have_posts() ) { $risky->the_post(); printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink() ), esc_html( get_the_title() ) ); } wp_reset_postdata(); ?></ul></section>
</div>
<?php get_footer(); ?>