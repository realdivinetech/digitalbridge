<?php
/**
 * Register all Custom Post Types
 *
 * @package DigitalBridge Core
 */
class DBCORE_Post_Types {

	public static function register_all() {
		self::register( 'db_book', array(
			'name'          => __( 'Books', 'digitalbridge-core' ),
			'singular'      => __( 'Book', 'digitalbridge-core' ),
			'description'   => __( 'Featured publications and media catalog items.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-book-alt',
		) );

		self::register( 'db_service', array(
			'name'          => __( 'Services', 'digitalbridge-core' ),
			'singular'      => __( 'Service', 'digitalbridge-core' ),
			'description'   => __( 'Service offerings displayed in the bento grid.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-admin-generic',
		) );

		self::register( 'db_testimonial', array(
			'name'          => __( 'Testimonials', 'digitalbridge-core' ),
			'singular'      => __( 'Testimonial', 'digitalbridge-core' ),
			'description'   => __( 'Client testimonials and reviews.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-quote',
		) );

		self::register( 'db_team_member', array(
			'name'          => __( 'Team Members', 'digitalbridge-core' ),
			'singular'      => __( 'Team Member', 'digitalbridge-core' ),
			'description'   => __( 'Leadership and team profiles.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
		) );

		self::register( 'db_case_study', array(
			'name'          => __( 'Case Studies', 'digitalbridge-core' ),
			'singular'      => __( 'Case Study', 'digitalbridge-core' ),
			'description'   => __( 'Project case studies and proven results.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-chart-bar',
		) );

		self::register( 'db_process_step', array(
			'name'          => __( 'Process Steps', 'digitalbridge-core' ),
			'singular'      => __( 'Process Step', 'digitalbridge-core' ),
			'description'   => __( 'Methodology workflow steps.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-list-view',
		) );

		self::register( 'db_feature', array(
			'name'          => __( 'Features', 'digitalbridge-core' ),
			'singular'      => __( 'Feature', 'digitalbridge-core' ),
			'description'   => __( 'Why Choose Us feature items.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'page-attributes' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-star-filled',
		) );

		self::register( 'db_stat', array(
			'name'          => __( 'Stats', 'digitalbridge-core' ),
			'singular'      => __( 'Stat', 'digitalbridge-core' ),
			'description'   => __( 'Animated statistics and counters.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'excerpt', 'page-attributes' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-chart-line',
		) );

		self::register( 'db_faq', array(
			'name'          => __( 'FAQs', 'digitalbridge-core' ),
			'singular'      => __( 'FAQ', 'digitalbridge-core' ),
			'description'   => __( 'Frequently asked questions.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'page-attributes' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-editor-help',
		) );

		self::register( 'db_office', array(
			'name'          => __( 'Offices', 'digitalbridge-core' ),
			'singular'      => __( 'Office', 'digitalbridge-core' ),
			'description'   => __( 'Regional office locations.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-location-alt',
		) );

		self::register( 'db_roadmap_item', array(
			'name'          => __( 'Roadmap Items', 'digitalbridge-core' ),
			'singular'      => __( 'Roadmap Item', 'digitalbridge-core' ),
			'description'   => __( 'Strategic roadmap timeline entries.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-calendar-alt',
		) );

		self::register( 'db_resource', array(
			'name'          => __( 'Resources', 'digitalbridge-core' ),
			'singular'      => __( 'Resource', 'digitalbridge-core' ),
			'description'   => __( 'Downloadable resources, guides, and whitepapers.', 'digitalbridge-core' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-download',
		) );

		self::register( 'db_contact_lead', array(
			'name'               => __( 'Contact Leads', 'digitalbridge-core' ),
			'singular'           => __( 'Contact Lead', 'digitalbridge-core' ),
			'description'        => __( 'Captured contact form submissions.', 'digitalbridge-core' ),
			'supports'           => array( 'title' ),
			'public'             => false,
			'has_archive'        => false,
			'rewrite'            => false,
			'exclude_from_search'=> true,
			'publicly_queryable' => false,
			'show_in_rest'       => false,
			'menu_icon'          => 'dashicons-email-alt2',
		) );

		self::register( 'db_subscriber', array(
			'name'               => __( 'Subscribers', 'digitalbridge-core' ),
			'singular'           => __( 'Subscriber', 'digitalbridge-core' ),
			'description'        => __( 'Captured newsletter subscribers.', 'digitalbridge-core' ),
			'supports'           => array( 'title' ),
			'public'             => false,
			'has_archive'        => false,
			'rewrite'            => false,
			'exclude_from_search'=> true,
			'publicly_queryable' => false,
			'show_in_rest'       => false,
			'menu_icon'          => 'dashicons-groups',
		) );
	}

	private static function register( $post_type, $args ) {
		$name     = $args['name'];
		$singular = $args['singular'];
		$plural   = $name;

		$labels = array(
			'name'               => $plural,
			'singular_name'      => $singular,
			'menu_name'          => $plural,
			'name_admin_bar'     => $singular,
			'add_new'            => sprintf( __( 'Add New %s', 'digitalbridge-core' ), $singular ),
			'add_new_item'       => sprintf( __( 'Add New %s', 'digitalbridge-core' ), $singular ),
			'new_item'           => sprintf( __( 'New %s', 'digitalbridge-core' ), $singular ),
			'edit_item'          => sprintf( __( 'Edit %s', 'digitalbridge-core' ), $singular ),
			'view_item'          => sprintf( __( 'View %s', 'digitalbridge-core' ), $singular ),
			'all_items'          => sprintf( __( 'All %s', 'digitalbridge-core' ), $plural ),
			'search_items'       => sprintf( __( 'Search %s', 'digitalbridge-core' ), $plural ),
			'not_found'          => sprintf( __( 'No %s found.', 'digitalbridge-core' ), $plural ),
			'not_found_in_trash' => sprintf( __( 'No %s found in Trash.', 'digitalbridge-core' ), $plural ),
		);

		$defaults = array(
			'labels'              => $labels,
			'public'              => true,
			'has_archive'         => true,
			'rewrite'             => array( 'slug' => str_replace( 'db_', '', $post_type ) ),
			'capability_type'     => 'post',
			'hierarchical'        => false,
			'menu_position'       => null,
			'show_in_menu'        => 'digitalbridge',
			'show_in_rest'        => true, // Explicitly enable REST
			'show_in_nav_menus'   => true,
			'can_export'          => true,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'delete_with_user'    => false,
		);

		$arguments = wp_parse_args( $args, $defaults );
		
		/* Safety check for post type registration */
		if ( empty( $post_type ) || post_type_exists( $post_type ) ) {
			return;
		}

		register_post_type( $post_type, $arguments );
	}
}
