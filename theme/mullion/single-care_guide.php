<?php
get_header();
while ( have_posts() ) :
	the_post();
	$here = get_the_ID();
	?>
<article class="guide-page">
	<div class="guide-pic"><?php the_post_thumbnail( 'full', array( 'alt' => '', 'loading' => 'eager', 'sizes' => '(max-width: 800px) 100vw, 40vw' ) ); ?></div>
	<div><p class="small"><a href="<?php echo esc_url( get_post_type_archive_link( 'care_guide' ) ); ?>"><?php esc_html_e( 'Plant care', 'mullion' ); ?></a>, <?php echo esc_html( get_post_meta( $here, 'mullion_time', true ) ); ?></p>
	<h1><?php the_title(); ?></h1><p class="guide-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<div class="prose"><?php the_content(); ?></div></div>
</article>
<section class="band"><div class="band-head"><h2><?php esc_html_e( 'More plant care', 'mullion' ); ?></h2></div><ul class="guides"><?php
	$others = new WP_Query( array( 'post_type' => 'care_guide', 'posts_per_page' => 3, 'post__not_in' => array( $here ), 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	while ( $others->have_posts() ) { $others->the_post(); get_template_part( 'parts/guide' ); }
	wp_reset_postdata();
	?></ul></section>
<section class="band"><div class="band-head"><h2><?php esc_html_e( 'Plants that forgive mistakes', 'mullion' ); ?></h2></div><ul class="cards"><?php
	$easy = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 4, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true, 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'hard-to-kill' ) ) ) );
	while ( $easy->have_posts() ) { $easy->the_post(); get_template_part( 'parts/card' ); }
	wp_reset_postdata();
	?></ul></section>
	<?php
endwhile;
get_footer();