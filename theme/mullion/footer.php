</main>
<footer class="foot">
	<div class="foot-row">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Mullion, home', 'mullion' ); ?>"><?php echo mullion_logo(); // phpcs:ignore -- fixed SVG. ?></a>
		<nav aria-label="<?php esc_attr_e( 'Shop', 'mullion' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'main', 'container' => false, 'depth' => 1, 'menu_id' => 'foot-main', 'fallback_cb' => false ) ); ?></nav>
		<nav aria-label="<?php esc_attr_e( 'Help', 'mullion' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'help', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?></nav>
		<nav aria-label="<?php esc_attr_e( 'Policies', 'mullion' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?></nav>
		<?php get_search_form(); ?>
	</div>
	<p class="small"><?php esc_html_e( 'Tracked delivery anywhere in the UK, free from £50. If a plant fails in its first 30 days, we replace it.', 'mullion' ); ?></p>
</footer>
<?php wp_footer(); ?>
</body></html>