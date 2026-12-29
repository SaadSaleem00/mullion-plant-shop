<?php
/** What you see in the admin: two extra columns, two boxes, and the page WooCommerce > Automation. */
defined( 'ABSPATH' ) || exit;

function ma_order_plan( $order ) {
	return ma_plans()[ $order->get_meta( '_ma_plan' ) ] ?? ( $order->has_status( array( 'cancelled', 'refunded' ) ) ? '' : __( 'Waiting for n8n', 'mullion-automation' ) );
}
add_filter( 'manage_woocommerce_page_wc-orders_columns', function ( $columns ) { return $columns + array( 'ma_plan' => __( 'Packing', 'mullion-automation' ) ); } );
add_action( 'manage_woocommerce_page_wc-orders_custom_column', function ( $column, $order ) { if ( 'ma_plan' === $column ) { echo esc_html( ma_order_plan( $order ) ); } }, 10, 2 );
add_action(
	'add_meta_boxes_woocommerce_page_wc-orders',
	function () {
		add_meta_box(
			'ma-packing',
			__( 'How to pack it (n8n)', 'mullion-automation' ),
			function ( $order ) { printf( '<p><strong>%s</strong></p><p>%s</p>', esc_html( ma_order_plan( $order ) ), esc_html( $order->get_meta( '_ma_note' ) ) ); },
			'woocommerce_page_wc-orders',
			'side',
			'high'
		);
	}
);
function ma_letter_label( $id ) {
	$label = ma_labels()[ get_post_meta( $id, '_ma_label', true ) ] ?? __( 'Waiting for n8n', 'mullion-automation' );
	return get_post_meta( $id, '_ma_urgent', true ) ? $label . ' – ' . __( 'urgent', 'mullion-automation' ) : $label;
}
add_filter( 'manage_message_posts_columns', function ( $columns ) { return array_slice( $columns, 0, 2, true ) + array( 'ma_label' => __( 'Sorted as', 'mullion-automation' ) ) + $columns; } );
add_action( 'manage_message_posts_custom_column', function ( $column, $id ) { if ( 'ma_label' === $column ) { echo esc_html( ma_letter_label( $id ) ); } }, 10, 2 );
add_action(
	'add_meta_boxes_message',
	function () {
		add_meta_box(
			'ma-letter',
			__( 'Sorted by n8n', 'mullion-automation' ),
			function ( $post ) {
				printf( '<p><strong>%s</strong> (%s)</p>', esc_html( ma_letter_label( $post->ID ) ), esc_html( get_post_meta( $post->ID, '_ma_by', true ) ) );
				$draft = get_post_meta( $post->ID, '_ma_draft', true );
				if ( $draft ) {
					printf( '<p><strong>%s</strong></p><p style="white-space:pre-line">%s</p>', esc_html__( 'Draft answer. Read it before you send it.', 'mullion-automation' ), esc_html( $draft ) );
				}
			},
			'message'
		);
	}
);

/* ---------- WooCommerce > Automation ---------- */
add_action( 'admin_menu', function () { add_submenu_page( 'woocommerce', 'Automation', 'Automation', 'manage_woocommerce', 'mullion-automation', 'ma_page' ); }, 60 );
add_filter( 'plugin_action_links_mullion-automation/mullion-automation.php', function ( $links ) { array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'admin.php?page=mullion-automation' ) ), esc_html__( 'Settings', 'mullion-automation' ) ) ); return $links; } );
add_action( 'admin_init', function () { foreach ( ma_addresses() as $event => $info ) { register_setting( 'mullion_automation', "ma_{$event}_url", array( 'type' => 'string', 'sanitize_callback' => 'esc_url_raw', 'default' => $info[1] ) ); } } );

