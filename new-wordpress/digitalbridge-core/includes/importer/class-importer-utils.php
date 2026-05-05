<?php
/**
 * Importer Utilities
 * Centralized helpers for querying posts by slug, title, etc.
 * Eliminates duplication across importer classes.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Importer_Utils {

	/**
	 * Get a page by slug.
	 *
	 * @param string $slug Page slug.
	 * @return WP_Post|null
	 */
	public static function get_page_by_slug( $slug ) {
		$query = new WP_Query( array(
			'post_type'      => 'page',
			'name'           => sanitize_title( $slug ),
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'no_found_rows'  => true,
		) );
		return $query->have_posts() ? $query->posts[0] : null;
	}

	/**
	 * Get a post by title and post type.
	 *
	 * @param string $title     Post title.
	 * @param string $post_type Post type.
	 * @return WP_Post|null
	 */
	public static function get_post_by_title( $title, $post_type = 'post' ) {
		$query = new WP_Query( array(
			'post_type'      => $post_type,
			'title'          => $title,
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'no_found_rows'  => true,
		) );
		return $query->have_posts() ? $query->posts[0] : null;
	}
}
