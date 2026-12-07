<?php
/**
 * Zwykła strona (np. Polityka prywatności). Strona główna ustawiona jako
 * „Strona z sekcji” lub jako strona główna korzysta z sekcji ACF.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();

	if ( is_front_page() ) {
		wn_render_sections();
		continue;
	}

	get_template_part( 'template-parts/components/page-header' );
	?>
	<div class="container section section--content">
		<div class="prose">
			<?php the_content(); ?>
		</div>
	</div>
	<?php
}

get_footer();
