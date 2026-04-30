<?php
/**
 * Uninstall hook — clean up all plugin data
 *
 * @package DigitalBridge Core
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/* ============================================================
   Delete all CPT content and their meta
   ============================================================ */
$post_types = array( 'db_book', 'db_service', 'db_testimonial', 'db_team_member', 'db_case_study', 'db_process_step', 'db_feature', 'db_stat', 'db_faq', 'db_office', 'db_roadmap_item', 'db_resource' );

foreach ( $post_types as $cpt ) {
	$posts = get_posts( array( 'post_type' => $cpt, 'posts_per_page' => -1, 'post_status' => 'any', 'fields' => 'ids' ) );
	foreach ( $posts as $post_id ) {
		wp_delete_post( $post_id, true );
	}
}

/* ============================================================
   Delete all custom taxonomy terms
   ============================================================ */
$taxonomies = array( 'db_book_category', 'db_service_category', 'db_case_study_category', 'db_feature_category', 'db_resource_type', 'db_resource_category', 'db_team_role', 'db_faq_category' );
foreach ( $taxonomies as $tax ) {
	$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			wp_delete_term( $term->term_id, $tax );
		}
	}
}

/* ============================================================
   Delete plugin options
   ============================================================ */
delete_option( 'dbcore_settings' );
delete_option( 'dbcore_theme_options' );
delete_option( 'dbcore_version' );
delete_option( 'dbcore_imported_media' );

/* ============================================================
   Delete plugin transients
   ============================================================ */
global $wpdb;
$wpdb->query( "DELETE FROM $wpdb->options WHERE option_name LIKE '_transient_db_query_%'" );
$wpdb->query( "DELETE FROM $wpdb->options WHERE option_name LIKE '_transient_timeout_db_query_%'" );
delete_transient( 'dbcore_manifest_preview' );

/* ============================================================
   Remove theme mods
   ============================================================ */
$theme_mods = get_theme_mods();
if ( $theme_mods ) {
	foreach ( $theme_mods as $key => $value ) {
		if ( strpos( $key, 'digitalbridge_' ) === 0 ) {
			remove_theme_mod( $key );
		}
	}
}

/* ============================================================
   Flush rewrite rules
   ============================================================ */
flush_rewrite_rules();
