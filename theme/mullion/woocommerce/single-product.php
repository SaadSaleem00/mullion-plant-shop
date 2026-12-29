<?php
/** One plant. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$plant = mullion_plant( get_the_ID() );
	do_action( 'woocommerce_before_single_product' );
	$words = array( 'n' => __( 'soft light, no direct sun', 'mullion' ), 'e' => __( 'sun in the morning', 'mullion' ), 's' => __( 'strong sun', 'mullion' ), 'w' => __( 'sun in the afternoon', 'mullion' ) );
	?>
<article id="product-<?php the_ID(); ?>" <?php wc_product_class( 'plant' ); ?>>
	<div class="plant-pics pics-<?php echo esc_attr( min( 3, count( $plant['images'] ) ) ); ?>"><?php foreach ( array_slice( $plant['images'], 0, 3 ) as $i => $image ) { echo wp_get_attachment_image( $image, 'woocommerce_single', false, array( 'alt' => $i ? '' : $plant['name'], 'sizes' => '(max-width: 900px) 100vw, 55vw', 'loading' => $i ? 'lazy' : 'eager' ) ); } ?></div>
	<div class="summary entry-summary">
		<p class="plant-latin"><em><?php echo esc_html( $plant['latin'] ); ?></em></p>
		<?php do_action( 'woocommerce_single_product_summary' ); ?>
		<dl class="facts">
			<div><dt><?php esc_html_e( 'Window', 'mullion' ); ?></dt><dd><?php echo mullion_lights( $plant['windows'] ); // phpcs:ignore -- escaped inside. ?></dd></div>
			<div><dt><?php esc_html_e( 'Water', 'mullion' ); ?></dt><dd><?php echo esc_html( sprintf( __( 'every %d days', 'mullion' ), $plant['water'] ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Grows to', 'mullion' ); ?></dt><dd><?php echo esc_html( $plant['grows'] ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Cats and dogs', 'mullion' ); ?></dt><dd><?php echo $plant['pets'] ? esc_html__( 'safe', 'mullion' ) : esc_html__( 'keep out of reach', 'mullion' ); ?></dd></div>
		</dl>
	</div>
</article>
<section class="place"><h2><?php esc_html_e( 'Where it will be happy', 'mullion' ); ?></h2><ul><?php foreach ( mullion_windows() as $key => $name ) { $ok = in_array( $key, $plant['windows'], true ); printf( '<li class="place-%s %s"><strong>%s</strong><span>%s</span><b>%s</b></li>', esc_attr( $key ), $ok ? 'yes' : 'no', esc_html( $name ), esc_html( $words[ $key ] ), $ok ? esc_html__( 'Yes', 'mullion' ) : esc_html__( 'No', 'mullion' ) ); } ?></ul></section>
<div class="plant-more"><div class="prose"><?php the_content(); ?></div>
	<ul class="guides small-guides"><?php $guides = new WP_Query( array( 'post_type' => 'care_guide', 'posts_per_page' => 2, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) ); while ( $guides->have_posts() ) { $guides->the_post(); get_template_part( 'parts/guide' ); } wp_reset_postdata(); ?></ul></div>
<section class="band"><div class="band-head"><h2><?php esc_html_e( 'Happy at the same window', 'mullion' ); ?></h2></div><ul class="cards cards-4"><?php
	$same = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 4, 'post__not_in' => array( $plant['id'] ), 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true, 'meta_query' => array( array( 'key' => 'mullion_windows', 'value' => $plant['windows'][0] ?? 'n', 'compare' => 'LIKE' ) ) ) );
	while ( $same->have_posts() ) { $same->the_post(); get_template_part( 'parts/card' ); }
	wp_reset_postdata();
	?></ul></section>
	<?php
endwhile;
get_footer();