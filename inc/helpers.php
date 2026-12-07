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

/**
 * Nazwa winnicy z opcji (fallback: nazwa witryny).
 */
function wn_site_name(): string {
	return (string) wn_option( 'site_name', get_bloginfo( 'name' ) );
}

/**
 * Logo strony. Domyślnie oryginalne SVG z motywu (kolor z otoczenia).
 * Jeśli w opcjach wgrano logo jasne/ciemne, wstawia oba obrazy – CSS pokazuje
 * właściwy wariant zależnie od tła.
 *
 * @param string $variant Wariant SVG (gdy brak obrazów w opcjach).
 * @param string $class   Klasa bazowa.
 */
function wn_site_logo( string $variant = 'poziome', string $class = 'site-logo' ): string {
	$name  = wn_site_name();
	$light = (int) wn_option( 'logo_light', 0 );
	$dark  = (int) wn_option( 'logo_dark', 0 );

	if ( ! $light && ! $dark ) {
		return wn_logo( $variant, $name, $class );
	}

	$html = '';
	foreach ( array( 'light' => $light ?: $dark, 'dark' => $dark ?: $light ) as $tone => $id ) {
		$html .= wn_image(
			$id,
			'medium',
			array(
				'class' => $class . ' ' . $class . '--' . $tone,
				'alt'   => $name, // Widoczny jest zawsze jeden wariant (drugi ma display:none).
			),
			true
		);
	}

	return $html;
}

/**
 * Link tel: z numeru w dowolnym formacie.
 *
 * @param string $phone Numer telefonu.
 */
function wn_phone_href( string $phone ): string {
	return 'tel:' . preg_replace( '/[^\d+]/', '', $phone );
}

/**
 * Link do e-maila zakodowany przeciw prostym botom.
 *
 * @param string $email Adres e-mail.
 * @param string $class Klasa linku.
 */
function wn_email_link( string $email, string $class = '' ): string {
	if ( ! is_email( $email ) ) {
		return '';
	}

	return sprintf(
		'<a%1$s href="%2$s">%3$s</a>',
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		esc_attr( 'mailto:' . antispambot( $email ) ),
		esc_html( antispambot( $email ) )
	);
}

/**
 * Czy strona zaczyna się od sekcji hero (header przezroczysty nad zdjęciem).
 * Logikę dla Flexible Content dodaje inc/acf.php w kroku 3 przez filtr.
 */
function wn_has_hero(): bool {
	return (bool) apply_filters( 'wn_has_hero', false );
}

add_filter(
	'body_class',
	static function ( array $classes ): array {
		if ( wn_has_hero() ) {
			$classes[] = 'has-hero';
		}
		return $classes;
	}
);

/**
 * Opis typu wina do kart: „Białe wytrawne”. Taksonomia „kolor-wina” i pole
 * „sweetness” powstają w kroku 4 (CPT wino) – do tego czasu pusty string.
 *
 * @param int $post_id ID wina.
 */
function wn_wine_type_label( int $post_id ): string {
	$parts = array();

	if ( taxonomy_exists( 'kolor-wina' ) ) {
		$terms = get_the_terms( $post_id, 'kolor-wina' );
		if ( is_array( $terms ) && $terms ) {
			$parts[] = $terms[0]->name;
		}
	}

	$sweetness = function_exists( 'get_field' ) ? (string) get_field( 'sweetness', $post_id ) : '';
	if ( '' !== $sweetness ) {
		$parts[] = mb_strtolower( $sweetness );
	}

	return implode( ' ', $parts );
}

/**
 * Wszystkie dane wina w jednej tablicy (pola ACF + typ).
 *
 * @param int $post_id ID wina.
 * @return array<string,mixed>
 */
function wn_wine( int $post_id ): array {
	$fields = function_exists( 'get_fields' ) ? (array) get_fields( $post_id ) : array();

	$wine = array_merge(
		array(
			'pair'        => null,
			'sweetness'   => '',
			'grapes'      => '',
			'vintage'     => '',
			'alcohol'     => '',
			'volume'      => '',
			'lot'         => '',
			'description' => '',
			'pairings'    => array(),
			'serve_from'  => '',
			'serve_to'    => '',
			'energy'      => '',
			'allergens'   => '',
			'ingredients' => '',
			'label_image' => 0,
		),
		$fields
	);

	$wine['notes'] = array_values( array_filter( array( $fields['note_1'] ?? '', $fields['note_2'] ?? '', $fields['note_3'] ?? '' ) ) );
	$wine['type']  = wn_wine_type_label( $post_id );
	$wine['serve'] = wn_temperature_range( $wine['serve_from'], $wine['serve_to'] );
	$wine['meta']  = array_values(
		array_filter(
			array(
				$wine['vintage'] ? sprintf( /* translators: %s: rok */ __( 'Rocznik %s', 'winnica' ), $wine['vintage'] ) : '',
				$wine['volume'],
				'' !== (string) $wine['alcohol'] ? sprintf( /* translators: %s: procent */ __( 'alk. %s%% obj.', 'winnica' ), wn_number( $wine['alcohol'] ) ) : '',
			)
		)
	);

	return $wine;
}

/**
 * Liczba w polskim zapisie (przecinek dziesiętny, bez zbędnych zer).
 *
 * @param mixed $value Liczba.
 */
function wn_number( mixed $value ): string {
	return str_replace( '.', ',', rtrim( rtrim( number_format( (float) $value, 1, '.', '' ), '0' ), '.' ) );
}

/**
 * Zakres temperatur: „8–10°C”.
 *
 * @param mixed $from Od.
 * @param mixed $to   Do.
 */
function wn_temperature_range( mixed $from, mixed $to ): string {
	if ( '' === (string) $from && '' === (string) $to ) {
		return '';
	}

	$range = '' !== (string) $from && '' !== (string) $to && (float) $from !== (float) $to
		? wn_number( $from ) . '–' . wn_number( $to )
		: wn_number( '' !== (string) $from ? $from : $to );

	return $range . '°C';
}

/**
 * Znacznik czasu z daty ACF („Y-m-d H:i:s” w strefie czasowej strony).
 *
 * @param string $datetime Data z pola ACF.
 * @return int|false
 */
function wn_local_timestamp( string $datetime ): int|false {
	$date = $datetime ? DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $datetime, wp_timezone() ) : false;

	return $date ? $date->getTimestamp() : false;
}
