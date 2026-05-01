<?php
/**
 * CPT Importer
 * Creates Custom Post Type entries from manifest data with media import.
 *
 * @package DigitalBridge Core
 */
class DBCORE_CPT_Importer {
	private $media_importer;
	private $import_counts = array();

	public function __construct( $media_importer ) {
		$this->media_importer = $media_importer;
	}

	/**
	 * Import all CPT entries from manifest.
	 */
	public function import_all( $cpt_data ) {
		foreach ( $cpt_data as $post_type => $entries ) {
			if ( ! post_type_exists( $post_type ) ) {
				DBCORE_Import_Logger::warning( sprintf( 'Post type "%s" does not exist. Skipping.', $post_type ) );
				continue;
			}
			$this->import_entries( $post_type, $entries );
		}

		DBCORE_Import_Logger::success( sprintf( 'CPT Import complete. Totals: %s', wp_json_encode( $this->import_counts ) ) );
	}

	/**
	 * Import entries for a specific post type.
	 */
	private function import_entries( $post_type, $entries ) {
		$count = 0;

		foreach ( $entries as $entry ) {
			$title = $entry['title'] ?? 'Untitled';
			$manifest_id = $entry['manifest_id'] ?? null;

			/* Check if already exists (idempotent by manifest_id or title + post_type) */
			$existing = $manifest_id
				? $this->find_by_manifest_id( $post_type, $manifest_id )
				: $this->find_existing( $post_type, $title );

			$post_args = array(
				'post_type'    => $post_type,
				'post_title'   => sanitize_text_field( $title ),
				'post_content' => wp_kses_post( $entry['excerpt'] ?? '' ),
				'post_status'  => 'publish',
			);

			if ( isset( $entry['menu_order'] ) ) {
				$post_args['menu_order'] = (int) $entry['menu_order'];
			}

			if ( $existing ) {
				$post_args['ID'] = $existing->ID;
				$post_id = wp_update_post( $post_args );
				DBCORE_Import_Logger::info( sprintf( 'Updated %s: %s (ID: %d)', $post_type, $title, $post_id ) );
			} else {
				$post_id = wp_insert_post( $post_args, true );
				if ( is_wp_error( $post_id ) ) {
					DBCORE_Import_Logger::error( sprintf( 'Failed to create %s %s: %s', $post_type, $title, $post_id->get_error_message() ) );
					continue;
				}
				$count++;
				DBCORE_Import_Logger::success( sprintf( 'Created %s: %s (ID: %d)', $post_type, $title, $post_id ) );
			}

			/* Store manifest ID for reliable idempotent lookups */
			if ( $manifest_id ) {
				update_post_meta( $post_id, '_db_manifest_id', sanitize_key( $manifest_id ) );
			}

			/* Import featured image */
			if ( ! empty( $entry['image_url'] ) ) {
				$attachment_id = $this->media_importer->import( $entry['image_url'], array(
					'post_title'   => $title,
					'alt_text'     => $title,
					'parent_id'    => $post_id,
				) );

				if ( $attachment_id ) {
					set_post_thumbnail( $post_id, $attachment_id );
					DBCORE_Import_Logger::info( sprintf( 'Set featured image for %s: %s', $post_type, $title ) );
				}
			}

			/* Save meta fields */
			if ( ! empty( $entry['meta'] ) && is_array( $entry['meta'] ) ) {
				foreach ( $entry['meta'] as $meta_key => $meta_value ) {
					/* If meta value is a URL, import it as media first */
					if ( is_string( $meta_value ) && $this->is_image_url( $meta_value ) ) {
						$media_id = $this->media_importer->import( $meta_value, array(
							'post_title' => $title,
							'alt_text'   => $title,
							'parent_id'  => $post_id,
						) );
						if ( $media_id ) {
							$meta_value = wp_get_attachment_url( $media_id );
						}
					}

					/* Apply appropriate sanitization based on field type */
					if ( ! is_string( $meta_value ) ) {
						$sanitized = $meta_value;
					} elseif ( in_array( $meta_key, array( '_db_faq_answer', '_db_testimonial_quote', '_db_team_bio' ), true ) ) {
						$sanitized = wp_kses_post( $meta_value );
					} elseif ( in_array( $meta_key, array( '_db_book_id', '_db_process_number', '_db_stat_value', '_db_stat_suffix', '_db_stat_desc', '_db_resource_filesize', '_db_office_email' ), true ) ) {
						$sanitized = sanitize_text_field( $meta_value );
					} else {
						$sanitized = sanitize_textarea_field( $meta_value );
					}

					update_post_meta( $post_id, $meta_key, $sanitized );
				}
			}
		}

		$this->import_counts[ $post_type ] = $count;
	}

	/**
	 * Find existing post by manifest ID meta key.
	 */
	private function find_by_manifest_id( $post_type, $manifest_id ) {
		$query = new WP_Query( array(
			'post_type'      => $post_type,
			'meta_key'       => '_db_manifest_id',
			'meta_value'     => $manifest_id,
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'no_found_rows'  => true,
		) );

		return $query->have_posts() ? $query->posts[0] : null;
	}

	/**
	 * Find existing post by title and type.
	 */
	private function find_existing( $post_type, $title ) {
		$query = new WP_Query( array(
			'post_type'      => $post_type,
			'title'          => $title,
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'no_found_rows'  => true,
		) );

		return $query->have_posts() ? $query->posts[0] : null;
	}

	/**
	 * Check if a string looks like an image URL.
	 */
	private function is_image_url( $url ) {
		$image_extensions = array( 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp' );
		$path = parse_url( $url, PHP_URL_PATH );
		if ( ! $path ) {
			return false;
		}
		$ext = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
		return in_array( $ext, $image_extensions, true );
	}

	public function get_import_counts() {
		return $this->import_counts;
	}
}
