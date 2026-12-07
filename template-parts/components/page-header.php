<?php
/**
 * Nagłówek strony z H1 (gdy strona nie zaczyna się od hero).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="page-header">
	<div class="container">
		<?php get_template_part( 'template-parts/components/region-band', null, array( 'class' => 'page-header__region' ) ); ?>
		<h1 class="page-header__title"><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="page-header__lead lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</header>