function ma_tests() {
	return array(
		'unpaid'  => __( 'Check unpaid orders now', 'mullion-automation' ),
		'missing' => __( 'Send an order without a postcode', 'mullion-automation' ),
		'wrong'   => __( 'Send with a wrong key', 'mullion-automation' ),
	);
}
add_action(
	'admin_post_ma_test',
	function () {
		check_admin_referer( 'ma_test' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'mullion-automation' ), 403 );
		}
		$test = sanitize_key( $_POST['test'] ?? '' );
		$key  = (string) get_option( 'ma_secret' );
		if ( 'unpaid' === $test ) {
			ma_post( ma_url( 'unpaid' ), array( 'start' => true ), $key, 'unpaid orders' );
		} elseif ( 'missing' === $test ) {
			ma_post( ma_url( 'order' ), array( 'order_id' => 0, 'postcode' => '' ), $key, 'test: no postcode' );
		} elseif ( 'wrong' === $test ) {
			ma_post( ma_url( 'order' ), array( 'order_id' => 0 ), 'this-is-not-the-key', 'test: wrong key' );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=mullion-automation' ) );
		exit;
	}
);
function ma_page() {
	$means = array( 0 => __( 'No answer. Is n8n running? The shop tries again later.', 'mullion-automation' ), 200 => __( 'Received', 'mullion-automation' ), 400 => __( 'Refused: something is missing', 'mullion-automation' ), 403 => __( 'Refused: wrong secret key', 'mullion-automation' ), 404 => __( 'Not found: is the workflow published?', 'mullion-automation' ), 500 => __( 'Error inside n8n', 'mullion-automation' ) );
	?>
	<div class="wrap"><h1><?php esc_html_e( 'Automation', 'mullion-automation' ); ?></h1>
		<form method="post" action="options.php"><?php settings_fields( 'mullion_automation' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( ma_addresses() as $event => $info ) : $name = "ma_{$event}_url"; ?>
				<tr><th><label for="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $info[0] ); ?></label></th><td><input class="regular-text code" type="url" id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( ma_url( $event ) ); ?>"></td></tr>
				<?php endforeach; ?>
				<tr><th><?php esc_html_e( 'Secret key', 'mullion-automation' ); ?></th><td><details><summary><?php esc_html_e( 'Show the key', 'mullion-automation' ); ?></summary><p><code><?php echo esc_html( current_user_can( 'manage_options' ) ? get_option( 'ma_secret' ) : '' ); ?></code></p></details><p class="description"><?php esc_html_e( 'n8n has the same key. The header name is X-Mullion-Secret.', 'mullion-automation' ); ?></p></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Try it', 'mullion-automation' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="ma_test"><?php wp_nonce_field( 'ma_test' ); ?>
			<p><?php foreach ( ma_tests() as $id => $label ) { printf( '<button class="button" name="test" value="%s">%s</button> ', esc_attr( $id ), esc_html( $label ) ); } ?></p></form>
		<h2><?php esc_html_e( 'Log', 'mullion-automation' ); ?></h2>
		<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'When', 'mullion-automation' ); ?></th><th><?php esc_html_e( 'What', 'mullion-automation' ); ?></th><th><?php esc_html_e( 'Try', 'mullion-automation' ); ?></th><th><?php esc_html_e( 'Status code', 'mullion-automation' ); ?></th><th><?php esc_html_e( 'Meaning', 'mullion-automation' ); ?></th></tr></thead><tbody>
			<?php
			$log = get_option( 'ma_log', array() );
			foreach ( $log as $row ) {
				printf( '<tr><td>%s</td><td>%s</td><td>%d</td><td>%s</td><td>%s</td></tr>', esc_html( wp_date( 'j M, H:i:s', $row['time'] ) ), esc_html( $row['what'] ), (int) $row['try'], esc_html( $row['code'] ? $row['code'] : '-' ), esc_html( $means[ $row['code'] ] ?? '' ) );
			}
			if ( ! $log ) {
				echo '<tr><td colspan="5">' . esc_html__( 'Nothing sent yet.', 'mullion-automation' ) . '</td></tr>';
			}
			?>
		</tbody></table>
	</div>
	<?php
}