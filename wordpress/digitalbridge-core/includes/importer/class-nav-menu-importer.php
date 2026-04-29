<?php
/**
 * Navigation Menu Importer
 * Creates WordPress menus from manifest definitions.
 * Handles menu creation, menu item assignment, and theme location mapping.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Nav_Menu_Importer {
	private $menu_ids = array();
	private $created_count = 0;
	private $skipped_count = 0;

	/**
	 * Import all menus from manifest.
	 */
	public function import_menus( $menus ) {
		foreach ( $menus as $menu_name => $menu_data ) {
			$this->create_menu( $menu_name, $menu_data );
		}

		DBCORE_Import_Logger::success( sprintf( 'Menus: %d created, %d skipped.', $this->created_count, $this->skipped_count ) );
		return $this->menu_ids;
	}

	/**
	 * Create a single menu with items.
	 */
	private function create_menu( $menu_name, $menu_data ) {
		/* Check if menu already exists */
		$existing = wp_get_nav_menu_object( $menu_name );
		if ( $existing ) {
			$menu_id = $existing->term_id;
			DBCORE_Import_Logger::info( sprintf( 'Menu already exists: %s (ID: %d)', $menu_name, $menu_id ) );
			$this->skipped_count++;
		} else {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( is_wp_error( $menu_id ) ) {
				DBCORE_Import_Logger::error( sprintf( 'Failed to create menu %s: %s', $menu_name, $menu_id->get_error_message() ) );
				return;
			}
			$this->created_count++;
			DBCORE_Import_Logger::success( sprintf( 'Created menu: %s (ID: %d)', $menu_name, $menu_id ) );
		}

		$this->menu_ids[ $menu_name ] = $menu_id;

		/* Add menu items */
		if ( ! empty( $menu_data['items'] ) && is_array( $menu_data['items'] ) ) {
			$items = $menu_data['items'];
			$this->add_menu_items( $menu_id, $items );
		}

		/* Assign to theme location */
		if ( ! empty( $menu_data['theme_location'] ) ) {
			$locations = get_theme_mod( 'nav_menu_locations', array() );
			$locations[ $menu_data['theme_location'] ] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
			DBCORE_Import_Logger::info( sprintf( 'Assigned menu %s to location: %s', $menu_name, $menu_data['theme_location'] ) );
		}
	}

	/**
	 * Add menu items recursively (supports nested items).
	 */
	private function add_menu_items( $menu_id, $items, $parent_id = 0, $order = 0 ) {
		foreach ( $items as $item ) {
			$menu_item_args = array(
				'menu-item-object-id' => 0,
				'menu-item-object'    => '',
				'menu-item-parent-id' => $parent_id,
				'menu-item-position'  => $order,
				'menu-item-type'      => '',
				'menu-item-title'     => sanitize_text_field( $item['label'] ),
				'menu-item-url'       => esc_url_raw( $item['url'] ?? '#' ),
				'menu-item-status'    => 'publish',
			);

			/* Resolve internal links to page IDs */
			if ( ! empty( $item['page_slug'] ) ) {
				$page = $this->get_page_by_slug( $item['page_slug'] );
				if ( $page ) {
					$menu_item_args['menu-item-object-id'] = $page->ID;
					$menu_item_args['menu-item-object']    = 'page';
					$menu_item_args['menu-item-type']      = 'post_type';
					$menu_item_args['menu-item-url']       = get_permalink( $page->ID );
				}
			} else {
				$menu_item_args['menu-item-type'] = 'custom';
			}

			/* CSS classes */
			if ( ! empty( $item['css_classes'] ) ) {
				$menu_item_args['menu-item-classes'] = implode( ' ', array_map( 'sanitize_html_class', (array) $item['css_classes'] ) );
			}

			/* Open in new tab */
			if ( ! empty( $item['target_blank'] ) ) {
				$menu_item_args['menu-item-target'] = '_blank';
			}

			$menu_item_id = wp_update_nav_menu_item( $menu_id, 0, $menu_item_args );
			$order++;

			/* Recursively add child items with this item as parent */
			if ( ! empty( $item['children'] ) && is_array( $item['children'] ) && ! is_wp_error( $menu_item_id ) ) {
				$this->add_menu_items( $menu_id, $item['children'], $menu_item_id, $order );
			}
		}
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

	public function get_menu_ids() {
		return $this->menu_ids;
	}

	public function get_created_count() {
		return $this->created_count;
	}

	public function get_skipped_count() {
		return $this->skipped_count;
	}
}
