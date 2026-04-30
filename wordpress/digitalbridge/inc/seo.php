<?php
/**
 * SEO Optimization for DigitalBridge Theme
 *
 * Handles schema markup, breadcrumbs, canonical tags,
 * and SEO plugin compatibility (Yoast, Rank Math, AIOSEO).
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================
   Schema Markup (JSON-LD)
   ============================================================ */

function digitalbridge_output_schema() {
	if ( is_admin() || is_404() || ! digitalbridge_should_output_schema() ) {
		return;
	}

	$schema = array();

	/* Organization Schema */
	$schema[] = digitalbridge_get_organization_schema();

	/* Website Schema */
	$schema[] = digitalbridge_get_website_schema();

	/* Page-specific schema */
	if ( is_front_page() ) {
		$schema[] = digitalbridge_get_homepage_schema();
	} elseif ( is_singular() ) {
		$schema[] = digitalbridge_get_article_schema();
	} elseif ( is_archive() ) {
		$schema[] = digitalbridge_get_collection_schema();
	} elseif ( is_search() ) {
		$schema[] = digitalbridge_get_search_schema();
	}

	/* Filter and output */
	$schema = apply_filters( 'digitalbridge_schema', array_filter( $schema ) );

	if ( ! empty( $schema ) ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'digitalbridge_output_schema', 1 );

function digitalbridge_get_organization_schema() {
	$logo_id = get_theme_mod( 'custom_logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : get_template_directory_uri() . '/assets/images/logo.png';
	$same_as = array_filter( array(
		get_theme_mod( 'digitalbridge_social_facebook', '' ),
		get_theme_mod( 'digitalbridge_social_twitter', '' ),
		get_theme_mod( 'digitalbridge_social_linkedin', '' ),
		get_theme_mod( 'digitalbridge_social_instagram', '' ),
	) );

	return array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'url'         => home_url( '/' ),
		'logo'        => $logo_url,
		'sameAs'      => $same_as ?: array(),
		'contactPoint' => array(
			array(
				'@type'     => 'ContactPoint',
				'telephone' => get_theme_mod( 'digitalbridge_contact_phone', '' ),
				'email'     => get_theme_mod( 'digitalbridge_contact_email', get_option( 'admin_email' ) ),
				'contactType' => 'customer service',
			),
		),
	);
}

function digitalbridge_get_website_schema() {
	return array(
		'@context'    => 'https://schema.org',
		'@type'       => 'WebSite',
		'name'        => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'url'         => home_url( '/' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => home_url( '/?s={search_term_string}' ),
			'query-input' => 'required name=search_term_string',
		),
	);
}

function digitalbridge_get_homepage_schema() {
	return array(
		'@context'    => 'https://schema.org',
		'@type'       => 'WebPage',
		'name'        => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'url'         => home_url( '/' ),
		'isPartOf'    => array( '@id' => home_url( '/#website' ) ),
	);
}

function digitalbridge_get_article_schema() {
	global $post;
	if ( ! $post ) {
		return null;
	}

	$author_id = $post->post_author;
	$author_name = get_the_author_meta( 'display_name', $author_id );
	$author_url = get_author_posts_url( $author_id );

	$schema = array(
		'@context'       => 'https://schema.org',
		'@type'          => is_page() ? 'WebPage' : 'Article',
		'headline'       => get_the_title(),
		'description'    => get_the_excerpt(),
		'url'            => get_permalink(),
		'datePublished'  => get_the_date( 'c' ),
		'dateModified'   => get_the_modified_date( 'c' ),
		'author'         => array(
			'@type' => 'Person',
			'name'  => $author_name,
			'url'   => $author_url,
		),
		'publisher'      => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'logo'  => array(
				'@type' => 'ImageObject',
				'url'   => wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ),
			),
		),
	);

	if ( has_post_thumbnail() ) {
		$schema['image'] = array(
			'@type'    => 'ImageObject',
			'url'      => get_the_post_thumbnail_url( $post->ID, 'large' ),
			'width'    => '1200',
			'height'   => '630',
		);
	}

	if ( is_single() ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$schema['articleSection'] = wp_list_pluck( $cats, 'name' );
		}
	}

	return $schema;
}

function digitalbridge_get_collection_schema() {
	return array(
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => wp_strip_all_tags( get_the_archive_title() ),
		'description' => get_the_archive_description(),
		'url'         => get_post_type_archive_link( get_query_var( 'post_type' ) ) ?: home_url( add_query_arg( array() ) ),
	);
}

function digitalbridge_get_search_schema() {
	return array(
		'@context'    => 'https://schema.org',
		'@type'       => 'SearchResultsPage',
		'name'        => sprintf( __( 'Search results for "%s"', 'digitalbridge' ), get_search_query() ),
		'url'         => home_url( '/?s=' . get_search_query() ),
	);
}

/* ============================================================
   Breadcrumbs with Schema Support
   ============================================================ */

