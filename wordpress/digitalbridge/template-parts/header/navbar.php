<?php
/**
 * Template part for the navbar
 *
 * @package DigitalBridge
 */

global $wp;

$one_page_nav = array(
	array( 'name' => __( 'Home', 'digitalbridge' ),        'url' => '#hero' ),
	array( 'name' => __( 'Solutions', 'digitalbridge' ),   'url' => '#solutions' ),
	array( 'name' => __( 'Products', 'digitalbridge' ),    'url' => '#products' ),
	array( 'name' => __( 'Partnership', 'digitalbridge' ), 'url' => '#partnership' ),
	array( 'name' => __( 'About', 'digitalbridge' ),       'url' => '#about' ),
	array( 'name' => __( 'Contact', 'digitalbridge' ),     'url' => '#contact' ),
);

$current_path = isset( $wp->request ) ? trailingslashit( home_url( $wp->request ) ) : trailingslashit( home_url() );
$is_front     = is_front_page();

/* Get customizer logo */
$header_logo_url = get_theme_mod( 'digitalbridge_header_logo_image' );
?>
<nav class="db-navbar" aria-label="<?php echo esc_attr__( 'Main navigation', 'digitalbridge' ); ?>">
	<div class="db-navbar__inner">
		<div class="db-navbar__container">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="db-navbar__brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<div class="db-navbar__logo-wrapper">
					<?php 
					$site_icon_url = function_exists( 'has_site_icon' ) && has_site_icon() ? get_site_icon_url( 96 ) : '';
					if ( $header_logo_url ) : ?>
						<img src="<?php echo esc_url( $header_logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="db-navbar__logo-img">
					<?php elseif ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) : ?>
						<?php
						$custom_logo_id = get_theme_mod( 'custom_logo' );
						$custom_logo_url = $custom_logo_id ? wp_get_attachment_image_url( $custom_logo_id, 'full' ) : '';
						if ( $custom_logo_url ) : ?>
							<img src="<?php echo esc_url( $custom_logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="db-navbar__logo-img">
						<?php endif; ?>
					<?php elseif ( $site_icon_url ) : ?>
						<img src="<?php echo esc_url( $site_icon_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="db-navbar__logo-img">
					<?php else : ?>
						<div class="db-navbar__logo"><?php echo esc_html( substr( get_bloginfo( 'name' ) ?: 'D', 0, 1 ) ); ?></div>
					<?php endif; ?>
				</div>
				<span class="db-navbar__title">
					<?php 
					$site_name = get_bloginfo( 'name' );
					// If name is "DigitalBridge" (no space), split it at the second capital letter
					if ( strpos( $site_name, ' ' ) === false && preg_match( '/([a-z])([A-Z])/', $site_name ) ) {
						$site_name = preg_replace( '/([a-z])([A-Z])/', '$1 $2', $site_name );
					}
					
					$name_parts = explode( ' ', $site_name );
					if ( count( $name_parts ) > 1 ) {
						$first_word = array_shift( $name_parts );
						$second_word = array_shift( $name_parts );
						$remaining = implode( ' ', $name_parts );
						echo esc_html( $first_word ) . '<span>' . esc_html( $second_word ) . '</span>';
						if ( $remaining ) {
							echo ' ' . esc_html( $remaining );
						}
					} else {
						echo esc_html( $site_name );
					}
					?>
				</span>
			</a>

			<div class="db-navbar__desktop">
				<div class="db-navbar__links">
					<?php foreach ( $one_page_nav as $item ) :
						$url = ( is_front_page() ) ? $item['url'] : home_url( '/' ) . $item['url'];
						$is_active = $is_front && ( '#' . sanitize_title( $item['name'] ) === $item['url'] || ( $item['name'] === 'Home' && $is_front ) );
						?>
						<a href="<?php echo esc_url( $url ); ?>" class="db-navbar__link<?php echo $is_active ? esc_attr( ' active' ) : ''; ?>">
							<?php echo esc_html( $item['name'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
				<div class="db-navbar__divider"></div>
				<div class="db-navbar__actions">
					<?php 
					$theme_options = get_option( 'dbcore_theme_options', array() );
					$enable_dark_mode = ! empty( $theme_options['enable_dark_mode'] );
					if ( $enable_dark_mode ) : 
					?>
					<button type="button" class="db-navbar__theme-btn" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'digitalbridge' ); ?>">
						<svg class="theme-icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
						<svg class="theme-icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
					</button>
					<?php endif; ?>
					<a href="#contact" class="db-navbar__cta"><?php esc_html_e( 'Get Started', 'digitalbridge' ); ?></a>
				</div>
			</div>

			<div class="db-navbar__mobile-toggle">
				<?php if ( $enable_dark_mode ) : ?>
				<button type="button" class="db-navbar__theme-btn--mobile" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'digitalbridge' ); ?>">
					<svg class="theme-icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
					<svg class="theme-icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
				</button>
				<?php endif; ?>
				<button type="button" class="db-navbar__hamburger" aria-label="<?php esc_attr_e( 'Toggle menu', 'digitalbridge' ); ?>" aria-controls="mobile-menu" aria-expanded="false">
					<svg class="menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
					<svg class="menu-icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
				</button>
			</div>
		</div>
	</div>

	<div class="db-navbar__mobile-menu" id="mobile-menu">
		<div class="glass-card">
			<?php foreach ( $one_page_nav as $item ) :
				$url = ( is_front_page() ) ? $item['url'] : home_url( '/' ) . $item['url'];
				$is_active = $is_front && ( $item['name'] === 'Home' );
				?>
				<a href="<?php echo esc_url( $url ); ?>" class="db-navbar__mobile-link<?php echo $is_active ? esc_attr( ' active' ) : ''; ?>">
					<?php echo esc_html( $item['name'] ); ?>
				</a>
			<?php endforeach; ?>
			<div class="db-navbar__mobile-cta">
				<a href="#contact" class="pill-button"><?php esc_html_e( 'Partner', 'digitalbridge' ); ?></a>
			</div>
		</div>
	</div>
</nav>
