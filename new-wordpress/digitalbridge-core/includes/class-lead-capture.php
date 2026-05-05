<?php
/**
 * Lead capture helpers for contact forms and newsletter signups.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Lead_Capture {

	const CONTACT_POST_TYPE    = 'db_contact_lead';
	const SUBSCRIBER_POST_TYPE = 'db_subscriber';

	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_filter( 'manage_' . self::CONTACT_POST_TYPE . '_posts_columns', array( __CLASS__, 'contact_columns' ) );
		add_action( 'manage_' . self::CONTACT_POST_TYPE . '_posts_custom_column', array( __CLASS__, 'render_contact_column' ), 10, 2 );
		add_filter( 'manage_' . self::SUBSCRIBER_POST_TYPE . '_posts_columns', array( __CLASS__, 'subscriber_columns' ) );
		add_action( 'manage_' . self::SUBSCRIBER_POST_TYPE . '_posts_custom_column', array( __CLASS__, 'render_subscriber_column' ), 10, 2 );
		add_action( 'admin_post_dbcore_export_contact_leads', array( __CLASS__, 'export_contact_leads_csv' ) );
		add_action( 'admin_post_dbcore_export_subscribers', array( __CLASS__, 'export_subscribers_csv' ) );
	}

	public static function validate_submission_guard( $data ) {
		$honeypot = sanitize_text_field( wp_unslash( $data['db_form_hp'] ?? '' ) );
		if ( '' !== $honeypot ) {
			return new WP_Error( 'spam_detected', __( 'Spam detected.', 'digitalbridge-core' ) );
		}

		$started = isset( $data['db_form_started'] ) ? absint( $data['db_form_started'] ) : 0;
		if ( $started > 0 && ( time() - $started ) < 2 ) {
			return new WP_Error( 'too_fast', __( 'Please wait a moment and try again.', 'digitalbridge-core' ) );
		}

		return true;
	}

	public static function store_contact_submission( $payload ) {
		$name    = sanitize_text_field( $payload['name'] ?? '' );
		$email   = sanitize_email( $payload['email'] ?? '' );
		$subject = sanitize_text_field( $payload['subject'] ?? __( 'General Inquiry', 'digitalbridge-core' ) );
		$message = sanitize_textarea_field( $payload['message'] ?? '' );
		$context = self::build_request_context( 'contact' );

		$title_bits = array_filter(
			array(
				$name ?: $email,
				$subject,
			)
		);

		$post_id = wp_insert_post(
			array(
				'post_type'   => self::CONTACT_POST_TYPE,
				'post_status' => 'private',
				'post_title'  => implode( ' - ', $title_bits ),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		self::update_meta(
			$post_id,
			array(
				'_db_name'                => $name,
				'_db_email'               => $email,
				'_db_subject'             => $subject,
				'_db_message'             => $message,
				'_db_source'              => $context['source'],
				'_db_referrer'            => $context['referrer'],
				'_db_ip_address'          => $context['ip_address'],
				'_db_user_agent'          => $context['user_agent'],
				'_db_submitted_at'        => current_time( 'mysql' ),
				'_db_notification_status' => 'pending',
				'_db_webhook_status'      => 'pending',
			)
		);

		do_action( 'digitalbridge_contact_submitted', $post_id, $payload, $context );

		return $post_id;
	}

	public static function store_newsletter_signup( $payload ) {
		$email = strtolower( sanitize_email( $payload['email'] ?? '' ) );
		if ( ! is_email( $email ) ) {
			return new WP_Error( 'invalid_email', __( 'Please enter a valid email.', 'digitalbridge-core' ) );
		}

		$post_id = self::find_subscriber_by_email( $email );
		$is_new  = ! $post_id;
		$context = self::build_request_context( 'newsletter' );

		$post_args = array(
			'post_type'   => self::SUBSCRIBER_POST_TYPE,
			'post_status' => 'private',
			'post_title'  => $email,
		);

		if ( $post_id ) {
			$post_args['ID'] = $post_id;
			$post_id         = wp_update_post( $post_args, true );
		} else {
			$post_id = wp_insert_post( $post_args, true );
		}

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		self::update_meta(
			$post_id,
			array(
				'_db_email'          => $email,
				'_db_source'         => $context['source'],
				'_db_referrer'       => $context['referrer'],
				'_db_ip_address'     => $context['ip_address'],
				'_db_user_agent'     => $context['user_agent'],
				'_db_subscribed_at'  => get_post_meta( $post_id, '_db_subscribed_at', true ) ?: current_time( 'mysql' ),
				'_db_last_seen_at'   => current_time( 'mysql' ),
				'_db_sync_status'    => 'pending',
				'_db_sync_provider'  => self::get_newsletter_provider(),
				'_db_sync_message'   => '',
				'_db_is_confirmed'   => self::is_double_opt_in_enabled() ? '0' : '1',
				'_db_signup_count'   => absint( get_post_meta( $post_id, '_db_signup_count', true ) ) + 1,
			)
		);

		do_action( 'digitalbridge_newsletter_subscribed', $email, $post_id, $payload, $context, $is_new );

		return $post_id;
	}

	public static function send_contact_notification( $lead_id ) {
		$lead = self::get_contact_payload( $lead_id );
		if ( ! $lead ) {
			return new WP_Error( 'missing_lead', __( 'Contact lead not found.', 'digitalbridge-core' ) );
		}

		$settings = self::get_settings();
		if ( empty( $settings['contact_notifications_enabled'] ) ) {
			update_post_meta( $lead_id, '_db_notification_status', 'disabled' );
			return true;
		}

		$to = self::get_notification_email();
		if ( ! is_email( $to ) ) {
			update_post_meta( $lead_id, '_db_notification_status', 'invalid-recipient' );
			return new WP_Error( 'invalid_recipient', __( 'Notification email is not configured.', 'digitalbridge-core' ) );
		}

		$safe_name  = str_replace( array( "\r", "\n", '<', '>', '"' ), '', $lead['name'] );
		$safe_email = sanitize_email( $lead['email'] );
		$headers    = array(
			'Content-Type: text/html; charset=UTF-8',
		);

		if ( is_email( $safe_email ) ) {
			$headers[] = sprintf( 'Reply-To: %s <%s>', $safe_name ?: $safe_email, $safe_email );
		}

		$body = sprintf(
			'<h2>%s</h2><p><strong>%s:</strong> %s</p><p><strong>%s:</strong> %s</p><p><strong>%s:</strong> %s</p><p><strong>%s:</strong><br>%s</p><p><strong>%s:</strong> %s</p>',
			esc_html__( 'New Contact Form Submission', 'digitalbridge-core' ),
			esc_html__( 'Name', 'digitalbridge-core' ),
			esc_html( $lead['name'] ),
			esc_html__( 'Email', 'digitalbridge-core' ),
			esc_html( $lead['email'] ),
			esc_html__( 'Subject', 'digitalbridge-core' ),
			esc_html( $lead['subject'] ),
			esc_html__( 'Message', 'digitalbridge-core' ),
			nl2br( esc_html( $lead['message'] ) ),
			esc_html__( 'Source', 'digitalbridge-core' ),
			esc_html( $lead['referrer'] ?: __( 'Direct submission', 'digitalbridge-core' ) )
		);

		$sent = wp_mail( $to, '[DigitalBridge] ' . $lead['subject'], $body, $headers );

		update_post_meta( $lead_id, '_db_notification_status', $sent ? 'sent' : 'failed' );
		update_post_meta( $lead_id, '_db_notified_at', current_time( 'mysql' ) );

		return $sent ? true : new WP_Error( 'mail_failed', __( 'Failed to send notification email.', 'digitalbridge-core' ) );
	}

	public static function sync_contact_webhook( $lead_id ) {
		$settings = self::get_settings();
		$url      = esc_url_raw( $settings['contact_webhook_url'] ?? '' );

		if ( '' === $url ) {
			update_post_meta( $lead_id, '_db_webhook_status', 'disabled' );
			return true;
		}

		$lead     = self::get_contact_payload( $lead_id );
		$response = wp_remote_post(
			$url,
			array(
				'timeout' => 15,
				'headers' => self::get_webhook_headers( $lead ),
				'body'    => wp_json_encode(
					array(
						'type' => 'contact_submission',
						'lead' => $lead,
					)
				),
			)
		);

		return self::persist_remote_result( $lead_id, '_db_webhook_status', '_db_webhook_message', $response );
	}

	public static function sync_newsletter_subscriber( $subscriber_id ) {
		$provider = self::get_newsletter_provider();
		$payload  = self::get_subscriber_payload( $subscriber_id );

		if ( ! $payload ) {
			return new WP_Error( 'missing_subscriber', __( 'Subscriber not found.', 'digitalbridge-core' ) );
		}

		if ( 'none' === $provider ) {
			update_post_meta( $subscriber_id, '_db_sync_status', 'local-only' );
			update_post_meta( $subscriber_id, '_db_sync_message', __( 'Stored locally. Remote sync not enabled.', 'digitalbridge-core' ) );
			return true;
		}

		if ( 'mailchimp' === $provider ) {
			$response = self::sync_to_mailchimp( $payload );
		} elseif ( 'brevo' === $provider ) {
			$response = self::sync_to_brevo( $payload );
		} elseif ( 'webhook' === $provider ) {
			$response = self::sync_newsletter_webhook( $payload );
		} else {
			$response = new WP_Error( 'unsupported_provider', __( 'Unsupported newsletter provider.', 'digitalbridge-core' ) );
		}

		$result = self::persist_remote_result( $subscriber_id, '_db_sync_status', '_db_sync_message', $response );
		update_post_meta( $subscriber_id, '_db_sync_provider', $provider );
		update_post_meta( $subscriber_id, '_db_last_synced_at', current_time( 'mysql' ) );

		return $result;
	}

	public static function get_counts() {
		$contact_counts = wp_count_posts( self::CONTACT_POST_TYPE );
		$subs_counts    = wp_count_posts( self::SUBSCRIBER_POST_TYPE );

		return array(
			'contacts'    => (int) ( $contact_counts->private ?? 0 ),
			'subscribers' => (int) ( $subs_counts->private ?? 0 ),
		);
	}

	public static function get_notification_email() {
		$settings = self::get_settings();
		return sanitize_email( $settings['default_email'] ?? get_option( 'admin_email' ) );
	}

	public static function get_settings() {
		return get_option( 'dbcore_settings', array() );
	}

	public static function get_newsletter_provider() {
		$settings = self::get_settings();
		$provider = sanitize_key( $settings['newsletter_provider'] ?? 'none' );
		return in_array( $provider, array( 'none', 'mailchimp', 'brevo', 'webhook' ), true ) ? $provider : 'none';
	}

	public static function is_double_opt_in_enabled() {
		$settings = self::get_settings();
		return ! empty( $settings['newsletter_double_opt_in'] );
	}

	public static function register_meta_boxes() {
		add_meta_box(
			'dbcore-contact-details',
			__( 'Lead Details', 'digitalbridge-core' ),
			array( __CLASS__, 'render_contact_meta_box' ),
			self::CONTACT_POST_TYPE,
			'normal',
			'high'
		);

		add_meta_box(
			'dbcore-subscriber-details',
			__( 'Subscriber Details', 'digitalbridge-core' ),
			array( __CLASS__, 'render_subscriber_meta_box' ),
			self::SUBSCRIBER_POST_TYPE,
			'normal',
			'high'
		);
	}

	public static function contact_columns( $columns ) {
		return array(
			'cb'         => $columns['cb'],
			'title'      => __( 'Lead', 'digitalbridge-core' ),
			'email'      => __( 'Email', 'digitalbridge-core' ),
			'subject'    => __( 'Subject', 'digitalbridge-core' ),
			'notified'   => __( 'Email Status', 'digitalbridge-core' ),
			'webhook'    => __( 'Webhook', 'digitalbridge-core' ),
			'date'       => $columns['date'],
		);
	}

	public static function render_contact_column( $column, $post_id ) {
		switch ( $column ) {
			case 'email':
				echo esc_html( get_post_meta( $post_id, '_db_email', true ) );
				break;
			case 'subject':
				echo esc_html( get_post_meta( $post_id, '_db_subject', true ) );
				break;
			case 'notified':
				echo esc_html( ucfirst( (string) get_post_meta( $post_id, '_db_notification_status', true ) ) );
				break;
			case 'webhook':
				echo esc_html( ucfirst( (string) get_post_meta( $post_id, '_db_webhook_status', true ) ) );
				break;
		}
	}

	public static function subscriber_columns( $columns ) {
		return array(
			'cb'         => $columns['cb'],
			'title'      => __( 'Subscriber', 'digitalbridge-core' ),
			'provider'   => __( 'Provider', 'digitalbridge-core' ),
			'sync'       => __( 'Sync Status', 'digitalbridge-core' ),
			'referrer'   => __( 'Source', 'digitalbridge-core' ),
			'date'       => $columns['date'],
		);
	}

	public static function render_subscriber_column( $column, $post_id ) {
		switch ( $column ) {
			case 'provider':
				echo esc_html( strtoupper( (string) get_post_meta( $post_id, '_db_sync_provider', true ) ?: 'NONE' ) );
				break;
			case 'sync':
				echo esc_html( ucfirst( (string) get_post_meta( $post_id, '_db_sync_status', true ) ) );
				break;
			case 'referrer':
				$referrer = get_post_meta( $post_id, '_db_referrer', true );
				echo esc_html( $referrer ? wp_parse_url( $referrer, PHP_URL_HOST ) : __( 'Direct', 'digitalbridge-core' ) );
				break;
		}
	}

	public static function render_contact_meta_box( $post ) {
		$lead = self::get_contact_payload( $post->ID );
		if ( ! $lead ) {
			echo '<p>' . esc_html__( 'No lead details available.', 'digitalbridge-core' ) . '</p>';
			return;
		}
		?>
		<table class="widefat striped">
			<tbody>
				<tr><th><?php esc_html_e( 'Name', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $lead['name'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Email', 'digitalbridge-core' ); ?></th><td><a href="mailto:<?php echo esc_attr( $lead['email'] ); ?>"><?php echo esc_html( $lead['email'] ); ?></a></td></tr>
				<tr><th><?php esc_html_e( 'Subject', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $lead['subject'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Submitted At', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $lead['submitted_at'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Source URL', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $lead['referrer'] ?: __( 'Direct submission', 'digitalbridge-core' ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Notification Status', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $lead['notification_status'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Webhook Status', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $lead['webhook_status'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Message', 'digitalbridge-core' ); ?></th><td><?php echo nl2br( esc_html( $lead['message'] ) ); ?></td></tr>
			</tbody>
		</table>
		<?php
	}

	public static function render_subscriber_meta_box( $post ) {
		$subscriber = self::get_subscriber_payload( $post->ID );
		if ( ! $subscriber ) {
			echo '<p>' . esc_html__( 'No subscriber details available.', 'digitalbridge-core' ) . '</p>';
			return;
		}
		?>
		<table class="widefat striped">
			<tbody>
				<tr><th><?php esc_html_e( 'Email', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $subscriber['email'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Subscribed At', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $subscriber['subscribed_at'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Last Seen', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $subscriber['last_seen_at'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Provider', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( strtoupper( $subscriber['provider'] ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Sync Status', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $subscriber['sync_status'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Sync Message', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $subscriber['sync_message'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Source URL', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $subscriber['referrer'] ?: __( 'Direct submission', 'digitalbridge-core' ) ); ?></td></tr>
			</tbody>
		</table>
		<?php
	}

	public static function export_contact_leads_csv() {
		self::authorize_export();
		$posts = get_posts(
			array(
				'post_type'      => self::CONTACT_POST_TYPE,
				'post_status'    => 'private',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);

		self::output_csv(
			'digitalbridge-contact-leads-' . gmdate( 'Y-m-d' ) . '.csv',
			array( 'Name', 'Email', 'Subject', 'Message', 'Submitted At', 'Source URL', 'Notification Status', 'Webhook Status' ),
			array_map(
				function( $post ) {
					$lead = self::get_contact_payload( $post->ID );
					return array(
						$lead['name'],
						$lead['email'],
						$lead['subject'],
						$lead['message'],
						$lead['submitted_at'],
						$lead['referrer'],
						$lead['notification_status'],
						$lead['webhook_status'],
					);
				},
				$posts
			)
		);
	}

	public static function export_subscribers_csv() {
		self::authorize_export();
		$posts = get_posts(
			array(
				'post_type'      => self::SUBSCRIBER_POST_TYPE,
				'post_status'    => 'private',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);

		self::output_csv(
			'digitalbridge-newsletter-subscribers-' . gmdate( 'Y-m-d' ) . '.csv',
			array( 'Email', 'Subscribed At', 'Last Seen', 'Provider', 'Sync Status', 'Sync Message', 'Source URL' ),
			array_map(
				function( $post ) {
					$subscriber = self::get_subscriber_payload( $post->ID );
					return array(
						$subscriber['email'],
						$subscriber['subscribed_at'],
						$subscriber['last_seen_at'],
						$subscriber['provider'],
						$subscriber['sync_status'],
						$subscriber['sync_message'],
						$subscriber['referrer'],
					);
				},
				$posts
			)
		);
	}

	public static function get_contact_payload( $lead_id ) {
		$post = get_post( $lead_id );
		if ( ! $post || self::CONTACT_POST_TYPE !== $post->post_type ) {
			return null;
		}

		return array(
			'id'                  => $lead_id,
			'name'                => (string) get_post_meta( $lead_id, '_db_name', true ),
			'email'               => (string) get_post_meta( $lead_id, '_db_email', true ),
			'subject'             => (string) get_post_meta( $lead_id, '_db_subject', true ),
			'message'             => (string) get_post_meta( $lead_id, '_db_message', true ),
			'source'              => (string) get_post_meta( $lead_id, '_db_source', true ),
			'referrer'            => (string) get_post_meta( $lead_id, '_db_referrer', true ),
			'ip_address'          => (string) get_post_meta( $lead_id, '_db_ip_address', true ),
			'user_agent'          => (string) get_post_meta( $lead_id, '_db_user_agent', true ),
			'submitted_at'        => (string) get_post_meta( $lead_id, '_db_submitted_at', true ),
			'notification_status' => (string) get_post_meta( $lead_id, '_db_notification_status', true ),
			'webhook_status'      => (string) get_post_meta( $lead_id, '_db_webhook_status', true ),
		);
	}

	public static function get_subscriber_payload( $subscriber_id ) {
		$post = get_post( $subscriber_id );
		if ( ! $post || self::SUBSCRIBER_POST_TYPE !== $post->post_type ) {
			return null;
		}

		return array(
			'id'            => $subscriber_id,
			'email'         => (string) get_post_meta( $subscriber_id, '_db_email', true ),
			'source'        => (string) get_post_meta( $subscriber_id, '_db_source', true ),
			'referrer'      => (string) get_post_meta( $subscriber_id, '_db_referrer', true ),
			'ip_address'    => (string) get_post_meta( $subscriber_id, '_db_ip_address', true ),
			'user_agent'    => (string) get_post_meta( $subscriber_id, '_db_user_agent', true ),
			'subscribed_at' => (string) get_post_meta( $subscriber_id, '_db_subscribed_at', true ),
			'last_seen_at'  => (string) get_post_meta( $subscriber_id, '_db_last_seen_at', true ),
			'provider'      => (string) get_post_meta( $subscriber_id, '_db_sync_provider', true ),
			'sync_status'   => (string) get_post_meta( $subscriber_id, '_db_sync_status', true ),
			'sync_message'  => (string) get_post_meta( $subscriber_id, '_db_sync_message', true ),
		);
	}

	private static function build_request_context( $source ) {
		$settings = self::get_settings();
		$referrer = wp_get_referer();

		return array(
			'source'     => $source,
			'referrer'   => $referrer ? esc_url_raw( $referrer ) : '',
			'ip_address' => ! empty( $settings['store_ip_addresses'] ) ? self::detect_ip_address() : '',
			'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 255 ) : '',
		);
	}

	private static function detect_ip_address() {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	}

	private static function update_meta( $post_id, $meta ) {
		foreach ( $meta as $key => $value ) {
			update_post_meta( $post_id, $key, $value );
		}
	}

	private static function find_subscriber_by_email( $email ) {
		$posts = get_posts(
			array(
				'post_type'      => self::SUBSCRIBER_POST_TYPE,
				'post_status'    => 'private',
				'posts_per_page' => 1,
				'meta_key'       => '_db_email',
				'meta_value'     => $email,
				'fields'         => 'ids',
			)
		);

		return ! empty( $posts ) ? (int) $posts[0] : 0;
	}

	private static function sync_to_mailchimp( $payload ) {
		$settings = self::get_settings();
		$api_key  = trim( (string) ( $settings['newsletter_api_key'] ?? '' ) );
		$list_id  = trim( (string) ( $settings['newsletter_list_id'] ?? '' ) );

		if ( '' === $api_key || '' === $list_id ) {
			return new WP_Error( 'mailchimp_config', __( 'Mailchimp API key or audience ID is missing.', 'digitalbridge-core' ) );
		}

		$key_parts = explode( '-', $api_key );
		$data_center = end( $key_parts );
		if ( empty( $data_center ) || $data_center === $api_key ) {
			return new WP_Error( 'mailchimp_datacenter', __( 'Mailchimp API key must include a data center suffix.', 'digitalbridge-core' ) );
		}

		$email = strtolower( $payload['email'] );
		$hash  = md5( $email );
		$url   = sprintf( 'https://%1$s.api.mailchimp.com/3.0/lists/%2$s/members/%3$s', rawurlencode( $data_center ), rawurlencode( $list_id ), $hash );

		return wp_remote_request(
			$url,
			array(
				'method'  => 'PUT',
				'timeout' => 20,
				'headers' => array(
					'Authorization' => 'Basic ' . base64_encode( 'digitalbridge:' . $api_key ),
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'email_address' => $email,
						'status_if_new' => self::is_double_opt_in_enabled() ? 'pending' : 'subscribed',
						'status'        => self::is_double_opt_in_enabled() ? 'pending' : 'subscribed',
					)
				),
			)
		);
	}

	private static function sync_to_brevo( $payload ) {
		$settings = self::get_settings();
		$api_key  = trim( (string) ( $settings['newsletter_api_key'] ?? '' ) );
		$list_id  = trim( (string) ( $settings['newsletter_list_id'] ?? '' ) );

		if ( '' === $api_key || '' === $list_id ) {
			return new WP_Error( 'brevo_config', __( 'Brevo API key or list ID is missing.', 'digitalbridge-core' ) );
		}

		return wp_remote_post(
			'https://api.brevo.com/v3/contacts',
			array(
				'timeout' => 20,
				'headers' => array(
					'api-key'      => $api_key,
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'email'         => $payload['email'],
						'listIds'       => array( (int) $list_id ),
						'updateEnabled' => true,
					)
				),
			)
		);
	}

	private static function sync_newsletter_webhook( $payload ) {
		$settings = self::get_settings();
		$url      = esc_url_raw( $settings['newsletter_webhook_url'] ?? '' );
		if ( '' === $url ) {
			return new WP_Error( 'webhook_config', __( 'Newsletter webhook URL is missing.', 'digitalbridge-core' ) );
		}

		return wp_remote_post(
			$url,
			array(
				'timeout' => 15,
				'headers' => self::get_webhook_headers( $payload ),
				'body'    => wp_json_encode(
					array(
						'type'       => 'newsletter_signup',
						'subscriber' => $payload,
					)
				),
			)
		);
	}

	private static function get_webhook_headers( $payload ) {
		$settings = self::get_settings();
		$headers  = array(
			'Content-Type' => 'application/json',
		);

		if ( ! empty( $settings['webhook_secret'] ) ) {
			$headers['X-DigitalBridge-Signature'] = hash_hmac( 'sha256', wp_json_encode( $payload ), (string) $settings['webhook_secret'] );
		}

		return $headers;
	}

	private static function persist_remote_result( $post_id, $status_key, $message_key, $response ) {
		if ( is_wp_error( $response ) ) {
			update_post_meta( $post_id, $status_key, 'failed' );
			update_post_meta( $post_id, $message_key, $response->get_error_message() );
			return $response;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = (string) wp_remote_retrieve_body( $response );
		$ok   = $code >= 200 && $code < 300;

		update_post_meta( $post_id, $status_key, $ok ? 'synced' : 'failed' );
		update_post_meta( $post_id, $message_key, $ok ? __( 'Remote sync completed.', 'digitalbridge-core' ) : wp_strip_all_tags( $body ) );

		return $ok ? true : new WP_Error( 'remote_sync_failed', wp_strip_all_tags( $body ) ?: __( 'Remote sync failed.', 'digitalbridge-core' ) );
	}

	private static function authorize_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'digitalbridge-core' ) );
		}

		if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'dbcore_export_leads' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'digitalbridge-core' ) );
		}
	}

	private static function output_csv( $filename, $headers, $rows ) {
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		$output = fopen( 'php://output', 'w' );
		fputcsv( $output, $headers );
		foreach ( $rows as $row ) {
			fputcsv( $output, $row );
		}
		fclose( $output );
		exit;
	}
}
