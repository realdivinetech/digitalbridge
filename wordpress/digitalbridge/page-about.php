<?php
/**
 * Template Name: About Page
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
			'caption'  => __( 'Our Identity', 'digitalbridge' ),
			'title'    => 'Pioneering the <br />Future of <span style="color:var(--color-primary);font-style:italic;">Literacy.</span>',
			'subtitle' => __( 'DigitalBridge Publishing Studio is the architectural engine for the next generation of global education, operating at the intersection of media and infrastructure.', 'digitalbridge' ),
		) );
		get_template_part( 'template-parts/sections/about' );
	}
	?>

	<section class="db-philosophy">
		<div class="db-container">
			<div class="db-philosophy__grid">
				<div class="animate-on-scroll animate-fade-in-left">
					<h2 class="db-philosophy__title"><?php esc_html_e( 'Our Core Philosophy', 'digitalbridge' ); ?></h2>
					<p class="db-philosophy__desc"><?php esc_html_e( 'We believe that education is the fundamental bridge to the future. In an era of rapid digital transformation, the way we consume, process, and share knowledge must evolve. Our philosophy blends the tactile permanence of physical books with the infinite reach of digital platforms.', 'digitalbridge' ); ?></p>
					<div class="db-philosophy__values">
						<?php
						$values = array(
							array( 'title' => __( 'Inclusion', 'digitalbridge' ), 'desc' => __( 'Crafting resources that reach rural and urban learners alike.', 'digitalbridge' ) ),
							array( 'title' => __( 'Innovation', 'digitalbridge' ), 'desc' => __( 'Constantly iterating on how content is delivered and absorbed.', 'digitalbridge' ) ),
							array( 'title' => __( 'Integrity', 'digitalbridge' ), 'desc' => __( 'Upholding the highest editorial and ethical standards.', 'digitalbridge' ) ),
							array( 'title' => __( 'Impact', 'digitalbridge' ), 'desc' => __( 'Measuring success by the progress of the students we serve.', 'digitalbridge' ) ),
						);
						foreach ( $values as $v ) : ?>
							<div class="db-philosophy__value">
								<h4 class="db-philosophy__value-title"><?php echo esc_html( $v['title'] ); ?></h4>
								<p class="db-philosophy__value-desc"><?php echo esc_html( $v['desc'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="db-philosophy__image animate-on-scroll animate-fade-in-scale">
					<div class="db-philosophy__image-wrapper">
						<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=1000' ); ?>" alt="<?php esc_attr_e( 'DigitalBridge team collaborating on educational publishing projects', 'digitalbridge' ); ?>" loading="lazy">
					</div>
					<div class="db-philosophy__experience-badge">
						<div class="db-philosophy__experience-value">10+</div>
						<div class="db-philosophy__experience-label"><?php esc_html_e( 'Years of Experience', 'digitalbridge' ); ?></div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	get_template_part( 'template-parts/sections/why-choose-us' );
	?>

	<section class="db-roadmap">
		<div class="db-roadmap__bg"></div>
		<div class="db-container">
			<div class="db-roadmap__header">
				<span class="caption-mono animate-on-scroll animate-fade-in"><?php esc_html_e( 'Strategic Outlook', 'digitalbridge' ); ?></span>
				<h2 class="db-roadmap__title animate-on-scroll animate-fade-in-up animate-delay-100"><?php esc_html_e( 'Vision 2030', 'digitalbridge' ); ?> <span style="color:var(--color-primary);font-style:italic;"><?php esc_html_e( 'Roadmap.', 'digitalbridge' ); ?></span></h2>
				<p class="db-roadmap__subtitle animate-on-scroll animate-fade-in animate-delay-300"><?php esc_html_e( 'Our strategic plan to redefine educational access across the continent through high-fidelity digital transformation.', 'digitalbridge' ); ?></p>
			</div>

			<div class="db-roadmap__timeline">
				<div class="db-roadmap__line"></div>
				<?php
				$roadmap_items = new WP_Query( array( 'post_type' => 'db_roadmap_item', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
				$default_roadmap = array(
					array( 'year' => '2024-2025', 'title' => __( 'Digital Expansion', 'digitalbridge' ), 'desc' => __( 'Launching 50+ interactive e-books and adaptive learning platforms for secondary institutions.', 'digitalbridge' ), 'image' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&q=80&w=600' ),
					array( 'year' => '2026-2027', 'title' => __( 'AI Integration', 'digitalbridge' ), 'desc' => __( 'Implementing AI-driven content refinement and personalized student learning paths.', 'digitalbridge' ), 'image' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&q=80&w=600' ),
					array( 'year' => '2028-2030', 'title' => __( 'Pan-African Reach', 'digitalbridge' ), 'desc' => __( 'Scaling our physical and digital infrastructure to 5 new regions across Africa.', 'digitalbridge' ), 'image' => 'https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&q=80&w=600' ),
				);

				$j = 0;
				if ( $roadmap_items->have_posts() ) :
					while ( $roadmap_items->have_posts() ) : $roadmap_items->the_post();
						$_year = get_post_meta( get_the_ID(), '_db_roadmap_year', true );
						$year = ! empty( $_year ) ? $_year : $default_roadmap[ $j ]['year'];
						$image = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'db-card' ) : $default_roadmap[ $j ]['image'];
						?>
						<div class="db-roadmap__item <?php echo 0 === $j % 2 ? '' : 'db-roadmap__item--reverse'; ?>">
							<div class="db-roadmap__item-content animate-on-scroll animate-fade-in-<?php echo 0 === $j % 2 ? 'left' : 'right'; ?>">
								<div class="db-roadmap__item-year"><?php echo esc_html( $year ); ?></div>
								<h3 class="db-roadmap__item-title"><?php the_title(); ?></h3>
								<p class="db-roadmap__item-desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
							</div>
							<div class="db-roadmap__item-number"><?php echo esc_html( $j + 1 ); ?></div>
							<div class="db-roadmap__item-image-wrapper animate-on-scroll animate-fade-in-scale">
								<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( the_title_attribute( array( 'echo' => false ) ) ); ?>" loading="lazy">
							</div>
						</div>
						<?php
						$j++;
					endwhile;
					wp_reset_postdata();
				else :
					foreach ( $default_roadmap as $idx => $r ) : ?>
						<div class="db-roadmap__item <?php echo 0 === $idx % 2 ? '' : 'db-roadmap__item--reverse'; ?>">
							<div class="db-roadmap__item-content animate-on-scroll animate-fade-in-<?php echo 0 === $idx % 2 ? 'left' : 'right'; ?>">
								<div class="db-roadmap__item-year"><?php echo esc_html( $r['year'] ); ?></div>
								<h3 class="db-roadmap__item-title"><?php echo esc_html( $r['title'] ); ?></h3>
								<p class="db-roadmap__item-desc"><?php echo esc_html( $r['desc'] ); ?></p>
							</div>
							<div class="db-roadmap__item-number"><?php echo esc_html( $idx + 1 ); ?></div>
							<div class="db-roadmap__item-image-wrapper animate-on-scroll animate-fade-in-scale">
								<img src="<?php echo esc_url( $r['image'] ); ?>" alt="<?php echo esc_attr( $r['title'] ); ?>">
							</div>
						</div>
					<?php endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<?php
	get_template_part( 'template-parts/sections/stats' );
	?>

	<section class="db-leadership">
		<div class="db-container">
			<div class="db-leadership__header">
				<h2 class="db-leadership__title animate-on-scroll animate-fade-in-up"><?php esc_html_e( 'Our Stewardship', 'digitalbridge' ); ?></h2>
				<p class="db-leadership__subtitle animate-on-scroll animate-fade-in-up animate-delay-100"><?php esc_html_e( 'Guided by experts in pedagogy, digital transformation, and logistics.', 'digitalbridge' ); ?></p>
			</div>

			<?php
			$team = new WP_Query( array( 'post_type' => 'db_team_member', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
			$default_team = array(
				array( 'name' => 'Adewale Okon', 'role' => __( 'MD & Executive Director', 'digitalbridge' ), 'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=400' ),
				array( 'name' => 'Dr. Elena Vance', 'role' => __( 'Head of Pedagogy', 'digitalbridge' ), 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=400' ),
				array( 'name' => 'Marcus Thorne', 'role' => __( 'Chief Content Officer', 'digitalbridge' ), 'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=400' ),
				array( 'name' => 'Amara Simba', 'role' => __( 'Ecosystem Strategist', 'digitalbridge' ), 'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=400' ),
			);
			?>

			<div class="db-leadership__grid">
				<?php
				$i = 0;
				if ( $team->have_posts() ) :
					while ( $team->have_posts() ) : $team->the_post();
						$role  = get_post_meta( get_the_ID(), '_db_team_role', true );
						$image = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'db-team' ) : '';
						?>
						<div class="db-leadership__member animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
							<div class="db-leadership__member-image">
								<?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" alt="<?php the_title_attribute(); ?>"><?php endif; ?>
								<div class="db-leadership__member-image-tint"></div>
							</div>
							<h3 class="db-leadership__member-name"><?php the_title(); ?></h3>
							<p class="db-leadership__member-role"><?php echo esc_html( $role ); ?></p>
						</div>
						<?php
						$i++;
					endwhile;
					wp_reset_postdata();
				else :
					foreach ( $default_team as $idx => $m ) : ?>
						<div class="db-leadership__member animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $idx + 1 ) * 100 ); ?>">
							<div class="db-leadership__member-image">
								<img src="<?php echo esc_url( $m['image'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?>">
								<div class="db-leadership__member-image-tint"></div>
							</div>
							<h3 class="db-leadership__member-name"><?php echo esc_html( $m['name'] ); ?></h3>
							<p class="db-leadership__member-role"><?php echo esc_html( $m['role'] ); ?></p>
						</div>
					<?php endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<section class="db-cta-section">
		<div class="db-container">
			<div class="db-cta-section__inner animate-on-scroll animate-fade-in-scale">
				<h2 class="db-cta-section__title"><?php esc_html_e( 'Ready to shape the future?', 'digitalbridge' ); ?></h2>
				<p class="db-cta-section__desc"><?php esc_html_e( 'We are always looking for visionary partners, authors, and institutions to join our ecosystem.', 'digitalbridge' ); ?></p>
				<div class="db-cta-section__buttons">
					<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="pill-button db-cta-section__btn-primary"><?php esc_html_e( 'Work With Us', 'digitalbridge' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="pill-button db-cta-section__btn-secondary"><?php esc_html_e( 'Explore Solutions', 'digitalbridge' ); ?></a>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
