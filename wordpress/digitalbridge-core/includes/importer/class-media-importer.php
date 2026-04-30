<?php
/**
 * Media Importer
 * Handles downloading and importing media from URLs into the WordPress Media Library.
 * Implements idempotent imports using a mapping table.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Media_Importer {
	private $media_map = array();
	private $imported_count = 0;
	private $skipped_count = 0;

	public function __construct() {
		$this->media_map = get_option( 'dbcore_imported_media', array() );
		if ( ! is_array( $this->media_map ) ) {
			$this->media_map = array();
		}
	}

	/**
	 * Import a single media item from URL.
	 * Returns attachment ID or false on failure.
	 */
	public function import( $url, $args = array() ) {
		$defaults = array(
			'post_title'   => '',
			'post_content' => '',
			'post_excerpt' => '',
			'alt_text'     => '',
			'parent_id'    => 0,
		);
		$args = wp_parse_args( $args, $defaults );

		/* Check if already imported (idempotent) */
		$cache_key = md5( $url );
		if ( isset( $this->media_map[ $cache_key ] ) ) {
			$existing_id = $this->media_map[ $cache_key ];
			if ( get_post( $existing_id ) && 'attachment' === get_post_type( $existing_id ) ) {
				DBCORE_Import_Logger::info( sprintf( 'Skipping existing media: %s (ID: %d)', basename( $url ), $existing_id ) );
				$this->skipped_count++;
				return $existing_id;
			}
		}

		DBCORE_Import_Logger::info( sprintf( 'Importing media: %s', basename( $url ) ) );

		if ( ! wp_http_validate_url( $url ) ) {
			DBCORE_Import_Logger::error( sprintf( 'Invalid URL rejected: %s', basename( $url ) ) );
			return false;
		}

		/* Download the image */
		$tmp_file = download_url( $url, 30 );
		if ( is_wp_error( $tmp_file ) ) {
			DBCORE_Import_Logger::error( sprintf( 'Failed to download %s: %s', basename( $url ), $tmp_file->get_error_message() ) );
			return false;
		}

		/* Validate MIME type BEFORE sideload */
		$file_type = wp_check_filetype( $tmp_file );
		if ( empty( $file_type['type'] ) || strpos( $file_type['type'], 'image/' ) !== 0 ) {
			@unlink( $tmp_file );
			DBCORE_Import_Logger::error( sprintf( 'Rejected non-image media: %s (type: %s)', basename( $url ), $file_type['type'] ?: 'unknown' ) );
			return false;
		}

		/* Prepare file for sideload */
		$file_name = sanitize_file_name( basename( parse_url( $url, PHP_URL_PATH ) ) );
		
		/* Force extension if missing (common with Unsplash URLs) */
		if ( ! pathinfo( $file_name, PATHINFO_EXTENSION ) ) {
			$file_name .= '.jpg';
		}

		$file_array = array(
			'name'     => $file_name,
			'tmp_name' => $tmp_file,
		);

		/* Load required files */
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

        /* Sideload the file */
        $attachment_id = media_handle_sideload( $file_array, $args['parent_id'], $args['post_excerpt'] );

		/* Clean up temp file */
		@unlink( $tmp_file );

        if ( is_wp_error( $attachment_id ) ) {
            DBCORE_Import_Logger::error( sprintf( 'Failed to import %s: %s', basename( $url ), $attachment_id->get_error_message() ) );
            return false;
        }

        /* Safety net: verify MIME after sideload */
        $mime = get_post_mime_type( $attachment_id );
        if ( ! $mime || strpos( $mime, 'image/' ) !== 0 ) {
            DBCORE_Import_Logger::warning( sprintf( 'Attachment MIME mismatch for %s: %s', basename( $url ), $mime ?: 'none' ) );
            wp_delete_post( $attachment_id, true );
            return false;
        }

		/* Update attachment metadata */
		$update_data = array( 'ID' => $attachment_id );

		if ( $args['post_title'] ) {
			$update_data['post_title'] = sanitize_text_field( $args['post_title'] );
		}

		wp_update_post( $update_data );

		/* Set alt text */
		if ( $args['alt_text'] ) {
			update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $args['alt_text'] ) );
		}

		/* Cache the mapping */
		$this->media_map[ $cache_key ] = $attachment_id;
		// Removed: update_option( 'dbcore_imported_media', $this->media_map, false ); // Moved to persist() for performance

		$this->imported_count++;
		DBCORE_Import_Logger::success( sprintf( 'Imported media: %s (ID: %d)', basename( $url ), $attachment_id ) );

		return $attachment_id;
	}

	/**
	 * Import an array of media items from manifest.
	 */
	public function import_batch( $media_items ) {
		$ids = array();

		foreach ( $media_items as $item ) {
			$url = is_array( $item ) ? ( $item['url'] ?? '' ) : $item;

			if ( empty( $url ) ) {
				continue;
			}

			$args = array();
			if ( is_array( $item ) ) {
				$args['post_title']   = $item['id'] ?? basename( $url );
				$args['post_excerpt'] = $item['alt'] ?? '';
				$args['alt_text']     = $item['alt'] ?? '';
			} else {
				$args['post_title']   = basename( $url );
			}

			$attachment_id = $this->import( $url, $args );

			if ( $attachment_id ) {
				$key = is_array( $item ) ? ( $item['id'] ?? $url ) : $url;
				$ids[ $key ] = $attachment_id;
			}
		}

		return $ids;
	}

	public function get_imported_count() {
		return $this->imported_count;
	}

	public function get_skipped_count() {
		return $this->skipped_count;
	}

	/**
	 * Get the attachment URL for a previously imported media item.
	 */
	public function get_url( $original_url ) {
		$cache_key = md5( $original_url );
		if ( isset( $this->media_map[ $cache_key ] ) ) {
			return wp_get_attachment_url( $this->media_map[ $cache_key ] );
		}
		return $original_url;
	}

	/**
	 * Get the attachment ID for a previously imported media item.
	 */
	public function get_id( $original_url ) {
		$cache_key = md5( $original_url );
		return $this->media_map[ $cache_key ] ?? null;
	}

	/**
	 * Persist the current media map to the database.
	 * Call this after batch operations to avoid write amplification.
	 */
	public function persist() {
		update_option( 'dbcore_imported_media', $this->media_map, false );
	}
}
