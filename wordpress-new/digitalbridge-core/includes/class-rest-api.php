<?php
/**
 * REST API endpoints
 *
 * @package DigitalBridge Core
 */
class DBCORE_REST_API {

	public static function register_all() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	public static function register_routes() {
		register_rest_route( 'digitalbridge/v1', '/contact', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_contact' ),
			'permission_callback' => array( __CLASS__, 'verify_public_nonce' ),
		) );

		register_rest_route( 'digitalbridge/v1', '/newsletter', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_newsletter' ),
			'permission_callback' => array( __CLASS__, 'verify_public_nonce' ),
		) );

		register_rest_route( 'digitalbridge/v1', '/resources/search', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'search_resources' ),
			'permission_callback' => function() { return true; },
			'args'                => array(
				'q' => array(
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		) );

		register_rest_route( 'digitalbridge/v1', '/services', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'get_services' ),
			'permission_callback' => function() { return true; },
		) );

		register_rest_route( 'digitalbridge/v1', '/testimonials', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'get_testimonials' ),
			'permission_callback' => function() { return true; },
		) );
	}

	public static function verify_public_nonce() {
		if ( isset( $_SERVER['HTTP_X_WP_NONCE'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_WP_NONCE'] ) ), 'wp_rest' ) ) {
			return true;
		}
		if ( ! empty( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ), 'wp_rest' ) ) {
			return true;
		}
		return is_user_logged_in() && current_user_can( 'read' );
	}

	public static function handle_contact( $request ) {
		$params = $request->get_json_params();
		$name    = sanitize_text_field( $params['name'] ?? '' );
		$email   = sanitize_email( $params['email'] ?? '' );
		$subject = sanitize_text_field( $params['subject'] ?? '' );
		$message = sanitize_textarea_field( $params['message'] ?? '' );

		if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
			return new WP_Error( 'missing_fields', __( 'Please fill in all required fields.', 'digitalbridge-core' ), array( 'status' => 400 ) );
		}

		$to      = get_option( 'admin_email' );
		$safe_name = str_replace( array( "\r", "\n", '<', '>', '"' ), '', $name );
		$safe_email = sanitize_email( $params['email'] ?? '' );
		if ( ! is_email( $safe_email ) ) {
			return new WP_Error( 'invalid_email', __( 'Invalid email.', 'digitalbridge-core' ), array( 'status' => 400 ) );
		}
		$headers = array(
			'Content-Type: text/html; charset=UTF-8',
			sprintf( 'Reply-To: %s <%s>', $safe_name, $safe_email ),
		);
		$body    = sprintf( "<p><strong>%s:</strong> %s</p><p><strong>%s:</strong> %s</p><p><strong>%s:</strong> %s</p><p><strong>%s:</strong><br>%s</p>",
			__( 'Name', 'digitalbridge-core' ), esc_html( $name ),
			__( 'Email', 'digitalbridge-core' ), esc_html( $email ),
			__( 'Subject', 'digitalbridge-core' ), esc_html( $subject ),
			__( 'Message', 'digitalbridge-core' ), nl2br( esc_html( $message ) )
		);

		$sent = wp_mail( $to, '[DigitalBridge REST] ' . $subject, $body, $headers );
		return $sent ? rest_ensure_response( array( 'success' => true ) ) : new WP_Error( 'mail_failed', __( 'Failed to send.', 'digitalbridge-core' ), array( 'status' => 500 ) );
	}

	public static function handle_newsletter( $request ) {
		$params = $request->get_json_params();
		$email = sanitize_email( $params['email'] ?? '' );

		if ( ! is_email( $email ) ) {
			return new WP_Error( 'invalid_email', __( 'Invalid email.', 'digitalbridge-core' ), array( 'status' => 400 ) );
		}

		do_action( 'digitalbridge_newsletter_subscribed', $email );
		return rest_ensure_response( array( 'success' => true ) );
	}

	public static function search_resources( $request ) {
		$q = $request->get_param( 'q' );
		$args = array( 'post_type' => 'db_resource', 'posts_per_page' => 12, 'post_status' => 'publish' );
		if ( $q ) {
			$args['s'] = sanitize_text_field( $q );
		}
		$query = new WP_Query( $args );
		$resources = array();
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$resources[] = array(
					'id'       => get_the_ID(),
					'title'    => get_the_title(),
					'excerpt'  => get_the_excerpt(),
					'type'     => get_post_meta( get_the_ID(), '_db_resource_type', true ),
					'category' => get_post_meta( get_the_ID(), '_db_resource_category', true ),
					'filesize' => get_post_meta( get_the_ID(), '_db_resource_filesize', true ),
					'image'    => get_the_post_thumbnail_url( get_the_ID(), 'db-card' ),
					'link'     => get_permalink(),
				);
			}
			wp_reset_postdata();
		}
		return rest_ensure_response( $resources );
	}

	public static function get_services() {
		$query = new WP_Query( array( 'post_type' => 'db_service', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
		$services = array();
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$services[] = array( 'id' => get_the_ID(), 'title' => get_the_title(), 'excerpt' => get_the_excerpt(), 'image' => get_the_post_thumbnail_url( get_the_ID(), 'db-card' ) );
			}
			wp_reset_postdata();
		}
		return rest_ensure_response( $services );
	}

	public static function get_testimonials() {
		$query = new WP_Query( array( 'post_type' => 'db_testimonial', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
		$items = array();
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$items[] = array(
					'id'     => get_the_ID(),
					'quote'  => get_post_meta( get_the_ID(), '_db_testimonial_quote', true ),
					'author' => get_post_meta( get_the_ID(), '_db_testimonial_author', true ),
					'role'   => get_post_meta( get_the_ID(), '_db_testimonial_role', true ),
					'image'  => get_the_post_thumbnail_url( get_the_ID(), 'db-thumb' ),
				);
			}
			wp_reset_postdata();
		}
		return rest_ensure_response( $items );
	}
}
