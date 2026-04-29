<?php
/**
 * Template Name: Resources Page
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
			'caption'  => __( 'Free Downloads', 'digitalbridge' ),
			'title'    => __( 'Free Resources', 'digitalbridge' ),
			'subtitle' => __( 'Downloadable guides, whitepapers, and research reports for educational professionals.', 'digitalbridge' ),
		) );
	}
                    <article class="db-resource-card" data-search="<?php echo esc_attr( strtolower( get_the_title() . ' ' . get_the_excerpt() . ' ' . $type . ' ' . $category ) ); ?>">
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
                ?>
                <p class="db-no-resources"><?php esc_html_e( 'No resources found.', 'digitalbridge' ); ?></p>
                <?php
            endif;
            ?>
        </div>
    </div>
</main>

<?php
get_footer();