function digitalbridge_get_breadcrumbs() {
	if ( is_front_page() ) {
		return '';
	}

	$breadcrumbs = array();
	$home = array(
		'label' => __( 'Home', 'digitalbridge' ),
		'url'   => home_url( '/' ),
	);

	if ( is_home() && ! is_front_page() ) {
		$breadcrumbs[] = $home;
		$breadcrumbs[] = array(
			'label' => get_the_title( get_option( 'page_for_posts' ) ),
			'url'   => get_permalink( get_option( 'page_for_posts' ) ),
		);
	} elseif ( is_singular() ) {
		$breadcrumbs[] = $home;
		$post = get_post();

		if ( 'post' === $post->post_type ) {
			$cats = get_the_category();
			if ( ! empty( $cats ) ) {
				$cat = $cats[0];
				$breadcrumbs[] = array(
					'label' => $cat->name,
					'url'   => get_category_link( $cat->term_id ),
				);
			}
		} elseif ( 'page' !== $post->post_type ) {
			$post_type = get_post_type_object( $post->post_type );
			if ( $post_type ) {
				$breadcrumbs[] = array(
					'label' => $post_type->labels->name,
					'url'   => get_post_type_archive_link( $post->post_type ),
				);
			}
		} else {
			/* Page hierarchy */
			$ancestors = get_post_ancestors( $post->ID );
			foreach ( array_reverse( $ancestors ) as $ancestor ) {
				$breadcrumbs[] = array(
					'label' => get_the_title( $ancestor ),
					'url'   => get_permalink( $ancestor ),
				);
			}
		}

		$breadcrumbs[] = array(
			'label' => get_the_title(),
			'url'   => false,
		);
	} elseif ( is_archive() ) {
		$breadcrumbs[] = $home;
		$breadcrumbs[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => false,
		);
	} elseif ( is_search() ) {
		$breadcrumbs[] = $home;
		$breadcrumbs[] = array(
			'label' => sprintf( __( 'Search results for "%s"', 'digitalbridge' ), get_search_query() ),
			'url'   => false,
		);
	} elseif ( is_404() ) {
		$breadcrumbs[] = $home;
		$breadcrumbs[] = array(
			'label' => __( 'Page Not Found', 'digitalbridge' ),
			'url'   => false,
		);
	}

	if ( empty( $breadcrumbs ) ) {
		return '';
	}

	$output = '<nav class="db-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'digitalbridge' ) . '">';
	$output .= '<ol class="db-breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">';

	$count = count( $breadcrumbs );
	foreach ( $breadcrumbs as $i => $crumb ) {
		$position = $i + 1;
		$is_last = ( $i === $count - 1 );
		$cls = 'db-breadcrumbs__item' . ( $is_last ? ' db-breadcrumbs__item--current' : '' );

		$output .= '<li class="' . esc_attr( $cls ) . '" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';

		if ( $crumb['url'] && ! $is_last ) {
			$output .= '<a href="' . esc_url( $crumb['url'] ) . '" itemprop="item"><span itemprop="name">' . esc_html( $crumb['label'] ) . '</span></a>';
		} else {
			$output .= '<span itemprop="name">' . esc_html( $crumb['label'] ) . '</span>';
		}

		$output .= '<meta itemprop="position" content="' . esc_attr( $position ) . '">';
		$output .= '</li>';
	}

	$output .= '</ol></nav>';

	return $output;
}

function digitalbridge_output_breadcrumbs() {
	echo digitalbridge_get_breadcrumbs();
}

/* ============================================================
   SEO Plugin Compatibility Layer
   ============================================================ */

/* Yoast SEO Compatibility */
function digitalbridge_yoast_seo_breadcrumbs() {
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<nav class="db-breadcrumbs db-breadcrumbs--yoast" aria-label="Breadcrumbs">', '</nav>' );
		return true;
	}
	return false;
}

/* Rank Math Compatibility */
function digitalbridge_rank_math_breadcrumbs() {
	if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
		echo '<nav class="db-breadcrumbs db-breadcrumbs--rank-math" aria-label="Breadcrumbs">';
		rank_math_the_breadcrumbs();
		echo '</nav>';
		return true;
	}
	return false;
}

/* AIOSEO Compatibility */
function digitalbridge_aioseo_breadcrumbs() {
	if ( function_exists( 'aioseo_breadcrumbs' ) ) {
		echo '<nav class="db-breadcrumbs db-breadcrumbs--aioseo" aria-label="Breadcrumbs">';
		aioseo_breadcrumbs();
		echo '</nav>';
		return true;
	}
	return false;
}

/* Unified breadcrumbs output (checks plugins first, then fallback) */
function digitalbridge_the_breadcrumbs() {
	if ( digitalbridge_yoast_seo_breadcrumbs() ) {
		return;
	}
	if ( digitalbridge_rank_math_breadcrumbs() ) {
		return;
	}
	if ( digitalbridge_aioseo_breadcrumbs() ) {
		return;
	}
	digitalbridge_output_breadcrumbs();
}

/* Disable theme schema if SEO plugin is active to avoid duplication */
function digitalbridge_should_output_schema() {
	if ( defined( 'WPSEO_VERSION' ) ) {
		return false; /* Yoast is active */
	}
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return false; /* Rank Math is active */
	}
	if ( defined( 'AIOSEO_VERSION' ) ) {
		return false; /* AIOSEO is active */
	}
	return true;
}

