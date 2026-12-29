<?php get_header(); ?>
<div class="page-head"><h1><?php esc_html_e( 'This window is empty', 'mullion' ); ?></h1><p><?php esc_html_e( 'The page has moved, or it was never here.', 'mullion' ); ?></p><a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See all plants', 'mullion' ); ?></a></div>
<?php get_footer(); ?>