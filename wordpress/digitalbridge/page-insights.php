<?php
/**
 * Template Name: Insights Page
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
			'caption'  => __( 'Blog & Research', 'digitalbridge' ),
			'title'    => __( 'Global Insights', 'digitalbridge' ),
			'subtitle' => __( 'Discover the stories, research, and technical shifts shaping the future of educational publishing.', 'digitalbridge' ),
		) );
	}
<main id="primary" class="site-main">
	<?php
	get_template_part( 'template-parts/global/page-header', null, array(
		'caption'  => __( 'Digital Library', 'digitalbridge' ),
		'title'    => 'Global <span style="color:var(--color-primary);font-style:italic;">Insights.</span>',
		'subtitle' => __( 'Discover the stories, research, and technical shifts defining the future of educational publishing and digital literacy.', 'digitalbridge' ),
	) );
	?>

	<section class="db-featured-article">
		<div class="db-container">
			<div class="db-featured-article__card animate-on-scroll animate-fade-in-scale">
				<div class="db-featured-article__image">
					<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=1200' ); ?>" alt="<?php esc_attr_e( 'Digital Learning Insights', 'digitalbridge' ); ?>">
				</div>
				<div class="db-featured-article__content">
					<div class="db-featured-article__badges">
						<span class="db-featured-article__badge--featured"><?php esc_html_e( 'Featured', 'digitalbridge' ); ?></span>
						<span class="db-featured-article__badge--type"><?php esc_html_e( 'Industry Report', 'digitalbridge' ); ?></span>
					</div>
					<h2 class="db-featured-article__title"><?php esc_html_e( 'The 2026 State of Digital Learning in Secondary Schools', 'digitalbridge' ); ?></h2>
					<p class="db-featured-article__desc"><?php esc_html_e( 'A comprehensive analysis of how interactive content is reshaping student outcomes across emerging markets.', 'digitalbridge' ); ?></p>
					<div class="db-featured-article__meta">
						<div class="db-featured-article__author">
							<div class="db-featured-article__author-avatar"></div>
							<div>
								<div class="db-featured-article__author-name"><?php esc_html_e( 'Sarah Jenkins', 'digitalbridge' ); ?></div>
								<div class="db-featured-article__author-role"><?php esc_html_e( 'Lead Researcher', 'digitalbridge' ); ?></div>
							</div>
						</div>
						<div class="db-featured-article__meta-info">
							<span><?php echo esc_html__( '12 min read', 'digitalbridge' ); ?></span>
							<span><?php echo esc_html__( 'Oct 12, 2025', 'digitalbridge' ); ?></span>
						</div>
					</div>
					<button type="button" class="pill-button db-featured-article__btn"><?php esc_html_e( 'Read Full Report', 'digitalbridge' ); ?></button>
				</div>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/sections/blog-preview' ); ?>

	<section class="db-resource-download">
		<div class="db-container">
			<div class="db-resource-download__card animate-on-scroll animate-fade-in-scale">
				<div class="db-resource-download__orb"></div>
				<div class="db-resource-download__grid">
					<div>
						<h2 class="db-resource-download__title"><?php esc_html_e( 'Free Resource: The Digital Transformation Playbook', 'digitalbridge' ); ?></h2>
						<p class="db-resource-download__desc"><?php esc_html_e( 'A comprehensive guide for school administrators looking to transition from traditional print to 100% digital curriculum infrastructure.', 'digitalbridge' ); ?></p>
						<div class="db-resource-download__buttons">
							<button type="button" class="pill-button db-resource-download__btn-primary"><?php esc_html_e( 'Download eBook (PDF)', 'digitalbridge' ); ?></button>
							<a href="<?php echo esc_url( home_url( '/resources' ) ); ?>" class="pill-button db-resource-download__btn-secondary"><?php esc_html_e( 'Browse All Resources', 'digitalbridge' ); ?></a>
						</div>
					</div>
					<div class="db-resource-download__visual">
						<div class="db-resource-download__book">
							<div class="db-resource-download__book-line"></div>
							<h3 class="db-resource-download__book-title"><?php esc_html_e( 'Redefining Education in Africa', 'digitalbridge' ); ?></h3>
							<div class="db-resource-download__book-paragraph"></div>
							<div class="db-resource-download__book-paragraph short"></div>
							<div class="db-resource-download__book-brand"><?php esc_html_e( 'DigitalBridge x Afrinoverse', 'digitalbridge' ); ?></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="db-newsletter">
		<div class="db-container">
			<div class="db-newsletter__inner animate-on-scroll animate-fade-in-scale">
				<div class="db-newsletter__icon">
					<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
				</div>
				<h2 class="db-newsletter__title"><?php esc_html_e( 'Stay at the Forefront of Education', 'digitalbridge' ); ?></h2>
				<p class="db-newsletter__desc"><?php esc_html_e( 'Weekly insights delivered directly to your inbox. No fluff, just results of our ongoing research.', 'digitalbridge' ); ?></p>
				<form class="db-newsletter__form" id="newsletter-form" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="digitalbridge_newsletter_signup">
					<?php wp_nonce_field( 'digitalbridge_newsletter_nonce', 'newsletter_nonce' ); ?>
					<input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your business email', 'digitalbridge' ); ?>" class="db-newsletter__input" required>
					<button type="submit" class="db-newsletter__btn"><?php esc_html_e( 'Subscribe Now', 'digitalbridge' ); ?></button>
				</form>
				<p class="db-newsletter__subtext"><?php esc_html_e( 'Join 12,000+ educational leaders worldwide.', 'digitalbridge' ); ?></p>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
