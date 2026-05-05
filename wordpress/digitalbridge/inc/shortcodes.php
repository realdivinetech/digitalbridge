<?php
/**
 * Shortcode definitions for DigitalBridge theme sections.
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function digitalbridge_process_shortcode() {
    ob_start();
    get_template_part( 'template-parts/sections/process' );
    return ob_get_clean();
}
add_shortcode( 'digitalbridge_process', 'digitalbridge_process_shortcode' );

function digitalbridge_impact_shortcode() {
    ob_start();
    get_template_part( 'template-parts/sections/impact' );
    return ob_get_clean();
}
add_shortcode( 'digitalbridge_impact', 'digitalbridge_impact_shortcode' );

function digitalbridge_spotlight_shortcode() {
    ob_start();
    get_template_part( 'template-parts/sections/spotlight' );
    return ob_get_clean();
}
add_shortcode( 'digitalbridge_spotlight', 'digitalbridge_spotlight_shortcode' );

function digitalbridge_education_shift_shortcode() {
    ob_start();
    get_template_part( 'template-parts/sections/education-shift' );
    return ob_get_clean();
}
add_shortcode( 'digitalbridge_education_shift', 'digitalbridge_education_shift_shortcode' );

function digitalbridge_core_pillars_shortcode() {
    ob_start();
    get_template_part( 'template-parts/sections/core-pillars' );
    return ob_get_clean();
}
add_shortcode( 'digitalbridge_core_pillars', 'digitalbridge_core_pillars_shortcode' );

function digitalbridge_how_learning_shortcode() {
    ob_start();
    get_template_part( 'template-parts/sections/how-learning-works' );
    return ob_get_clean();
}
add_shortcode( 'digitalbridge_how_learning', 'digitalbridge_how_learning_shortcode' );

function digitalbridge_who_we_serve_shortcode() {
    ob_start();
    get_template_part( 'template-parts/sections/who-we-serve' );
    return ob_get_clean();
}
add_shortcode( 'digitalbridge_who_we_serve', 'digitalbridge_who_we_serve_shortcode' );
