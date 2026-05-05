<?php
/**
 * Theme filters for DigitalBridge.
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Remove testimonial section from front page content when rendering the homepage.
 *
 * @param string $content The rendered post content.
 * @return string
 */
function digitalbridge_filter_homepage_content( $content ) {
    if ( is_front_page() ) {
        $content = str_replace( '[digitalbridge_testimonials]', '', $content );
    }
    return $content;
}
add_filter( 'the_content', 'digitalbridge_filter_homepage_content', 9 );

/**
 * Add admin customizer styles for theme controls.
 */
function digitalbridge_admin_custom_styles() {
    echo '<style>
        #customize-controls .control-section-digitalbridge_colors .accordion-section-title { background: #EE6C4D; color: #fff; }
        #customize-controls .control-section-digitalbridge_colors .accordion-section-title:hover { background: #d45a3d; }
        #customize-controls .control-section-digitalbridge_typography .accordion-section-title { background: #293241; color: #fff; }
        #customize-controls .control-section-digitalbridge_fonts .accordion-section-title { background: #293241; color: #fff; }
        #customize-controls .control-section-digitalbridge_layout .accordion-section-title { background: #293241; color: #fff; }
        #customize-controls .control-section-digitalbridge_header .accordion-section-title { background: #0D0D0D; color: #fff; }
        #customize-controls .control-section-digitalbridge_footer_settings .accordion-section-title { background: #0D0D0D; color: #fff; }
    </style>';
}
add_action( 'customize_controls_print_styles', 'digitalbridge_admin_custom_styles' );

/**
 * Cached WP_Query helper for repeated section queries.
 *
 * @param string $cache_key Cache key for the query.
 * @param array  $query_args Args passed to WP_Query.
 * @param int    $ttl       Cache TTL in seconds.
 * @return array
 */
function digitalbridge_cached_query( $cache_key, $query_args, $ttl = HOUR_IN_SECONDS ) {
    $cached = get_transient( 'db_query_' . $cache_key );
    if ( false !== $cached && ! is_customize_preview() ) {
        return $cached;
    }

    $query = new WP_Query( $query_args );
    $posts = array();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $posts[] = array(
                'ID'            => get_the_ID(),
                'title'         => get_the_title(),
                'permalink'     => get_permalink(),
                'excerpt'       => get_the_excerpt(),
                'thumbnail_url' => get_the_post_thumbnail_url( get_the_ID(), 'db-card' ),
                'thumbnail'     => has_post_thumbnail() ? get_the_post_thumbnail( get_the_ID(), 'db-card', array( 'loading' => 'lazy' ) ) : '',
                'date'          => get_the_date( 'F j, Y' ),
                'categories'    => get_the_category(),
                'meta'          => get_post_meta( get_the_ID() ),
            );
        }
        wp_reset_postdata();
    }

    set_transient( 'db_query_' . $cache_key, $posts, $ttl );
    return $posts;
}

/**
 * Invalidate theme query caches on post changes.
 *
 * @param int $post_id Post ID being saved or deleted.
 */
function digitalbridge_invalidate_query_cache( $post_id ) {
    if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
        return;
    }

    $known_keys = array(
        'blog_preview',
        'featured_books',
        'services',
        'testimonials',
        'stats',
        'case_studies',
        'faq',
        'offices',
        'process',
        'features',
        'team',
        'roadmap',
        'resources',
    );

    foreach ( $known_keys as $key ) {
        delete_transient( 'db_query_' . $key );
    }
    delete_transient( 'dbcore_manifest_preview' );
}
add_action( 'save_post', 'digitalbridge_invalidate_query_cache' );
add_action( 'delete_post', 'digitalbridge_invalidate_query_cache' );
add_action( 'switch_theme', 'digitalbridge_invalidate_query_cache' );
