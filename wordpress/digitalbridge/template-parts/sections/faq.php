<?php
/**
 * FAQ Section Template Part
 *
 * @package DigitalBridge
 */

$label = isset($args['label']) ? $args['label'] : __( 'Inquiries', 'digitalbridge' );
$title = isset($args['title']) ? $args['title'] : __( 'Frequently Asked', 'digitalbridge' ) . ' <span class="db-accent">' . __( 'Questions.', 'digitalbridge' ) . '</span>';
$subtitle = isset($args['subtitle']) ? $args['subtitle'] : __( 'Quick answers to common inquiries about our services, technology, and collaboration models.', 'digitalbridge' );
?>
<section class="db-faq">
	<div class="db-container">
		<div class="db-faq__grid">
			<div class="db-faq__text">
				<div class="db-faq__header animate-on-scroll animate-fade-in-left">
					<span class="caption-mono"><?php echo esc_html( $label ); ?></span>
					<h2 class="db-faq__title"><?php echo wp_kses_post( $title ); ?></h2>
					<p class="db-faq__subtitle"><?php echo esc_html( $subtitle ); ?></p>
				</div>

				<div class="db-faq__list">
					<?php
					$faqs = new WP_Query( array( 'post_type' => 'db_faq', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
					$default_faqs = array(
						array( 'q' => __( 'What types of educational institutions do you work with?', 'digitalbridge' ), 'a' => __( 'We partner with K-12 schools, higher education institutions, and governmental education ministries to create scalable digital and physical publishing solutions.', 'digitalbridge' ) ),
						array( 'q' => __( 'Do you offer custom curriculum development?', 'digitalbridge' ), 'a' => __( 'Yes, our team of experts works closely with partners to develop research-backed, localized curriculum materials that align with specific national and regional standards.', 'digitalbridge' ) ),
						array( 'q' => __( 'How does the DigitalBridge-Afrinoverse partnership work?', 'digitalbridge' ), 'a' => __( 'DigitalBridge is the specialized publishing arm within the broader Afrinoverse Ecosystem, leveraging integrated digital infrastructure to ensure educational content is accessible across multiple platforms.', 'digitalbridge' ) ),
						array( 'q' => __( 'How long does a typical publishing project take?', 'digitalbridge' ), 'a' => __( 'Timelines vary depending on complexity. A standard textbook project ranges from 3-6 months, while digital platform integrations may take 2-4 months.', 'digitalbridge' ) ),
					);
					$j = 0;
					if ( $faqs->have_posts() ) :
						while ( $faqs->have_posts() ) : $faqs->the_post();
							$answer = get_post_meta( get_the_ID(), '_db_faq_answer', true ) ?: get_the_excerpt();
							digitalbridge_render_faq_item( get_the_title(), $answer, 0 === $j );
							$j++;
						endwhile;
						wp_reset_postdata();
					else :
						foreach ( $default_faqs as $idx => $faq ) :
							digitalbridge_render_faq_item( $faq['q'], $faq['a'], 0 === $idx );
						endforeach;
					endif;
					?>
				</div>
			</div>

			<div class="db-faq__image animate-on-scroll animate-fade-in-scale">
				<div class="db-faq__image-wrapper">
					<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-2901960080632-b4f4b0a4a0a4?auto=format&fit=crop&w=1000&q=80' ); ?>" alt="<?php esc_attr_e( 'African students learning together', 'digitalbridge' ); ?>">
					<div class="db-faq__image-tint"></div>
				</div>
				<div class="db-faq__image-hud">
					<div class="db-faq__image-hud-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
					</div>
					<div class="db-faq__image-hud-text"><?php esc_html_e( 'Knowledge Base :: Active', 'digitalbridge' ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>
