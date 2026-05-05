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

		$guard_check = DBCORE_Lead_Capture::validate_submission_guard( $_POST );
		if ( is_wp_error( $guard_check ) ) {
			wp_send_json_error( $guard_check->get_error_message() );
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

		$lead_id = DBCORE_Lead_Capture::store_contact_submission(
			array(
				'name'    => $name,
				'email'   => $email,
				'subject' => $subject,
				'message' => $message,
			)
		);

		if ( is_wp_error( $lead_id ) ) {
			wp_send_json_error( $lead_id->get_error_message() );
		}

		$notification_result = DBCORE_Lead_Capture::send_contact_notification( $lead_id );
		$webhook_result      = DBCORE_Lead_Capture::sync_contact_webhook( $lead_id );

		if ( is_wp_error( $notification_result ) || is_wp_error( $webhook_result ) ) {
			wp_send_json_success( __( 'Your message has been received and saved. Follow-up delivery will continue in the background.', 'digitalbridge-core' ) );
		}

		wp_send_json_success( __( 'Message sent successfully!', 'digitalbridge-core' ) );
	}

	public static function handle_newsletter_signup() {
		$nonce = isset( $_POST['newsletter_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['newsletter_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'digitalbridge_newsletter_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'digitalbridge-core' ) );
		}

		$guard_check = DBCORE_Lead_Capture::validate_submission_guard( $_POST );
		if ( is_wp_error( $guard_check ) ) {
			wp_send_json_error( $guard_check->get_error_message() );
		}

		$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

		if ( ! is_email( $email ) ) {
			wp_send_json_error( __( 'Please enter a valid email.', 'digitalbridge-core' ) );
		}

		$subscriber_id = DBCORE_Lead_Capture::store_newsletter_signup(
			array(
				'email' => $email,
			)
		);

		if ( is_wp_error( $subscriber_id ) ) {
			wp_send_json_error( $subscriber_id->get_error_message() );
		}

		$sync_result = DBCORE_Lead_Capture::sync_newsletter_subscriber( $subscriber_id );
		if ( is_wp_error( $sync_result ) ) {
			wp_send_json_success( __( 'Subscription saved locally. Remote email sync is pending setup or retry.', 'digitalbridge-core' ) );
		}

		wp_send_json_success( __( 'Successfully subscribed!', 'digitalbridge-core' ) );
	}
}
