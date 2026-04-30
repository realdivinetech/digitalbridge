<?php
/**
 * Import Admin Page
 * Admin UI for triggering and monitoring the content import process.
 * Provides step-by-step progress tracking, logging, and rollback options.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Import_Admin_Page {
	private static $page_slug = 'digitalbridge-import';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu_page' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_action( 'wp_ajax_dbcore_run_import', array( __CLASS__, 'ajax_run_import' ) );
	}

	public static function add_menu_page() {
		add_submenu_page(
			'digitalbridge-settings',
			esc_html__( 'Import Content', 'digitalbridge-core' ),
			esc_html__( 'Import Content', 'digitalbridge-core' ),
			'manage_options',
			self::$page_slug,
			array( __CLASS__, 'render_page' )
		);
	}

	public static function enqueue_assets( $hook ) {
		if ( false === strpos( $hook, self::$page_slug ) ) {
			return;
		}

		wp_enqueue_style(
			'dbcore-import-admin',
			DBCORE_URL . 'assets/css/import-admin.css',
			array(),
			DBCORE_VERSION
		);

		wp_enqueue_script(
			'dbcore-import-admin',
			DBCORE_URL . 'assets/js/import-admin.js',
			array( 'jquery' ),
			DBCORE_VERSION,
			true
		);

		wp_localize_script( 'dbcore-import-admin', 'dbcore_import', array(
			'ajax_url'  => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'dbcore_import_nonce' ),
			'strings'   => array(
				'running'     => esc_html__( 'Running import...', 'digitalbridge-core' ),
				'complete'    => esc_html__( 'Import complete!', 'digitalbridge-core' ),
				'error'       => esc_html__( 'Import failed.', 'digitalbridge-core' ),
				'confirm'     => esc_html__( 'This will import content from the React manifest. Continue?', 'digitalbridge-core' ),
			),
		) );
	}

	public static function render_page() {
		$importer = new DBCORE_Content_Importer();
		$preview  = $importer->get_manifest_preview();

		?>
		<div class="wrap dbcore-import-page">
			<h1><?php esc_html_e( 'Import React Content', 'digitalbridge-core' ); ?></h1>

			<div class="dbcore-import-card">
				<h2><?php esc_html_e( 'Manifest Overview', 'digitalbridge-core' ); ?></h2>
				<table class="widefat striped">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Version', 'digitalbridge-core' ); ?></th>
							<td><?php echo esc_html( $preview['version'] ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Pages', 'digitalbridge-core' ); ?></th>
							<td><?php echo intval( $preview['pages'] ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Custom Post Types', 'digitalbridge-core' ); ?></th>
							<td><?php echo esc_html( implode( ', ', array_map( 'ucfirst', $preview['cpt_types'] ) ) ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Media Assets', 'digitalbridge-core' ); ?></th>
							<td><?php echo intval( $preview['media_count'] ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Navigation Menus', 'digitalbridge-core' ); ?></th>
							<td><?php echo esc_html( implode( ', ', array_map( 'ucfirst', $preview['menus'] ) ) ); ?></td>
						</tr>
					</tbody>
				</table>
			</div>

			<div class="dbcore-import-card">
				<h2><?php esc_html_e( 'Import Steps', 'digitalbridge-core' ); ?></h2>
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

			<div class="dbcore-import-actions">
				<div class="dbcore-import-btn-wrapper">
					<button type="button" id="dbcore-import-btn" class="button button-primary button-hero">
						<?php esc_html_e( 'Start Import', 'digitalbridge-core' ); ?>
					</button>
					<span id="dbcore-import-status" class="dbcore-import-status">Ready</span>
				</div>
				<div id="dbcore-import-progress" class="dbcore-progress-container">
					<div class="dbcore-progress-bar__inner" style="width: 0%"></div>
				</div>
			</div>

			<div class="dbcore-import-card">
				<h2><?php esc_html_e( 'Import Log', 'digitalbridge-core' ); ?></h2>
				<div id="dbcore-import-log" class="dbcore-log-panel">
					<p class="dbcore-log-placeholder"><?php esc_html_e( 'No import has been run yet.', 'digitalbridge-core' ); ?></p>
				</div>
			</div>
		</div>
		<?php
	}

	public static function ajax_run_import() {
		check_ajax_referer( 'dbcore_import_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( esc_html__( 'Permission denied.', 'digitalbridge-core' ) );
		}

		$steps = isset( $_POST['steps'] ) ? array_map( 'sanitize_text_field', (array) $_POST['steps'] ) : array();

		/* Catch fatal errors */
		ob_start();
		$previous_error_handler = set_error_handler( function( $errno, $errstr, $errfile, $errline ) {
			throw new ErrorException( $errstr, 0, $errno, $errfile, $errline );
		} );
		register_shutdown_function( function() use ( &$result ) {
			$error = error_get_last();
			if ( $error && in_array( $error['type'], array( E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR ), true ) ) {
				$result = array(
					'success' => false,
					'message' => sprintf( 'Fatal error: %s in %s on line %d', $error['message'], $error['file'], $error['line'] ),
				);
				wp_send_json_error( $result );
			}
		} );

		try {
			$importer = new DBCORE_Content_Importer();
			$result   = $importer->run( $steps );
		} catch ( Exception $e ) {
			$result = array(
				'success' => false,
				'message' => sprintf( 'Exception: %s in %s on line %d', $e->getMessage(), $e->getFile(), $e->getLine() ),
			);
			wp_send_json_error( $result );
			return;
		} catch ( Error $e ) {
			$result = array(
				'success' => false,
				'message' => sprintf( 'PHP Error: %s in %s on line %d', $e->getMessage(), $e->getFile(), $e->getLine() ),
			);
			wp_send_json_error( $result );
			return;
		}

		restore_error_handler();

		if ( ! empty( $result ) ) {
			if ( $result['success'] ) {
				wp_send_json_success( $result );
			} else {
				wp_send_json_error( $result );
			}
		}
	}
}
