<?php
/**
 * SEO: meta description, Open Graph / Twitter, dane strukturalne JSON-LD.
 * Wyłącza się sam, gdy działa wtyczka SEO (Yoast, Rank Math, SEOPress, AIOSEO).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

/**
 * Czy SEO obsługuje wtyczka.
 */
function wn_seo_plugin_active(): bool {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Tekst do meta description: zajawka → opis wina → opcja → opis witryny.
 */
function wn_seo_description(): string {
	$text = '';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$text = has_excerpt( $post ) ? $post->post_excerpt : '';
			if ( '' === $text && 'wino' === $post->post_type && function_exists( 'get_field' ) ) {
				$text = (string) get_field( 'description', $post->ID );
			}
		}
	} elseif ( is_post_type_archive( 'wydarzenie' ) ) {
		$text = (string) wn_option( 'events_intro', '' );
	}

	if ( '' === $text ) {
		$text = (string) wn_option( 'seo_description', '' );
	}
	if ( '' === $text ) {
		$text = get_bloginfo( 'description' );
	}

	return wp_html_excerpt( trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $text ) ) ), 160, '…' );
}

/**
 * Obraz do udostępniania: obrazek wyróżniający → domyślny z opcji.
 *
 * @return array{0:string,1:int,2:int}|null
 */
function wn_seo_image(): ?array {
	$id = is_singular() ? (int) get_post_thumbnail_id() : 0;
	if ( ! $id ) {
		$id = (int) wn_option( 'og_image', 0 );
	}
	$src = $id ? wp_get_attachment_image_src( $id, 'wn-wide' ) : false;

	return $src ? array( (string) $src[0], (int) $src[1], (int) $src[2] ) : null;
}

add_action( 'wp_head', 'wn_seo_meta', 2 );

/**
 * Meta description, canonical (poza wpisami – te ma WP), OG, Twitter.
 */
function wn_seo_meta(): void {
	if ( wn_seo_plugin_active() || is_404() ) {
		return;
	}

	$description = wn_seo_description();
	$image       = wn_seo_image();
	$url         = is_singular() ? (string) get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
	if ( ! $url && is_post_type_archive() ) {
		$url = (string) get_post_type_archive_link( get_query_var( 'post_type' ) ?: 'post' );
	} elseif ( ! $url && is_home() ) {
		$url = (string) get_permalink( (int) get_option( 'page_for_posts' ) );
	}

	$tags = array(
		'og:locale'    => get_locale(),
		'og:site_name' => wn_site_name(),
		'og:type'      => is_singular( 'post' ) ? 'article' : 'website',
		'og:title'     => wp_get_document_title(),
		'og:url'       => $url,
	);
	if ( $description ) {
		$tags['og:description'] = $description;
	}
	if ( $image ) {
		$tags['og:image']        = $image[0];
		$tags['og:image:width']  = (string) $image[1];
		$tags['og:image:height'] = (string) $image[2];
	}

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	foreach ( $tags as $property => $content ) {
		if ( '' === $content ) {
			continue;
		}
		$value = 'og:url' === $property || 'og:image' === $property ? esc_url( $content ) : esc_attr( $content );
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
}

/**
 * Winnica jako Winery (LocalBusiness) – dane z Ustawień winnicy.
 *
 * @return array<string,mixed>
 */
function wn_schema_winery(): array {
	$schema = array(
		'@type' => 'Winery',
		'@id'   => home_url( '/#winery' ),
		'name'  => wn_site_name(),
		'url'   => home_url( '/' ),
	);

	$description = (string) wn_option( 'seo_description', '' );
	if ( $description ) {
		$schema['description'] = $description;
	}

	$logo = (int) wn_option( 'logo_dark', 0 );
	if ( $logo && wp_get_attachment_url( $logo ) ) {
		$schema['logo'] = wp_get_attachment_url( $logo );
	}
	$image = (int) wn_option( 'og_image', 0 );
	if ( $image && wp_get_attachment_url( $image ) ) {
		$schema['image'] = wp_get_attachment_url( $image );
	}

	$street = (string) wn_option( 'address_street', '' );
	$city   = (string) wn_option( 'address_city', '' );
	if ( $street || $city ) {
		$schema['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $street,
				'postalCode'      => (string) wn_option( 'address_postcode', '' ),
				'addressLocality' => $city,
				'addressCountry'  => 'PL',
			)
		);
	}

	$lat = (string) wn_option( 'map_lat', '' );
	$lng = (string) wn_option( 'map_lng', '' );
	if ( is_numeric( $lat ) && is_numeric( $lng ) ) {
		$schema['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) $lat,
			'longitude' => (float) $lng,
		);
	}
	if ( wn_option( 'map_url' ) ) {
		$schema['hasMap'] = (string) wn_option( 'map_url' );
	}

	$phone = (string) wn_option( 'phone', '' );
	if ( $phone ) {
		$schema['telephone'] = $phone;
	}
	$email = (string) wn_option( 'email', '' );
	if ( is_email( $email ) ) {
		$schema['email'] = $email;
	}

	$same_as = array_values( array_filter( array_map( static fn( $row ) => esc_url_raw( (string) ( $row['url'] ?? '' ) ), wn_option_rows( 'social' ) ) ) );
	if ( $same_as ) {
		$schema['sameAs'] = $same_as;
	}

	$producer = (string) wn_option( 'producer_name', '' );
	if ( $producer ) {
		$schema['legalName'] = $producer;
	}
	$tax_id = preg_replace( '/\D/', '', (string) wn_option( 'producer_tax_id', '' ) );
	if ( $tax_id ) {
		$schema['taxID'] = $tax_id;
	}

	return $schema;
}

