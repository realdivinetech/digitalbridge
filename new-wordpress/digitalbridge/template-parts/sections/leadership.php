<?php
/**
 * Leadership Section Template Part
 *
 * @package DigitalBridge
 */

$title = isset($args['title']) ? $args['title'] : __( 'Our Stewardship', 'digitalbridge' );
$subtitle = isset($args['subtitle']) ? $args['subtitle'] : __( 'Guided by experts in pedagogy, digital transformation, and logistics.', 'digitalbridge' );
?>
<section class="db-leadership">
	<div class="db-container">
		<div class="db-leadership__header">
			<h2 class="db-leadership__title animate-on-scroll animate-fade-in-up"><?php echo esc_html( $title ); ?></h2>
			<p class="db-leadership__subtitle animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo esc_html( $subtitle ); ?></p>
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
