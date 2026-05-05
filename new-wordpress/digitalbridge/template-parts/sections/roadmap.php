<?php
/**
 * Roadmap Section Template Part
 *
 * @package DigitalBridge
 */

$label = isset($args['label']) ? $args['label'] : __( 'Strategic Outlook', 'digitalbridge' );
$title = isset($args['title']) ? $args['title'] : __( 'Vision 2030', 'digitalbridge' ) . ' <span class="db-accent">' . __( 'Roadmap.', 'digitalbridge' ) . '</span>';
$subtitle = isset($args['subtitle']) ? $args['subtitle'] : __( 'Our strategic plan to redefine educational access across the continent through high-fidelity digital transformation.', 'digitalbridge' );
?>
<section class="db-roadmap">
	<div class="db-roadmap__bg"></div>
	<div class="db-container">
		<div class="db-roadmap__header">
			<span class="caption-mono animate-on-scroll animate-fade-in"><?php echo esc_html( $label ); ?></span>
			<h2 class="db-roadmap__title animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $title ); ?></h2>
			<p class="db-roadmap__subtitle animate-on-scroll animate-fade-in animate-delay-300"><?php echo esc_html( $subtitle ); ?></p>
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
