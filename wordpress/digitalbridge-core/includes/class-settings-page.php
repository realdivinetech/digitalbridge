<?php
/**
 * Admin Settings Page - Enhanced with Theme Options
 *
 * @package DigitalBridge Core
 */
class DBCORE_Settings_Page {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_post_dbcore_export_settings', array( __CLASS__, 'export_settings' ) );
		add_action( 'admin_post_dbcore_import_settings', array( __CLASS__, 'import_settings' ) );
		add_action( 'admin_post_dbcore_reset_settings', array( __CLASS__, 'reset_settings' ) );
	}

	public static function add_menu() {
		add_menu_page(
			__( 'DigitalBridge', 'digitalbridge-core' ),
			__( 'DigitalBridge', 'digitalbridge-core' ),
			'manage_options',
			'digitalbridge-settings',
			array( __CLASS__, 'render_page' ),
			'dashicons-building',
			31
		);

		add_submenu_page(
			'digitalbridge-settings',
			__( 'Settings', 'digitalbridge-core' ),
			__( 'Settings', 'digitalbridge-core' ),
			'manage_options',
			'digitalbridge-settings',
			array( __CLASS__, 'render_page' )
		);

		add_submenu_page(
			'digitalbridge-settings',
			__( 'Theme Options', 'digitalbridge-core' ),
			__( 'Theme Options', 'digitalbridge-core' ),
			'manage_options',
			'digitalbridge-theme-options',
			array( __CLASS__, 'render_theme_options' )
		);

		add_submenu_page(
			'digitalbridge-settings',
			__( 'Presets', 'digitalbridge-core' ),
			__( 'Presets', 'digitalbridge-core' ),
			'manage_options',
			'digitalbridge-presets',
			array( __CLASS__, 'render_presets' )
		);

		add_submenu_page(
			'digitalbridge-settings',
			__( 'Import / Export', 'digitalbridge-core' ),
			__( 'Import / Export', 'digitalbridge-core' ),
			'manage_options',
			'digitalbridge-import-export',
			array( __CLASS__, 'render_import_export' )
		);

		add_submenu_page(
			'digitalbridge-settings',
			__( 'System Status', 'digitalbridge-core' ),
			__( 'System Status', 'digitalbridge-core' ),
			'manage_options',
			'digitalbridge-status',
			array( __CLASS__, 'render_status' )
		);
	}

	public static function register_settings() {
		register_setting( 'dbcore_settings_group', 'dbcore_settings', array(
			'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
		) );

		register_setting( 'dbcore_theme_options', 'dbcore_theme_options', array(
			'sanitize_callback' => array( __CLASS__, 'sanitize_theme_options' ),
		) );

		add_settings_section( 'dbcore_general', __( 'General Settings', 'digitalbridge-core' ), array( __CLASS__, 'render_general_section' ), 'digitalbridge-settings' );
		add_settings_field( 'dbcore_api_key', __( 'Gemini API Key', 'digitalbridge-core' ), array( __CLASS__, 'render_api_key_field' ), 'digitalbridge-settings', 'dbcore_general' );
		add_settings_field( 'dbcore_default_email', __( 'Default Contact Email', 'digitalbridge-core' ), array( __CLASS__, 'render_default_email_field' ), 'digitalbridge-settings', 'dbcore_general' );
	}

	public static function sanitize_settings( $input ) {
		$sanitized = array();
		$sanitized['api_key']       = sanitize_text_field( $input['api_key'] ?? '' );
		$sanitized['default_email'] = sanitize_email( $input['default_email'] ?? get_option( 'admin_email' ) );
		return $sanitized;
	}

	public static function sanitize_theme_options( $input ) {
		$sanitized = array();
		$sanitized['preset']            = sanitize_text_field( $input['preset'] ?? 'default' );
		$sanitized['enable_animations'] = isset( $input['enable_animations'] ) ? 1 : 0;
		$sanitized['enable_dark_mode']  = isset( $input['enable_dark_mode'] ) ? 1 : 0;
		$sanitized['smooth_scroll']     = isset( $input['smooth_scroll'] ) ? 1 : 0;
		$sanitized['custom_css']        = wp_strip_all_tags( $input['custom_css'] ?? '', true );
		return $sanitized;
	}

	/* ============================================================
	   General Settings Page
	   ============================================================ */
	public static function render_general_section() {
		echo '<p>' . esc_html__( 'Configure core plugin settings for DigitalBridge.', 'digitalbridge-core' ) . '</p>';
	}

	public static function render_api_key_field() {
		$settings = get_option( 'dbcore_settings', array() );
		$value    = $settings['api_key'] ?? '';
		echo '<input type="password" name="dbcore_settings[api_key]" value="' . esc_attr( $value ) . '" class="regular-text">';
		echo '<p class="description">' . esc_html__( 'API key for Gemini integration (optional).', 'digitalbridge-core' ) . '</p>';
	}

	public static function render_default_email_field() {
		$settings = get_option( 'dbcore_settings', array() );
		$value    = $settings['default_email'] ?? get_option( 'admin_email' );
		echo '<input type="email" name="dbcore_settings[default_email]" value="' . esc_attr( $value ) . '" class="regular-text">';
		echo '<p class="description">' . esc_html__( 'Contact form submissions will be sent to this email.', 'digitalbridge-core' ) . '</p>';
	}

	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'dbcore_settings_group' );
				do_settings_sections( 'digitalbridge-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/* ============================================================
	   Theme Options Page
	   ============================================================ */
	public static function render_theme_options() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$theme_options = get_option( 'dbcore_theme_options', array() );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DigitalBridge Theme Options', 'digitalbridge-core' ); ?></h1>
			<p><?php esc_html_e( 'Advanced theme configuration. For visual customization, use Appearance → Customize.', 'digitalbridge-core' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( 'dbcore_theme_options' ); ?>
				<table class="form-table">
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable Scroll Animations', 'digitalbridge-core' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="dbcore_theme_options[enable_animations]" value="1" <?php checked( ! empty( $theme_options['enable_animations'] ) ); ?>>
								<?php esc_html_e( 'Enable scroll-triggered animations', 'digitalbridge-core' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable Dark Mode Toggle', 'digitalbridge-core' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="dbcore_theme_options[enable_dark_mode]" value="1" <?php checked( ! empty( $theme_options['enable_dark_mode'] ) ); ?>>
								<?php esc_html_e( 'Show dark mode toggle in header', 'digitalbridge-core' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Smooth Scroll', 'digitalbridge-core' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="dbcore_theme_options[smooth_scroll]" value="1" <?php checked( ! empty( $theme_options['smooth_scroll'] ) ); ?>>
								<?php esc_html_e( 'Enable smooth scrolling for anchor links', 'digitalbridge-core' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="dbcore_custom_css"><?php esc_html_e( 'Custom CSS', 'digitalbridge-core' ); ?></label></th>
						<td>
							<textarea name="dbcore_theme_options[custom_css]" id="dbcore_custom_css" class="large-text" rows="10" placeholder="/* Your custom CSS here */"><?php echo esc_textarea( $theme_options['custom_css'] ?? '' ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Add custom CSS. This will be output in the <head> after theme styles.', 'digitalbridge-core' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save Theme Options', 'digitalbridge-core' ) ); ?>
			</form>
		</div>
		<?php
	}

	/* ============================================================
	   Presets Page
	   ============================================================ */
	public static function render_presets() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$presets = array(
			'default'     => array(
				'name'        => 'DigitalBridge Default',
				'description' => 'Terracotta & Charcoal - The original brand palette.',
				'colors'      => array(
					'digitalbridge_color_primary'   => '#EE6C4D',
					'digitalbridge_color_secondary' => '#293241',
					'digitalbridge_color_dark'      => '#0D0D0D',
					'digitalbridge_color_light'     => '#F8F9FA',
					'digitalbridge_color_gray'      => '#B8B8B8',
				),
				'fonts'       => array(
					'digitalbridge_font_heading' => 'Space Grotesk',
					'digitalbridge_font_body'    => 'Inter',
					'digitalbridge_font_mono'    => 'JetBrains Mono',
				),
			),
			'corporate'   => array(
				'name'        => 'Corporate Blue',
				'description' => 'Professional blue palette for institutional sites.',
				'colors'      => array(
					'digitalbridge_color_primary'   => '#2563EB',
					'digitalbridge_color_secondary' => '#1E40AF',
					'digitalbridge_color_dark'      => '#0F172A',
					'digitalbridge_color_light'     => '#F1F5F9',
					'digitalbridge_color_gray'      => '#94A3B8',
				),
				'fonts'       => array(
					'digitalbridge_font_heading' => 'Plus Jakarta Sans',
					'digitalbridge_font_body'    => 'Inter',
					'digitalbridge_font_mono'    => 'Fira Sans',
				),
			),
			'education'   => array(
				'name'        => 'Education Green',
				'description' => 'Fresh green palette for educational institutions.',
				'colors'      => array(
					'digitalbridge_color_primary'   => '#10B981',
					'digitalbridge_color_secondary' => '#059669',
					'digitalbridge_color_dark'      => '#064E3B',
					'digitalbridge_color_light'     => '#ECFDF5',
					'digitalbridge_color_gray'      => '#6B7280',
				),
				'fonts'       => array(
					'digitalbridge_font_heading' => 'Outfit',
					'digitalbridge_font_body'    => 'DM Sans',
					'digitalbridge_font_mono'    => 'Work Sans',
				),
			),
			'luxury'      => array(
				'name'        => 'Luxury Dark',
				'description' => 'Elegant dark theme with gold accents.',
				'colors'      => array(
					'digitalbridge_color_primary'   => '#D4A574',
					'digitalbridge_color_secondary' => '#8B7355',
					'digitalbridge_color_dark'      => '#1A1A1A',
					'digitalbridge_color_light'     => '#F5F5F0',
					'digitalbridge_color_gray'      => '#A0A0A0',
				),
				'fonts'       => array(
					'digitalbridge_font_heading' => 'Playfair Display',
					'digitalbridge_font_body'    => 'Lato',
					'digitalbridge_font_mono'    => 'JetBrains Mono',
				),
			),
			'minimal'     => array(
				'name'        => 'Minimal Monochrome',
				'description' => 'Clean black & white minimal design.',
				'colors'      => array(
					'digitalbridge_color_primary'   => '#000000',
					'digitalbridge_color_secondary' => '#333333',
					'digitalbridge_color_dark'      => '#0D0D0D',
					'digitalbridge_color_light'     => '#FFFFFF',
					'digitalbridge_color_gray'      => '#999999',
				),
				'fonts'       => array(
					'digitalbridge_font_heading' => 'Syne',
					'digitalbridge_font_body'    => 'Inter',
					'digitalbridge_font_mono'    => 'JetBrains Mono',
				),
			),
			'creative'    => array(
				'name'        => 'Creative Purple',
				'description' => 'Vibrant purple for creative agencies.',
				'colors'      => array(
					'digitalbridge_color_primary'   => '#8B5CF6',
					'digitalbridge_color_secondary' => '#7C3AED',
					'digitalbridge_color_dark'      => '#1E1B4B',
					'digitalbridge_color_light'     => '#F5F3FF',
					'digitalbridge_color_gray'      => '#A78BFA',
				),
				'fonts'       => array(
					'digitalbridge_font_heading' => 'Epilogue',
					'digitalbridge_font_body'    => 'Nunito',
					'digitalbridge_font_mono'    => 'Rubik',
				),
			),
		);

		$theme_options = get_option( 'dbcore_theme_options', array() );
		$current_preset = $theme_options['preset'] ?? 'default';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DigitalBridge Theme Presets', 'digitalbridge-core' ); ?></h1>
			<p><?php esc_html_e( 'Apply a preset to quickly change colors, fonts, and styling. You can fine-tune afterward in Appearance → Customize.', 'digitalbridge-core' ); ?></p>
			<div class="card-container" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.5rem;margin-top:2rem;">
				<?php foreach ( $presets as $slug => $preset ) : ?>
					<div class="card" style="border:1px solid #ddd;border-radius:12px;padding:1.5rem;background:#fff;<?php echo $slug === $current_preset ? 'border-color:#EE6C4D;box-shadow:0 0 0 2px rgba(238,108,77,0.2);' : ''; ?>">
						<h3 style="margin:0 0 0.5rem;">
							<?php echo esc_html( $preset['name'] ); ?>
							<?php if ( $slug === $current_preset ) : ?>
								<span style="background:#EE6C4D;color:#fff;font-size:10px;padding:2px 8px;border-radius:99px;"><?php esc_html_e( 'Active', 'digitalbridge-core' ); ?></span>
							<?php endif; ?>
						</h3>
						<p style="color:#666;font-size:13px;margin:0 0 1rem;"><?php echo esc_html( $preset['description'] ); ?></p>
						<div style="display:flex;gap:0.5rem;margin-bottom:1rem;">
							<?php foreach ( $preset['colors'] as $color ) : ?>
								<div style="width:24px;height:24px;border-radius:50%;background:<?php echo esc_attr( $color ); ?>;border:1px solid rgba(0,0,0,0.1);"></div>
							<?php endforeach; ?>
						</div>
						<form method="post" action="admin-post.php">
							<input type="hidden" name="action" value="dbcore_apply_preset">
							<input type="hidden" name="preset" value="<?php echo esc_attr( $slug ); ?>">
							<?php wp_nonce_field( 'dbcore_apply_preset', 'dbcore_preset_nonce' ); ?>
							<button type="submit" class="button <?php echo $slug === $current_preset ? 'button-secondary' : 'button-primary'; ?>">
								<?php echo $slug === $current_preset ? esc_html__( 'Currently Active', 'digitalbridge-core' ) : esc_html__( 'Apply Preset', 'digitalbridge-core' ); ?>
							</button>
						</form>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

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
			'corporate' => array(
				'digitalbridge_color_primary' => '#2563EB', 'digitalbridge_color_secondary' => '#1E40AF',
				'digitalbridge_color_dark' => '#0F172A', 'digitalbridge_color_light' => '#F1F5F9',
				'digitalbridge_color_gray' => '#94A3B8', 'digitalbridge_font_heading' => 'Plus Jakarta Sans',
				'digitalbridge_font_body' => 'Inter', 'digitalbridge_font_mono' => 'Fira Sans',
			),
			'education' => array(
				'digitalbridge_color_primary' => '#10B981', 'digitalbridge_color_secondary' => '#059669',
				'digitalbridge_color_dark' => '#064E3B', 'digitalbridge_color_light' => '#ECFDF5',
				'digitalbridge_color_gray' => '#6B7280', 'digitalbridge_font_heading' => 'Outfit',
				'digitalbridge_font_body' => 'DM Sans', 'digitalbridge_font_mono' => 'Work Sans',
			),
			'luxury'    => array(
				'digitalbridge_color_primary' => '#D4A574', 'digitalbridge_color_secondary' => '#8B7355',
				'digitalbridge_color_dark' => '#1A1A1A', 'digitalbridge_color_light' => '#F5F5F0',
				'digitalbridge_color_gray' => '#A0A0A0', 'digitalbridge_font_heading' => 'Playfair Display',
				'digitalbridge_font_body' => 'Lato', 'digitalbridge_font_mono' => 'JetBrains Mono',
			),
			'minimal'   => array(
				'digitalbridge_color_primary' => '#000000', 'digitalbridge_color_secondary' => '#333333',
				'digitalbridge_color_dark' => '#0D0D0D', 'digitalbridge_color_light' => '#FFFFFF',
				'digitalbridge_color_gray' => '#999999', 'digitalbridge_font_heading' => 'Syne',
				'digitalbridge_font_body' => 'Inter', 'digitalbridge_font_mono' => 'JetBrains Mono',
			),
			'creative'  => array(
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

		wp_safe_redirect( admin_url( 'admin.php?page=digitalbridge-presets&preset-applied=1' ) );
		exit;
	}

	/* ============================================================
	   Import / Export Page
	   ============================================================ */
	public static function render_import_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Import / Export Settings', 'digitalbridge-core' ); ?></h1>

			<div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin-top:2rem;">
				<div class="card" style="border:1px solid #ddd;border-radius:12px;padding:2rem;background:#fff;">
					<h2><?php esc_html_e( 'Export Settings', 'digitalbridge-core' ); ?></h2>
					<p><?php esc_html_e( 'Download all theme customizer settings as a JSON file.', 'digitalbridge-core' ); ?></p>
					<form method="post" action="admin-post.php">
						<input type="hidden" name="action" value="dbcore_export_settings">
						<?php wp_nonce_field( 'dbcore_export', 'dbcore_export_nonce' ); ?>
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Download Export File', 'digitalbridge-core' ); ?></button>
					</form>
				</div>

				<div class="card" style="border:1px solid #ddd;border-radius:12px;padding:2rem;background:#fff;">
					<h2><?php esc_html_e( 'Import Settings', 'digitalbridge-core' ); ?></h2>
					<p><?php esc_html_e( 'Upload a JSON file to import theme settings.', 'digitalbridge-core' ); ?></p>
					<form method="post" action="admin-post.php" enctype="multipart/form-data">
						<input type="hidden" name="action" value="dbcore_import_settings">
						<?php wp_nonce_field( 'dbcore_import', 'dbcore_import_nonce' ); ?>
						<input type="file" name="import_file" accept=".json" style="margin-bottom:1rem;">
						<br>
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Import Settings', 'digitalbridge-core' ); ?></button>
					</form>
				</div>
			</div>

			<div class="card" style="border:1px solid #f00;border-radius:12px;padding:2rem;background:#fff;margin-top:2rem;">
				<h2 style="color:#f00;"><?php esc_html_e( 'Danger Zone', 'digitalbridge-core' ); ?></h2>
				<p><?php esc_html_e( 'Reset all theme customizer settings to defaults. This cannot be undone.', 'digitalbridge-core' ); ?></p>
				<form method="post" action="admin-post.php">
					<input type="hidden" name="action" value="dbcore_reset_settings">
					<?php wp_nonce_field( 'dbcore_reset', 'dbcore_reset_nonce' ); ?>
					<button type="submit" class="button" style="background:#f00;color:#fff;border-color:#f00;" onclick="return confirm('Are you sure? This will reset ALL theme settings.');">
						<?php esc_html_e( 'Reset All Settings', 'digitalbridge-core' ); ?>
					</button>
				</form>
			</div>
		</div>
		<?php
	}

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

		wp_safe_redirect( admin_url( 'admin.php?page=digitalbridge-import-export&import-success=1' ) );
		exit;
	}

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

		wp_safe_redirect( admin_url( 'admin.php?page=digitalbridge-import-export&reset-success=1' ) );
		exit;
	}

	/* ============================================================
	   System Status Page
	   ============================================================ */
	public static function render_status() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$active_cpts = get_post_types( array( '_builtin' => false ) );
		$db_cpts     = array_filter( $active_cpts, function( $cpt ) {
			return strpos( $cpt, 'db_' ) === 0;
		} );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DigitalBridge System Status', 'digitalbridge-core' ); ?></h1>
			<table class="widefat striped">
				<thead><tr><th><?php esc_html_e( 'Component', 'digitalbridge-core' ); ?></th><th><?php esc_html_e( 'Status', 'digitalbridge-core' ); ?></th></tr></thead>
				<tbody>
					<tr><td><?php esc_html_e( 'Plugin Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( DBCORE_VERSION ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Theme Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?></td></tr>
					<tr><td><?php esc_html_e( 'PHP Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( PHP_VERSION ); ?></td></tr>
					<tr><td><?php esc_html_e( 'WordPress Version', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Active Theme', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( wp_get_theme()->get( 'Name' ) ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Active CPTs', 'digitalbridge-core' ); ?></td><td><?php echo esc_html( count( $db_cpts ) ); ?> (<?php echo esc_html( implode( ', ', $db_cpts ) ); ?>)</td></tr>
					<tr><td><?php esc_html_e( 'Elementor', 'digitalbridge-core' ); ?></td><td><?php echo class_exists( '\Elementor\Plugin' ) ? esc_html__( 'Active', 'digitalbridge-core' ) : esc_html__( 'Not Installed', 'digitalbridge-core' ); ?></td></tr>
				</tbody>
			</table>
		</div>
		<?php
	}
}

/* Register preset apply action */
add_action( 'admin_post_dbcore_apply_preset', array( 'DBCORE_Settings_Page', 'apply_preset' ) );
