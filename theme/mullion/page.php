<?php get_header(); while ( have_posts() ) : the_post(); $shop = is_cart() || is_checkout() || is_account_page() || get_post_meta( get_the_ID(), '_elementor_edit_mode', true ); ?>
<div class="page-head"><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) { echo '<p>' . esc_html( get_the_excerpt() ) . '</p>'; } ?></div>
<div class="<?php echo $shop ? 'shop-body' : 'prose page-body'; ?>"><?php the_content(); ?></div>
<?php endwhile; get_footer(); ?>