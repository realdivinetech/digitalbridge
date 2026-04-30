<?php
/**
 * Template Name: Resources Page
 *
 * @package DigitalBridge
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<div class="db-container">
		<?php digitalbridge_the_breadcrumbs(); ?>
	</div>
	<?php
	/* Elementor support */
	if ( digitalbridge_is_elementor_page() ) {
		the_content();
	} else {
		get_template_part( 'template-parts/global/page-header', null, array(
			'caption'  => __( 'Free Downloads', 'digitalbridge' ),
			'title'    => 'Free <span style="color:var(--color-primary);font-style:italic;">Resources.</span>',
			'subtitle' => __( 'Downloadable guides, whitepapers, and research reports for educational professionals.', 'digitalbridge' ),
		) );
	}
	?>

	<section class="db-resources">
		<div class="db-container">
			<div class="db-resources__search-wrapper">
				<svg class="db-resources__search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
				<input type="text" id="resources-search" class="db-resources__search-input" placeholder="<?php esc_attr_e( 'Search resources...', 'digitalbridge' ); ?>">
			</div>

			<div class="db-resources__filters">
				<button type="button" class="db-resources__filter-btn active" data-filter="all"><?php esc_html_e( 'All', 'digitalbridge' ); ?></button>
				<button type="button" class="db-resources__filter-btn" data-filter="whitepaper"><?php esc_html_e( 'Whitepapers', 'digitalbridge' ); ?></button>
				<button type="button" class="db-resources__filter-btn" data-filter="ebook"><?php esc_html_e( 'e-Books', 'digitalbridge' ); ?></button>
				<button type="button" class="db-resources__filter-btn" data-filter="guide"><?php esc_html_e( 'Guides', 'digitalbridge' ); ?></button>
				<button type="button" class="db-resources__filter-btn" data-filter="case-study"><?php esc_html_e( 'Case Studies', 'digitalbridge' ); ?></button>
			</div>

			<div class="db-resources__grid" id="resources-grid">
				<?php
				$resources = new WP_Query( array( 'post_type' => 'db_resource', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
				$default_resources = array(
					array(
						'title' => __( 'Digital Transformation Playbook 2026', 'digitalbridge' ),
						'excerpt' => __( 'A comprehensive guide to digital learning transformation.', 'digitalbridge' ),
						'type' => 'Whitepaper',
						'category' => 'Strategy',
						'filesize' => '4.2 MB',
						'image' => 'https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=400',
					),
					array(
						'title' => __( 'The Future of Pedagogy in Africa', 'digitalbridge' ),
						'excerpt' => __( 'Research report on pedagogical innovations.', 'digitalbridge' ),
						'type' => 'e-Book',
						'category' => 'Research',
						'filesize' => '8.1 MB',
						'image' => 'https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?auto=format&fit=crop&q=80&w=400',
					),
					array(
						'title' => __( 'Case Study: West African Math Hub', 'digitalbridge' ),
						'excerpt' => __( 'Impact analysis of digital math transformation.', 'digitalbridge' ),
						'type' => 'Case Study',
						'category' => 'Impact',
						'filesize' => '2.5 MB',
						'image' => 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&q=80&w=400',
					),
					array(
						'title' => __( 'Institutional Partnership Guide', 'digitalbridge' ),
						'excerpt' => __( 'Operations guide for institutional collaboration.', 'digitalbridge' ),
						'type' => 'Guide',
						'category' => 'Operations',
						'filesize' => '1.8 MB',
						'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&q=80&w=400',
					),
				);

				if ( $resources->have_posts() ) :
					while ( $resources->have_posts() ) : $resources->the_post();
						$type = get_post_meta( get_the_ID(), '_db_resource_type', true );
						$category = get_post_meta( get_the_ID(), '_db_resource_category', true );
						$filesize = get_post_meta( get_the_ID(), '_db_resource_filesize', true );
						$image = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'db-card' ) : '';
						?>
						<article class="db-resource-card" data-search="<?php echo esc_attr( strtolower( get_the_title() . ' ' . get_the_excerpt() . ' ' . $type . ' ' . $category ) ); ?>" data-type="<?php echo esc_attr( strtolower( $type ) ); ?>">
							<div class="db-resource-card__image">
								<?php if ( $image ) : ?>
									<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
								<?php endif; ?>
								<div class="db-resource-card__category"><?php echo esc_html( $category ); ?></div>
							</div>
							<div class="db-resource-card__body">
								<div class="db-resource-card__meta">
									<span class="db-resource-card__type"><?php echo esc_html( $type ); ?></span>
									<span class="db-resource-card__filesize">PDF &bull; <?php echo esc_html( $filesize ); ?></span>
								</div>
								<h3 class="db-resource-card__title"><?php the_title(); ?></h3>
								<p class="db-resource-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15 ) ); ?></p>
								<div class="db-resource-card__footer">
									<a href="<?php the_permalink(); ?>" class="db-resource-card__download-btn">
										<span class="db-resource-card__download-text"><?php esc_html_e( 'View Resource', 'digitalbridge' ); ?></span>
										<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									</a>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					foreach ( $default_resources as $r ) :
						?>
						<article class="db-resource-card" data-search="<?php echo esc_attr( strtolower( $r['title'] . ' ' . $r['excerpt'] . ' ' . $r['type'] . ' ' . $r['category'] ) ); ?>" data-type="<?php echo esc_attr( strtolower( $r['type'] ) ); ?>">
							<div class="db-resource-card__image">
								<img src="<?php echo esc_url( $r['image'] ); ?>" alt="<?php echo esc_attr( $r['title'] ); ?>">
								<div class="db-resource-card__category"><?php echo esc_html( $r['category'] ); ?></div>
							</div>
							<div class="db-resource-card__body">
								<div class="db-resource-card__meta">
									<span class="db-resource-card__type"><?php echo esc_html( $r['type'] ); ?></span>
									<span class="db-resource-card__filesize">PDF &bull; <?php echo esc_html( $r['filesize'] ); ?></span>
								</div>
								<h3 class="db-resource-card__title"><?php echo esc_html( $r['title'] ); ?></h3>
								<p class="db-resource-card__desc"><?php echo esc_html( $r['excerpt'] ); ?></p>
								<div class="db-resource-card__footer">
									<a href="#" class="db-resource-card__download-btn">
										<span class="db-resource-card__download-text"><?php esc_html_e( 'View Resource', 'digitalbridge' ); ?></span>
										<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									</a>
								</div>
							</div>
						</article>
						<?php
					endforeach;
				endif;
				?>
			</div>
			<p class="db-no-resources" style="display:none;"><?php esc_html_e( 'No resources found.', 'digitalbridge' ); ?></p>
		</div>
	</section>

	<?php get_template_part( 'template-parts/sections/resources-cta' ); ?>
</main>
<?php
get_footer();