/**
 * Wino jako Product – bez ceny i oferty (strona informacyjna, ustawa o wychowaniu w trzeźwości).
 *
 * @param int $post_id ID wina.
 * @return array<string,mixed>
 */
function wn_schema_wine( int $post_id ): array {
	$wine   = wn_wine( $post_id );
	$schema = array(
		'@type'    => 'Product',
		'@id'      => get_permalink( $post_id ) . '#wine',
		'name'     => get_the_title( $post_id ),
		'url'      => get_permalink( $post_id ),
		'category' => 'Wino',
		'brand'    => array( '@id' => home_url( '/#winery' ) ),
		'manufacturer' => array( '@id' => home_url( '/#winery' ) ),
	);

	$description = $wine['description'] ?: get_the_excerpt( $post_id );
	if ( $description ) {
		$schema['description'] = wp_strip_all_tags( (string) $description );
	}

	$images = array_filter( array( get_the_post_thumbnail_url( $post_id, 'wn-bottle' ), $wine['label_image'] ? wp_get_attachment_image_url( (int) $wine['label_image'], 'large' ) : '' ) );
	if ( $images ) {
		$schema['image'] = array_values( $images );
	}

	$properties = array(
		__( 'Typ', 'winnica' )      => $wine['type'],
		__( 'Szczepy', 'winnica' )  => $wine['grapes'],
		__( 'Rocznik', 'winnica' )  => $wine['vintage'],
		__( 'Alkohol', 'winnica' )  => '' !== (string) $wine['alcohol'] ? wn_number( $wine['alcohol'] ) . '% obj.' : '',
		__( 'Pojemność', 'winnica' ) => $wine['volume'],
	);
	foreach ( $properties as $name => $value ) {
		if ( '' !== (string) $value ) {
			$schema['additionalProperty'][] = array(
				'@type' => 'PropertyValue',
				'name'  => $name,
				'value' => (string) $value,
			);
		}
	}

	return $schema;
}

add_action( 'wp_head', 'wn_seo_json_ld', 20 );

/**
 * Wypisuje JSON-LD: Winery (główna, kontakt, wino) i Product na winie.
 */
function wn_seo_json_ld(): void {
	if ( wn_seo_plugin_active() ) {
		return;
	}

	$graph = array();
	// Winery także na winie – Product odwołuje się do niej przez @id.
	if ( is_front_page() || is_page_template( 'templates/kontakt.php' ) || is_singular( 'wino' ) ) {
		$graph[] = wn_schema_winery();
	}
	if ( is_singular( 'wino' ) ) {
		$graph[] = wn_schema_wine( get_queried_object_id() );
	}
	if ( ! $graph ) {
		return;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON zakodowany z JSON_HEX_TAG.
}
