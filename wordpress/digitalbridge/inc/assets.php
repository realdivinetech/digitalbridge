<?php
/**
 * Asset registration and enqueueing for DigitalBridge.
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Build a Google Fonts URL.
 *
 * @return string
 */
function digitalbridge_google_fonts_url() {
    $heading_font = get_theme_mod( 'digitalbridge_font_heading', 'Space Grotesk' );
    $body_font    = get_theme_mod( 'digitalbridge_font_body', 'Inter' );
    $mono_font    = get_theme_mod( 'digitalbridge_font_mono', 'JetBrains Mono' );

    $allowed_fonts = array(
        'Inter',
        'Space Grotesk',
        'Poppins',
        'Roboto',
        'Outfit',
        'DM Sans',
        'Plus Jakarta Sans',
        'Rubik',
        'Work Sans',
        'Epilogue',
        'Nunito',
        'Lato',
        'Montserrat',
        'Raleway',
        'Oswald',
        'Fira Sans',
        'Karla',
        'Syne',
        'Playfair Display',
        'Merriweather',
        'Crimson Text',
        'Libre Baskerville',
        'JetBrains Mono',
        'Clash Display',
        'Instrument Serif',
    );

    $fonts = array_unique( array( $heading_font, $body_font, $mono_font, 'Instrument Serif' ) );
    $font_families = array();

    foreach ( $fonts as $font ) {
        $clean_name = sanitize_text_field( trim( $font ) );
        if ( ! in_array( $clean_name, $allowed_fonts, true ) ) {
            continue;
        }

        $encoded_name = str_replace( ' ', '+', $clean_name );
        if ( in_array( $clean_name, array( 'Inter', 'Space Grotesk', 'Poppins', 'Roboto', 'Outfit', 'DM Sans', 'Plus Jakarta Sans', 'Rubik', 'Work Sans', 'Epilogue', 'Nunito', 'Lato', 'Montserrat', 'Raleway', 'Oswald', 'Fira Sans', 'Karla', 'Syne' ), true ) ) {
            $font_families[] = $encoded_name . ':wght@300;400;500;600;700;800;900';
        } else {
            $font_families[] = $encoded_name . ':ital,wght@0,400;0,700;1,400;1,700';
        }
    }

    $font_query = implode( '&family=', $font_families );

    return esc_url_raw( 'https://fonts.googleapis.com/css2?family=' . $font_query . '&display=swap' );
}

/**
 * Preconnect to font providers.
 */
function digitalbridge_font_preconnect() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'digitalbridge_font_preconnect', 1 );

/**
 * Enqueue frontend styles and scripts.
 */
