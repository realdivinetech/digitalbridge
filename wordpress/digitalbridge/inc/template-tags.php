<?php
/**
 * Template Tags
 *
 * @package DigitalBridge
 */

if ( ! function_exists( 'digitalbridge_posted_on' ) ) :
	function digitalbridge_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		$time_string = sprintf( $time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);
		echo '<span class="posted-on">' . $time_string . '</span>';
	}
endif;

if ( ! function_exists( 'digitalbridge_posted_by' ) ) :
	function digitalbridge_posted_by() {
		echo '<span class="byline"><span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span></span>';
	}
endif;

if ( ! function_exists( 'digitalbridge_entry_footer' ) ) :
	function digitalbridge_entry_footer() {
		if ( 'post' === get_post_type() ) {
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'digitalbridge' ) );
			if ( $tags_list ) {
				echo '<span class="tags-links">' . $tags_list . '</span>';
			}
		}
	}
endif;

if ( ! function_exists( 'digitalbridge_post_thumbnail' ) ) :
	function digitalbridge_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}
		if ( is_singular() ) :
			?>
			<div class="post-thumbnail"><?php the_post_thumbnail( 'db-featured' ); ?></div>
			<?php
		else :
			?>
			<div class="post-thumbnail"><?php the_post_thumbnail( 'db-card' ); ?></div>
			<?php
		endif;
	}
endif;
