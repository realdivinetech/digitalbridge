<?php
/**
 * Register all Taxonomies
 *
 * @package DigitalBridge Core
 */
class DBCORE_Taxonomies {

	public static function register_all() {
		self::register( 'db_book_category', array( 'db_book' ), array(
			'name'     => __( 'Book Categories', 'digitalbridge-core' ),
			'singular' => __( 'Book Category', 'digitalbridge-core' ),
		) );

		self::register( 'db_service_category', array( 'db_service' ), array(
			'name'     => __( 'Service Categories', 'digitalbridge-core' ),
			'singular' => __( 'Service Category', 'digitalbridge-core' ),
		) );

		self::register( 'db_case_study_category', array( 'db_case_study' ), array(
			'name'     => __( 'Case Study Categories', 'digitalbridge-core' ),
			'singular' => __( 'Case Study Category', 'digitalbridge-core' ),
		) );

		self::register( 'db_feature_category', array( 'db_feature' ), array(
			'name'     => __( 'Feature Categories', 'digitalbridge-core' ),
			'singular' => __( 'Feature Category', 'digitalbridge-core' ),
		) );

		self::register( 'db_resource_type', array( 'db_resource' ), array(
			'name'     => __( 'Resource Types', 'digitalbridge-core' ),
			'singular' => __( 'Resource Type', 'digitalbridge-core' ),
		) );

		self::register( 'db_resource_category', array( 'db_resource' ), array(
			'name'     => __( 'Resource Categories', 'digitalbridge-core' ),
			'singular' => __( 'Resource Category', 'digitalbridge-core' ),
		) );

		self::register( 'db_team_role', array( 'db_team_member' ), array(
			'name'     => __( 'Team Roles', 'digitalbridge-core' ),
			'singular' => __( 'Team Role', 'digitalbridge-core' ),
		) );

		self::register( 'db_faq_category', array( 'db_faq' ), array(
			'name'     => __( 'FAQ Categories', 'digitalbridge-core' ),
			'singular' => __( 'FAQ Category', 'digitalbridge-core' ),
		) );
	}

	private static function register( $taxonomy, $object_types, $args ) {
		$name     = $args['name'];
		$singular = $args['singular'];

		$labels = array(
			'name'              => $name,
			'singular_name'     => $singular,
			'search_items'      => sprintf( __( 'Search %s', 'digitalbridge-core' ), $name ),
			'all_items'         => sprintf( __( 'All %s', 'digitalbridge-core' ), $name ),
			'edit_item'         => sprintf( __( 'Edit %s', 'digitalbridge-core' ), $singular ),
			'update_item'       => sprintf( __( 'Update %s', 'digitalbridge-core' ), $singular ),
			'add_new_item'      => sprintf( __( 'Add New %s', 'digitalbridge-core' ), $singular ),
			'new_item_name'     => sprintf( __( 'New %s Name', 'digitalbridge-core' ), $singular ),
			'not_found'         => sprintf( __( 'No %s found.', 'digitalbridge-core' ), $name ),
		);

		register_taxonomy( $taxonomy, $object_types, array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => str_replace( 'db_', '', $taxonomy ) ),
		) );
	}
}
