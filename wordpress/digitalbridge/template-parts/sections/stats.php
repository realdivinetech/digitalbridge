<?php
/**
 * Stats Section Template Part (from CPT)
 *
 * @package DigitalBridge
 */

$stats = digitalbridge_cached_query( 'stats', array(
	'post_type'              => 'db_stat',
	'posts_per_page'         => 4,
	'orderby'                => 'menu_order',
	'order'                  => 'ASC',
	'post_status'            => 'publish',
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
), 3 * HOUR_IN_SECONDS );

$footer_text = (isset($args['footer_text']) && $args['footer_text'] !== '') ? $args['footer_text'] : get_theme_mod( 'digitalbridge_stats_footer', __( 'Empowering individuals and institutions within the <span style="color:#fff;">Afrinoverse Ecosystem.</span>', 'digitalbridge' ) );

$default_icons = array( 'book', 'landmark', 'globe', 'zap' );
$default_values = array( 120, 85, 10, 99 );
$default_suffixes = array( '+', '+', '', '%' );
$default_descs = array(
	__( 'Pedagogically vetted e-books & print materials.', 'digitalbridge' ),
	__( 'Governmental and private school networks.', 'digitalbridge' ),
	__( 'Operational hubs across emerging economies.', 'digitalbridge' ),
	__( 'Uptime on digital infrastructure delivery.', 'digitalbridge' ),
);
?>
<section class="db-stats">
	<div class="db-stats__bg-pattern">
		<svg viewBox="0 0 100 100" width="100%" height="100%"><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor" stroke-width="0.5"/></pattern><rect width="100" height="100" fill="url(#grid)"/></svg>
	</div>

	<div class="db-container">
		<div class="db-stats__grid">
			<?php
			$i = 0;
			if ( ! empty( $stats ) ) :
				foreach ( $stats as $post_data ) :
					$value = ( $post_data['meta']['_db_stat_value'][0] ?? '' ) ?: $default_values[ $i ];
					$suffix = ( $post_data['meta']['_db_stat_suffix'][0] ?? '' ) ?: $default_suffixes[ $i ];
					$desc = ( $post_data['meta']['_db_stat_desc'][0] ?? '' ) ?: $default_descs[ $i ];
					?>
					<div class="db-stats__card animate-on-scroll animate-fade-in-scale animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
						<div class="db-stats__icon">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
						</div>
						<div class="stat-number">
							<span class="stat-counter" data-value="<?php echo esc_attr( $value ); ?>" data-suffix="<?php echo esc_attr( $suffix ); ?>">0</span>
						</div>
						<p class="stat-label"><?php echo esc_html( get_the_title() ); ?></p>
						<p class="db-stats__desc"><?php echo esc_html( $desc ); ?></p>
					</div>
					<?php
					$i++;
				endforeach;
				wp_reset_postdata();
			endif;
			?>
		</div>

		<div class="db-stats__footer">
			<p class="db-stats__footer-text"><?php echo wp_kses_post( $footer_text ); ?></p>
		</div>
	</div>
</section>
