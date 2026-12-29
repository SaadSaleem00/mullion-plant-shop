<?php
get_header();
$panes = array(
	'n' => array( 'north-window', 'win-spider', __( 'Soft, even light. No direct sun.', 'mullion' ) ),
	'e' => array( 'east-window', 'win-sun', __( 'Gentle sun until late morning.', 'mullion' ) ),
	'w' => array( 'west-window', 'win-warm', __( 'Warm sun from afternoon on.', 'mullion' ) ),
	's' => array( 'south-window', 'win-cactus', __( 'Strong sun for most of the day.', 'mullion' ) ),
);
$names = mullion_windows();
?>
<section class="hero">
	<div class="hero-ask"><h1><?php esc_html_e( 'Which way does your window face?', 'mullion' ); ?></h1><p><?php esc_html_e( 'Most plants do not die from bad care. They die at the wrong window. Pick yours and see what will grow there.', 'mullion' ); ?></p></div>
	<div class="window">
		<?php foreach ( $panes as $key => $pane ) : $term = get_term_by( 'slug', $pane[0], 'product_cat' ); if ( ! $term ) { continue; } ?>
		<a class="pane pane-<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><img src="<?php echo esc_url( mullion_img( $pane[1] ) ); ?>" alt="" fetchpriority="high"><span class="pane-text"><strong><?php echo esc_html( $names[ $key ] ); ?></strong><span><?php echo esc_html( $pane[2] ); ?></span><b><?php echo esc_html( sprintf( _n( '%d plant', '%d plants', $term->count, 'mullion' ), $term->count ) ); ?></b></span></a>
		<?php endforeach; ?>
	</div>
	<p class="hero-tip"><strong><?php esc_html_e( 'Not sure?', 'mullion' ); ?></strong> <?php esc_html_e( 'Look out at lunchtime. If the sun is in your eyes, your window faces south. If it never comes in, it faces north.', 'mullion' ); ?></p>
</section>

<section class="band">
	<div class="band-head"><h2><?php esc_html_e( 'Good first plants', 'mullion' ); ?></h2><p><?php esc_html_e( 'You can forget each of these for three weeks.', 'mullion' ); ?> <a href="<?php echo esc_url( get_term_link( 'hard-to-kill', 'product_cat' ) ); ?>"><?php esc_html_e( 'See them all', 'mullion' ); ?></a></p></div>
	<ul class="cards cards-4"><?php
	$first = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 4, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true, 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'hard-to-kill' ) ) ) );
	while ( $first->have_posts() ) { $first->the_post(); get_template_part( 'parts/card' ); }
	wp_reset_postdata();
	?></ul>
</section>

<section class="arrive">
	<img src="<?php echo esc_url( mullion_img( 'carry' ) ); ?>" alt="<?php esc_attr_e( 'Four hands holding a fiddle leaf fig, a fern, a cactus and a trailing plant', 'mullion' ); ?>" loading="lazy">
	<div><h2><?php esc_html_e( 'It arrives in soil, in a pot, standing up', 'mullion' ); ?></h2>
	<dl><dt><?php esc_html_e( 'Packed the same morning', 'mullion' ); ?></dt><dd><?php esc_html_e( 'Watered, wrapped in paper and held in place by a card collar, so the soil stays in the pot.', 'mullion' ); ?></dd>
	<dt><?php esc_html_e( 'Sent Monday to Wednesday', 'mullion' ); ?></dt><dd><?php esc_html_e( 'So that no plant spends a weekend in a dark van.', 'mullion' ); ?></dd>
	<dt><?php esc_html_e( 'Thirty days to settle in', 'mullion' ); ?></dt><dd><?php esc_html_e( 'If it fails in the first month, send us a photo. You get a new plant or your money back.', 'mullion' ); ?></dd></dl>
	<a class="button" href="<?php echo esc_url( home_url( '/delivery/' ) ); ?>"><?php esc_html_e( 'Delivery times and prices', 'mullion' ); ?></a></div>
</section>

<section class="pets-band">
	<a href="<?php echo esc_url( get_term_link( 'safe-with-pets', 'product_cat' ) ); ?>"><img src="<?php echo esc_url( mullion_img( 'dog' ) ); ?>" alt="<?php esc_attr_e( 'A brown and white dog looking at a fern', 'mullion' ); ?>" loading="lazy"><span><strong><?php esc_html_e( 'Will it hurt the dog?', 'mullion' ); ?></strong><span><?php esc_html_e( 'These plants will not. The dog may still hurt the plant.', 'mullion' ); ?></span><b><?php esc_html_e( 'Plants that are safe with pets', 'mullion' ); ?></b></span></a>
</section>

<section class="band">
	<div class="band-head"><h2><?php esc_html_e( 'When something looks wrong', 'mullion' ); ?></h2><p><a href="<?php echo esc_url( get_post_type_archive_link( 'care_guide' ) ); ?>"><?php esc_html_e( 'All care guides', 'mullion' ); ?></a></p></div>
	<ol class="guide-list"><?php
	$guides = new WP_Query( array( 'post_type' => 'care_guide', 'posts_per_page' => 3, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	while ( $guides->have_posts() ) { $guides->the_post(); get_template_part( 'parts/guide' ); }
	wp_reset_postdata();
	?></ol>
</section>
<?php get_footer(); ?>