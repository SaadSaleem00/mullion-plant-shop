<?php get_header(); ?>
<div class="page-head"><h1><?php esc_html_e( 'Plant care', 'mullion' ); ?></h1><p><?php esc_html_e( 'Short answers to the things people ask us most.', 'mullion' ); ?></p></div>
<div class="band"><ul class="guides guide-wall"><?php while ( have_posts() ) { the_post(); get_template_part( 'parts/guide', null, array( 'whole' => true ) ); } ?></ul></div>
<?php get_footer(); ?>