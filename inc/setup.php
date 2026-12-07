<?php
/**
 * Podstawowa konfiguracja motywu.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'wn_setup' );

/**
 * Wsparcie motywu, menu i rozmiary obrazów.
 */
function wn_setup(): void {
	load_theme_textdomain( 'winnica', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_post_type_support( 'page', 'excerpt' ); // Wstęp pod tytułem strony.
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu główne', 'winnica' ),
			'footer'  => __( 'Menu w stopce', 'winnica' ),
			'legal'   => __( 'Linki prawne (stopka)', 'winnica' ),
		)
	);

	// Zdjęcia pełnoekranowe (hero) – bez przycinania, WP dobierze srcset.
	add_image_size( 'wn-hero', 2400, 1600, false );
	// Zdjęcie obok tekstu, galeria.
	add_image_size( 'wn-wide', 1280, 853, true );
	// Butelka na karcie wina (pion).
	add_image_size( 'wn-bottle', 600, 900, false );
	// Kafelki, miniatury aktualności.
	add_image_size( 'wn-card', 800, 600, true );
}

add_filter( 'image_size_names_choose', 'wn_image_size_names' );

/**
 * Nazwy własnych rozmiarów w wyborze obrazka w edytorze.
 *
 * @param array<string,string> $sizes Rozmiary.
 * @return array<string,string>
 */
function wn_image_size_names( array $sizes ): array {
	return array_merge(
		$sizes,
		array(
			'wn-wide' => __( 'Szeroki (3:2)', 'winnica' ),
			'wn-card' => __( 'Karta (4:3)', 'winnica' ),
		)
	);
}
