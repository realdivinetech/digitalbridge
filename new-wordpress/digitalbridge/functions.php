<?php
/**
 * DigitalBridge functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package DigitalBridge
 * @since 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIGITALBRIDGE_VERSION', '2.3.0' );
define( 'DIGITALBRIDGE_DIR', get_template_directory() );
define( 'DIGITALBRIDGE_URI', get_template_directory_uri() );

/* Performance: Increase memory limit for complex layouts */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	// Skip for CLI
} else {
	if ( (int) @ini_get( 'memory_limit' ) < 256 ) {
		@ini_set( 'memory_limit', '256M' );
	}
}

/* ============================================================
   Theme Setup
   ============================================================ */
require DIGITALBRIDGE_DIR . '/inc/theme-setup.php';

/* ============================================================
   Security Headers & Cache Control
   ============================================================ */
function digitalbridge_send_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );

	if ( ! is_user_logged_in() ) {
		if ( is_search() ) {
			header( 'Cache-Control: no-cache, must-revalidate' );
		} elseif ( is_singular() || is_front_page() ) {
			header( 'Cache-Control: public, max-age=3600, must-revalidate' );
		} elseif ( is_archive() || is_home() ) {
			header( 'Cache-Control: public, max-age=1800, must-revalidate' );
		} else {
			header( 'Cache-Control: no-cache, must-revalidate' );
		}
	}
}
add_action( 'send_headers', 'digitalbridge_send_headers' );

/* ============================================================
   Styles & Scripts
   ============================================================ */
require DIGITALBRIDGE_DIR . '/inc/assets.php';

/* ============================================================
   Generate Dynamic CSS from Customizer Settings
   ============================================================ */
require DIGITALBRIDGE_DIR . '/inc/customizer-css.php';
require DIGITALBRIDGE_DIR . '/inc/filters.php';
require DIGITALBRIDGE_DIR . '/inc/shortcodes.php';

/* ============================================================
   Include Required Files
   ============================================================ */
require DIGITALBRIDGE_DIR . '/inc/customizer.php';
require DIGITALBRIDGE_DIR . '/inc/template-functions.php';
require DIGITALBRIDGE_DIR . '/inc/template-tags.php';
require DIGITALBRIDGE_DIR . '/inc/elementor-compatibility.php';
require DIGITALBRIDGE_DIR . '/inc/block-patterns.php';
require DIGITALBRIDGE_DIR . '/inc/seo.php';

/* ============================================================
   Excerpt Length & More
   ============================================================ */
function digitalbridge_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'digitalbridge_excerpt_length', 999 );

function digitalbridge_excerpt_more( $more ) {
	return '';
}
add_filter( 'excerpt_more', 'digitalbridge_excerpt_more' );

/* ============================================================
   Disable Emoji Scripts (we use clean design)
   ============================================================ */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );



/* ============================================================
   SEO Meta Tags (Open Graph, Twitter Cards)
   ============================================================ */

// Ensure the admin bar is visible for administrators
add_filter( 'show_admin_bar', function( $show ) {
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}
	return $show;
}, 99 );

// Force Elementor to register assets on the front page to ensure 'Edit with Elementor' button appears
add_action( 'wp_enqueue_scripts', function() {
	if ( is_front_page() && did_action( 'elementor/loaded' ) ) {
		if ( ! \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) {
			// This helps the admin bar link appear even before the page is 'converted' to Elementor
			\Elementor\Plugin::$instance->frontend->enqueue_styles();
		}
	}
}, 10 );


/**
 * Custom KSES for Post Titles/Headings
 * Allows basic styling tags and the 'style' attribute for inline colors.
 */
function digitalbridge_kses_post( $content ) {
	$allowed_html = wp_kses_allowed_html( 'post' );
	
	// Allow 'style' attribute on span, b, i, strong, em, br
	$style_allowed_tags = array( 'span', 'b', 'i', 'strong', 'em', 'br' );
	foreach ( $style_allowed_tags as $tag ) {
		if ( isset( $allowed_html[ $tag ] ) ) {
			$allowed_html[ $tag ]['style'] = true;
			$allowed_html[ $tag ]['class'] = true;
		} else {
			$allowed_html[ $tag ] = array(
				'style' => true,
				'class' => true,
			);
		}
	}
	
	return wp_kses( $content, $allowed_html );
}

function digitalbridge_output_seo_meta() {
	if ( is_admin() ) return;

	$og_type    = 'website';
	$og_title   = get_bloginfo( 'name' );
	$og_desc    = get_bloginfo( 'description' );
	$og_url     = home_url( '/' );
	$og_image   = get_theme_mod( 'digitalbridge_og_default_image', '' );
	$site_name  = get_bloginfo( 'name' );

	if ( is_singular() ) {
		global $post;
		$og_type  = 'article';
		$og_title = get_the_title( $post );
		$og_desc  = wp_trim_words( get_the_excerpt( $post ), 30 );
		$og_url   = get_permalink( $post );

		if ( has_post_thumbnail( $post ) ) {
			$og_image = get_the_post_thumbnail_url( $post, 'large' );
		}
	} elseif ( is_archive() || is_search() ) {
		$og_title = wp_get_document_title();
		$og_desc  = is_category() ? category_description() : wp_trim_words( get_the_archive_description(), 30 );
	}

	$og_image = $og_image ?: get_theme_mod( 'digitalbridge_og_default_image', '' );
	if ( ! $og_image ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$og_image = wp_get_attachment_image_url( $logo_id, 'large' );
		}
	}

	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $og_desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $og_url ) . '">' . "\n";
	if ( $og_image ) {
		echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
		echo '<meta property="og:image:width" content="1200">' . "\n";
		echo '<meta property="og:image:height" content="630">' . "\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $og_title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $og_desc ) . '">' . "\n";
	if ( $og_image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'digitalbridge_output_seo_meta', 5 );

function digitalbridge_services_shortcode() {
	ob_start();
	get_template_part( 'template-parts/sections/services' );
	return ob_get_clean();
}
add_shortcode( 'digitalbridge_services', 'digitalbridge_services_shortcode' );

function digitalbridge_partnership_shortcode() {
	ob_start();
	get_template_part( 'template-parts/sections/partnership' );
	return ob_get_clean();
}
add_shortcode( 'digitalbridge_partnership', 'digitalbridge_partnership_shortcode' );