function digitalbridge_enqueue_scripts() {
    /* Google Fonts */
    wp_enqueue_style( 'digitalbridge-google-fonts', digitalbridge_google_fonts_url(), array(), null );

    /* Main stylesheets */
    wp_enqueue_style( 'digitalbridge-style', DIGITALBRIDGE_URI . '/assets/css/style.css', array(), DIGITALBRIDGE_VERSION );
    wp_enqueue_style( 'digitalbridge-overrides', DIGITALBRIDGE_URI . '/assets/css/overrides.css', array( 'digitalbridge-style' ), DIGITALBRIDGE_VERSION . '-final' );
    wp_enqueue_style( 'digitalbridge-performance-fixes', DIGITALBRIDGE_URI . '/assets/css/performance-fixes.css', array( 'digitalbridge-overrides' ), DIGITALBRIDGE_VERSION . '-perf' );
    wp_enqueue_style( 'digitalbridge-sections-responsive', DIGITALBRIDGE_URI . '/assets/css/sections-responsive.css', array( 'digitalbridge-performance-fixes' ), DIGITALBRIDGE_VERSION . '-sect-resp' );
    wp_enqueue_style( 'digitalbridge-navbar-hero-spacing', DIGITALBRIDGE_URI . '/assets/css/navbar-hero-spacing.css', array( 'digitalbridge-sections-responsive' ), DIGITALBRIDGE_VERSION . '-navbar-hero' );

    /* Dynamic CSS from Customizer */
    wp_add_inline_style( 'digitalbridge-style', digitalbridge_generate_custom_css() );

    /* Core scripts */
    wp_enqueue_script( 'digitalbridge-navbar', DIGITALBRIDGE_URI . '/assets/js/navbar.js', array(), DIGITALBRIDGE_VERSION, true );
    wp_enqueue_script( 'digitalbridge-theme-toggle', DIGITALBRIDGE_URI . '/assets/js/theme-toggle.js', array(), DIGITALBRIDGE_VERSION, true );
    wp_enqueue_script( 'digitalbridge-scroll', DIGITALBRIDGE_URI . '/assets/js/scroll.js', array(), DIGITALBRIDGE_VERSION, true );
    wp_enqueue_script( 'digitalbridge-animations', DIGITALBRIDGE_URI . '/assets/js/animations.js', array(), DIGITALBRIDGE_VERSION, true );

    wp_localize_script( 'digitalbridge-animations', 'dbAnimationSettings', array(
        'enabled'   => get_theme_mod( 'digitalbridge_animations_enabled', true ),
        'speed'     => get_theme_mod( 'digitalbridge_animation_speed', '0.6' ),
        'threshold' => get_theme_mod( 'digitalbridge_animation_threshold', '0.1' ),
        'type'      => get_theme_mod( 'digitalbridge_animation_type', 'fade-in-up' ),
    ) );

    wp_localize_script( 'digitalbridge-navbar', 'dbNavStrings', array(
        'menuToggle' => esc_html__( 'Toggle menu', 'digitalbridge' ),
    ) );

    /* Conditional scripts */
    $post_id      = is_singular() ? get_queried_object_id() : 0;
    $post_content = $post_id ? get_post_field( 'post_content', $post_id ) : '';

    $has_testimonials    = has_shortcode( $post_content, 'digitalbridge_testimonials' ) || is_front_page() || is_page_template( array( 'page-about.php', 'page-services.php' ) );
    $has_stats           = has_shortcode( $post_content, 'digitalbridge_stats' ) || is_front_page() || is_page( 'about' );
    $has_contact         = has_shortcode( $post_content, 'digitalbridge_contact' ) || is_front_page() || is_page_template( 'page-contact.php' );
    $has_faq             = has_shortcode( $post_content, 'digitalbridge_faq' ) || is_page_template( 'page-contact.php' ) || is_post_type_archive( 'db_faq' );
    $has_resource_search = is_page_template( 'page-resources.php' ) || is_post_type_archive( 'db_resource' );
    $has_newsletter      = true;

    if ( $has_testimonials ) {
        wp_enqueue_script( 'digitalbridge-testimonials', DIGITALBRIDGE_URI . '/assets/js/testimonials.js', array(), DIGITALBRIDGE_VERSION, true );
    }
    if ( $has_stats ) {
        wp_enqueue_script( 'digitalbridge-stats-counter', DIGITALBRIDGE_URI . '/assets/js/stats-counter.js', array(), DIGITALBRIDGE_VERSION, true );
    }
    if ( $has_contact ) {
        wp_enqueue_script( 'digitalbridge-contact-form', DIGITALBRIDGE_URI . '/assets/js/contact-form.js', array(), DIGITALBRIDGE_VERSION, true );
        wp_localize_script( 'digitalbridge-contact-form', 'dbContactStrings', array(
            'success'   => esc_html__( 'Message sent successfully!', 'digitalbridge' ),
            'error'     => esc_html__( 'An error occurred. Please try again.', 'digitalbridge' ),
            'network'   => esc_html__( 'Network error. Please try again.', 'digitalbridge' ),
            'timeout'   => esc_html__( 'Request timed out. Please try again.', 'digitalbridge' ),
        ) );
    }
    if ( $has_resource_search ) {
        wp_enqueue_script( 'digitalbridge-resource-search', DIGITALBRIDGE_URI . '/assets/js/resource-search.js', array(), DIGITALBRIDGE_VERSION, true );
        wp_localize_script( 'digitalbridge-resource-search', 'dbResourceStrings', array(
            'noResults' => esc_html__( 'No resources found.', 'digitalbridge' ),
            'searching' => esc_html__( 'Searching...', 'digitalbridge' ),
        ) );
    }
    if ( $has_faq ) {
        wp_enqueue_script( 'digitalbridge-faq', DIGITALBRIDGE_URI . '/assets/js/faq.js', array(), DIGITALBRIDGE_VERSION, true );
    }
    if ( $has_newsletter ) {
        wp_enqueue_script( 'digitalbridge-newsletter', DIGITALBRIDGE_URI . '/assets/js/newsletter.js', array(), DIGITALBRIDGE_VERSION, true );
        wp_localize_script( 'digitalbridge-newsletter', 'dbNewsletterStrings', array(
            'success'   => esc_html__( 'Successfully subscribed!', 'digitalbridge' ),
            'error'     => esc_html__( 'An error occurred. Please try again.', 'digitalbridge' ),
            'network'   => esc_html__( 'Network error. Please try again.', 'digitalbridge' ),
            'timeout'   => esc_html__( 'Request timed out. Please try again.', 'digitalbridge' ),
        ) );
    }

    $js_deps = array(
        'digitalbridge-navbar',
        'digitalbridge-theme-toggle',
        'digitalbridge-scroll',
        'digitalbridge-animations',
    );
    if ( $has_testimonials ) {
        $js_deps[] = 'digitalbridge-testimonials';
    }
    if ( $has_stats ) {
        $js_deps[] = 'digitalbridge-stats-counter';
    }
    if ( $has_contact ) {
        $js_deps[] = 'digitalbridge-contact-form';
    }
    if ( $has_resource_search ) {
        $js_deps[] = 'digitalbridge-resource-search';
    }
    if ( $has_faq ) {
        $js_deps[] = 'digitalbridge-faq';
    }
    if ( $has_newsletter ) {
        $js_deps[] = 'digitalbridge-newsletter';
    }

    wp_enqueue_script( 'digitalbridge-main', DIGITALBRIDGE_URI . '/assets/js/main.js', $js_deps, DIGITALBRIDGE_VERSION, true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'digitalbridge_enqueue_scripts' );

/**
 * Output custom CSS from the theme options.
 */
function digitalbridge_output_custom_css() {
    $theme_options = get_option( 'dbcore_theme_options', array() );
    $custom_css    = $theme_options['custom_css'] ?? '';

    if ( ! empty( $custom_css ) ) {
        $clean_css = wp_strip_all_tags( $custom_css );
        $clean_css = preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $clean_css );
        $clean_css = preg_replace( '/url\s*\(\s*["\']?\s*javascript:/i', 'url(disabled:', $clean_css );
        $clean_css = preg_replace( '/expression\s*\(/i', '', $clean_css );
        wp_add_inline_style( 'digitalbridge-style', $clean_css );
    }
}
add_action( 'wp_enqueue_scripts', 'digitalbridge_output_custom_css', 20 );
