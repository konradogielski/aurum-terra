<?php
/**
 * Template Name: Strona z sekcji
 *
 * Strona budowana z sekcji ACF (Flexible Content „Sekcje strony”).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();
	wn_render_sections();
}

get_footer();
