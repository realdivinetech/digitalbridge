<?php
/**
 * Page Generator
 * Creates WordPress pages from manifest definitions.
 * Handles page creation, template assignment, and content population.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Page_Generator {
	private $created_count = 0;
	private $updated_count = 0;
	private $page_ids = array();

	/**
	 * Generate all pages from manifest.
	 */
	public function generate_pages( $pages ) {
		foreach ( $pages as $page_data ) {
			$this->create_or_update_page( $page_data );
		}

		DBCORE_Import_Logger::success( sprintf( 'Pages: %d created, %d updated.', $this->created_count, $this->updated_count ) );
		return $this->page_ids;
	}

	/**
	 * Create or update a single page.
	 */
	private function create_or_update_page( $page_data ) {
		$title   = $page_data['title'];
		$slug    = $page_data['slug'];
		$content = $page_data['content'] ?? '';
		$meta    = $page_data['meta'] ?? array();

		/* Check if page already exists (idempotent) */
		$existing = DBCORE_Importer_Utils::get_page_by_slug( $slug );
		$page_args = array(
			'post_title'     => sanitize_text_field( $title ),
			'post_name'      => sanitize_title( $slug ),
			'post_content'   => wp_kses_post( $content ),
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		);

		if ( $existing && 'page' === $existing->post_type ) {
			$page_args['ID'] = $existing->ID;
			$page_id = wp_update_post( $page_args );
			$this->updated_count++;
			DBCORE_Import_Logger::info( sprintf( 'Updated page: %s (ID: %d)', $title, $page_id ) );
		} else {
			$page_id = wp_insert_post( $page_args, true );
			if ( is_wp_error( $page_id ) ) {
				DBCORE_Import_Logger::error( sprintf( 'Failed to create page %s: %s', $title, $page_id->get_error_message() ) );
				return false;
			}
			$this->created_count++;
			DBCORE_Import_Logger::success( sprintf( 'Created page: %s (ID: %d)', $title, $page_id ) );
		}

		/* Assign template */
		if ( ! empty( $page_data['template'] ) ) {
			$template_file = $this->resolve_template( $page_data['template'] );
			if ( $template_file ) {
				update_post_meta( $page_id, '_wp_page_template', $template_file );
				DBCORE_Import_Logger::info( sprintf( 'Assigned template %s to page: %s', $page_data['template'], $title ) );
			}
		}

		/* Save page meta */
		foreach ( $meta as $meta_key => $meta_value ) {
			update_post_meta( $page_id, $meta_key, $meta_value );
		}

		/* Store page ID mapping */
		$this->page_ids[ $slug ] = $page_id;

		/* Ensure Elementor compatibility: Set template to full-width if it's an Elementor-friendly page */
		if ( class_exists( '\Elementor\Plugin' ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'elementor_header_footer' );
		}

		/* Set as front page if specified */
		if ( ! empty( $page_data['is_front_page'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_id );
			DBCORE_Import_Logger::info( sprintf( 'Set "%s" as front page.', $title ) );
		}

		return $page_id;
	}

	/**
	 * Resolve template filename to actual theme template path.
	 */
	private function resolve_template( $template_name ) {
		/* Map manifest template names to actual WordPress template files */
		$template_map = array(
			'template-front.php'    => 'front-page.php',
			'template-about.php'    => 'page-about.php',
			'template-services.php' => 'page-services.php',
			'template-insights.php' => 'page-insights.php',
			'template-resources.php'=> 'page-resources.php',
			'template-contact.php'  => 'page-contact.php',
			/* Also map standard names from manifest */
			'front-page.php'        => 'front-page.php',
			'page-about.php'        => 'page-about.php',
			'page-services.php'     => 'page-services.php',
			'page-insights.php'     => 'page-insights.php',
			'page-resources.php'    => 'page-resources.php',
			'page-contact.php'      => 'page-contact.php',
		);

		if ( isset( $template_map[ $template_name ] ) ) {
			return $template_map[ $template_name ];
		}

		/* Check if the file exists as-is */
		if ( locate_template( $template_name ) ) {
			return $template_name;
		}

		DBCORE_Import_Logger::warning( sprintf( 'Template not found: %s', $template_name ) );
		return '';
	}

	public function get_page_ids() {
		return $this->page_ids;
	}

	public function get_created_count() {
		return $this->created_count;
	}

	public function get_updated_count() {
		return $this->updated_count;
	}
}
