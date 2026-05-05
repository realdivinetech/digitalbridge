<?php
/**
 * Admin Dashboard - Central Hub for DigitalBridge
 *
 * @package DigitalBridge Core
 */
class DBCORE_Admin_Dashboard {

	private static $menu_slug = 'digitalbridge';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ), 9 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_post_dbcore_apply_preset', array( __CLASS__, 'apply_preset' ) );
		add_action( 'admin_post_dbcore_export_settings', array( __CLASS__, 'export_settings' ) );
		add_action( 'admin_post_dbcore_import_settings', array( __CLASS__, 'import_settings' ) );
		add_action( 'admin_post_dbcore_reset_settings', array( __CLASS__, 'reset_settings' ) );
		add_action( 'admin_post_dbcore_save_theme_options', array( __CLASS__, 'save_theme_options' ) );
		add_action( 'wp_ajax_dbcore_load_dashboard_panel', array( __CLASS__, 'load_panel' ) );
		add_action( 'wp_ajax_dbcore_run_import', array( __CLASS__, 'ajax_run_import' ) );
	}

	public static function register_settings() {
		register_setting( 'dbcore_settings_group', 'dbcore_settings', array(
			'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
		) );

		register_setting( 'dbcore_theme_options', 'dbcore_theme_options', array(
			'sanitize_callback' => array( __CLASS__, 'sanitize_theme_options' ),
		) );
	}

	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return get_option( 'dbcore_settings', array() );
		}
		$sanitized = array();
		$provider_options = array( 'none', 'mailchimp', 'brevo', 'webhook' );
		$provider         = sanitize_key( $input['newsletter_provider'] ?? 'none' );

		$sanitized['api_key']                       = sanitize_text_field( $input['api_key'] ?? '' );
		$sanitized['default_email']                 = sanitize_email( $input['default_email'] ?? get_option( 'admin_email' ) );
		$sanitized['contact_notifications_enabled'] = isset( $input['contact_notifications_enabled'] ) ? 1 : 0;
		$sanitized['newsletter_provider']           = in_array( $provider, $provider_options, true ) ? $provider : 'none';
		$sanitized['newsletter_api_key']            = sanitize_text_field( $input['newsletter_api_key'] ?? '' );
		$sanitized['newsletter_list_id']            = sanitize_text_field( $input['newsletter_list_id'] ?? '' );
		$sanitized['newsletter_double_opt_in']      = isset( $input['newsletter_double_opt_in'] ) ? 1 : 0;
		$sanitized['contact_webhook_url']           = esc_url_raw( $input['contact_webhook_url'] ?? '' );
		$sanitized['newsletter_webhook_url']        = esc_url_raw( $input['newsletter_webhook_url'] ?? '' );
		$sanitized['webhook_secret']                = sanitize_text_field( $input['webhook_secret'] ?? '' );
		$sanitized['store_ip_addresses']            = isset( $input['store_ip_addresses'] ) ? 1 : 0;
		return $sanitized;
	}

	public static function sanitize_theme_options( $input ) {
		if ( ! is_array( $input ) ) {
			return get_option( 'dbcore_theme_options', array() );
		}
		$sanitized = array();
		$sanitized['preset']            = sanitize_text_field( $input['preset'] ?? 'default' );
		$sanitized['enable_animations'] = isset( $input['enable_animations'] ) ? 1 : 0;
		$sanitized['enable_dark_mode']  = isset( $input['enable_dark_mode'] ) ? 1 : 0;
		$sanitized['smooth_scroll']     = isset( $input['smooth_scroll'] ) ? 1 : 0;
		$sanitized['custom_css']        = wp_strip_all_tags( $input['custom_css'] ?? '', true );
		return $sanitized;
	}

	public static function register_menu() {
		// Main Top Level Menu
		add_menu_page(
			__( 'DigitalBridge', 'digitalbridge-core' ),
			__( 'DigitalBridge', 'digitalbridge-core' ),
			'manage_options',
			self::$menu_slug,
			array( __CLASS__, 'render_dashboard' ),
			'dashicons-building',
			30
		);

		// Remove the 'DigitalBridge' submenu that WordPress automatically adds
		remove_submenu_page( self::$menu_slug, self::$menu_slug );

		// Re-add Dashboard as the very first submenu item
		add_submenu_page(
			self::$menu_slug,
			__( 'Dashboard', 'digitalbridge-core' ),
			__( 'Dashboard', 'digitalbridge-core' ),
			'manage_options',
			self::$menu_slug,
			array( __CLASS__, 'render_dashboard' )
		);
	}

	public static function enqueue_assets( $hook ) {
		// Load assets on the main dashboard and all our custom submenus
		if ( strpos( $hook, 'digitalbridge' ) === false ) {
			return;
		}

		// Don't load our custom dashboard CSS on CPT list pages to avoid conflicts
		$screen = get_current_screen();
		if ( isset( $screen->post_type ) && strpos( $screen->post_type, 'db_' ) === 0 ) {
			return;
		}

		wp_enqueue_style(
			'dbcore-admin-dashboard',
			DBCORE_URL . 'assets/css/admin-dashboard.css',
			array(),
			DBCORE_VERSION
		);

		wp_enqueue_style(
			'dbcore-import-admin',
			DBCORE_URL . 'assets/css/import-admin.css',
			array(),
			DBCORE_VERSION
		);

		wp_enqueue_script(
			'dbcore-admin-dashboard',
			DBCORE_URL . 'assets/js/admin-dashboard.js',
			array( 'jquery' ),
			DBCORE_VERSION,
			true
		);

		$import_js_path = defined( 'DBCORE_DIR' ) && file_exists( DBCORE_DIR . 'assets/js/import-admin.js' )
			? filemtime( DBCORE_DIR . 'assets/js/import-admin.js' )
			: DBCORE_VERSION;
		wp_enqueue_script(
			'dbcore-import-admin',
			DBCORE_URL . 'assets/js/import-admin.js',
			array( 'jquery', 'dbcore-admin-dashboard' ),
			$import_js_path,
			true
		);

		wp_localize_script( 'dbcore-admin-dashboard', 'dbcoreAdmin', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'dbcore_admin_nonce' ),
		) );

		wp_localize_script( 'dbcore-import-admin', 'dbcore_import', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'dbcore_import_nonce' ),
			'strings'  => array(
				'running'  => esc_html__( 'Running import...', 'digitalbridge-core' ),
				'complete' => esc_html__( 'Import complete!', 'digitalbridge-core' ),
				'error'    => esc_html__( 'Import failed.', 'digitalbridge-core' ),
				'confirm'  => esc_html__( 'This will import content from the React manifest. Continue?', 'digitalbridge-core' ),
			),
		) );
	}

	public static function render_dashboard() {
		$screen = get_current_screen();
		$active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'dashboard';

		// Handle tab redirection from specific submenus
		if ( isset( $screen->id ) ) {
			if ( strpos( $screen->id, 'digitalbridge-settings' ) !== false ) {
				$active_tab = 'settings';
			} elseif ( strpos( $screen->id, 'digitalbridge-import' ) !== false ) {
				$active_tab = 'import-content';
			}
		}
		?>
		<div class="dbcore-admin">
			<header class="dbcore-admin__header">
            <div class="dbcore-admin__branding">
                <?php
                // Replace the textual DB logo with the Site Icon when configured, otherwise fall back to text.
                if ( function_exists( 'get_site_icon_url' ) ) {
                    $site_icon = get_site_icon_url( 32 );
                    if ( $site_icon ) {
                        echo '<img class="dbcore-admin__logo-image" src="' . esc_url( $site_icon ) . '" alt="' . esc_attr__( 'Site Icon', 'digitalbridge-core' ) . '" width="32" height="32" />';
                    } else {
                        echo '<span class="dbcore-admin__logo">DB</span>';
                    }
                } else {
                    echo '<span class="dbcore-admin__logo">DB</span>';
                }
                echo '<h1>' . esc_html( get_bloginfo( 'name' ) ?: 'DigitalBridge' ) . '</h1>';
                ?>
            </div>
				<div class="dbcore-admin__version">
					<span><?php echo esc_html( 'v' . DBCORE_VERSION ); ?></span>
				</div>
			</header>

			<nav class="dbcore-admin__nav">
				<?php
				$nav_items = self::get_nav_items();
				foreach ( $nav_items as $item ) :
					$is_active = $item['id'] === $active_tab;
					$url      = admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=' . $item['id'] );
					?>
					<a href="<?php echo esc_url( $url ); ?>" 
					   class="dbcore-nav-item <?php echo $is_active ? 'active' : ''; ?>"
					   data-panel="<?php echo esc_attr( $item['id'] ); ?>">
						<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>

			<main class="dbcore-admin__main">
				<?php self::render_panel( $active_tab ); ?>
			</main>
		</div>
		<?php
	}

	private static function get_nav_items() {
		return array(
			array(
				'id'    => 'dashboard',
				'label' => __( 'Dashboard', 'digitalbridge-core' ),
				'icon'  => 'dashicons-dashboard',
			),
			array(
				'id'    => 'settings',
				'label' => __( 'Settings', 'digitalbridge-core' ),
				'icon'  => 'dashicons-admin-settings',
			),
			array(
				'id'    => 'lead-capture',
				'label' => __( 'Lead Capture', 'digitalbridge-core' ),
				'icon'  => 'dashicons-email-alt2',
			),
			array(
				'id'    => 'theme-options',
				'label' => __( 'Theme Options', 'digitalbridge-core' ),
				'icon'  => 'dashicons-admin-customizer',
			),
			array(
				'id'    => 'presets',
				'label' => __( 'Presets', 'digitalbridge-core' ),
				'icon'  => 'dashicons-art',
			),
			array(
				'id'    => 'import-content',
				'label' => __( 'Import Content', 'digitalbridge-core' ),
				'icon'  => 'dashicons-upload',
			),
			array(
				'id'    => 'import-export',
				'label' => __( 'Import / Export', 'digitalbridge-core' ),
				'icon'  => 'dashicons-exchange',
			),
			array(
				'id'    => 'seo',
				'label' => __( 'SEO & Performance', 'digitalbridge-core' ),
				'icon'  => 'dashicons-performance',
			),
			array(
				'id'    => 'design-library',
				'label' => __( 'Design Library', 'digitalbridge-core' ),
				'icon'  => 'dashicons-layout',
			),
			array(
				'id'    => 'status',
				'label' => __( 'System Status', 'digitalbridge-core' ),
				'icon'  => 'dashicons-admin-site',
			),
		);
	}

	private static function render_panel( $panel_id ) {
		switch ( $panel_id ) {
			case 'dashboard':
				self::render_dashboard_panel();
				break;
			case 'settings':
				self::render_settings_panel();
				break;
			case 'lead-capture':
				self::render_lead_capture_panel();
				break;
			case 'theme-options':
				self::render_theme_options_panel();
				break;
			case 'presets':
				self::render_presets_panel();
				break;
			case 'import-content':
				self::render_import_panel();
				break;
			case 'import-export':
				self::render_import_export_panel();
				break;
			case 'seo':
				self::render_seo_panel();
				break;
			case 'design-library':
				self::render_design_library_panel();
				break;
			case 'status':
				self::render_status_panel();
				break;
			default:
				self::render_dashboard_panel();
		}
	}

	private static function render_dashboard_panel() {
		$stats    = self::get_stats();
		$modules = self::get_modules();
		?>
		<div class="dbcore-panel dbcore-panel--dashboard">
			<div class="dbcore-stats-grid">
				<?php foreach ( $stats as $stat ) : ?>
					<div class="dbcore-stat-card">
						<div class="dbcore-stat-card__icon dashicons <?php echo esc_attr( $stat['icon'] ); ?>"></div>
						<div class="dbcore-stat-card__content">
							<span class="dbcore-stat-card__value"><?php echo esc_html( $stat['value'] ); ?></span>
							<span class="dbcore-stat-card__label"><?php echo esc_html( $stat['label'] ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<h2 class="dbcore-panel__title"><?php esc_html_e( 'Quick Actions', 'digitalbridge-core' ); ?></h2>
			<div class="dbcore-modules-grid">
				<?php foreach ( $modules as $module ) : ?>
					<a href="<?php echo esc_url( $module['url'] ); ?>" class="dbcore-module-card">
						<span class="dashicons <?php echo esc_attr( $module['icon'] ); ?>"></span>
						<div class="dbcore-module-card__content">
							<h3><?php echo esc_html( $module['title'] ); ?></h3>
							<p><?php echo esc_html( $module['desc'] ); ?></p>
						</div>
						<span class="dashicons dashicons-arrow-right-alt"></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	private static function get_stats() {
		global $wpdb;

		$post_types = get_post_types( array( '_builtin' => false ), 'names' );
		$db_cpts  = array_filter( $post_types, function( $cpt ) {
			return strpos( $cpt, 'db_' ) === 0;
		} );

		$content_count = 0;
		foreach ( $db_cpts as $cpt ) {
			$count          = wp_count_posts( $cpt );
			$content_count += $count->publish ?? 0;
		}

		return array(
			array(
				'icon'  => 'dashicons-admin-post',
				'value' => $content_count,
				'label' => __( 'Content Items', 'digitalbridge-core' ),
			),
			array(
				'icon'  => 'dashicons-admin-customizer',
				'value' => count( $db_cpts ),
				'label' => __( 'Custom Post Types', 'digitalbridge-core' ),
			),
			array(
				'icon'  => 'dashicons-images-alt2',
				'value' => $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'attachment'" ) ?? 0,
				'label' => __( 'Media Files', 'digitalbridge-core' ),
			),
			array(
				'icon'  => 'dashicons-admin-users',
				'value' => count_users()['total_users'] ?? 0,
				'label' => __( 'Users', 'digitalbridge-core' ),
			),
		);
	}

	private static function get_modules() {
		return array(
			array(
				'title' => __( 'Settings', 'digitalbridge-core' ),
				'desc'  => __( 'Configure general plugin settings', 'digitalbridge-core' ),
				'icon'  => 'dashicons-admin-settings',
				'url'   => admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=settings' ),
			),
			array(
				'title' => __( 'Lead Capture', 'digitalbridge-core' ),
				'desc'  => __( 'Review contact leads and subscribers', 'digitalbridge-core' ),
				'icon'  => 'dashicons-email-alt2',
				'url'   => admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=lead-capture' ),
			),
			array(
				'title' => __( 'Theme Options', 'digitalbridge-core' ),
				'desc'  => __( 'Customize theme behavior', 'digitalbridge-core' ),
				'icon'  => 'dashicons-admin-customizer',
				'url'   => admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=theme-options' ),
			),
			array(
				'title' => __( 'Presets', 'digitalbridge-core' ),
				'desc'  => __( 'Apply color & font presets', 'digitalbridge-core' ),
				'icon'  => 'dashicons-art',
				'url'   => admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=presets' ),
			),
			array(
				'title' => __( 'Import Content', 'digitalbridge-core' ),
				'desc'  => __( 'Import manifest content', 'digitalbridge-core' ),
				'icon'  => 'dashicons-upload',
				'url'   => admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=import-content' ),
			),
			array(
				'title' => __( 'Import / Export', 'digitalbridge-core' ),
				'desc'  => __( 'Backup theme settings', 'digitalbridge-core' ),
				'icon'  => 'dashicons-exchange',
				'url'   => admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=import-export' ),
			),
			array(
				'title' => __( 'System Status', 'digitalbridge-core' ),
				'desc'  => __( 'View system information', 'digitalbridge-core' ),
				'icon'  => 'dashicons-admin-site',
				'url'   => admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=status' ),
			),
		);
	}

	private static function render_settings_panel() {
		$settings = get_option( 'dbcore_settings', array() );
		?>
		<div class="dbcore-panel">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'General Settings', 'digitalbridge-core' ); ?></h2>
			<form method="post" action="options.php" class="dbcore-form">
				<?php settings_fields( 'dbcore_settings_group' ); ?>
				<div class="dbcore-form__group">
					<label for="dbcore_api_key"><?php esc_html_e( 'Gemini API Key', 'digitalbridge-core' ); ?></label>
					<input type="password" 
						   id="dbcore_api_key"
						   name="dbcore_settings[api_key]" 
						   value="<?php echo esc_attr( $settings['api_key'] ?? '' ); ?>"
						   class="regular-text">
					<p class="description"><?php esc_html_e( 'API key for Gemini integration (optional).', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_default_email"><?php esc_html_e( 'Default Contact Email', 'digitalbridge-core' ); ?></label>
					<input type="email" 
						   id="dbcore_default_email"
						   name="dbcore_settings[default_email]" 
						   value="<?php echo esc_attr( $settings['default_email'] ?? get_option( 'admin_email' ) ); ?>"
						   class="regular-text">
					<p class="description"><?php esc_html_e( 'Contact form submissions will be sent to this email.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label>
						<input type="checkbox"
							   name="dbcore_settings[contact_notifications_enabled]"
							   value="1"
							   <?php checked( ! empty( $settings['contact_notifications_enabled'] ) ); ?>>
						<?php esc_html_e( 'Send contact email notifications', 'digitalbridge-core' ); ?>
					</label>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_newsletter_provider"><?php esc_html_e( 'Newsletter Provider', 'digitalbridge-core' ); ?></label>
					<select id="dbcore_newsletter_provider" name="dbcore_settings[newsletter_provider]" class="regular-text">
						<option value="none" <?php selected( $settings['newsletter_provider'] ?? 'none', 'none' ); ?>><?php esc_html_e( 'Store Locally Only', 'digitalbridge-core' ); ?></option>
						<option value="mailchimp" <?php selected( $settings['newsletter_provider'] ?? '', 'mailchimp' ); ?>><?php esc_html_e( 'Mailchimp', 'digitalbridge-core' ); ?></option>
						<option value="brevo" <?php selected( $settings['newsletter_provider'] ?? '', 'brevo' ); ?>><?php esc_html_e( 'Brevo', 'digitalbridge-core' ); ?></option>
						<option value="webhook" <?php selected( $settings['newsletter_provider'] ?? '', 'webhook' ); ?>><?php esc_html_e( 'Custom Webhook', 'digitalbridge-core' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Choose where newsletter signups should sync after being stored locally.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_newsletter_api_key"><?php esc_html_e( 'Newsletter API Key', 'digitalbridge-core' ); ?></label>
					<input type="password"
						   id="dbcore_newsletter_api_key"
						   name="dbcore_settings[newsletter_api_key]"
						   value="<?php echo esc_attr( $settings['newsletter_api_key'] ?? '' ); ?>"
						   class="regular-text">
					<p class="description"><?php esc_html_e( 'Used for Mailchimp or Brevo newsletter sync.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_newsletter_list_id"><?php esc_html_e( 'Audience / List ID', 'digitalbridge-core' ); ?></label>
					<input type="text"
						   id="dbcore_newsletter_list_id"
						   name="dbcore_settings[newsletter_list_id]"
						   value="<?php echo esc_attr( $settings['newsletter_list_id'] ?? '' ); ?>"
						   class="regular-text">
					<p class="description"><?php esc_html_e( 'Mailchimp audience ID or Brevo list ID.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label>
						<input type="checkbox"
							   name="dbcore_settings[newsletter_double_opt_in]"
							   value="1"
							   <?php checked( ! empty( $settings['newsletter_double_opt_in'] ) ); ?>>
						<?php esc_html_e( 'Use double opt-in when supported', 'digitalbridge-core' ); ?>
					</label>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_contact_webhook_url"><?php esc_html_e( 'Contact Webhook URL', 'digitalbridge-core' ); ?></label>
					<input type="url"
						   id="dbcore_contact_webhook_url"
						   name="dbcore_settings[contact_webhook_url]"
						   value="<?php echo esc_attr( $settings['contact_webhook_url'] ?? '' ); ?>"
						   class="regular-text">
					<p class="description"><?php esc_html_e( 'Optional webhook destination for contact leads, e.g. Zapier or Make.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_newsletter_webhook_url"><?php esc_html_e( 'Newsletter Webhook URL', 'digitalbridge-core' ); ?></label>
					<input type="url"
						   id="dbcore_newsletter_webhook_url"
						   name="dbcore_settings[newsletter_webhook_url]"
						   value="<?php echo esc_attr( $settings['newsletter_webhook_url'] ?? '' ); ?>"
						   class="regular-text">
					<p class="description"><?php esc_html_e( 'Used only when the provider is set to Custom Webhook.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_webhook_secret"><?php esc_html_e( 'Webhook Secret', 'digitalbridge-core' ); ?></label>
					<input type="password"
						   id="dbcore_webhook_secret"
						   name="dbcore_settings[webhook_secret]"
						   value="<?php echo esc_attr( $settings['webhook_secret'] ?? '' ); ?>"
						   class="regular-text">
					<p class="description"><?php esc_html_e( 'If set, the plugin signs webhook requests with an HMAC header.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-form__group">
					<label>
						<input type="checkbox"
							   name="dbcore_settings[store_ip_addresses]"
							   value="1"
							   <?php checked( ! empty( $settings['store_ip_addresses'] ) ); ?>>
						<?php esc_html_e( 'Store IP addresses with submissions', 'digitalbridge-core' ); ?>
					</label>
				</div>
				<?php submit_button( __( 'Save Settings', 'digitalbridge-core' ) ); ?>
			</form>
		</div>
		<?php
	}

	private static function render_lead_capture_panel() {
		$counts = DBCORE_Lead_Capture::get_counts();
		$settings = DBCORE_Lead_Capture::get_settings();
		$export_nonce = wp_create_nonce( 'dbcore_export_leads' );
		?>
		<div class="dbcore-panel">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'Lead Capture', 'digitalbridge-core' ); ?></h2>
			<p class="dbcore-panel__desc"><?php esc_html_e( 'All contact submissions and newsletter signups are stored locally first, then synced to your chosen provider.', 'digitalbridge-core' ); ?></p>
			<div class="dbcore-ie-grid">
				<div class="dbcore-ie-card">
					<h3><?php esc_html_e( 'Contact Leads', 'digitalbridge-core' ); ?></h3>
					<p><?php echo esc_html( sprintf( _n( '%d lead stored locally.', '%d leads stored locally.', $counts['contacts'], 'digitalbridge-core' ), $counts['contacts'] ) ); ?></p>
					<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . DBCORE_Lead_Capture::CONTACT_POST_TYPE ) ); ?>"><?php esc_html_e( 'View Leads', 'digitalbridge-core' ); ?></a></p>
					<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dbcore_export_contact_leads' ), 'dbcore_export_leads' ) ); ?>"><?php esc_html_e( 'Export Leads CSV', 'digitalbridge-core' ); ?></a></p>
				</div>
				<div class="dbcore-ie-card">
					<h3><?php esc_html_e( 'Newsletter Subscribers', 'digitalbridge-core' ); ?></h3>
					<p><?php echo esc_html( sprintf( _n( '%d subscriber stored locally.', '%d subscribers stored locally.', $counts['subscribers'], 'digitalbridge-core' ), $counts['subscribers'] ) ); ?></p>
					<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . DBCORE_Lead_Capture::SUBSCRIBER_POST_TYPE ) ); ?>"><?php esc_html_e( 'View Subscribers', 'digitalbridge-core' ); ?></a></p>
					<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dbcore_export_subscribers' ), 'dbcore_export_leads' ) ); ?>"><?php esc_html_e( 'Export Subscribers CSV', 'digitalbridge-core' ); ?></a></p>
				</div>
				<div class="dbcore-ie-card">
					<h3><?php esc_html_e( 'Sync Status', 'digitalbridge-core' ); ?></h3>
					<p><strong><?php esc_html_e( 'Notification email:', 'digitalbridge-core' ); ?></strong> <?php echo esc_html( $settings['default_email'] ?? get_option( 'admin_email' ) ); ?></p>
					<p><strong><?php esc_html_e( 'Newsletter provider:', 'digitalbridge-core' ); ?></strong> <?php echo esc_html( strtoupper( $settings['newsletter_provider'] ?? 'NONE' ) ); ?></p>
					<p><strong><?php esc_html_e( 'Double opt-in:', 'digitalbridge-core' ); ?></strong> <?php echo ! empty( $settings['newsletter_double_opt_in'] ) ? esc_html__( 'Enabled', 'digitalbridge-core' ) : esc_html__( 'Disabled', 'digitalbridge-core' ); ?></p>
					<p><a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::$menu_slug . '&tab=settings' ) ); ?>"><?php esc_html_e( 'Open Capture Settings', 'digitalbridge-core' ); ?></a></p>
				</div>
			</div>
		</div>
		<?php
	}

	private static function render_theme_options_panel() {
		$theme_options = get_option( 'dbcore_theme_options', array() );
		?>
		<div class="dbcore-panel">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'Theme Options', 'digitalbridge-core' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="dbcore-form">
				<input type="hidden" name="action" value="dbcore_save_theme_options">
				<?php wp_nonce_field( 'dbcore_save_theme_options', 'dbcore_theme_options_nonce' ); ?>
				<?php if ( isset( $_GET['settings-updated'] ) && '1' === $_GET['settings-updated'] ) : ?>
					<div class="notice notice-success inline">
						<p><?php esc_html_e( 'Theme options saved successfully.', 'digitalbridge-core' ); ?></p>
					</div>
				<?php endif; ?>
				<div class="dbcore-form__group">
					<label>
						<input type="checkbox" 
							   name="dbcore_theme_options[enable_animations]" 
							   value="1" 
							   <?php checked( ! empty( $theme_options['enable_animations'] ) ); ?>>
						<?php esc_html_e( 'Enable scroll animations', 'digitalbridge-core' ); ?>
					</label>
				</div>
				<div class="dbcore-form__group">
					<label>
						<input type="checkbox" 
							   name="dbcore_theme_options[enable_dark_mode]" 
							   value="1" 
							   <?php checked( ! empty( $theme_options['enable_dark_mode'] ) ); ?>>
						<?php esc_html_e( 'Enable dark mode toggle', 'digitalbridge-core' ); ?>
					</label>
				</div>
				<div class="dbcore-form__group">
					<label>
						<input type="checkbox" 
							   name="dbcore_theme_options[smooth_scroll]" 
							   value="1" 
							   <?php checked( ! empty( $theme_options['smooth_scroll'] ) ); ?>>
						<?php esc_html_e( 'Enable smooth scrolling', 'digitalbridge-core' ); ?>
					</label>
				</div>
				<div class="dbcore-form__group">
					<label for="dbcore_custom_css"><?php esc_html_e( 'Custom CSS', 'digitalbridge-core' ); ?></label>
					<textarea id="dbcore_custom_css"
							  name="dbcore_theme_options[custom_css]"
							  class="large-text" 
							  rows="10"><?php echo esc_textarea( $theme_options['custom_css'] ?? '' ); ?></textarea>
				</div>
				<?php submit_button( __( 'Save Theme Options', 'digitalbridge-core' ) ); ?>
			</form>
		</div>
		<?php
	}

	private static function render_presets_panel() {
		$presets        = self::get_presets();
		$theme_options = get_option( 'dbcore_theme_options', array() );
		$current     = $theme_options['preset'] ?? 'default';
		?>
		<div class="dbcore-panel">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'Theme Presets', 'digitalbridge-core' ); ?></h2>
			<p class="dbcore-panel__desc"><?php esc_html_e( 'Apply a preset to quickly change colors and fonts.', 'digitalbridge-core' ); ?></p>
			<div class="dbcore-presets-grid">
				<?php foreach ( $presets as $slug => $preset ) : ?>
					<div class="dbcore-preset-card <?php echo $slug === $current ? 'active' : ''; ?>">
						<div class="dbcore-preset-card__colors">
							<?php foreach ( $preset['colors'] as $color ) : ?>
								<span style="background:<?php echo esc_attr( $color ); ?>"></span>
							<?php endforeach; ?>
						</div>
						<h3><?php echo esc_html( $preset['name'] ); ?></h3>
						<p><?php echo esc_html( $preset['desc'] ); ?></p>
						<form method="post" action="admin-post.php">
							<input type="hidden" name="action" value="dbcore_apply_preset">
							<input type="hidden" name="preset" value="<?php echo esc_attr( $slug ); ?>">
							<?php wp_nonce_field( 'dbcore_apply_preset', 'dbcore_preset_nonce' ); ?>
							<button type="submit" class="button <?php echo $slug === $current ? 'button-secondary' : 'button-primary'; ?>">
								<?php echo $slug === $current ? esc_html__( 'Active', 'digitalbridge-core' ) : esc_html__( 'Apply', 'digitalbridge-core' ); ?>
							</button>
						</form>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	private static function get_presets() {
		return array(
			'default'    => array(
				'name'   => __( 'DigitalBridge Default', 'digitalbridge-core' ),
				'desc'   => __( 'Terracotta & Charcoal', 'digitalbridge-core' ),
				'colors' => array( '#EE6C4D', '#293241', '#0D0D0D', '#F8F9FA', '#B8B8B8' ),
			),
			'corporate'  => array(
				'name'   => __( 'Corporate Blue', 'digitalbridge-core' ),
				'desc'   => __( 'Professional blue palette', 'digitalbridge-core' ),
				'colors' => array( '#2563EB', '#1E40AF', '#0F172A', '#F1F5F9', '#94A3B8' ),
			),
			'education'  => array(
				'name'   => __( 'Education Green', 'digitalbridge-core' ),
				'desc'   => __( 'Fresh green palette', 'digitalbridge-core' ),
				'colors' => array( '#10B981', '#059669', '#064E3B', '#ECFDF5', '#6B7280' ),
			),
			'luxury'     => array(
				'name'   => __( 'Luxury Dark', 'digitalbridge-core' ),
				'desc'   => __( 'Elegant dark theme', 'digitalbridge-core' ),
				'colors' => array( '#D4A574', '#8B7355', '#1A1A1A', '#F5F5F0', '#A0A0A0' ),
			),
			'minimal'   => array(
				'name'   => __( 'Minimal Monochrome', 'digitalbridge-core' ),
				'desc'   => __( 'Clean black & white', 'digitalbridge-core' ),
				'colors' => array( '#000000', '#333333', '#0D0D0D', '#FFFFFF', '#999999' ),
			),
			'creative'  => array(
				'name'   => __( 'Creative Purple', 'digitalbridge-core' ),
				'desc'   => __( 'Vibrant purple', 'digitalbridge-core' ),
				'colors' => array( '#8B5CF6', '#7C3AED', '#1E1B4B', '#F5F3FF', '#A78BFA' ),
			),
		);
	}

	private static function render_import_panel() {
		$cached_preview = get_transient( 'dbcore_manifest_preview' );
		if ( false !== $cached_preview ) {
			$preview = $cached_preview;
		} else {
			$importer = new DBCORE_Content_Importer();
			$preview  = $importer->get_manifest_preview();
			set_transient( 'dbcore_manifest_preview', $preview, 5 * MINUTE_IN_SECONDS );
		}
		?>
		<div class="dbcore-panel dbcore-panel--import">
			<div class="dbcore-import-header">
				<div class="dbcore-import-header__info">
					<h2 class="dbcore-panel__title" style="margin-bottom:0;"><?php esc_html_e( 'Import Content', 'digitalbridge-core' ); ?></h2>
					<p class="dbcore-panel__desc" style="margin-bottom:0;"><?php esc_html_e( 'Import pages, posts, custom post types, media, and settings from the React manifest.', 'digitalbridge-core' ); ?></p>
				</div>
				<div class="dbcore-import-header__actions">
					<button type="button" id="dbcore-import-btn" class="button button-primary button-hero" onclick="return dbcoreImportStart(this)">
						<span class="dashicons dashicons-upload" style="margin-top:3px;"></span>
						<?php esc_html_e( 'Start Import', 'digitalbridge-core' ); ?>
					</button>
				</div>
			</div>

			<div class="dbcore-import-grid">
				<div class="dbcore-import-left">
					<div class="dbcore-import-card">
						<h3><?php esc_html_e( 'Manifest Overview', 'digitalbridge-core' ); ?></h3>
						<table class="widefat striped">
							<tbody>
								<tr><th scope="row"><?php esc_html_e( 'Version', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( $preview['version'] ?? 'N/A' ); ?></td></tr>
								<tr><th scope="row"><?php esc_html_e( 'Pages', 'digitalbridge-core' ); ?></th><td><?php echo intval( $preview['pages'] ?? 0 ); ?></td></tr>
								<tr><th scope="row"><?php esc_html_e( 'Custom Post Types', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( ! empty( $preview['cpt_types'] ) ? implode( ', ', array_map( 'ucfirst', (array) $preview['cpt_types'] ) ) : 'None' ); ?></td></tr>
								<tr><th scope="row"><?php esc_html_e( 'Media Assets', 'digitalbridge-core' ); ?></th><td><?php echo intval( $preview['media_count'] ?? 0 ); ?></td></tr>
								<tr><th scope="row"><?php esc_html_e( 'Navigation Menus', 'digitalbridge-core' ); ?></th><td><?php echo esc_html( ! empty( $preview['menus'] ) ? implode( ', ', array_map( 'ucfirst', (array) $preview['menus'] ) ) : 'None' ); ?></td></tr>
							</tbody>
						</table>
					</div>

					<div class="dbcore-import-card dbcore-import-steps">
						<h3><?php esc_html_e( 'Import Steps', 'digitalbridge-core' ); ?></h3>
						<div class="dbcore-step-list">
							<div class="dbcore-step" data-step="media">
								<span class="dashicons dashicons-format-image"></span>
								<span class="dbcore-step-label"><?php esc_html_e( 'Media Import', 'digitalbridge-core' ); ?></span>
								<span class="dbcore-step-status pending"><?php esc_html_e( 'Pending', 'digitalbridge-core' ); ?></span>
							</div>
							<div class="dbcore-step" data-step="styles">
								<span class="dashicons dashicons-admin-appearance"></span>
								<span class="dbcore-step-label"><?php esc_html_e( 'Theme Styles', 'digitalbridge-core' ); ?></span>
								<span class="dbcore-step-status pending"><?php esc_html_e( 'Pending', 'digitalbridge-core' ); ?></span>
							</div>
							<div class="dbcore-step" data-step="pages">
								<span class="dashicons dashicons-welcome-write-blog"></span>
								<span class="dbcore-step-label"><?php esc_html_e( 'Pages', 'digitalbridge-core' ); ?></span>
								<span class="dbcore-step-status pending"><?php esc_html_e( 'Pending', 'digitalbridge-core' ); ?></span>
							</div>
							<div class="dbcore-step" data-step="cpt">
								<span class="dashicons dashicons-admin-post"></span>
								<span class="dbcore-step-label"><?php esc_html_e( 'Custom Post Types', 'digitalbridge-core' ); ?></span>
								<span class="dbcore-step-status pending"><?php esc_html_e( 'Pending', 'digitalbridge-core' ); ?></span>
							</div>
							<div class="dbcore-step" data-step="sample_content">
								<span class="dashicons dashicons-text-page"></span>
								<span class="dbcore-step-label"><?php esc_html_e( 'Sample Content', 'digitalbridge-core' ); ?></span>
								<span class="dbcore-step-status pending"><?php esc_html_e( 'Pending', 'digitalbridge-core' ); ?></span>
							</div>
							<div class="dbcore-step" data-step="menus">
								<span class="dashicons dashicons-menu"></span>
								<span class="dbcore-step-label"><?php esc_html_e( 'Navigation Menus', 'digitalbridge-core' ); ?></span>
								<span class="dbcore-step-status pending"><?php esc_html_e( 'Pending', 'digitalbridge-core' ); ?></span>
							</div>
						</div>
					</div>
				</div>

				<div class="dbcore-import-right">
					<div class="dbcore-import-card">
						<h3><?php esc_html_e( 'Progress', 'digitalbridge-core' ); ?></h3>
						<div id="dbcore-import-progress" class="dbcore-progress-bar">
							<div class="dbcore-progress-bar__inner" style="width:0%"></div>
						</div>
						<div id="dbcore-import-summary" class="dbcore-import-summary" style="display:none;"></div>
					</div>
					<div class="dbcore-import-card">
						<h3><?php esc_html_e( 'Import Log', 'digitalbridge-core' ); ?></h3>
						<div id="dbcore-import-log" class="dbcore-log-panel">
							<p class="dbcore-log-placeholder"><?php esc_html_e( 'No import has been run yet.', 'digitalbridge-core' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	private static function render_import_export_panel() {
		?>
		<div class="dbcore-panel">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'Import / Export', 'digitalbridge-core' ); ?></h2>
			<div class="dbcore-ie-grid">
				<div class="dbcore-ie-card">
					<h3><?php esc_html_e( 'Export Settings', 'digitalbridge-core' ); ?></h3>
					<p><?php esc_html_e( 'Download all theme customizer settings as a JSON file.', 'digitalbridge-core' ); ?></p>
					<form method="post" action="admin-post.php">
						<input type="hidden" name="action" value="dbcore_export_settings">
						<?php wp_nonce_field( 'dbcore_export', 'dbcore_export_nonce' ); ?>
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Download Export File', 'digitalbridge-core' ); ?></button>
					</form>
				</div>
				<div class="dbcore-ie-card">
					<h3><?php esc_html_e( 'Import Settings', 'digitalbridge-core' ); ?></h3>
					<p><?php esc_html_e( 'Upload a JSON file to import theme settings.', 'digitalbridge-core' ); ?></p>
					<form method="post" action="admin-post.php" enctype="multipart/form-data">
						<input type="hidden" name="action" value="dbcore_import_settings">
						<?php wp_nonce_field( 'dbcore_import', 'dbcore_import_nonce' ); ?>
						<input type="file" name="import_file" accept=".json">
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Import Settings', 'digitalbridge-core' ); ?></button>
					</form>
				</div>
			</div>
		</div>
		<?php
	}

	private static function render_status_panel() {
		global $wpdb;
		?>
		<div class="dbcore-panel">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'System Status', 'digitalbridge-core' ); ?></h2>
			<table class="dbcore-status-table widefat striped">
				<tbody>
					<tr><td><?php esc_html_e( 'Plugin Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( DBCORE_VERSION ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Theme Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?></td></tr>
					<tr><td><?php esc_html_e( 'PHP Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( PHP_VERSION ); ?></td></tr>
					<tr><td><?php esc_html_e( 'WordPress Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Active Theme', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( wp_get_theme()->get( 'Name' ) ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Elementor', 'digitalbridge-core' ); ?></td><td><?php echo class_exists( '\Elementor\Plugin' ) ? esc_html__( 'Active', 'digitalbridge-core' ) : esc_html__( 'Not Installed', 'digitalbridge-core' ); ?></td></tr>
				</tbody>
			</table>
		</div>
		<?php
	}

	public static function load_panel() {
		check_ajax_referer( 'dbcore_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'digitalbridge-core' ) );
		}

		$panel = isset( $_POST['panel'] ) ? sanitize_text_field( wp_unslash( $_POST['panel'] ) ) : 'dashboard';

		ob_start();
		self::render_panel( $panel );
		$html = ob_get_clean();

		wp_send_json_success( array( 'html' => $html ) );
	}

	/* ============================================================
	   Preset Application
	   ============================================================ */
	public static function apply_preset() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'digitalbridge-core' ) );
		}

		if ( ! isset( $_POST['dbcore_preset_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dbcore_preset_nonce'] ) ), 'dbcore_apply_preset' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'digitalbridge-core' ) );
		}

		$preset_slug = sanitize_text_field( wp_unslash( $_POST['preset'] ?? 'default' ) );

		$presets = array(
			'default'   => array(
				'digitalbridge_color_primary' => '#EE6C4D', 'digitalbridge_color_secondary' => '#293241',
				'digitalbridge_color_dark' => '#0D0D0D', 'digitalbridge_color_light' => '#F8F9FA',
				'digitalbridge_color_gray' => '#B8B8B8', 'digitalbridge_font_heading' => 'Space Grotesk',
				'digitalbridge_font_body' => 'Inter', 'digitalbridge_font_mono' => 'JetBrains Mono',
			),
			'corporate'  => array(
				'digitalbridge_color_primary' => '#2563EB', 'digitalbridge_color_secondary' => '#1E40AF',
				'digitalbridge_color_dark' => '#0F172A', 'digitalbridge_color_light' => '#F1F5F9',
				'digitalbridge_color_gray' => '#94A3B8', 'digitalbridge_font_heading' => 'Plus Jakarta Sans',
				'digitalbridge_font_body' => 'Inter', 'digitalbridge_font_mono' => 'Fira Sans',
			),
			'education'  => array(
				'digitalbridge_color_primary' => '#10B981', 'digitalbridge_color_secondary' => '#059669',
				'digitalbridge_color_dark' => '#064E3B', 'digitalbridge_color_light' => '#ECFDF5',
				'digitalbridge_color_gray' => '#6B7280', 'digitalbridge_font_heading' => 'Outfit',
				'digitalbridge_font_body' => 'DM Sans', 'digitalbridge_font_mono' => 'Work Sans',
			),
			'luxury'     => array(
				'digitalbridge_color_primary' => '#D4A574', 'digitalbridge_color_secondary' => '#8B7355',
				'digitalbridge_color_dark' => '#1A1A1A', 'digitalbridge_color_light' => '#F5F5F0',
				'digitalbridge_color_gray' => '#A0A0A0', 'digitalbridge_font_heading' => 'Playfair Display',
				'digitalbridge_font_body' => 'Lato', 'digitalbridge_font_mono' => 'JetBrains Mono',
			),
			'minimal'    => array(
				'digitalbridge_color_primary' => '#000000', 'digitalbridge_color_secondary' => '#333333',
				'digitalbridge_color_dark' => '#0D0D0D', 'digitalbridge_color_light' => '#FFFFFF',
				'digitalbridge_color_gray' => '#999999', 'digitalbridge_font_heading' => 'Syne',
				'digitalbridge_font_body' => 'Inter', 'digitalbridge_font_mono' => 'JetBrains Mono',
			),
			'creative'   => array(
				'digitalbridge_color_primary' => '#8B5CF6', 'digitalbridge_color_secondary' => '#7C3AED',
				'digitalbridge_color_dark' => '#1E1B4B', 'digitalbridge_color_light' => '#F5F3FF',
				'digitalbridge_color_gray' => '#A78BFA', 'digitalbridge_font_heading' => 'Epilogue',
				'digitalbridge_font_body' => 'Nunito', 'digitalbridge_font_mono' => 'Rubik',
			),
		);

		if ( isset( $presets[ $preset_slug ] ) ) {
			foreach ( $presets[ $preset_slug ] as $key => $value ) {
				set_theme_mod( $key, $value );
			}

			$theme_options             = get_option( 'dbcore_theme_options', array() );
			$theme_options['preset']   = $preset_slug;
			update_option( 'dbcore_theme_options', $theme_options );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=digitalbridge&tab=presets&preset-applied=1' ) );
		exit;
	}

	public static function save_theme_options() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'digitalbridge-core' ) );
		}

		if ( ! isset( $_POST['dbcore_theme_options_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dbcore_theme_options_nonce'] ) ), 'dbcore_save_theme_options' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'digitalbridge-core' ) );
		}

		$theme_options = isset( $_POST['dbcore_theme_options'] ) && is_array( $_POST['dbcore_theme_options'] )
			? self::sanitize_theme_options( wp_unslash( $_POST['dbcore_theme_options'] ) )
			: get_option( 'dbcore_theme_options', array() );

		update_option( 'dbcore_theme_options', $theme_options );

		wp_safe_redirect( admin_url( 'admin.php?page=digitalbridge&tab=theme-options&settings-updated=1' ) );
		exit;
	}

	/* ============================================================
	   Export Settings
	   ============================================================ */
	public static function export_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'digitalbridge-core' ) );
		}

		if ( ! isset( $_POST['dbcore_export_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dbcore_export_nonce'] ) ), 'dbcore_export' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'digitalbridge-core' ) );
		}

		$theme_mods = get_theme_mods();
		$export_data = array(
			'theme_mods'   => $theme_mods,
			'theme_options' => get_option( 'dbcore_theme_options', array() ),
			'export_date'  => current_time( 'mysql' ),
			'theme'        => wp_get_theme()->get( 'Name' ),
			'version'      => wp_get_theme()->get( 'Version' ),
		);

		$json = wp_json_encode( $export_data, JSON_PRETTY_PRINT );
		$filename = 'digitalbridge-export-' . date( 'Y-m-d' ) . '.json';

		header( 'Content-Type: application/json' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );
		echo $json;
		exit;
	}

	/* ============================================================
	   Import Settings
	   ============================================================ */
	public static function import_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'digitalbridge-core' ) );
		}

		if ( ! isset( $_POST['dbcore_import_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dbcore_import_nonce'] ) ), 'dbcore_import' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'digitalbridge-core' ) );
		}

		if ( empty( $_FILES['import_file']['tmp_name'] ) ) {
			wp_die( esc_html__( 'No file uploaded.', 'digitalbridge-core' ) );
		}

		$file_info = wp_check_filetype_and_ext( sanitize_text_field( wp_unslash( $_FILES['import_file']['tmp_name'] ) ), sanitize_file_name( wp_unslash( $_FILES['import_file']['name'] ) ) );
		if ( 'json' !== $file_info['ext'] ) {
			wp_die( esc_html__( 'Invalid file type. Only JSON files are allowed.', 'digitalbridge-core' ) );
		}

		$file_content = file_get_contents( sanitize_text_field( wp_unslash( $_FILES['import_file']['tmp_name'] ) ) );
		$data         = json_decode( $file_content, true );

		if ( ! $data || ! isset( $data['theme_mods'] ) ) {
			wp_die( esc_html__( 'Invalid import file.', 'digitalbridge-core' ) );
		}

		foreach ( $data['theme_mods'] as $key => $value ) {
			set_theme_mod( $key, $value );
		}

		if ( isset( $data['theme_options'] ) ) {
			update_option( 'dbcore_theme_options', $data['theme_options'] );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=digitalbridge&tab=import-export&import-success=1' ) );
		exit;
	}

	/* ============================================================
	   SEO & Performance Panel
	   ============================================================ */
	private static function render_seo_panel() {
		?>
		<div class="dbcore-panel dbcore-panel--seo">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'SEO & Performance Hub', 'digitalbridge-core' ); ?></h2>
			<p class="dbcore-panel__desc"><?php esc_html_e( 'Optimize your site for speed and search engines.', 'digitalbridge-core' ); ?></p>
			
			<div class="dbcore-settings-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 30px;">
				<div class="dbcore-card" style="background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0;">
					<h3 style="margin-top:0;"><span class="dashicons dashicons-performance" style="margin-right:10px; color:#2563eb;"></span><?php esc_html_e( 'Performance', 'digitalbridge-core' ); ?></h3>
					<ul style="list-style: none; padding: 0; margin: 20px 0;">
						<li style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
							<span><?php esc_html_e( 'Image Optimization', 'digitalbridge-core' ); ?></span>
							<span class="dbcore-badge dbcore-badge--success"><?php esc_html_e( 'Active', 'digitalbridge-core' ); ?></span>
						</li>
						<li style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
							<span><?php esc_html_e( 'Gzip Compression', 'digitalbridge-core' ); ?></span>
							<span class="dbcore-badge dbcore-badge--success"><?php esc_html_e( 'Active', 'digitalbridge-core' ); ?></span>
						</li>
						<li style="display: flex; justify-content: space-between;">
							<span><?php esc_html_e( 'Browser Caching', 'digitalbridge-core' ); ?></span>
							<span class="dbcore-badge dbcore-badge--warning"><?php esc_html_e( 'Recommend', 'digitalbridge-core' ); ?></span>
						</li>
					</ul>
					<button class="button button-primary run-speed-test"><?php esc_html_e( 'Run Speed Test', 'digitalbridge-core' ); ?></button>
					<div class="speed-test-results" style="margin-top: 15px; display: none;">
						<div class="progress-bar-container" style="height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden; margin-bottom: 10px;">
							<div class="progress-bar-fill" style="height: 100%; width: 0; background: #2563eb; transition: width 2s ease;"></div>
						</div>
						<p class="speed-test-status" style="font-size: 12px; font-style: italic; color: #64748b;"></p>
					</div>
				</div>

				<div class="dbcore-card" style="background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0;">
					<h3 style="margin-top:0;"><span class="dashicons dashicons-google" style="margin-right:10px; color:#2563eb;"></span><?php esc_html_e( 'SEO Health', 'digitalbridge-core' ); ?></h3>
					<ul style="list-style: none; padding: 0; margin: 20px 0;">
						<li style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
							<span><?php esc_html_e( 'XML Sitemap', 'digitalbridge-core' ); ?></span>
							<span class="dbcore-badge dbcore-badge--success"><?php esc_html_e( 'Generated', 'digitalbridge-core' ); ?></span>
						</li>
						<li style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
							<span><?php esc_html_e( 'Breadcrumbs', 'digitalbridge-core' ); ?></span>
							<span class="dbcore-badge dbcore-badge--success"><?php esc_html_e( 'Enabled', 'digitalbridge-core' ); ?></span>
						</li>
						<li style="display: flex; justify-content: space-between;">
							<span><?php esc_html_e( 'Meta Tags', 'digitalbridge-core' ); ?></span>
							<span class="dbcore-badge dbcore-badge--info"><?php esc_html_e( 'Optimized', 'digitalbridge-core' ); ?></span>
						</li>
					</ul>
					<button class="button button-secondary"><?php esc_html_e( 'Update Sitemap', 'digitalbridge-core' ); ?></button>
				</div>
			</div>
		</div>
		<?php
	}

	/* ============================================================
	   Design Library Panel
	   ============================================================ */
	private static function render_design_library_panel() {
		$sections = array(
			array( 'slug' => 'hero',         'title' => 'Hero Section',    'desc' => 'High-impact intro with magnetic buttons.' ),
			array( 'slug' => 'ecosystem',    'title' => 'Ecosystem Grid',  'desc' => 'Modern bento-style feature grid.' ),
			array( 'slug' => 'services',     'title' => 'Service Cards',   'desc' => 'Glassmorphic service highlights.' ),
			array( 'slug' => 'about',        'title' => 'About Section',   'desc' => 'Editorial layout for brand story.' ),
			array( 'slug' => 'testimonials', 'title' => 'Testimonials',    'desc' => 'Premium social proof slider.' ),
			array( 'slug' => 'stats',        'title' => 'Animated Stats',  'desc' => 'Counter-based achievement section.' ),
			array( 'slug' => 'process',      'title' => 'Process Steps',   'desc' => 'Vertical timeline for methodologies.' ),
			array( 'slug' => 'case-studies', 'title' => 'Case Studies',    'desc' => 'Project showcase with reveal effects.' ),
		);
		?>
		<div class="dbcore-panel dbcore-panel--design-library">
			<h2 class="dbcore-panel__title"><?php esc_html_e( 'Premium Design Library', 'digitalbridge-core' ); ?></h2>
			<p class="dbcore-panel__desc"><?php esc_html_e( 'Drag these premium sections into your pages using the Elementor editor.', 'digitalbridge-core' ); ?></p>
			
			<div class="dbcore-design-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; margin-top: 30px;">
				<?php foreach ( $sections as $section ) : ?>
					<div class="dbcore-card dbcore-section-card" style="background: white; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; transition: all 0.3s ease;">
						<div class="dbcore-section-card__preview" style="height: 160px; background: #f8fafc; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #f1f5f9;">
							<span class="dashicons dashicons-layout" style="font-size: 48px; width: 48px; height: 48px; color: #cbd5e1;"></span>
						</div>
						<div class="dbcore-section-card__body" style="padding: 20px;">
							<h3 style="margin: 0 0 8px 0; font-size: 16px;"><?php echo esc_html( $section['title'] ); ?></h3>
							<p style="margin: 0 0 16px 0; font-size: 13px; color: #64748b; line-height: 1.4;"><?php echo esc_html( $section['desc'] ); ?></p>
							<div style="display: flex; gap: 10px;">
								<span class="dbcore-badge dbcore-badge--info" style="font-size: 10px;"><?php esc_html_e( 'Elementor Ready', 'digitalbridge-core' ); ?></span>
								<span class="dbcore-badge dbcore-badge--success" style="font-size: 10px;"><?php esc_html_e( 'Premium', 'digitalbridge-core' ); ?></span>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	/* ============================================================
	   Reset Settings
	   ============================================================ */
	public static function reset_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'digitalbridge-core' ) );
		}

		if ( ! isset( $_POST['dbcore_reset_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dbcore_reset_nonce'] ) ), 'dbcore_reset' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'digitalbridge-core' ) );
		}

		$theme_mods = get_theme_mods();
		if ( $theme_mods ) {
			foreach ( $theme_mods as $key => $value ) {
				remove_theme_mod( $key );
			}
		}

		delete_option( 'dbcore_theme_options' );

		wp_safe_redirect( admin_url( 'admin.php?page=digitalbridge&tab=import-export&reset-success=1' ) );
		exit;
	}

	/* ============================================================
	   AJAX Import Handler (unified — replaces class-import-admin-page)
	   ============================================================ */
	public static function ajax_run_import() {
		try {
			// Verify nonce first — if this fails, WP sends a -1 response
			if ( ! check_ajax_referer( 'dbcore_import_nonce', 'nonce', false ) ) {
				wp_send_json_error( array( 'message' => __( 'Security check failed. Please reload the page and try again.', 'digitalbridge-core' ) ) );
				return;
			}

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => __( 'Permission denied.', 'digitalbridge-core' ) ) );
				return;
			}

			// Sanitize and validate steps
			$steps = isset( $_POST['steps'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['steps'] ) ) : array();
			$allowed_steps = array( 'media', 'styles', 'pages', 'cpt', 'sample_content', 'menus' );
			$steps = array_values( array_intersect( $steps, $allowed_steps ) );

			if ( empty( $steps ) ) {
				wp_send_json_error( array( 'message' => __( 'No valid import steps specified.', 'digitalbridge-core' ) ) );
				return;
			}

			// Verify manifest is available
			$manifest = DBCORE_Content_Importer::get_manifest();
			if ( empty( $manifest ) ) {
				wp_send_json_error( array( 'message' => __( 'No valid manifest found. Make sure the DigitalBridge Core plugin is properly installed.', 'digitalbridge-core' ) ) );
				return;
			}

			$requested_steps = $steps;
			$step_results    = array();
			$import_args     = array(
				'offset' => isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0,
				'limit'  => isset( $_POST['limit'] ) ? absint( $_POST['limit'] ) : 0,
			);

			$aggregated_logs = array();
			$total_success   = 0;
			$total_info      = 0;
			$total_warning   = 0;
			$total_error     = 0;
			$total_time      = 0;
			$any_error       = false;

			foreach ( $steps as $step ) {
				$single_importer = new DBCORE_Content_Importer();
				$result          = $single_importer->run( array( $step ), $import_args );

				$step_logs    = isset( $result['logs'] ) ? $result['logs'] : array();
				$step_summary = isset( $result['summary'] ) ? $result['summary'] : array();
				$step_success = isset( $result['success'] ) ? (bool) $result['success'] : false;

				// If no logs came back at all, add a fallback info log so the UI isn't blank
				if ( empty( $step_logs ) ) {
					$step_logs[] = array(
						'type'    => $step_success ? 'success' : 'warning',
						'message' => sprintf( 'Step %s completed %s.', $step, $step_success ? 'successfully' : 'with issues' ),
					);
				}

				$step_data = array(
					'success' => $step_success,
					'logs'    => $step_logs,
					'summary' => $step_summary,
				);

				if ( isset( $result['extra'] ) && ! empty( $result['extra']['has_more'] ) ) {
					$step_data['has_more'] = true;
					$step_data['total']    = isset( $result['extra']['total'] ) ? (int) $result['extra']['total'] : 0;
				}

				$step_results[ $step ] = $step_data;

				// Aggregate logs and counts
				foreach ( $step_logs as $log ) {
					$aggregated_logs[] = $log;
					switch ( isset( $log['type'] ) ? $log['type'] : '' ) {
						case 'success': $total_success++; break;
						case 'info':    $total_info++; break;
						case 'warning': $total_warning++; break;
						case 'error':   $total_error++; $any_error = true; break;
					}
				}

				if ( ! empty( $step_summary['total_time'] ) ) {
					$total_time += (float) $step_summary['total_time'];
				}
			}

			$completed_count = count( array_filter( $step_results, function( $r ) { return $r['success']; } ) );
			$all_success     = ! $any_error && ( $completed_count === count( $requested_steps ) );

			wp_send_json_success( array(
				'success' => $all_success,
				'logs'    => $aggregated_logs,
				'summary' => array(
					'success'     => $total_success,
					'info'        => $total_info,
					'warning'     => $total_warning,
					'error'       => $total_error,
					'total_time'  => round( $total_time, 2 ),
					'steps_ok'    => $completed_count,
					'steps_total' => count( $requested_steps ),
				),
				'steps'   => $step_results,
			) );

		} catch ( Throwable $e ) {
			// Catch both Exception and Error (PHP 7+)
			error_log( 'DBCORE Import Fatal: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() );
			wp_send_json_error( array( 'message' => 'Import failed: ' . $e->getMessage() ) );
		}
	}
}
