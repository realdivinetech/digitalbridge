<?php
/**
 * DigitalBridge Core - Plugin Architecture
 * Defines modular service containers and dependency injection.
 *
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin container.
 * Manages services and their dependencies.
 */
class DBCORE_Container {
	private static $instance = null;
	private $services = array();

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register a service.
	 */
	public function register( $interface, $implementation ) {
		$this->services[ $interface ] = $implementation;
	}

	/**
	 * Get a registered service.
	 */
	public function get( $interface ) {
		if ( ! isset( $this->services[ $interface ] ) ) {
			return null;
		}
		return $this->services[ $interface ];
	}

	/**
	 * Initialize all registered services.
	 */
	public function boot() {
		foreach ( $this->services as $service ) {
			if ( method_exists( $service, 'init' ) ) {
				$service->init();
			}
		}
	}
}

/**
 * Service interface.
 */
interface DBCORE_Service_Interface {
	public function init();
}

/**
 * Admin service.
 */
class DBCORE_Admin_Service implements DBCORE_Service_Interface {
	public function init() {
		add_action( 'admin_menu', array( $this, 'register_menus' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	public function register_menus() {
		add_menu_page(
			__( 'DigitalBridge', 'digitalbridge' ),
			__( 'DigitalBridge', 'digitalbridge' ),
			'manage_options',
			'digitalbridge-dashboard',
			array( $this, 'render_dashboard' ),
			'dashicons-book-alt',
			30
		);

		add_submenu_page(
			'digitalbridge-dashboard',
			__( 'Dashboard', 'digitalbridge' ),
			__( 'Dashboard', 'digitalbridge' ),
			'manage_options',
			'digitalbridge-dashboard',
			array( $this, 'render_dashboard' )
		);

		add_submenu_page(
			'digitalbridge-dashboard',
			__( 'Import Demo', 'digitalbridge' ),
			__( 'Import Demo', 'digitalbridge' ),
			'manage_options',
			'digitalbridge-import',
			array( $this, 'render_import_page' )
		);

		add_submenu_page(
			'digitalbridge-dashboard',
			__( 'Settings', 'digitalbridge' ),
			__( 'Settings', 'digitalbridge' ),
			'manage_options',
			'digitalbridge-settings',
			array( $this, 'render_settings_page' )
		);
	}

	public function enqueue_assets( $hook ) {
		if ( strpos( $hook, 'digitalbridge' ) === false ) {
			return;
		}

		$plugin_url  = plugin_dir_url( dirname( __FILE__ ) );
		$plugin_path = plugin_dir_path( dirname( __FILE__ ) );

		wp_enqueue_style(
			'digitalbridge-admin',
			$plugin_url . 'assets/css/admin.css',
			array(),
			filemtime( $plugin_path . 'assets/css/admin.css' )
		);

		wp_enqueue_script(
			'digitalbridge-admin',
			$plugin_url . 'assets/js/admin.js',
			array( 'jquery', 'wp-util' ),
			filemtime( $plugin_path . 'assets/js/admin.js' ),
			true
		);

		wp_localize_script( 'digitalbridge-admin', 'dbAdminData', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'digitalbridge_admin_nonce' ),
			'strings'  => array(
				'importing'  => __( 'Importing...', 'digitalbridge' ),
				'complete'  => __( 'Import Complete!', 'digitalbridge' ),
				'error'     => __( 'An error occurred.', 'digitalbridge' ),
				'confirm'   => __( 'This will replace existing content. Continue?', 'digitalbridge' ),
			),
		) );
	}

	public function render_dashboard() {
		$progress = get_option( 'digitalbridge_import_progress', array() );
		$is_imported = ! empty( $progress['completed'] );
		?>
		<div class="wrap db-admin-dashboard">
			<h1><?php esc_html_e( 'DigitalBridge Dashboard', 'digitalbridge' ); ?></h1>

			<div class="db-admin-grid">
				<div class="db-admin-card db-admin-card--primary">
					<div class="db-admin-card__icon">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
					</div>
					<h2><?php esc_html_e( 'Import Status', 'digitalbridge' ); ?></h2>
					<?php if ( $is_imported ) : ?>
						<div class="db-admin-badge db-admin-badge--success"><?php esc_html_e( 'Completed', 'digitalbridge' ); ?></div>
						<p class="db-admin-card__desc"><?php esc_html_e( 'Your site is ready. The demo content has been successfully imported.', 'digitalbridge' ); ?></p>
						<a href="<?php echo esc_url( home_url() ); ?>" class="db-admin-btn db-admin-btn--primary" target="_blank">
							<?php esc_html_e( 'View Site', 'digitalbridge' ); ?> →
						</a>
					<?php else : ?>
						<div class="db-admin-badge db-admin-badge--warning"><?php esc_html_e( 'Pending', 'digitalbridge' ); ?></div>
						<p class="db-admin-card__desc"><?php esc_html_e( 'Import demo content to launch your site instantly.', 'digitalbridge' ); ?></p>
						<button class="db-admin-btn db-admin-btn--primary db-admin-btn--large" id="db-start-import">
							<?php esc_html_e( 'Start Import', 'digitalbridge' ); ?>
						</button>
					<?php endif; ?>
				</div>

				<div class="db-admin-card">
					<div class="db-admin-card__icon">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
					</div>
					<h2><?php esc_html_e( 'Customize', 'digitalbridge' ); ?></h2>
					<p class="db-admin-card__desc"><?php esc_html_e( 'Adjust colors, fonts, and layout in the Customizer.', 'digitalbridge' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="db-admin-btn db-admin-btn--secondary">
						<?php esc_html_e( 'Open Customizer', 'digitalbridge' ); ?>
					</a>
				</div>

				<div class="db-admin-card">
					<div class="db-admin-card__icon">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
					</div>
					<h2><?php esc_html_e( 'Theme Pages', 'digitalbridge' ); ?></h2>
					<p class="db-admin-card__desc"><?php esc_html_e( 'View and edit your imported pages.', 'digitalbridge' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="db-admin-btn db-admin-btn--secondary">
						<?php esc_html_e( 'Manage Pages', 'digitalbridge' ); ?>
					</a>
				</div>

				<div class="db-admin-card">
					<div class="db-admin-card__icon">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
					</div>
					<h2><?php esc_html_e( 'Help & Docs', 'digitalbridge' ); ?></h2>
					<p class="db-admin-card__desc"><?php esc_html_e( 'Documentation and support resources.', 'digitalbridge' ); ?></p>
					<a href="#" class="db-admin-btn db-admin-btn--secondary">
						<?php esc_html_e( 'View Docs', 'digitalbridge' ); ?>
					</a>
				</div>
			</div>

			<?php if ( $is_imported && ! empty( $progress['log'] ) ) : ?>
				<div class="db-admin-card db-admin-card--full">
					<h2><?php esc_html_e( 'Import Log', 'digitalbridge' ); ?></h2>
					<div class="db-admin-log">
						<?php foreach ( $progress['log'] as $entry ) : ?>
							<div class="db-admin-log__entry db-admin-log__entry--<?php echo esc_attr( $entry['type'] ); ?>">
								<span class="db-admin-log__time"><?php echo esc_html( $entry['time'] ); ?></span>
								<span class="db-admin-log__message"><?php echo esc_html( $entry['message'] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<style>
		.db-admin-dashboard{margin:0 auto;max-width:1200px;padding:2rem}
		.db-admin-dashboard h1{font-family:"Space Grotesk",sans-serif;font-size:2rem;font-weight:700;margin-bottom:2rem;color:#0D0D0D}
		.db-admin-grid{display:grid;gap:1.5rem;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));margin-bottom:2rem}
		.db-admin-card{background:#fff;border:1px solid #e2e8f0;border-radius:1.5rem;padding:2rem;position:relative}
		.db-admin-card--primary{grid-column:1/-1;background:linear-gradient(135deg,#EE6C4D,#293241);color:#fff;border:none}
		.db-admin-card--full{grid-column:1/-1}
		.db-admin-card__icon{width:3rem;height:3rem;border-radius:1rem;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;margin-bottom:1rem}
		.db-admin-card h2{font-family:"Space Grotesk",sans-serif;font-size:1.25rem;font-weight:700;margin-bottom:0.75rem}
		.db-admin-card--primary h2{color:#fff}
		.db-admin-card__desc{font-size:0.9375rem;line-height:1.5;margin-bottom:1.5rem;opacity:0.8}
		.db-admin-badge{padding:0.25rem 0.75rem;border-radius:9999px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.15em;display:inline-block;margin-bottom:1rem}
		.db-admin-badge--success{background:rgba(16,185,129,0.1);color:#10b981}
		.db-admin-badge--warning{background:rgba(245,158,11,0.1);color:#f59e0b}
		.db-admin-btn{display:inline-flex;align-items:center;gap:0.5rem;padding:0.75rem 1.5rem;border-radius:9999px;font-weight:700;font-size:0.875rem;text-decoration:none;transition:all 0.3s}
		.db-admin-btn--primary{background:#EE6C4D;color:#fff}
		.db-admin-btn--primary:hover{background:#d45a3d;color:#fff}
		.db-admin-card--primary .db-admin-btn--primary{background:#fff;color:#EE6C4D}
		.db-admin-card--primary .db-admin-btn--primary:hover{background:rgba(255,255,255,0.9)}
		.db-admin-btn--secondary{background:#f1f5f9;color:#0D0D0D;border:1px solid #e2e8f0}
		.db-admin-btn--secondary:hover{background:#e2e8f0}
		.db-admin-btn--large{padding:1rem 2rem;font-size:1rem}
		.db-admin-log{max-height:300px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:1rem;padding:1rem}
		.db-admin-log__entry{display:flex;gap:1rem;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;font-size:0.875rem}
		.db-admin-log__entry:last-child{border-bottom:none}
		.db-admin-log__time{color:#94a3b8;font-family:"JetBrains Mono",monospace;font-size:0.75rem;flex-shrink:0}
		.db-admin-log__entry--success .db-admin-log__message{color:#10b981}
		.db-admin-log__entry--error .db-admin-log__message{color:#ef4444}
		.db-admin-log__entry--info .db-admin-log__message{color:#3b82f6}
		</style>
		<?php
	}

	public function render_import_page() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Import Demo Content', 'digitalbridge' ); ?></h1>
			<div class="card">
				<p><?php esc_html_e( 'This will import all demo content, pages, and settings to make your site launch-ready.', 'digitalbridge' ); ?></p>
				<button class="button button-primary" id="db-start-import-2"><?php esc_html_e( 'Start Import', 'digitalbridge' ); ?></button>
				<div id="db-import-progress" style="margin-top:1rem;display:none;">
					<div class="progress-bar" style="height:8px;background:#e2e8f0;border-radius:4px;overflow:hidden;">
						<div class="progress-bar__fill" style="height:100%;background:#EE6C4D;width:0%;transition:width 0.3s;"></div>
					</div>
					<p class="progress-text" style="margin-top:0.5rem;font-size:0.875rem;color:#64748b;"></p>
				</div>
			</div>
		</div>
		<?php
	}

	public function render_settings_page() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DigitalBridge Settings', 'digitalbridge' ); ?></h1>
			<p><?php esc_html_e( 'Configure plugin behavior and import preferences.', 'digitalbridge' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( 'digitalbridge_settings' ); ?>
				<?php do_settings_sections( 'digitalbridge_settings' ); ?>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}

/**
 * AJAX handler for import.
 */
function dbcore_ajax_import() {
	if ( ! check_ajax_referer( 'digitalbridge_admin_nonce', 'nonce', false ) ) {
		wp_die( wp_json_encode( array( 'success' => false, 'message' => 'Invalid nonce.' ) ) );
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( wp_json_encode( array( 'success' => false, 'message' => 'Insufficient permissions.' ) ) );
	}

	$manifest = DBCORE_Manifest::get();

	$importer = new DBCORE_Content_Importer( $manifest );
	$result  = $importer->run();

	wp_die( wp_json_encode( $result ) );
}
add_action( 'wp_ajax_digitalbridge_import', 'dbcore_ajax_import' );

/**
 * Initialize the plugin.
 */
function dbcore_init() {
	$container = DBCORE_Container::get_instance();

	$container->register( 'admin', new DBCORE_Admin_Service() );
	$container->register( 'importer', new DBCORE_Content_Importer( DBCORE_Manifest::get() ) );
	$container->register( 'media', new DBCORE_Media_Importer() );

	$container->boot();
}
add_action( 'plugins_loaded', 'dbcore_init' );

/**
 * Plugin activation.
 */
function dbcore_activate() {
	$container = DBCORE_Container::get_instance();
	$container->boot();

	update_option( 'digitalbridge_version', '2.0.0' );
	update_option( 'digitalbridge_installed', time() );
}
register_activation_hook( __FILE__, 'dbcore_activate' );

/**
 * Plugin deactivation.
 */
function dbcore_deactivate() {
	delete_option( 'digitalbridge_import_progress' );
}
register_deactivation_hook( __FILE__, 'dbcore_deactivate' );
