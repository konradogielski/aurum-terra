<?php
/**
 * Sekcje stron (ACF Flexible Content „sections”): pętla, wrapper sekcji, hero.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wiersze sekcji bieżącej (lub wskazanej) strony.
 *
 * @param int|null $post_id ID strony.
 * @return array<int,array<string,mixed>>
 */
function wn_sections( ?int $post_id = null ): array {
	if ( ! function_exists( 'get_field' ) ) {
		return array();
	}

	$rows = get_field( 'sections', $post_id ?? get_the_ID() );

	return is_array( $rows ) ? array_values( $rows ) : array();
}

add_filter( 'wn_has_hero', 'wn_page_starts_with_hero' );

/**
 * Header przezroczysty, gdy pierwsza sekcja strony to hero ze zdjęciem lub wideo
 * (bez zdjęcia jasny tekst headera mógłby trafić na jasne tło).
 *
 * @param bool $has_hero Wartość z innych filtrów.
 */
function wn_page_starts_with_hero( bool $has_hero ): bool {
	if ( $has_hero || ! is_page() ) {
		return $has_hero;
	}

	$rows = wn_sections( get_queried_object_id() );

	$first = $rows[0] ?? array();

	return 'hero' === ( $first['acf_fc_layout'] ?? '' ) && ( ! empty( $first['image'] ) || ! empty( $first['video'] ) );
}

/**
 * Renderuje wszystkie sekcje strony. Gdy pierwsza sekcja nie jest hero,
 * najpierw wypisuje nagłówek strony z H1 (jeden H1 na stronę).
 */
function wn_render_sections(): void {
	$rows = wn_sections();

	if ( 'hero' !== ( $rows[0]['acf_fc_layout'] ?? '' ) ) {
		get_template_part( 'template-parts/components/page-header' );
	}

	if ( ! $rows && get_the_content() ) {
		echo '<div class="container section"><div class="prose">';
		the_content();
		echo '</div></div>';
		return;
	}

	foreach ( $rows as $index => $row ) {
		$layout = sanitize_key( $row['acf_fc_layout'] ?? '' );

		if ( '' === $layout || ! locate_template( "template-parts/sections/{$layout}.php" ) ) {
			continue;
		}

		get_template_part(
			'template-parts/sections/' . $layout,
			null,
			array(
				'row'   => $row,
				'index' => (int) $index,
			)
		);
	}
}

/**
 * Otwierający tag <section> z tłem, parą kolorów wina i kotwicą.
 *
 * @param array<string,mixed> $row     Wiersz sekcji z ACF.
 * @param int                 $index   Pozycja sekcji na stronie.
 * @param array<int,string>   $classes Dodatkowe klasy.
 */
function wn_section_open( array $row, int $index, array $classes = array() ): string {
	$layout     = sanitize_key( $row['acf_fc_layout'] ?? 'section' );
	$background = in_array( $row['background'] ?? '', array( 'mist', 'basalt', 'wine', 'wine-light' ), true ) ? $row['background'] : 'mist';
	$style      = str_starts_with( $background, 'wine' ) ? wn_wine_colors( $row['wine_pair'] ?? null ) : '';
	$anchor     = sanitize_title( (string) ( $row['anchor'] ?? '' ) );

	$classes = array_merge(
		array( 'section', 'section--' . str_replace( '_', '-', $layout ), 'surface--' . $background ),
		! empty( $row['sygnet'] ) ? array( 'has-sygnet-bg' ) : array(),
		$classes
	);

	$attrs = array(
		'id'              => $anchor,
		'class'           => implode( ' ', $classes ),
		'style'           => $style,
		'aria-labelledby' => ! empty( $row['heading'] ) ? wn_section_heading_id( $index ) : '',
	);

	$html = '<section';
	foreach ( array_filter( $attrs ) as $name => $value ) {
		$html .= sprintf( ' %s="%s"', $name, esc_attr( $value ) );
	}

	return $html . '>';
}

/**
 * ID nagłówka sekcji (dla aria-labelledby).
 *
 * @param int $index Pozycja sekcji.
 */
function wn_section_heading_id( int $index ): string {
	return 'sekcja-' . ( $index + 1 ) . '-tytul';
}

/**
 * Sygnet w tle, jeśli włączony w sekcji.
 *
 * @param array<string,mixed> $row      Wiersz sekcji.
 * @param string              $position Pozycja: start|center|end.
 */
function wn_section_sygnet( array $row, string $position = 'end' ): void {
	if ( ! empty( $row['sygnet'] ) ) {
		get_template_part( 'template-parts/components/sygnet-bg', null, array( 'position' => $position ) );
	}
}

/**
 * Lista punktów z pola tekstowego (jeden punkt na linię).
 *
 * @param string $text Tekst z textarea.
 * @return array<int,string>
 */
function wn_lines( string $text ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $text ) ?: array() ) ) );
}
