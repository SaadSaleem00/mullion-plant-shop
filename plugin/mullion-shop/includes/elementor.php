<?php
/** Our own Elementor widget: "Plants by window". Drag it onto a page, choose a window, and it shows real products. */
defined( 'ABSPATH' ) || exit;

add_action(
	'elementor/widgets/register',
	function ( $widgets ) {
		class Mullion_Window_Widget extends \Elementor\Widget_Base {
			public function get_name() { return 'mullion_window'; }
			public function get_title() { return __( 'Plants by window', 'mullion-shop' ); }
			public function get_icon() { return 'eicon-products'; }
			public function get_categories() { return array( 'general' ); }
			// What the client can change in the left panel.
			protected function register_controls() {
				$this->start_controls_section( 'content', array( 'label' => __( 'Plants', 'mullion-shop' ) ) );
				$this->add_control( 'title', array( 'label' => __( 'Title', 'mullion-shop' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Plants for this room', 'mullion-shop' ) ) );
				$this->add_control( 'window', array( 'label' => __( 'Window', 'mullion-shop' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'north-window', 'options' => array( 'north-window' => __( 'North', 'mullion-shop' ), 'east-window' => __( 'East', 'mullion-shop' ), 'south-window' => __( 'South', 'mullion-shop' ), 'west-window' => __( 'West', 'mullion-shop' ) ) ) );
				$this->add_control( 'count', array( 'label' => __( 'How many', 'mullion-shop' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 1, 'max' => 8, 'default' => 4 ) );
				$this->end_controls_section();
			}
			// What visitors see.
			protected function render() {
				$set    = $this->get_settings_for_display();
				$plants = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => min( 8, max( 1, (int) $set['count'] ) ), 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true, 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => sanitize_title( $set['window'] ) ) ) ) );
				echo '<h2>' . esc_html( $set['title'] ) . '</h2><ul class="cards">';
				while ( $plants->have_posts() ) {
					$plants->the_post();
					get_template_part( 'parts/card' );
				}
				echo '</ul>';
				wp_reset_postdata(); // Give the page its own post back after our query.
			}
		}
		$widgets->register( new Mullion_Window_Widget() );
	}
);