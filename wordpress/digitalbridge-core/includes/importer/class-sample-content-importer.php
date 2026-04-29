<?php
/**
 * Sample Content Importer
 * Creates sample blog posts and other content from manifest.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Sample_Content_Importer {
	private $media_importer;
	private $created_count = 0;
	private $skipped_count = 0;

	public function __construct( $media_importer ) {
		$this->media_importer = $media_importer;
	}

	/**
	 * Import sample posts.
	 */
	public function import_posts( $posts ) {
		foreach ( $posts as $post_data ) {
			$title = $post_data['title'] ?? 'Untitled Post';

			/* Check if post already exists */
			$existing = $this->get_post_by_title( $title, 'post' );
			if ( $existing ) {
				DBCORE_Import_Logger::info( sprintf( 'Skipping existing post: %s', $title ) );
				$this->skipped_count++;
				continue;
			}

			$post_args = array(
				'post_title'   => sanitize_text_field( $title ),
				'post_content' => wp_kses_post( $post_data['content'] ?? '' ),
				'post_type'    => 'post',
				'post_status'  => 'publish',
			);

			if ( ! empty( $post_data['category'] ) ) {
				$cat_id = $this->ensure_category( $post_data['category'] );
				if ( $cat_id ) {
					$post_args['post_category'] = array( $cat_id );
				}
			}

			$post_id = wp_insert_post( $post_args, true );
			if ( is_wp_error( $post_id ) ) {
				DBCORE_Import_Logger::error( sprintf( 'Failed to create post %s: %s', $title, $post_id->get_error_message() ) );
				continue;
			}

			/* Import featured image */
			if ( ! empty( $post_data['image_url'] ) ) {
				$attachment_id = $this->media_importer->import( $post_data['image_url'], array(
					'post_title' => $title,
					'alt_text'   => $title,
					'parent_id'  => $post_id,
				) );
				if ( $attachment_id ) {
					set_post_thumbnail( $post_id, $attachment_id );
				}
			}

			$this->created_count++;
			DBCORE_Import_Logger::success( sprintf( 'Created post: %s (ID: %d)', $title, $post_id ) );
		}

		DBCORE_Import_Logger::success( sprintf( 'Posts: %d created, %d skipped.', $this->created_count, $this->skipped_count ) );
	}

	/**
	 * Get post by title (replacement for deprecated get_page_by_title).
	 */
	private function get_post_by_title( $title, $post_type = 'post' ) {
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
	 * Get page by slug (replacement for deprecated get_page_by_path).
	 */
	private function get_page_by_slug( $slug ) {
		$query = new WP_Query( array(
			'post_type'      => 'page',
			'name'           => $slug,
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'no_found_rows'  => true,
		) );
		return $query->have_posts() ? $query->posts[0] : null;
	}

	/**
	 * Ensure a category exists and return its ID.
	 */
	private function ensure_category( $name ) {
		$cat = get_category_by_slug( sanitize_title( $name ) );
		if ( $cat ) {
			return $cat->term_id;
		}

		$cat_id = wp_insert_category( array(
			'cat_name'        => sanitize_text_field( $name ),
			'category_slug'   => sanitize_title( $name ),
			'category_parent' => 0,
		) );

		if ( ! is_wp_error( $cat_id ) ) {
			DBCORE_Import_Logger::info( sprintf( 'Created category: %s (ID: %d)', $name, $cat_id ) );
		}

		return is_wp_error( $cat_id ) ? false : $cat_id;
	}

	/**
	 * Set up WordPress reading settings.
	 */
	public function apply_reading_settings( $settings ) {
		if ( ! empty( $settings['show_on_front'] ) ) {
			update_option( 'show_on_front', $settings['show_on_front'] );
		}
		if ( ! empty( $settings['front_page_id'] ) ) {
			$page = $this->get_page_by_slug( $settings['front_page_id'] );
			if ( $page ) {
				update_option( 'page_on_front', $page->ID );
				DBCORE_Import_Logger::info( sprintf( 'Set front page to: %s', $settings['front_page_id'] ) );
			}
		}
		if ( ! empty( $settings['posts_page_id'] ) ) {
			$page = $this->get_page_by_slug( $settings['posts_page_id'] );
			if ( $page ) {
				update_option( 'page_for_posts', $page->ID );
				DBCORE_Import_Logger::info( sprintf( 'Set posts page to: %s', $settings['posts_page_id'] ) );
			}
		}
	}
}
