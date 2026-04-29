<?php
/**
 * Register all shortcodes
 *
 * @package DigitalBridge Core
 */
class DBCORE_Shortcodes {

	public static function register_all() {
		$shortcodes = array(
			'digitalbridge_hero',
			'digitalbridge_about',
			'digitalbridge_services',
			'digitalbridge_stats',
			'digitalbridge_testimonials',
			'digitalbridge_contact',
			'digitalbridge_process',
			'digitalbridge_why_choose_us',
			'digitalbridge_blog_preview',
			'digitalbridge_books',
			'digitalbridge_partnership',
			'digitalbridge_ecosystem',
			'digitalbridge_case_studies',
			'digitalbridge_resources_cta',
			'digitalbridge_faq',
			'digitalbridge_offices',
			'digitalbridge_newsletter',
			'digitalbridge_page_header',
		);

		foreach ( $shortcodes as $tag ) {
			add_shortcode( $tag, array( __CLASS__, $tag ) );
		}
	}

	public static function digitalbridge_hero( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/hero' );
		return ob_get_clean();
	}

	public static function digitalbridge_about( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/about' );
		return ob_get_clean();
	}

	public static function digitalbridge_services( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/services' );
		return ob_get_clean();
	}

	public static function digitalbridge_stats( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/stats' );
		return ob_get_clean();
	}

	public static function digitalbridge_testimonials( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/testimonials' );
		return ob_get_clean();
	}

	public static function digitalbridge_contact( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/contact' );
		return ob_get_clean();
	}

	public static function digitalbridge_process( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/process' );
		return ob_get_clean();
	}

	public static function digitalbridge_why_choose_us( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/why-choose-us' );
		return ob_get_clean();
	}

	public static function digitalbridge_blog_preview( $atts ) {
		$atts = shortcode_atts( array( 'count' => '3' ), $atts );
		ob_start();
		get_template_part( 'template-parts/sections/blog-preview', null, array( 'count' => absint( $atts['count'] ) ) );
		return ob_get_clean();
	}

	public static function digitalbridge_books( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/featured-books' );
		return ob_get_clean();
	}

	public static function digitalbridge_partnership( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/partnership' );
		return ob_get_clean();
	}

	public static function digitalbridge_ecosystem( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/ecosystem' );
		return ob_get_clean();
	}

	public static function digitalbridge_case_studies( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/case-studies' );
		return ob_get_clean();
	}

	public static function digitalbridge_resources_cta( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/resources-cta' );
		return ob_get_clean();
	}

	public static function digitalbridge_faq( $atts ) {
		ob_start();
		?>
		<section class="db-faq"><div class="db-container">
			<div class="db-faq__list">
				<?php
				$faqs = new WP_Query( array( 'post_type' => 'db_faq', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
				$j = 0;
				if ( $faqs->have_posts() ) :
					while ( $faqs->have_posts() ) : $faqs->the_post();
						$answer = get_post_meta( get_the_ID(), '_db_faq_answer', true );
						if ( empty( $answer ) ) {
							$answer = get_the_excerpt();
						}
						if ( function_exists( 'digitalbridge_render_faq_item' ) ) {
							digitalbridge_render_faq_item( get_the_title(), $answer, 0 === $j );
						}
						$j++;
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div></section>
		<?php
		return ob_get_clean();
	}

	public static function digitalbridge_offices( $atts ) {
		ob_start();
		?>
		<section class="db-offices"><div class="db-container">
			<div class="db-offices__grid">
				<?php
				$offices = new WP_Query( array( 'post_type' => 'db_office', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
				if ( $offices->have_posts() ) :
					while ( $offices->have_posts() ) : $offices->the_post();
						$region  = get_post_meta( get_the_ID(), '_db_office_region', true );
						$address = get_post_meta( get_the_ID(), '_db_office_address', true );
						$email   = get_post_meta( get_the_ID(), '_db_office_email', true );
						$image   = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'db-card' ) : '';
						if ( function_exists( 'digitalbridge_render_office_card' ) ) {
							digitalbridge_render_office_card( get_the_title(), $region, $address, $email, $image );
						}
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div></section>
		<?php
		return ob_get_clean();
	}

	public static function digitalbridge_newsletter( $atts ) {
		ob_start();
		get_template_part( 'template-parts/sections/newsletter' );
		return ob_get_clean();
	}

	public static function digitalbridge_page_header( $atts ) {
		$atts = shortcode_atts( array(
			'caption'  => '',
			'title'    => '',
			'subtitle' => '',
		), $atts );
		ob_start();
		get_template_part( 'template-parts/global/page-header', null, $atts );
		return ob_get_clean();
	}
}
