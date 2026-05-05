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
	wp_enqueue_style( 'digitalbridge-child-style', get_stylesheet_uri(), array( 'digitalbridge-overrides' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'digitalbridge_child_enqueue_styles', 100 );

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
