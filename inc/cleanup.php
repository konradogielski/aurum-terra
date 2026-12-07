<?php
/**
 * Porządki: emoji, oEmbed, zbędne wpisy w wp_head, komentarze.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'wn_cleanup_head' );

/**
 * Usuwa emoji, oEmbed discovery i zbędne linki z <head>.
 */
function wn_cleanup_head(): void {
	// Emoji.
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' ); // Zostawione w core dla zgodności – inaczej ostrzeżenie „deprecated”.
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );

	// oEmbed (osadzanie naszej strony u innych). Osadzanie np. YouTube we wpisach działa dalej.
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );

	// Zbędne wpisy w <head>.
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
}

add_filter( 'tiny_mce_plugins', 'wn_disable_tinymce_emoji' );

/**
 * Wyłącza wtyczkę emoji w TinyMCE (pola WYSIWYG w ACF).
 *
 * @param array<int,string> $plugins Wtyczki TinyMCE.
 * @return array<int,string>
 */
function wn_disable_tinymce_emoji( array $plugins ): array {
	return array_values( array_diff( $plugins, array( 'wpemoji' ) ) );
}

add_action( 'wp_enqueue_scripts', 'wn_dequeue_embed', 100 );

/**
 * Skrypt wp-embed nie jest potrzebny.
 */
function wn_dequeue_embed(): void {
	wp_deregister_script( 'wp-embed' );
}

/*
 * XML-RPC i pingbacki – nieużywane, częsty cel ataków.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	static function ( array $headers ): array {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

/*
 * Komentarze – wyłączone w całym serwisie.
 */
add_action( 'init', 'wn_disable_comments_support', 100 );

/**
 * Usuwa obsługę komentarzy i trackbacków ze wszystkich typów treści.
 */
function wn_disable_comments_support(): void {
	foreach ( get_post_types() as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}

add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

add_action( 'admin_menu', 'wn_disable_comments_admin_menu' );

/**
 * Ukrywa pozycje komentarzy w panelu.
 */
function wn_disable_comments_admin_menu(): void {
	remove_menu_page( 'edit-comments.php' );
	remove_submenu_page( 'options-general.php', 'options-discussion.php' );
}

add_action( 'admin_init', 'wn_disable_comments_admin_pages' );

/**
 * Przekierowanie ze stron komentarzy i usunięcie widżetu z kokpitu.
 */
function wn_disable_comments_admin_pages(): void {
	global $pagenow;

	if ( in_array( $pagenow, array( 'edit-comments.php', 'options-discussion.php' ), true ) ) {
		wp_safe_redirect( admin_url() );
		exit;
	}

	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
}

add_action( 'admin_bar_menu', 'wn_disable_comments_admin_bar', 999 );

/**
 * Usuwa ikonę komentarzy z paska admina.
 *
 * @param WP_Admin_Bar $bar Pasek admina.
 */
function wn_disable_comments_admin_bar( WP_Admin_Bar $bar ): void {
	$bar->remove_node( 'comments' );
}
