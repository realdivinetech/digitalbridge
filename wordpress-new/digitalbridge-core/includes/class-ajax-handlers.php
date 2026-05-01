<?php
/**
 * AJAX handlers
 *
 * @package DigitalBridge Core
 */
class DBCORE_Ajax_Handlers {

	public static function register_all() {
		add_action( 'wp_ajax_digitalbridge_contact_form', array( __CLASS__, 'handle_contact_form' ) );
		add_action( 'wp_ajax_nopriv_digitalbridge_contact_form', array( __CLASS__, 'handle_contact_form' ) );
		add_action( 'wp_ajax_digitalbridge_newsletter_signup', array( __CLASS__, 'handle_newsletter_signup' ) );
		add_action( 'wp_ajax_nopriv_digitalbridge_newsletter_signup', array( __CLASS__, 'handle_newsletter_signup' ) );
	}

	public static function handle_contact_form() {
		$nonce = isset( $_POST['contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'digitalbridge_contact_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'digitalbridge-core' ) );
		}

		$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
		$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

		if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
			wp_send_json_error( __( 'Please fill in all required fields.', 'digitalbridge-core' ) );
		}

		if ( ! is_email( $email ) ) {
			wp_send_json_error( __( 'Please enter a valid email address.', 'digitalbridge-core' ) );
		}

		$to      = get_option( 'admin_email' );
		$safe_name = str_replace( array( "\r", "\n", '<', '>', '"' ), '', $name );
		$safe_email = sanitize_email( $email );
		if ( ! is_email( $safe_email ) ) {
			wp_send_json_error( __( 'Please enter a valid email address.', 'digitalbridge-core' ) );
		}
		$headers = array(
			'Content-Type: text/html; charset=UTF-8',
			sprintf( 'Reply-To: %s <%s>', $safe_name, $safe_email ),
		);
		$body = sprintf(
			"<h2>%s</h2><p><strong>%s:</strong> %s</p><p><strong>%s:</strong> %s</p><p><strong>%s:</strong> %s</p><p><strong>%s:</strong><br>%s</p>",
			esc_html__( 'New Contact Form Submission', 'digitalbridge-core' ),
			esc_html__( 'Name', 'digitalbridge-core' ), esc_html( $name ),
			esc_html__( 'Email', 'digitalbridge-core' ), esc_html( $email ),
			esc_html__( 'Subject', 'digitalbridge-core' ), esc_html( $subject ),
			esc_html__( 'Message', 'digitalbridge-core' ), nl2br( esc_html( $message ) )
		);

		$sent = wp_mail( $to, '[DigitalBridge] ' . $subject, $body, $headers );

		if ( $sent ) {
			wp_send_json_success( __( 'Message sent successfully!', 'digitalbridge-core' ) );
		} else {
			wp_send_json_error( __( 'Failed to send message. Please try again.', 'digitalbridge-core' ) );
		}
	}

	public static function handle_newsletter_signup() {
		$nonce = isset( $_POST['newsletter_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['newsletter_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'digitalbridge_newsletter_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'digitalbridge-core' ) );
		}

		$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

		if ( ! is_email( $email ) ) {
			wp_send_json_error( __( 'Please enter a valid email.', 'digitalbridge-core' ) );
		}

		do_action( 'digitalbridge_newsletter_subscribed', $email );

		wp_send_json_success( __( 'Successfully subscribed!', 'digitalbridge-core' ) );
	}
}
