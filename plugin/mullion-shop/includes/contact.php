<?php
/** The contact form: [mullion_contact]. Messages are kept under "Messages" in the admin. */
defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type( 'message', array( 'labels' => array( 'name' => __( 'Messages', 'mullion-shop' ), 'singular_name' => __( 'Message', 'mullion-shop' ), 'edit_item' => __( 'Read message', 'mullion-shop' ) ), 'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'supports' => array( 'title', 'editor' ), 'capability_type' => 'page', 'map_meta_cap' => true, 'capabilities' => array( 'create_posts' => 'do_not_allow' ) ) );
	}
);
function mullion_topics() {
	return array( 'choose' => __( 'Help me choose a plant', 'mullion-shop' ), 'sick' => __( 'My plant looks unwell', 'mullion-shop' ), 'order' => __( 'An order', 'mullion-shop' ), 'office' => __( 'Plants for an office', 'mullion-shop' ), 'other' => __( 'Something else', 'mullion-shop' ) );
}
add_shortcode(
	'mullion_contact',
	function () {
		$status = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( 'yes' === $status ) {
			return '<div class="note is-good" role="status"><h2>' . esc_html__( 'Your message is saved.', 'mullion-shop' ) . '</h2><p>' . esc_html__( 'We answer within one working day. If a plant is in trouble, keep it out of direct sun until then.', 'mullion-shop' ) . '</p></div>';
		}
		$v     = array( 'name' => '', 'email' => '', 'topic' => sanitize_key( $_GET['topic'] ?? 'choose' ), 'message' => '', 'bad' => array() ); // phpcs:ignore WordPress.Security.NonceVerification
		$draft = isset( $_GET['draft'] ) ? get_transient( 'mullion_draft_' . sanitize_key( $_GET['draft'] ) ) : false; // phpcs:ignore WordPress.Security.NonceVerification
		$v     = is_array( $draft ) ? array_merge( $v, $draft ) : $v;
		$notes = array( 'missing' => __( 'Not sent yet. Your text is still here. Check the fields marked in red.', 'mullion-shop' ), 'expired' => __( 'The page was open for too long. Please send the form again.', 'mullion-shop' ), 'slow' => __( 'You have just sent several messages. Wait ten minutes, then send this one.', 'mullion-shop' ) );
		$bad   = function ( $field, $text ) use ( $v ) { return in_array( $field, $v['bad'], true ) ? '<span class="field-error" id="e-' . $field . '">' . esc_html( $text ) . '</span>' : ''; };
		$mark  = function ( $field ) use ( $v ) { return in_array( $field, $v['bad'], true ) ? ' aria-invalid="true" aria-describedby="e-' . $field . '"' : ''; };
		ob_start();
		if ( isset( $notes[ $status ] ) ) {
			printf( '<p class="note is-bad" role="alert">%s</p>', esc_html( $notes[ $status ] ) );
		}
		?>
		<form class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mullion_contact"><?php wp_nonce_field( 'mullion_contact', 'mullion_nonce' ); ?>
			<p class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<fieldset class="topics"><legend><?php esc_html_e( 'What is it about?', 'mullion-shop' ); ?></legend><?php foreach ( mullion_topics() as $id => $label ) { printf( '<label><input type="radio" name="m_topic" value="%s" %s><span>%s</span></label>', esc_attr( $id ), checked( $v['topic'], $id, false ), esc_html( $label ) ); } ?></fieldset>
			<p><label for="m-name"><?php esc_html_e( 'Your name', 'mullion-shop' ); ?></label><input id="m-name" name="m_name" autocomplete="name" maxlength="100" required value="<?php echo esc_attr( $v['name'] ); ?>"<?php echo $mark( 'name' ); // phpcs:ignore ?>><?php echo $bad( 'name', __( 'Add your name.', 'mullion-shop' ) ); // phpcs:ignore ?></p>
			<p><label for="m-email"><?php esc_html_e( 'Your email', 'mullion-shop' ); ?></label><input id="m-email" name="m_email" type="email" autocomplete="email" maxlength="150" required value="<?php echo esc_attr( $v['email'] ); ?>"<?php echo $mark( 'email' ); // phpcs:ignore ?>><?php echo $bad( 'email', __( 'Use a full address, like name@example.com.', 'mullion-shop' ) ); // phpcs:ignore ?></p>
			<p class="wide"><label for="m-message"><?php esc_html_e( 'Your message', 'mullion-shop' ); ?></label><textarea id="m-message" name="m_message" rows="6" maxlength="3000" required<?php echo $mark( 'message' ); // phpcs:ignore ?>><?php echo esc_textarea( $v['message'] ); ?></textarea><?php echo $bad( 'message', __( 'Write your message here.', 'mullion-shop' ) ); // phpcs:ignore ?></p>
			<p class="wide"><button class="button" type="submit"><?php esc_html_e( 'Send message', 'mullion-shop' ); ?></button></p>
		</form>
		<?php
		return ob_get_clean();
	}
);
function mullion_handle_contact() {
	$go = function ( $status, $more = array() ) { wp_safe_redirect( add_query_arg( array( 'sent' => $status ) + $more, home_url( '/contact/' ) ) . '#form' ); exit; };
	if ( ! isset( $_POST['mullion_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['mullion_nonce'] ), 'mullion_contact' ) ) {
		$go( 'expired' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		$go( 'yes' ); // A spam robot filled in the hidden field.
	}
	$text  = function ( $key, $max ) { return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ), 0, $max ) : ''; };
	$topic = sanitize_key( $text( 'm_topic', 20 ) );
	$v     = array( 'name' => sanitize_text_field( $text( 'm_name', 100 ) ), 'email' => sanitize_text_field( $text( 'm_email', 150 ) ), 'topic' => isset( mullion_topics()[ $topic ] ) ? $topic : 'choose', 'message' => $text( 'm_message', 3000 ) );
	$back  = function ( $status, $bad = array() ) use ( $go, $v ) { $id = strtolower( wp_generate_password( 24, false ) ); set_transient( "mullion_draft_$id", $v + array( 'bad' => $bad ), 10 * MINUTE_IN_SECONDS ); $go( $status, array( 'draft' => $id ) ); };
	$bad   = array_keys( array_filter( array( 'name' => '' === $v['name'], 'email' => ! is_email( $v['email'] ), 'message' => '' === $v['message'] ) ) );
	if ( $bad ) {
		$back( 'missing', $bad );
	}
	$key  = 'mullion_rate_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
	$sent = (int) get_transient( $key );
	if ( $sent >= 5 ) {
		$back( 'slow' );
	}
	set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );
	$body = "From: {$v['name']}\nEmail: {$v['email']}\nAbout: " . mullion_topics()[ $v['topic'] ] . "\n\n{$v['message']}";
	if ( ! wp_insert_post( wp_slash( array( 'post_type' => 'message', 'post_status' => 'private', 'post_title' => $v['name'] . ', ' . mullion_topics()[ $v['topic'] ], 'post_content' => $body ) ) ) ) {
		$back( 'missing' );
	}
	wp_mail( get_option( 'admin_email' ), 'New message: ' . mullion_topics()[ $v['topic'] ], $body, array( "Reply-To: {$v['email']}" ) );
	$go( 'yes' );
}
add_action( 'admin_post_mullion_contact', 'mullion_handle_contact' );
add_action( 'admin_post_nopriv_mullion_contact', 'mullion_handle_contact' );