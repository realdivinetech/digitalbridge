<?php
/**
 * Offices Section Template Part
 *
 * @package DigitalBridge
 */

$label = isset($args['label']) ? $args['label'] : __( 'Global Reach', 'digitalbridge' );
$title = isset($args['title']) ? $args['title'] : __( 'Regional', 'digitalbridge' ) . ' <span class="db-accent">' . __( 'Hubs.', 'digitalbridge' ) . '</span>';
?>
<section class="db-offices">
	<div class="db-container">
		<div class="db-offices__header">
			<span class="caption-mono animate-on-scroll animate-fade-in"><?php echo esc_html( $label ); ?></span>
			<h2 class="db-offices__title animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $title ); ?></h2>
		</div>

		<div class="db-offices__grid">
			<?php
			$offices = new WP_Query( array( 'post_type' => 'db_office', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
			$default_offices = array(
				array( 'region' => __( 'Global HQ', 'digitalbridge' ), 'city' => __( 'London, UK', 'digitalbridge' ), 'address' => 'Tech City Central, EC1', 'email' => 'hq@digitalbridge.io', 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&q=80&w=600' ),
				array( 'region' => __( 'Regional Hub', 'digitalbridge' ), 'city' => __( 'Lagos, Nigeria', 'digitalbridge' ), 'address' => 'Victoria Island Business District', 'email' => 'west-africa@digitalbridge.io', 'image' => 'https://images.unsplash.com/photo-1599933310631-52631558914f?auto=format&fit=crop&q=80&w=600' ),
				array( 'region' => __( 'Regional Hub', 'digitalbridge' ), 'city' => __( 'Nairobi, Kenya', 'digitalbridge' ), 'address' => 'Upper Hill Tech Towers', 'email' => 'east-africa@digitalbridge.io', 'image' => 'https://images.unsplash.com/photo-1629115948551-ee99bb104581?auto=format&fit=crop&q=80&w=600' ),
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