/* ============================================================
   Canonical URL Support
   ============================================================ */

function digitalbridge_output_canonical() {
	if ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_archive() || is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_query_var( 'post_type' ) ) ?: home_url( add_query_arg( array() ) );
	} elseif ( is_home() ) {
		$url = get_permalink( get_option( 'page_for_posts' ) );
	} elseif ( is_search() ) {
		$url = home_url( '/?s=' . urlencode( get_search_query() ) );
	} else {
		$url = home_url( add_query_arg( array() ) );
	}

	$url = apply_filters( 'digitalbridge_canonical_url', $url );

	if ( $url ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}

/* Only output canonical if SEO plugin isn't handling it */
function digitalbridge_maybe_output_canonical() {
	if ( ! digitalbridge_should_output_schema() ) {
		return; /* SEO plugins handle canonical */
	}
	digitalbridge_output_canonical();
}
add_action( 'wp_head', 'digitalbridge_maybe_output_canonical', 2 );

/* ============================================================
   Meta Robots Support
   ============================================================ */

function digitalbridge_output_meta_robots() {
	if ( ! digitalbridge_should_output_schema() ) {
		return; /* SEO plugins handle robots */
	}

	$robots = array( 'index', 'follow' );

	if ( is_404() || is_search() ) {
		$robots = array( 'noindex', 'follow' );
	}

	if ( is_archive() && ! is_category() && ! is_tag() && ! is_author() && ! is_date() ) {
		/* CPT archives - check if they should be indexed */
		$post_type = get_query_var( 'post_type' );
		$post_type_obj = get_post_type_object( $post_type );
		if ( $post_type_obj && empty( $post_type_obj->public ) ) {
			$robots = array( 'noindex', 'follow' );
		}
	}

	$robots = apply_filters( 'digitalbridge_meta_robots', $robots );

	if ( ! empty( $robots ) ) {
		echo '<meta name="robots" content="' . esc_attr( implode( ', ', $robots ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'digitalbridge_output_meta_robots', 3 );

/* ============================================================
   Image SEO: Auto-generate alt text from title if missing
   ============================================================ */

function digitalbridge_image_alt_fallback( $html, $attachment_id, $attachment, $size, $attr ) {
	if ( isset( $attr['alt'] ) && ! empty( $attr['alt'] ) ) {
		return $html;
	}

	$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );

	if ( empty( $alt ) ) {
		$alt = get_the_title( $attachment_id );
	}

	if ( empty( $alt ) ) {
		$alt = get_bloginfo( 'name' );
	}

	$html = str_replace( 'alt=""', 'alt="' . esc_attr( wp_strip_all_tags( $alt ) ) . '"', $html );

	return $html;
}
add_filter( 'wp_get_attachment_image', 'digitalbridge_image_alt_fallback', 10, 5 );

/* ============================================================
   SEO: Enhance excerpt for search engines
   ============================================================ */

function digitalbridge_enhance_excerpt( $excerpt ) {
	if ( is_admin() || is_feed() ) {
		return $excerpt;
	}

	if ( has_excerpt() ) {
		return $excerpt;
	}

	/* Generate better auto-excerpt for SEO */
	global $post;
	if ( $post && $post->post_content ) {
		$content = wp_strip_all_tags( $post->post_content );
		$content = preg_replace( '/\[[^\]]+\]/', '', $content ); /* Remove shortcodes */
		$excerpt_length = apply_filters( 'excerpt_length', 30 );
		return wp_trim_words( $content, $excerpt_length );
	}

	return $excerpt;
}
add_filter( 'get_the_excerpt', 'digitalbridge_enhance_excerpt', 10, 1 );

/* ============================================================
   SEO: Add rel="nofollow" to external links (optional)
   ============================================================ */
function digitalbridge_nofollow_external_links( $content ) {
	if ( is_admin() ) {
		return $content;
	}

	$site_url    = home_url();
	$escaped_url = preg_quote( $site_url, '/' );
	$pattern     = '/<a\s+([^>]*?)href=["\']((?!' . $escaped_url . ').*?)["\']([^>]*?)>/i';

	$content = preg_replace_callback(
		$pattern,
		function( $matches ) {
			$attrs = $matches[1];
			$url   = $matches[2];
			$rest  = $matches[3];

			if ( strpos( $url, '#' ) === 0 || strpos( $url, 'mailto:' ) === 0 || strpos( $url, 'tel:' ) === 0 ) {
				return $matches[0];
			}

			if ( strpos( $attrs, 'rel=' ) === false ) {
				$attrs .= ' rel="nofollow noopener noreferrer"';
			} else {
				$attrs = preg_replace( '/rel=["\'](.*?)["\']/', 'rel="$1 nofollow noopener noreferrer"', $attrs );
			}

			return '<a ' . $attrs . ' href="' . $url . '"' . $rest . '>';
		},
		$content
	);

	return $content;
}
/* Uncomment to enable: add_filter( 'the_content', 'digitalbridge_nofollow_external_links', 99 ); */
