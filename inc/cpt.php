<?php
/**
 * Typy treści: wino (+ taksonomia „kolor wina”), wydarzenie. Wpisy = Aktualności.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'wn_register_content_types' );

/**
 * Rejestracja CPT i taksonomii.
 */
function wn_register_content_types(): void {
	register_post_type(
		'wino',
		array(
			'labels'        => array(
				'name'               => __( 'Wina', 'winnica' ),
				'singular_name'      => __( 'Wino', 'winnica' ),
				'add_new'            => __( 'Dodaj wino', 'winnica' ),
				'add_new_item'       => __( 'Dodaj wino', 'winnica' ),
				'edit_item'          => __( 'Edytuj wino', 'winnica' ),
				'view_item'          => __( 'Zobacz wino', 'winnica' ),
				'all_items'          => __( 'Wszystkie wina', 'winnica' ),
				'search_items'       => __( 'Szukaj win', 'winnica' ),
				'not_found'          => __( 'Brak win', 'winnica' ),
				'featured_image'     => __( 'Zdjęcie butelki', 'winnica' ),
				'set_featured_image' => __( 'Ustaw zdjęcie butelki', 'winnica' ),
				'archives'           => __( 'Nasze wina', 'winnica' ),
			),
			'public'        => true,
			'has_archive'   => false, // Lista win = strona „Nasze wina” (templates/nasze-wina.php).
			'rewrite'       => array(
				'slug'       => 'wina',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-star-filled',
			'menu_position' => 20,
			'supports'      => array( 'title', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	// Kolor wina: tylko do porządkowania i filtra na archiwum (?kolor=biale) – bez własnych archiwów.
	register_taxonomy(
		'kolor-wina',
		'wino',
		array(
			'labels'            => array(
				'name'          => __( 'Kolor wina', 'winnica' ),
				'singular_name' => __( 'Kolor wina', 'winnica' ),
				'all_items'     => __( 'Wszystkie kolory', 'winnica' ),
				'add_new_item'  => __( 'Dodaj kolor', 'winnica' ),
				'edit_item'     => __( 'Edytuj kolor', 'winnica' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);

	register_post_type(
		'wydarzenie',
		array(
			'labels'        => array(
				'name'          => __( 'Wydarzenia', 'winnica' ),
				'singular_name' => __( 'Wydarzenie', 'winnica' ),
				'add_new'       => __( 'Dodaj wydarzenie', 'winnica' ),
				'add_new_item'  => __( 'Dodaj wydarzenie', 'winnica' ),
				'edit_item'     => __( 'Edytuj wydarzenie', 'winnica' ),
				'all_items'     => __( 'Wszystkie wydarzenia', 'winnica' ),
				'not_found'     => __( 'Brak wydarzeń', 'winnica' ),
				'archives'      => __( 'Wydarzenia', 'winnica' ),
			),
			'public'        => true,
			'has_archive'   => 'wydarzenia',
			'rewrite'       => array(
				'slug'       => 'wydarzenia',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'show_in_rest'  => true,
		)
	);
}

/**
 * Kolory win (terminy taksonomii) – tworzone przy aktywacji motywu i w seedzie.
 *
 * @return array<string,string> slug => nazwa
 */
function wn_wine_color_terms(): array {
	return array(
		'biale'    => __( 'Białe', 'winnica' ),
		'czerwone' => __( 'Czerwone', 'winnica' ),
		'rozowe'   => __( 'Różowe', 'winnica' ),
		'musujace' => __( 'Musujące', 'winnica' ),
	);
}

/**
 * Tworzy brakujące terminy „kolor wina”.
 */
function wn_ensure_wine_color_terms(): void {
	foreach ( wn_wine_color_terms() as $slug => $name ) {
		if ( ! term_exists( $slug, 'kolor-wina' ) ) {
			wp_insert_term( $name, 'kolor-wina', array( 'slug' => $slug ) );
		}
	}
}

add_action( 'after_switch_theme', 'wn_activate_theme' );

/**
 * Wersja reguł adresów motywu. Zmiana = jednorazowe odświeżenie permalinków
 * (bez ręcznego zapisywania Ustawień → Bezpośrednie odnośniki).
 */
const WN_REWRITE_VERSION = '2';

add_action(
	'init',
	static function (): void {
		if ( get_option( 'wn_rewrite_version' ) !== WN_REWRITE_VERSION ) {
			flush_rewrite_rules();
			update_option( 'wn_rewrite_version', WN_REWRITE_VERSION );
		}
	},
	99
);

/**
 * Adres strony „Nasze wina” (pierwsza strona z szablonem „Nasze wina”).
 */
function wn_wines_url(): string {
	static $url = null;

	if ( null === $url ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => 'templates/nasze-wina.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'fields'         => 'ids',
			)
		);
		$url   = $pages ? (string) get_permalink( $pages[0] ) : home_url( '/' );
	}

	return $url;
}

/**
 * Aktywacja motywu: CPT, terminy, odświeżenie permalinków.
 */
function wn_activate_theme(): void {
	wn_register_content_types();
	wn_ensure_wine_color_terms();
	flush_rewrite_rules();
}

add_action( 'pre_get_posts', 'wn_archive_queries' );

/**
 * Archiwum wydarzeń: tylko nadchodzące, od najbliższego.
 *
 * @param WP_Query $query Zapytanie.
 */
function wn_archive_queries( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'wydarzenie' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'meta_key', 'event_start' );
		$query->set( 'orderby', 'meta_value' );
		$query->set( 'order', 'ASC' );
		$query->set(
			'meta_query',
			array(
				array(
					'key'     => 'event_start',
					'value'   => current_time( 'Y-m-d 00:00:00' ),
					'compare' => '>=',
					'type'    => 'DATETIME',
				),
			)
		);
	}
}

/*
 * Wpisy wyświetlane jako „Aktualności”.
 */
add_filter(
	'post_type_labels_post',
	static function ( object $labels ): object {
		$labels->name          = __( 'Aktualności', 'winnica' );
		$labels->menu_name     = __( 'Aktualności', 'winnica' );
		$labels->all_items     = __( 'Wszystkie aktualności', 'winnica' );
		$labels->add_new_item  = __( 'Dodaj aktualność', 'winnica' );
		$labels->singular_name = __( 'Aktualność', 'winnica' );
		return $labels;
	}
);

add_filter( 'acf/prepare_field/name=related_product', 'wn_hide_shop_fields' );

/**
 * Pole „powiązany produkt” widoczne dopiero po włączeniu WooCommerce.
 *
 * @param array|false $field Pole ACF.
 * @return array|false
 */
function wn_hide_shop_fields( $field ) {
	return class_exists( 'WooCommerce' ) ? $field : false;
}
