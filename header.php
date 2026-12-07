<?php
/**
 * Nagłówek strony. Pełny header (dane z opcji, menu mobilne) – krok 2.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;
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

<header class="site-header">
	<div class="container site-header__inner">
		<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo wn_logo( 'poziome', get_bloginfo( 'name' ), 'site-header__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG z plików motywu, atrybuty escapowane w wn_logo(). ?>
		</a>
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav class="site-nav" aria-label="<?php esc_attr_e( 'Menu główne', 'winnica' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-nav__list',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</header>

<main id="main" class="site-main" tabindex="-1">
