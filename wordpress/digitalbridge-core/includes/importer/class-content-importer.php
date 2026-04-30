<?php
/**
 * Content Importer (Orchestrator)
 * Coordinates the full import process using the manifest file.
 * Executes import steps in the correct dependency order.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Content_Importer {
	private $manifest;
	private $media_importer;
	private $style_mapper;
	private $page_generator;
	private $cpt_importer;
	private $sample_content_importer;
	private $nav_menu_importer;

	/**
	 * Load manifest from PHP class (primary) or fallback to JSON.
	 */
	public static function get_manifest() {
		// Try PHP manifest first
		if ( class_exists( 'DBCORE_Manifest' ) ) {
			$manifest = DBCORE_Manifest::get();
			if ( ! empty( $manifest ) ) {
				return $manifest;
			}
		}

		// Fallback to JSON file
		$manifest_path = DBCORE_DIR . 'assets/importer-manifest.json';
		if ( ! file_exists( $manifest_path ) ) {
			DBCORE_Import_Logger::error( 'Import manifest not found: ' . $manifest_path );
			return array();
		}

		$raw = file_get_contents( $manifest_path );
		$decoded = json_decode( $raw, true );

		if ( json_last_error() !== JSON_ERROR_NONE ) {
			DBCORE_Import_Logger::error( sprintf( 'Invalid manifest JSON: %s', json_last_error_msg() ) );
			return array();
		}

		return $decoded;
	}

	/**
	 * Initialize all importer instances.
	 */
	private function init() {
		DBCORE_Import_Logger::init();

		$this->manifest = self::get_manifest();
		if ( empty( $this->manifest ) ) {
			return false;
		}

		$valid = self::validate_manifest( $this->manifest );
		if ( ! $valid ) {
			return false;
		}

		$this->media_importer = new DBCORE_Media_Importer();
		$this->style_mapper = new DBCORE_Style_Mapper();
		$this->page_generator = new DBCORE_Page_Generator();
		$this->cpt_importer = new DBCORE_CPT_Importer( $this->media_importer );
		$this->sample_content_importer = new DBCORE_Sample_Content_Importer( $this->media_importer );
		$this->nav_menu_importer = new DBCORE_Nav_Menu_Importer();

		return true;
	}

	/**
	 * Validate manifest structure and required keys.
	 */
	private static function validate_manifest( $manifest ) {
		if ( ! is_array( $manifest ) ) {
			DBCORE_Import_Logger::error( 'Manifest is not a valid array.' );
			return false;
		}

		if ( empty( $manifest['version'] ) ) {
			DBCORE_Import_Logger::warning( 'Manifest missing version key.' );
		}

		$known_sections = array( 'pages', 'posts', 'customizer', 'nav_menus', 'cpts' );
		$found = array_intersect( array_keys( $manifest ), $known_sections );

		if ( empty( $found ) ) {
			DBCORE_Import_Logger::error( 'Manifest contains no recognized import sections.' );
			return false;
		}

		foreach ( $known_sections as $section ) {
			if ( isset( $manifest[ $section ] ) && ! is_array( $manifest[ $section ] ) ) {
				DBCORE_Import_Logger::error( sprintf( 'Manifest section "%s" must be an array.', $section ) );
				return false;
			}
		}

		return true;
	}

	/**
	 * Execute the full import process.
	 */
	public function run( $steps = array(), $args = array() ) {
		if ( ! $this->init() ) {
			return array( 'success' => false, 'message' => 'Failed to load manifest.' );
		}

		/* Default import order (respects dependencies) */
		if ( empty( $steps ) ) {
			$steps = array( 'media', 'styles', 'pages', 'cpt', 'sample_content', 'menus' );
		}

		foreach ( $steps as $step ) {
			DBCORE_Import_Logger::info( sprintf( '--- Starting step: %s ---', $step ) );

			$step_extra = array();
			switch ( $step ) {
				case 'media':
					$step_extra = $this->import_media( $args );
					break;
				case 'styles':
					$this->import_styles();
					break;
				case 'pages':
					$this->import_pages();
					set_theme_mod( 'db_demo_imported', true );
					break;
				case 'cpt':
					$this->import_cpt();
					break;
				case 'sample_content':
					$this->import_sample_content();
					break;
				case 'menus':
					$this->import_menus();
					break;
				default:
					DBCORE_Import_Logger::warning( sprintf( 'Unknown import step: %s', $step ) );
			}
		}

		$summary = DBCORE_Import_Logger::get_summary();
		$summary['steps_completed'] = $steps;

		$error = DBCORE_Import_Logger::get_last_error();

		$result = array(
			'success' => (bool) ! $error,
			'summary' => $summary,
			'logs'    => DBCORE_Import_Logger::get_logs(),
		);

		if ( ! empty( $step_extra ) ) {
			$result['extra'] = $step_extra;
		}

		return $result;
	}

	/**
	 * Step: Import media assets.
	 */
    private function import_media( $args = array() ): array {
		// Collect media URLs from pages, posts, and CPTs
		$media_urls = array();

		// Get media from pages
		if ( ! empty( $this->manifest['pages'] ) ) {
			foreach ( $this->manifest['pages'] as $page ) {
				if ( ! empty( $page['featured_image'] ) ) {
					$media_urls[] = $page['featured_image'];
				}
				// Also check meta for images
				if ( ! empty( $page['meta'] ) ) {
					foreach ( $page['meta'] as $val ) {
						if ( is_string( $val ) && ( strpos( $val, 'http' ) === 0 ) && preg_match( '/\.(jpg|jpeg|png|gif|webp)/i', $val ) ) {
							$media_urls[] = $val;
						}
					}
				}
			}
		}

		// Get media from posts
		if ( ! empty( $this->manifest['posts'] ) ) {
			foreach ( $this->manifest['posts'] as $post ) {
				if ( ! empty( $post['image_url'] ) ) {
					$media_urls[] = $post['image_url'];
				}
			}
		}

		// Get media from CPTs
		if ( ! empty( $this->manifest['cpts'] ) ) {
			foreach ( $this->manifest['cpts'] as $cpt_type => $items ) {
				foreach ( $items as $item ) {
					if ( ! empty( $item['image_url'] ) ) {
						$media_urls[] = $item['image_url'];
					}
				}
			}
		}

		// Get media from customizer settings
		if ( ! empty( $this->manifest['customizer'] ) ) {
			$customizer = $this->manifest['customizer'];
			$image_keys = array( 'digitalbridge_hero_image' );
			foreach ( $image_keys as $key ) {
				if ( ! empty( $customizer[ $key ] ) ) {
					$media_urls[] = $customizer[ $key ];
				}
			}
		}

		if ( empty( $media_urls ) ) {
			DBCORE_Import_Logger::info( 'No media assets in manifest.' );
			return;
		}

		// Remove duplicates
		$media_urls = array_unique( $media_urls );

		// Implement chunking if offset/limit are provided
		$total_media = count( $media_urls );
		$has_more  = false;
		if ( isset( $args['offset'] ) && isset( $args['limit'] ) ) {
			$offset = (int) $args['offset'];
			$limit  = (int) $args['limit'];
			$has_more = ( $offset + $limit < $total_media );
			$media_urls = array_slice( $media_urls, $offset, $limit );
			DBCORE_Import_Logger::info( sprintf( 'Processing media chunk: %d to %d (of %d total)', $offset, $offset + count( $media_urls ), $total_media ) );
		}

        $ids = $this->media_importer->import_batch( $media_urls );
        
        // Persist the media map once after the batch
        $this->media_importer->persist();
        
        // Log a detailed summary, including imported and skipped media
        $imported = $this->media_importer->get_imported_count();
        $skipped  = $this->media_importer->get_skipped_count();
        DBCORE_Import_Logger::success( sprintf( 'Media import complete: %d imported, %d skipped.', $imported, $skipped ) );

        return array( 'has_more' => $has_more, 'total' => $total_media );
    }

	/**
	 * Step: Import styles/theme_mods.
	 */
	private function import_styles() {
		if ( empty( $this->manifest['customizer'] ) ) {
			DBCORE_Import_Logger::info( 'No customizer settings in manifest.' );
			return;
		}

		$this->style_mapper->apply( $this->manifest['customizer'] );
	}

	/**
	 * Step: Import pages.
	 */
	private function import_pages() {
		if ( empty( $this->manifest['pages'] ) ) {
			DBCORE_Import_Logger::info( 'No pages in manifest.' );
			return;
		}

		$page_ids = $this->page_generator->generate_pages( $this->manifest['pages'] );
	}

	/**
	 * Step: Import custom post types.
	 */
	private function import_cpt() {
		if ( empty( $this->manifest['cpts'] ) ) {
			DBCORE_Import_Logger::info( 'No CPT data in manifest.' );
			return;
		}

		$this->cpt_importer->import_all( $this->manifest['cpts'] );
	}

	/**
	 * Step: Import sample blog posts.
	 */
	private function import_sample_content() {
		if ( empty( $this->manifest['posts'] ) ) {
			DBCORE_Import_Logger::info( 'No sample content in manifest.' );
			return;
		}

		$this->sample_content_importer->import_posts( $this->manifest['posts'] );
	}

	/**
	 * Step: Import navigation menus.
	 */
	private function import_menus() {
		if ( empty( $this->manifest['nav_menus'] ) ) {
			DBCORE_Import_Logger::info( 'No navigation data in manifest.' );
			return;
		}

		/* Transform manifest navigation into menu importer format */
		$menus = array();

		foreach ( $this->manifest['nav_menus'] as $location => $items ) {
			if ( ! is_array( $items ) ) {
				continue;
			}

			$menu_name = ucfirst( str_replace( '_', ' ', $location ) ) . ' Menu';

			$menus[ $menu_name ] = array(
				'theme_location' => $location,
				'items'          => $this->transform_nav_items( $items ),
			);
		}

		$this->nav_menu_importer->import_menus( $menus );
	}

	/**
	 * Transform manifest nav items into menu item format.
	 */
	private function transform_nav_items( $items ) {
		$transformed = array();

		foreach ( $items as $item ) {
			/* Manifest uses 'title' and 'url' */
			$label = $item['title'] ?? $item['label'] ?? '';
			$url   = $item['url'] ?? '#';

			$transformed_item = array(
				'label' => $label,
				'url'   => $url,
			);

			/* Determine if it's an internal page link by checking if URL starts with / */
			if ( strpos( $url, '/' ) === 0 ) {
				$slug = trim( $url, '/' );
				if ( empty( $slug ) ) {
					$transformed_item['page_slug'] = 'home';
				} else {
					$transformed_item['page_slug'] = $slug;
				}
			}

			/* Handle children if present */
			if ( ! empty( $item['children'] ) && is_array( $item['children'] ) ) {
				$transformed_item['children'] = $this->transform_nav_items( $item['children'] );
			}

			$transformed[] = $transformed_item;
		}

		return $transformed;
	}

	/**
	 * Get the current manifest for preview purposes.
	 */
	public function get_manifest_preview() {
		if ( empty( $this->manifest ) ) {
			$this->manifest = self::get_manifest();
		}

		$menu_names = array();
		if ( ! empty( $this->manifest['nav_menus'] ) && is_array( $this->manifest['nav_menus'] ) ) {
			foreach ( $this->manifest['nav_menus'] as $key => $items ) {
				$menu_names[] = ucfirst( str_replace( '_', ' ', $key ) );
			}
		}

		/* Estimate media count from all sections */
		$media_count = 0;
		if ( ! empty( $this->manifest['posts'] ) ) $media_count += count( $this->manifest['posts'] );
		if ( ! empty( $this->manifest['cpts'] ) ) {
			foreach ( $this->manifest['cpts'] as $items ) $media_count += count( $items );
		}
		if ( ! empty( $this->manifest['customizer']['digitalbridge_hero_image'] ) ) $media_count++;

		return array(
			'version'     => $this->manifest['version'] ?? '1.0.0',
			'pages'       => ! empty( $this->manifest['pages'] ) ? count( $this->manifest['pages'] ) : 0,
			'cpt_types'   => ! empty( $this->manifest['cpts'] ) ? array_keys( $this->manifest['cpts'] ) : array(),
			'media_count' => $media_count,
			'menus'       => $menu_names,
		);
	}
}
