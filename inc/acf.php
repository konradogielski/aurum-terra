<?php
/**
 * ACF Pro: strona opcji, punkt zapisu/odczytu acf-json, bezpieczny odczyt pól.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

/**
 * Czy działa ACF Pro (strony opcji i Flexible Content są tylko w Pro).
 */
function wn_acf_active(): bool {
	return function_exists( 'get_field' ) && function_exists( 'acf_add_options_page' );
}

/*
 * Grupy pól zapisywane w motywie (acf-json/), wersjonowane w git.
 */
add_filter(
	'acf/settings/save_json',
	static fn(): string => get_template_directory() . '/acf-json'
);

add_filter(
	'acf/settings/load_json',
	static function ( array $paths ): array {
		$paths[] = get_template_directory() . '/acf-json';
		return $paths;
	}
);

add_action( 'acf/init', 'wn_register_options_page' );

/**
 * Strona opcji „Ustawienia winnicy”.
 */
function wn_register_options_page(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Ustawienia winnicy', 'winnica' ),
			'menu_title' => __( 'Ustawienia winnicy', 'winnica' ),
			'menu_slug'  => 'ustawienia-winnicy',
			'capability' => 'edit_theme_options',
			'position'   => 59,
			'icon_url'   => 'dashicons-location-alt',
			'redirect'   => false,
		)
	);
}

add_action( 'admin_notices', 'wn_acf_missing_notice' );

/**
 * Komunikat w panelu, gdy brakuje ACF Pro.
 */
function wn_acf_missing_notice(): void {
	if ( wn_acf_active() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'Motyw Winnica wymaga wtyczki Advanced Custom Fields PRO. Bez niej treści stron i ustawienia winnicy nie będą widoczne.', 'winnica' )
	);
}

/**
 * Wartość ze strony opcji. Bez ACF lub dla pustego pola zwraca $default.
 * Wartość false (np. wyłączony przełącznik) jest zwracana bez zmian.
 *
 * @param string $name    Nazwa pola.
 * @param mixed  $default Wartość domyślna.
 */
function wn_option( string $name, mixed $default = null ): mixed {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}

	$value = get_field( $name, 'option' );

	return ( null === $value || '' === $value ) ? $default : $value;
}

/**
 * Wiersze repeatera ze strony opcji (zawsze tablica).
 *
 * @param string $name Nazwa pola repeatera.
 * @return array<int,array<string,mixed>>
 */
function wn_option_rows( string $name ): array {
	$rows = wn_option( $name, array() );

	return is_array( $rows ) ? $rows : array();
}

add_filter( 'use_block_editor_for_post_type', 'wn_classic_editor_for_pages', 10, 2 );

/**
 * Strony edytuje się w klasycznym ekranie – ich treść to sekcje ACF.
 * Edytor blokowy zostaje dla Aktualności i Wydarzeń (tekst ze zdjęciami).
 * Wina nie mają pola treści, więc i tak mają klasyczny ekran.
 *
 * @param bool   $use_block_editor Czy użyć edytora blokowego.
 * @param string $post_type        Typ treści.
 */
function wn_classic_editor_for_pages( bool $use_block_editor, string $post_type ): bool {
	return 'page' === $post_type ? false : $use_block_editor;
}
