<?php
/**
 * Funkcje pomocnicze używane w szablonach.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pary kolorów win: klucz => nazwa z księgi marki.
 * Wartości kolorów są tylko w src/scss/_tokens.scss (--wn-{klucz}-dark itd.),
 * tu jest wyłącznie biała lista kluczy – źródło wyboru w ACF.
 *
 * @return array<string,string>
 */
function wn_wine_pairs(): array {
	return array(
		'wrzosowe-pole'   => __( 'Wrzosowe pole', 'winnica' ),
		'dzika-roza'      => __( 'Dzika róża', 'winnica' ),
		'lesne-runo'      => __( 'Leśne runo', 'winnica' ),
		'gorska-laka'     => __( 'Górska łąka', 'winnica' ),
		'soczysta-morela' => __( 'Soczysta morela', 'winnica' ),
	);
}

/**
 * Zmienne CSS pary kolorów wina do atrybutu style kontenera.
 * Nieznany klucz => pusty string (kontener dziedziczy domyślne kolory).
 *
 * Użycie: <article style="<?php echo esc_attr( wn_wine_colors( $pair ) ); ?>">
 *
 * @param string|null $pair Klucz z wn_wine_pairs().
 */
function wn_wine_colors( ?string $pair ): string {
	if ( null === $pair || ! array_key_exists( $pair, wn_wine_pairs() ) ) {
		return '';
	}

	$vars = array();
	foreach ( array( 'dark', 'light', 'on-dark', 'ink' ) as $role ) {
		$vars[] = sprintf( '--wine-%1$s:var(--wn-%2$s-%1$s)', $role, $pair );
	}

	return implode( ';', $vars );
}

/**
 * Obraz z biblioteki mediów (srcset, width/height, lazy domyślnie).
 *
 * @param int|array|null       $image   ID załącznika lub tablica z ACF (z kluczem ID).
 * @param string               $size    Rozmiar obrazu.
 * @param array<string,string> $attr    Dodatkowe atrybuty <img>.
 * @param bool                 $eager   true dla pierwszego obrazu nad linią zgięcia (LCP).
 */
function wn_image( int|array|null $image, string $size = 'large', array $attr = array(), bool $eager = false ): string {
	$id = is_array( $image ) ? (int) ( $image['ID'] ?? $image['id'] ?? 0 ) : (int) $image;

	if ( $id <= 0 ) {
		return '';
	}

	$attr = array_merge(
		$eager
			? array(
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
			: array(
				'loading'  => 'lazy',
				'decoding' => 'async',
			),
		$attr
	);

	return (string) wp_get_attachment_image( $id, $size, false, $attr );
}

/**
 * Wczytuje SVG z katalogu images/ (z pamięcią podręczną na czas żądania).
 *
 * @param string $file Nazwa pliku w images/.
 */
function wn_svg_file( string $file ): string {
	static $cache = array();

	if ( ! isset( $cache[ $file ] ) ) {
		$path           = get_theme_file_path( 'images/' . basename( $file ) );
		$cache[ $file ] = is_readable( $path ) ? (string) file_get_contents( $path ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}

	return $cache[ $file ];
}

/**
 * Logo marki jako inline SVG (kolor z currentColor – działa na jasnym i ciemnym tle).
 *
 * Warianty: poziome (sygnet + logotyp), pionowe, logotyp, logotyp-deskryptor, sygnet.
 *
 * @param string      $variant Wariant logo.
 * @param string|null $label   Nazwa dostępna; null = dekoracyjne (aria-hidden).
 * @param string      $class   Dodatkowe klasy.
 */
function wn_logo( string $variant = 'poziome', ?string $label = null, string $class = '' ): string {
	$files = array(
		'poziome'            => 'logo-poziome.svg',
		'pionowe'            => 'logo-pionowe.svg',
		'logotyp'            => 'logotyp.svg',
		'logotyp-deskryptor' => 'logotyp-deskryptor.svg',
		'sygnet'             => 'sygnet.svg',
	);

	$svg = isset( $files[ $variant ] ) ? wn_svg_file( $files[ $variant ] ) : '';
	if ( '' === $svg ) {
		return '';
	}

	$classes = trim( 'logo logo--' . $variant . ' ' . $class );
	$a11y    = null === $label
		? 'aria-hidden="true"'
		: sprintf( 'role="img" aria-label="%s"', esc_attr( $label ) );

	return (string) preg_replace(
		'/<svg\b/',
		sprintf( '<svg class="%s" %s focusable="false"', esc_attr( $classes ), $a11y ),
		$svg,
		1
	);
}

/**
 * Ikona ze sprite'a images/icons.svg.
 *
 * @param string      $name  ID symbolu w sprite.
 * @param string|null $label Nazwa dostępna; null = dekoracyjna (aria-hidden).
 * @param string      $class Dodatkowe klasy.
 */
function wn_icon( string $name, ?string $label = null, string $class = '' ): string {
	$a11y = null === $label
		? 'aria-hidden="true"'
		: sprintf( 'role="img" aria-label="%s"', esc_attr( $label ) );

	return sprintf(
		'<svg class="%1$s" %2$s focusable="false"><use href="%3$s"></use></svg>',
		esc_attr( trim( 'icon icon--' . $name . ' ' . $class ) ),
		$a11y,
		esc_url( get_theme_file_uri( 'images/icons.svg' ) . '#' . $name )
	);
}
