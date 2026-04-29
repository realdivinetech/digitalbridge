<?php
/**
 * DigitalBridge Child Theme functions
 *
 * Add your custom functions below. The parent theme's functions
 * load first, so you can safely override pluggable functions.
 *
 * @package DigitalBridge Child
 */

function digitalbridge_child_enqueue_styles() {
	wp_enqueue_style( 'digitalbridge-parent-style', get_template_directory_uri() . '/assets/css/style.css', array(), wp_get_theme( 'digitalbridge' )->get( 'Version' ) );
	wp_enqueue_style( 'digitalbridge-child-style', get_stylesheet_directory_uri() . '/style.css', array( 'digitalbridge-parent-style' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'digitalbridge_child_enqueue_styles', 20 );

/* ============================================================
   CUSTOM OVERRIDES
   Add your custom CSS below via wp_add_inline_style,
   or override template parts by copying them from the parent
   theme into the same relative path in this child theme.
   ============================================================ */

/* Example — custom primary color override:
add_action( 'wp_head', function() { ?>
<style>:root { --color-primary: #FF5722; }</style>
<?php } ); */
