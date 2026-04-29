<?php
/**
 * Template Name: Contact Page
 *
 * @package DigitalBridge
 */

get_header();
?>
<main id="primary" class="site-main">
	<?php
	/* Elementor support */
	if ( digitalbridge_is_elementor_page() ) {
		the_content();
	} else {
		get_template_part( 'template-parts/global/page-header', null, array(
			'caption'  => __( 'Get in Touch', 'digitalbridge' ),
			'title'    => __( 'Contact Us', 'digitalbridge' ),
			'subtitle' => __( 'Whether you have a specific proposal or just want to explore how we can collaborate.', 'digitalbridge' ),
		) );
	}
<main id="primary" class="site-main">
	<?php
	get_template_part( 'template-parts/global/page-header', null, array(
		'caption'  => __( 'Direct Support', 'digitalbridge' ),
		'title'    => 'Get in <span style="color:var(--color-primary);font-style:italic;">Touch.</span>',
		'subtitle' => __( 'Whether you have a specific proposal or just want to explore a potential collaboration, our global team is ready to connect and architect solutions together.', 'digitalbridge' ),
	) );
	get_template_part( 'template-parts/sections/contact' );
	?>

	<section class="db-faq">
		<div class="db-container">
			<div class="db-faq__grid">
				<div class="db-faq__text">
					<div class="db-faq__header animate-on-scroll animate-fade-in-left">
						<span class="caption-mono"><?php esc_html_e( 'Inquiries', 'digitalbridge' ); ?></span>
						<h2 class="db-faq__title"><?php esc_html_e( 'Frequently Asked', 'digitalbridge' ); ?> <span style="color:var(--color-primary);font-style:italic;"><?php esc_html_e( 'Questions.', 'digitalbridge' ); ?></span></h2>
						<p class="db-faq__subtitle"><?php esc_html_e( 'Quick answers to common inquiries about our services, technology, and collaboration models.', 'digitalbridge' ); ?></p>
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
						<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&q=80&w=1000' ); ?>" alt="<?php esc_attr_e( 'Customer Support and Strategy', 'digitalbridge' ); ?>">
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

	<section class="db-offices">
		<div class="db-container">
			<div class="db-offices__header">
				<span class="caption-mono animate-on-scroll animate-fade-in"><?php esc_html_e( 'Global Reach', 'digitalbridge' ); ?></span>
				<h2 class="db-offices__title animate-on-scroll animate-fade-in-up animate-delay-100"><?php esc_html_e( 'Regional', 'digitalbridge' ); ?> <span style="color:var(--color-primary);font-style:italic;"><?php esc_html_e( 'Hubs.', 'digitalbridge' ); ?></span></h2>
			</div>

			<div class="db-offices__grid">
				<?php
				$offices = new WP_Query( array( 'post_type' => 'db_office', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
				$default_offices = array(
					array( 'region' => __( 'Global HQ', 'digitalbridge' ), 'city' => __( 'London, UK', 'digitalbridge' ), 'address' => 'Tech City Central, EC1', 'email' => 'hq@digitalbridge.io', 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&q=80&w=600' ),
					array( 'region' => __( 'Regional Hub', 'digitalbridge' ), 'city' => __( 'Lagos, Nigeria', 'digitalbridge' ), 'address' => 'Victoria Island Business District', 'email' => 'west-africa@digitalbridge.io', 'image' => 'https://images.unsplash.com/photo-1542667261-0b3d69968edf?auto=format&fit=crop&q=80&w=600' ),
					array( 'region' => __( 'Regional Hub', 'digitalbridge' ), 'city' => __( 'Nairobi, Kenya', 'digitalbridge' ), 'address' => 'Upper Hill Tech Towers', 'email' => 'east-africa@digitalbridge.io', 'image' => 'https://images.unsplash.com/photo-1549488344-1f9b8d2bd1f3?auto=format&fit=crop&q=80&w=600' ),
				);

				$k = 0;
				if ( $offices->have_posts() ) :
					while ( $offices->have_posts() ) : $offices->the_post();
						$region = get_post_meta( get_the_ID(), '_db_office_region', true );
						$address = get_post_meta( get_the_ID(), '_db_office_address', true );
						$email = get_post_meta( get_the_ID(), '_db_office_email', true );
						$image = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'db-card' ) : '';
						digitalbridge_render_office_card( get_the_title(), $region, $address, $email, $image );
					endwhile;
					wp_reset_postdata();
				else :
					foreach ( $default_offices as $o ) :
						digitalbridge_render_office_card( $o['city'], $o['region'], $o['address'], $o['email'], $o['image'] );
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
