<?php
/**
 * Nagłówek strony: logo, menu główne (desktop + panel mobilny).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_phone = (string) wn_option( 'phone', '' );
$wn_email = (string) wn_option( 'email', '' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Przejdź do treści', 'winnica' ); ?></a>

<header class="site-header" data-site-header>
	<div class="container site-header__inner">
		<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo wn_site_logo( 'poziome', 'site-header__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapowane w wn_logo()/wn_image(). ?>
		</a>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<button
				class="nav-toggle"
				type="button"
				aria-expanded="false"
				aria-controls="site-nav"
				data-nav-toggle
				data-label-open="<?php esc_attr_e( 'Menu', 'winnica' ); ?>"
				data-label-close="<?php esc_attr_e( 'Zamknij', 'winnica' ); ?>"
			>
				<?php echo wn_icon( 'menu', null, 'nav-toggle__icon nav-toggle__icon--open' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo wn_icon( 'close', null, 'nav-toggle__icon nav-toggle__icon--close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="nav-toggle__label" data-nav-label><?php esc_html_e( 'Menu', 'winnica' ); ?></span>
			</button>

			<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Menu główne', 'winnica' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-nav__list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>

				<div class="site-nav__extra">
					<?php if ( $wn_phone || $wn_email ) : ?>
						<ul class="contact-list">
							<?php if ( $wn_phone ) : ?>
								<li>
									<?php echo wn_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<a href="<?php echo esc_attr( wn_phone_href( $wn_phone ) ); ?>"><?php echo esc_html( $wn_phone ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( $wn_email ) : ?>
								<li>
									<?php echo wn_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo wn_email_link( $wn_email ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapowane w wn_email_link(). ?>
								</li>
							<?php endif; ?>
						</ul>
					<?php endif; ?>
					<?php get_template_part( 'template-parts/components/social-links' ); ?>
					<?php get_template_part( 'template-parts/components/region-band', null, array( 'class' => 'site-nav__region' ) ); ?>
				</div>

				<?php get_template_part( 'template-parts/components/sygnet-bg', null, array( 'position' => 'end' ) ); ?>
			</nav>
		<?php endif; ?>
	</div>
</header>

<main id="main" class="site-main" tabindex="-1">
