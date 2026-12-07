<?php
/**
 * Style, skrypty i preload fontów.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wersja pliku motywu na podstawie daty modyfikacji (cache busting).
 *
 * @param string $relative_path Ścieżka względem katalogu motywu.
 */
function wn_asset_version( string $relative_path ): string {
	$file = get_theme_file_path( $relative_path );

	return file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

add_action( 'wp_enqueue_scripts', 'wn_enqueue_assets' );

/**
 * Główny arkusz i skrypt motywu (z dist/, budowane przez npm run build).
 */
function wn_enqueue_assets(): void {
	wp_enqueue_style(
		'winnica',
		get_theme_file_uri( 'dist/main.css' ),
		array(),
		wn_asset_version( 'dist/main.css' )
	);

	wp_enqueue_script(
		'winnica',
		get_theme_file_uri( 'dist/app.js' ),
		array(),
		wn_asset_version( 'dist/app.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
}

add_action( 'wp_head', 'wn_preload_fonts', 1 );

/**
 * Preload tylko dla krojów widocznych od razu (nagłówek hero i tekst).
 * Podzbiór latin – polskie znaki z latin-ext dociągają się wg unicode-range.
 */
function wn_preload_fonts(): void {
	$fonts = array(
		'fonts/stack-sans-headline-latin-300-normal.woff2',
		'fonts/inter-tight-latin-400-normal.woff2',
	);

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $font ) )
		);
	}
}
