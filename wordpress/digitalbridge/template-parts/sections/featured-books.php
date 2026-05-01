<?php
/**
 * Featured Books Section Template Part (from CPT)
 *
 * @package DigitalBridge
 */

$books = digitalbridge_cached_query( 'featured_books', array(
	'post_type'              => 'db_book',
	'posts_per_page'         => 3,
	'post_status'            => 'publish',
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
), 2 * HOUR_IN_SECONDS );

$section_label = get_theme_mod( 'digitalbridge_books_caption', __( 'Media Catalog', 'digitalbridge' ) );
$section_heading = get_theme_mod( 'digitalbridge_books_heading', __( 'Featured <span style="color:var(--color-primary);font-style:italic;">Publications.</span>', 'digitalbridge' ) );
$browse_text = get_theme_mod( 'digitalbridge_books_link', __( 'Browse All Media', 'digitalbridge' ) );

$default_images = array(
	'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1566121316354-91b3563a2fa8?auto=format&fit=crop&q=80&w=600',
);
?>
<section class="db-books">
	<div class="db-container">
		<div class="db-books__header">
			<div>
				<span class="caption-mono animate-on-scroll animate-fade-in-right"><?php echo esc_html( $section_label ); ?></span>
				<h2 class="heading-lg animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $section_heading ); ?></h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="db-books__link animate-on-scroll animate-fade-in animate-delay-200">
				<?php echo esc_html( $browse_text ); ?>
				<span class="db-books__link-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></span>
			</a>
		</div>

		<?php if ( ! empty( $books ) ) : ?>
			<div class="db-books__grid">
				<?php
				$i = 0;
					foreach ( $books as $post_data ) {
					$cat = ( $post_data['meta']['_db_book_category'][0] ?? '' ) ?: $post_data['excerpt'];
					$id  = ( $post_data['meta']['_db_book_id'][0] ?? '' ) ?: 'DB-' . str_pad( $i + 1, 3, '0', STR_PAD_LEFT );
					$vol = $post_data['meta']['_db_book_vol'][0] ?? '';
					$image = $post_data['thumbnail_url'] ?: $default_images[ $i % count( $default_images ) ];
					?>
					<div class="db-books__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
						<div class="db-books__card-image-wrapper">
							<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $post_data['title'] ); ?>" class="db-books__card-image" loading="lazy">
							<div class="db-books__card-gradient"></div>
							<div class="db-books__card-badge"><div class="db-books__card-badge-dot"></div></div>
							<div class="db-books__card-content">
								<div class="caption-mono !mb-4 opacity-80"><?php echo esc_html( $cat ); ?></div>
								<h3 class="text-3xl font-display font-bold text-white tracking-tighter leading-[0.95] mb-5 group-hover:text-primary transition-colors text-balance"><?php echo esc_html( $post_data['title'] ); ?></h3>
								<div class="db-books__card-meta">
									<?php if ( $vol ) : ?><span class="text-white/40 text-[10px] font-mono tracking-widest uppercase"><?php echo esc_html( $vol ); ?></span><?php endif; ?>
									<div class="db-books__card-meta-line"></div>
									<span class="text-primary font-bold text-[10px] uppercase tracking-[0.2em]"><?php echo esc_html( $id ); ?></span>
								</div>
							</div>
						</div>
					</div>
					<?php
					$i++;
					}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="db-books__grid">
				<?php
				foreach ( $default_images as $idx => $img_url ) :
					$titles = array( 'Digital Education Futures', 'Modern Publishing Hub', 'Creative Leadership' );
					$cats = array( 'Research', 'Case Study', 'Innovation' );
					?>
					<div class="db-books__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $idx + 1 ) * 100 ); ?>">
						<div class="db-books__card-image-wrapper">
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $titles[$idx] ); ?>" class="db-books__card-image" loading="lazy">
							<div class="db-books__card-gradient"></div>
							<div class="db-books__card-badge"><div class="db-books__card-badge-dot"></div></div>
							<div class="db-books__card-content">
								<div class="caption-mono !mb-4 opacity-80"><?php echo esc_html( $cats[$idx] ); ?></div>
								<h3 class="text-3xl font-display font-bold text-white tracking-tighter leading-[0.95] mb-5 group-hover:text-primary transition-colors text-balance"><?php echo esc_html( $titles[$idx] ); ?></h3>
								<div class="db-books__card-meta">
									<span class="text-white/40 text-[10px] font-mono tracking-widest uppercase">VOL 01</span>
									<div class="db-books__card-meta-line"></div>
									<span class="text-primary font-bold text-[10px] uppercase tracking-[0.2em]">DB-00<?php echo $idx+1; ?></span>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
