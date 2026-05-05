<?php
/**
 * Theme setup and registration for DigitalBridge.
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup.
 */
function digitalbridge_setup() {
    load_theme_textdomain( 'digitalbridge', DIGITALBRIDGE_DIR . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'elementor' );
    add_theme_support( 'block-templates' );
    add_theme_support( 'block-template-parts' );
    add_theme_support( 'custom-background', array(
        'default-color' => '#F8F9FA',
    ) );

    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    $GLOBALS['content_width'] = apply_filters( 'digitalbridge_content_width', 1200 );
}
add_action( 'after_setup_theme', 'digitalbridge_setup' );

/**
 * Register theme menu locations.
 */
function digitalbridge_menus() {
    register_nav_menus( array(
        'primary'   => __( 'Primary Menu', 'digitalbridge' ),
        'footer'    => __( 'Footer Menu', 'digitalbridge' ),
        'solutions' => __( 'Solutions Menu', 'digitalbridge' ),
        'social'    => __( 'Social Menu', 'digitalbridge' ),
        'mobile'    => __( 'Mobile Menu', 'digitalbridge' ),
    ) );
}
add_action( 'after_setup_theme', 'digitalbridge_menus' );

/**
 * Register theme image sizes.
 */
function digitalbridge_add_image_sizes() {
    add_image_size( 'db-hero', 1920, 1080, true );
    add_image_size( 'db-card', 600, 400, true );
    add_image_size( 'db-team', 400, 533, true );
    add_image_size( 'db-featured', 1200, 675, true );
    add_image_size( 'db-thumb', 200, 200, true );
    add_image_size( 'db-square', 600, 600, true );
}
add_action( 'after_setup_theme', 'digitalbridge_add_image_sizes' );

/**
 * Register widget areas.
 */
function digitalbridge_widgets_init() {
    $widget_areas = array(
        array( 'id' => 'header-1', 'name' => 'Header', 'desc' => 'Widgets displayed in the header area.', 'class' => 'header-widget' ),
        array( 'id' => 'sidebar-1', 'name' => 'Sidebar', 'desc' => 'Default sidebar for posts and pages.', 'class' => 'sidebar-widget' ),
        array( 'id' => 'pre-footer-1', 'name' => 'Pre-Footer', 'desc' => 'Widgets displayed above the footer.', 'class' => 'pre-footer-widget' ),
        array( 'id' => 'footer-1', 'name' => 'Footer Column 1', 'desc' => 'First footer column.', 'class' => 'footer-widget' ),
        array( 'id' => 'footer-2', 'name' => 'Footer Column 2', 'desc' => 'Second footer column.', 'class' => 'footer-widget' ),
        array( 'id' => 'footer-3', 'name' => 'Footer Column 3', 'desc' => 'Third footer column.', 'class' => 'footer-widget' ),
        array( 'id' => 'footer-4', 'name' => 'Footer Column 4', 'desc' => 'Fourth footer column.', 'class' => 'footer-widget' ),
        array( 'id' => 'footer-bottom', 'name' => 'Footer Bottom', 'desc' => 'Widgets displayed in the footer bottom bar.', 'class' => 'footer-bottom-widget' ),
        array( 'id' => 'blog-sidebar', 'name' => 'Blog Sidebar', 'desc' => 'Sidebar for blog posts and archives.', 'class' => 'blog-widget' ),
    );

    foreach ( $widget_areas as $area ) {
        register_sidebar( array(
            'name'          => $area['name'],
            'id'            => $area['id'],
            'description'   => $area['desc'],
            'before_widget' => '<div class="widget ' . esc_attr( $area['class'] ) . '">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ) );
    }
}
add_action( 'widgets_init', 'digitalbridge_widgets_init' );
