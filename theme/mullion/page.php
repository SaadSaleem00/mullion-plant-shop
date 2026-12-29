<?php
/** Text pages stand beside a list of the other help pages. Shop pages and Elementor pages use the full width. */
get_header();
while ( have_posts() ) :
	the_post();
	$here = get_the_ID();
	if ( is_cart() || is_checkout() || is_account_page() || get_post_meta( $here, '_elementor_edit_mode', true ) ) :
		?>
<div class="page-head"><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) { echo '<p>' . esc_html( get_the_excerpt() ) . '</p>'; } ?></div>
<div class="shop-body"><?php the_content(); ?></div>
	<?php else : ?>
<div class="doc">
	<div class="doc-side <?php echo has_post_thumbnail() ? 'with-pic' : ''; ?>"><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) { echo '<p>' . esc_html( get_the_excerpt() ) . '</p>'; } ?>
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'full', array( 'alt' => '', 'loading' => 'eager' ) ); } else { ?>
		<nav aria-label="<?php esc_attr_e( 'Help pages', 'mullion' ); ?>"><ul><?php foreach ( array( 'delivery', 'returns', 'privacy', 'cookies', 'terms' ) as $slug ) { $help = get_page_by_path( $slug ); if ( $help ) { printf( '<li><a href="%s" %s>%s</a></li>', esc_url( get_permalink( $help ) ), $help->ID === $here ? 'aria-current="page"' : '', esc_html( get_the_title( $help ) ) ); } } ?></ul></nav>
		<?php } ?></div>
	<div class="prose"><?php the_content(); ?></div>
</div>
	<?php endif;
endwhile;
get_footer();