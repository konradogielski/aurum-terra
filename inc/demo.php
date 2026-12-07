<?php
/**
 * Treści demo: Narzędzia → Treści demo.
 * Tworzy wina (dane z etykiet), strony z szablonem „Strona z sekcji” i sekcjami ACF,
 * menu oraz ustawienia czytania. Ponowne uruchomienie pomija istniejące elementy.
 * „Usuń treści demo” kasuje tylko to, co utworzył ten skrypt.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	return;
}

const WN_DEMO_OPTION = 'wn_demo_created';
const WN_TODO        = '[do uzupełnienia]';

add_action( 'admin_menu', 'wn_demo_menu' );

/**
 * Strona narzędzia.
 */
function wn_demo_menu(): void {
	add_management_page(
		__( 'Treści demo', 'winnica' ),
		__( 'Treści demo', 'winnica' ),
		'manage_options',
		'wn-demo',
		'wn_demo_page'
	);
}

/**
 * Widok narzędzia.
 */
function wn_demo_page(): void {
	$created = get_option( WN_DEMO_OPTION, array() );
	$status  = isset( $_GET['wn-demo'] ) ? sanitize_key( wp_unslash( $_GET['wn-demo'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- tylko komunikat.
	$log     = get_transient( 'wn_demo_log' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Treści demo – Aurum Terra', 'winnica' ); ?></h1>

		<?php if ( 'imported' === $status || 'removed' === $status ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( 'imported' === $status ? __( 'Treści demo zostały dodane.', 'winnica' ) : __( 'Treści demo zostały usunięte.', 'winnica' ) ); ?></p></div>
		<?php elseif ( 'no-acf' === $status ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Najpierw włącz ACF PRO.', 'winnica' ); ?></p></div>
		<?php endif; ?>

		<?php if ( is_array( $log ) && $log ) : ?>
			<ul class="ul-disc">
				<?php foreach ( $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php delete_transient( 'wn_demo_log' ); ?>
		<?php endif; ?>

		<p><?php esc_html_e( 'Dodaje 5 win z danymi z etykiet, strony (Strona główna, Nasze wina, O winnicy, Zwiedzanie i degustacje, Aktualności, Kontakt, Polityka prywatności) z sekcjami, menu oraz ustawia stronę główną. Teksty, których nie ma na etykietach, są oznaczone jako „[do uzupełnienia]”.', 'winnica' ); ?></p>
		<p><?php esc_html_e( 'Elementy, które już istnieją (ten sam adres), są pomijane – istniejące treści nie zostaną nadpisane.', 'winnica' ); ?></p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-right:1em">
			<input type="hidden" name="action" value="wn_demo_import">
			<?php wp_nonce_field( 'wn_demo_import' ); ?>
			<?php submit_button( __( 'Dodaj treści demo', 'winnica' ), 'primary', 'submit', false ); ?>
		</form>

		<?php if ( ! empty( $created ) ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block">
				<input type="hidden" name="action" value="wn_demo_remove">
				<?php wp_nonce_field( 'wn_demo_remove' ); ?>
				<label><input type="checkbox" name="confirm" value="1" required> <?php esc_html_e( 'Potwierdzam usunięcie wszystkiego, co dodał import (także po edycji)', 'winnica' ); ?></label>
				<?php submit_button( __( 'Usuń treści demo', 'winnica' ), 'delete', 'submit', false ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

add_action( 'admin_post_wn_demo_import', 'wn_demo_import' );

/**
 * Import treści demo.
 */
function wn_demo_import(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Brak uprawnień.', 'winnica' ) );
	}
	check_admin_referer( 'wn_demo_import' );

	if ( ! wn_acf_active() ) {
		wp_safe_redirect( admin_url( 'tools.php?page=wn-demo&wn-demo=no-acf' ) );
		exit;
	}

	set_transient( 'wn_demo_log', wn_demo_run(), MINUTE_IN_SECONDS * 5 );

	wp_safe_redirect( admin_url( 'tools.php?page=wn-demo&wn-demo=imported' ) );
	exit;
}

/**
 * Właściwy import (bez formularza – do testów i WP-CLI: wp eval 'wn_demo_run();').
 *
 * @return array<int,string> Log.
 */
function wn_demo_run(): array {
	$created = get_option( WN_DEMO_OPTION, array() );
	$created = array_merge(
		array(
			'posts' => array(),
			'menus' => array(),
		),
		is_array( $created ) ? $created : array()
	);
	$log     = array();

	wn_ensure_wine_color_terms();

	// --- Wina ---------------------------------------------------------------------
	$wines = array();
	foreach ( wn_demo_wines() as $order => $wine ) {
		$existing = get_page_by_path( $wine['slug'], OBJECT, 'wino' );
		if ( $existing ) {
			$wines[ $wine['slug'] ] = $existing->ID;
			/* translators: %s: nazwa */
			$log[] = sprintf( __( 'Wino „%s” już istnieje – pominięte.', 'winnica' ), $wine['title'] );
			continue;
		}

		$id = wp_insert_post(
			array(
				'post_type'   => 'wino',
				'post_status' => 'publish',
				'post_title'  => $wine['title'],
				'post_name'   => $wine['slug'],
				'menu_order'  => $order + 1,
			),
			true
		);

		if ( is_wp_error( $id ) ) {
			$log[] = $id->get_error_message();
			continue;
		}

		wp_set_object_terms( $id, $wine['color'], 'kolor-wina' );
		foreach ( $wine['fields'] as $name => $value ) {
			update_field( 'field_wn_wine_' . $name, $value, $id );
		}

		$wines[ $wine['slug'] ] = $id;
		$created['posts'][]     = $id;
		/* translators: %s: nazwa */
		$log[] = sprintf( __( 'Dodano wino „%s”.', 'winnica' ), $wine['title'] );
	}

	// --- Strony -------------------------------------------------------------------
	$pages = array();
	foreach ( array( 'strona-glowna', 'wina', 'o-winnicy', 'zwiedzanie-i-degustacje', 'aktualnosci', 'kontakt' ) as $slug ) {
		$pages[ $slug ] = wn_demo_page_id( $slug, $created, $log );
	}

	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( ! $privacy || ! get_post( $privacy ) ) {
		$privacy = wn_demo_page_id( 'polityka-prywatnosci', $created, $log );
		update_option( 'wp_page_for_privacy_policy', $privacy );
	}
	$pages['polityka-prywatnosci'] = $privacy;

	$urls = array(
		'wines'   => (string) get_permalink( $pages['wina'] ),
		'about'   => (string) get_permalink( $pages['o-winnicy'] ),
		'visit'   => (string) get_permalink( $pages['zwiedzanie-i-degustacje'] ),
		'contact' => (string) get_permalink( $pages['kontakt'] ),
	);

	foreach ( wn_demo_pages( $urls, $wines ) as $slug => $page ) {
		$id = $pages[ $slug ] ?? 0;

		// Sekcje tylko dla stron utworzonych teraz przez skrypt (bez nadpisywania).
		if ( ! $id || ! in_array( $id, $created['posts'], true ) || get_post_meta( $id, '_wn_demo_filled', true ) ) {
			continue;
		}

		wp_update_post(
			array(
				'ID'           => $id,
				'post_excerpt' => $page['excerpt'] ?? '',
				'post_content' => $page['content'] ?? '',
			)
		);

		update_post_meta( $id, '_wp_page_template', $page['template'] ?? ( isset( $page['sections'] ) ? 'templates/page-builder.php' : 'default' ) );
		if ( isset( $page['sections'] ) ) {
			update_field( 'field_wn_sections', $page['sections'], $id );
		}

		update_post_meta( $id, '_wn_demo_filled', 1 );
	}

	// --- Czytanie: strona główna i aktualności ------------------------------------
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $pages['strona-glowna'] );
		update_option( 'page_for_posts', $pages['aktualnosci'] );
		$log[] = __( 'Ustawiono stronę główną i stronę aktualności.', 'winnica' );
	}

	// --- Menu ---------------------------------------------------------------------
	$main_items = array(
		array( 'page', $pages['o-winnicy'] ),
		array( 'page', $pages['wina'] ),
		array( 'page', $pages['zwiedzanie-i-degustacje'] ),
		array( 'page', $pages['aktualnosci'] ),
		array( 'page', $pages['kontakt'] ),
	);

	$menus = array(
		'primary' => array( __( 'Menu główne', 'winnica' ), $main_items ),
		'footer'  => array( __( 'Winnica', 'winnica' ), $main_items ),
		'legal'   => array( __( 'Informacje prawne', 'winnica' ), array( array( 'page', $pages['polityka-prywatnosci'] ) ) ),
	);

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => list( $name, $items ) ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			/* translators: %s: nazwa menu */
			$log[] = sprintf( __( 'Menu „%s” – lokalizacja ma już przypisane menu, pominięte.', 'winnica' ), $name );
			continue;
		}

		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			$existing = wp_get_nav_menu_object( $name );
			$menu_id  = $existing ? $existing->term_id : 0;
		} else {
			$created['menus'][] = $menu_id;
			foreach ( $items as $item ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					'page' === $item[0]
						? array(
							'menu-item-object-id' => $item[1],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
						: array(
							'menu-item-title'  => $item[2],
							'menu-item-url'    => $item[1],
							'menu-item-type'   => 'custom',
							'menu-item-status' => 'publish',
						)
				);
			}
		}

		if ( $menu_id ) {
			$locations[ $location ] = $menu_id;
			/* translators: %s: nazwa menu */
			$log[] = sprintf( __( 'Menu „%s” przypisane.', 'winnica' ), $name );
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	// --- Ustawienia winnicy (tylko puste pola) ------------------------------------
	// Wartości domyślne pól ACF działają tylko w formularzu – zapisujemy je, żeby były na stronie.
	foreach ( (array) acf_get_fields( 'group_wn_settings' ) as $field ) {
		$default = $field['default_value'] ?? '';
		if ( '' !== $default && false !== $default && null === get_field( $field['name'], 'option', false ) ) {
			update_field( $field['key'], $default, 'option' );
		}
	}

	if ( 'draft' === get_post_status( $pages['polityka-prywatnosci'] ) ) {
		$log[] = __( 'Strona „Polityka prywatności” jest szkicem – opublikuj ją po uzupełnieniu treści.', 'winnica' );
	}

	if ( ! get_field( 'footer_text', 'option' ) ) {
		update_field( 'field_wn_opt_footer_text', 'Rodzinna winnica u podnóża Gór Złotych.', 'option' );
	}
	// --- Kontakt: formularz CF7 + szablon „Kontakt” ----------------------------------
	$log = array_merge( $log, wn_demo_contact( $pages['kontakt'], $pages['polityka-prywatnosci'], $created ) );

	update_option( WN_DEMO_OPTION, $created, false );
	flush_rewrite_rules();

	return $log;
}

/**
 * ID strony o danym adresie – istniejącej albo nowo utworzonej (pustej).
 *
 * @param string                 $slug    Adres strony.
 * @param array<string,int[]>    $created Rejestr utworzonych elementów (przez referencję).
 * @param array<int,string>      $log     Log (przez referencję).
 */
function wn_demo_page_id( string $slug, array &$created, array &$log ): int {
	$titles = array(
		'strona-glowna'           => __( 'Strona główna', 'winnica' ),
		'wina'                    => __( 'Nasze wina', 'winnica' ),
		'o-winnicy'               => __( 'O winnicy', 'winnica' ),
		'zwiedzanie-i-degustacje' => __( 'Zwiedzanie i degustacje', 'winnica' ),
		'aktualnosci'             => __( 'Aktualności', 'winnica' ),
		'kontakt'                 => __( 'Kontakt', 'winnica' ),
		'polityka-prywatnosci'    => __( 'Polityka prywatności', 'winnica' ),
	);

	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		/* translators: %s: tytuł strony */
		$log[] = sprintf( __( 'Strona „%s” już istnieje – pominięta.', 'winnica' ), $existing->post_title );
		return $existing->ID;
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $titles[ $slug ] ?? $slug,
			'post_name'   => $slug,
		)
	);

	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}

	$created['posts'][] = $id;
	/* translators: %s: tytuł strony */
	$log[] = sprintf( __( 'Dodano stronę „%s”.', 'winnica' ), $titles[ $slug ] ?? $slug );

	return $id;
}

add_action( 'admin_post_wn_demo_remove', 'wn_demo_remove' );

/**
 * Usuwa elementy utworzone przez import demo.
 */
function wn_demo_remove(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Brak uprawnień.', 'winnica' ) );
	}
	check_admin_referer( 'wn_demo_remove' );

	if ( empty( $_POST['confirm'] ) ) {
		wp_safe_redirect( admin_url( 'tools.php?page=wn-demo' ) );
		exit;
	}

	$created = get_option( WN_DEMO_OPTION, array() );

	foreach ( (array) ( $created['menus'] ?? array() ) as $menu_id ) {
		wp_delete_nav_menu( (int) $menu_id );
	}

	foreach ( (array) ( $created['posts'] ?? array() ) as $post_id ) {
		$post_id = (int) $post_id;
		foreach ( array( 'page_on_front', 'page_for_posts', 'wp_page_for_privacy_policy' ) as $option ) {
			if ( (int) get_option( $option ) === $post_id ) {
				update_option( $option, 0 );
			}
		}
		wp_delete_post( $post_id, true );
	}

	if ( ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'posts' );
	}

	delete_option( WN_DEMO_OPTION );
	wp_safe_redirect( admin_url( 'tools.php?page=wn-demo&wn-demo=removed' ) );
	exit;
}

/**
 * Formularz kontaktowy CF7 i szablon „Kontakt” dla strony kontaktu.
 * Działa też na stronie z wcześniejszego importu (szablon „Strona z sekcji”, bez formularza).
 *
 * @param int                 $page_id    ID strony Kontakt.
 * @param int                 $privacy_id ID polityki prywatności.
 * @param array<string,int[]> $created    Rejestr utworzonych elementów (przez referencję).
 * @return array<int,string> Log.
 */
function wn_demo_contact( int $page_id, int $privacy_id, array &$created ): array {
	if ( ! $page_id || ! class_exists( 'WPCF7_ContactForm' ) ) {
		return array( __( 'Contact Form 7 nie jest aktywny – formularz kontaktowy pominięty.', 'winnica' ) );
	}

	if ( get_field( 'contact_form', $page_id ) ) {
		return array();
	}

	$is_demo_page = in_array( $page_id, $created['posts'], true );
	$template     = get_page_template_slug( $page_id );
	if ( ! $is_demo_page && '' !== $template && 'templates/kontakt.php' !== $template ) {
		return array( __( 'Strona „Kontakt” ma własny szablon – formularz pominięty.', 'winnica' ) );
	}

	$privacy = $privacy_id ? get_permalink( $privacy_id ) : '';
	$form    = WPCF7_ContactForm::get_template(
		array(
			'title'  => 'Formularz kontaktowy – Aurum Terra',
			'locale' => get_locale(),
		)
	);

	$form->set_properties(
		array(
			'form' => implode(
				"\n",
				array(
					'<p><label>Imię i nazwisko<br>[text* your-name autocomplete:name]</label></p>',
					'<p><label>E-mail<br>[email* your-email autocomplete:email]</label></p>',
					'<p><label>Telefon (opcjonalnie)<br>[tel your-phone autocomplete:tel]</label></p>',
					'<p><label>Temat<br>[select your-subject "Zwiedzanie i degustacja" "Wizyta grupy" "Inne pytanie"]</label></p>',
					'<p><label>Wiadomość<br>[textarea* your-message]</label></p>',
					'<p>[acceptance your-consent] Zgadzam się na przetwarzanie moich danych w celu odpowiedzi na wiadomość.' . ( $privacy ? ' Więcej w <a href="' . esc_url( $privacy ) . '">polityce prywatności</a>.' : '' ) . ' [/acceptance]</p>',
					'<p>[submit "Wyślij wiadomość"]</p>',
				)
			),
			'mail' => array(
				'active'             => true,
				'subject'            => '[_site_title]: [your-subject]',
				'sender'             => '[_site_title] <wordpress@[_site_domain]>',
				'recipient'          => is_email( (string) get_field( 'email', 'option' ) ) ? (string) get_field( 'email', 'option' ) : '[_site_admin_email]',
				'body'               => "Od: [your-name] <[your-email]>\nTelefon: [your-phone]\nTemat: [your-subject]\n\n[your-message]\n\n-- \nWiadomość z formularza na [_site_url]",
				'additional_headers' => 'Reply-To: [your-email]',
				'attachments'        => '',
				'use_html'           => false,
				'exclude_blank'      => true,
			),
		)
	);
	$form_id = $form->save();

	if ( ! $form_id ) {
		return array( __( 'Nie udało się utworzyć formularza kontaktowego.', 'winnica' ) );
	}

	$created['posts'][] = (int) $form_id;
	update_post_meta( $page_id, '_wp_page_template', 'templates/kontakt.php' );
	update_field( 'field_wn_contact_contact_form', (int) $form_id, $page_id );
	update_field( 'field_wn_contact_form_heading', 'Napisz do nas', $page_id );

	return array( __( 'Dodano formularz kontaktowy i szablon „Kontakt”.', 'winnica' ) );
}

/**
 * Link ACF.
 *
 * @param string $title Tekst.
 * @param string $url   Adres.
 * @return array<string,string>
 */
function wn_demo_link( string $title, string $url ): array {
	return array(
		'title'  => $title,
		'url'    => $url,
		'target' => '',
	);
}

/**
 * Wina – dane przepisane z etykiet (rocznik 2026). Frankovka: etykieta w przygotowaniu.
 *
 * @return array<int,array<string,mixed>>
 */
function wn_demo_wines(): array {
	$common = array(
		'vintage'   => '2026',
		'volume'    => '750 ml',
		'alcohol'   => 12,
		'allergens' => 'Zawiera siarczyny.',
	);

	return array(
		array(
			'slug'   => 'solaris',
			'title'  => 'Solaris',
			'color'  => 'biale',
			'fields' => $common + array(
				'pair'        => 'soczysta-morela',
				'sweetness'   => 'półsłodkie',
				'grapes'      => 'Solaris',
				'lot'         => 'L-SOL/01/26',
				'description' => '<p>Na bazie gron odmiany Solaris. Urzeka aromatami grejpfruta, limonki i dojrzałych cytrusów, wzbogaconych delikatną nutą owoców tropikalnych. Naturalny cukier resztkowy subtelnie równoważy żywą kwasowość, tworząc harmonijne, soczyste i niezwykle świeże wino o długim finiszu.</p>',
				'note_1'      => 'krągłe',
				'note_2'      => 'harmonijne',
				'note_3'      => 'egzotyczne',
				'pairings'    => array(
					array( 'icon' => 'asian', 'text' => 'kuchni azjatyckiej i pikantnej' ),
					array( 'icon' => 'cheese', 'text' => 'serów z niebieską pleśnią' ),
					array( 'icon' => 'dessert', 'text' => 'deserów owocowych i tarty cytrynowej' ),
				),
				'serve_from'  => 8,
				'serve_to'    => 10,
				'energy'      => '306,5 kJ / 74 kcal',
			),
		),
		array(
			'slug'   => 'seyval-blanc',
			'title'  => 'Seyval Blanc',
			'color'  => 'biale',
			'fields' => $common + array(
				'pair'        => 'gorska-laka',
				'sweetness'   => 'wytrawne',
				'grapes'      => 'Seyval Blanc',
				'lot'         => 'L-SEY/01/26',
				'description' => '<p>Z gron odmiany Seyval Blanc. O wyraźnie świeżym, cytrusowym charakterze. W aromacie dominują cytrusy, skórka limonki oraz delikatne nuty białych kwiatów i zielonych owoców. Wyraźna kwasowość nadaje mu energii i lekkości, pozostawiając czysty, rześki finisz.</p>',
				'note_1'      => 'mineralne',
				'note_2'      => 'rześkie',
				'note_3'      => 'owocowe',
				'pairings'    => array(
					array( 'icon' => 'fish', 'text' => 'ryb morskich i owoców morza' ),
					array( 'icon' => 'cheese', 'text' => 'kozich serów' ),
					array( 'icon' => 'salad', 'text' => 'sałatek z winegretem' ),
					array( 'icon' => 'meat', 'text' => 'wieprzowiny i drobiu' ),
				),
				'serve_from'  => 8,
				'serve_to'    => 10,
				'energy'      => '286 kJ / 69 kcal',
			),
		),
		array(
			'slug'   => 'cabernet-cortis',
			'title'  => 'Cabernet Cortis',
			'color'  => 'czerwone',
			'fields' => $common + array(
				'pair'        => 'dzika-roza',
				'sweetness'   => 'wytrawne',
				'grapes'      => 'Cabernet Cortis',
				'lot'         => 'L-CC/01/26',
				'description' => '<p>Z gron odmiany Cabernet Cortis, leżakowane w beczce z francuskiego dębu. W aromacie i smaku ciemne owoce leśne, jeżyna i czarna porzeczka łączą się z nutami przypraw oraz subtelnym akcentem beczki. Wytrawne, o wyraźnej strukturze i trwałym finiszu.</p>',
				'note_1'      => 'wytrawne',
				'note_2'      => 'beczkowe',
				'note_3'      => 'owocowe',
				'pairings'    => array(
					array( 'icon' => 'meat', 'text' => 'pieczonych mięs i wołowiny' ),
					array( 'icon' => 'game', 'text' => 'dziczyzny i grzybów' ),
					array( 'icon' => 'cheese', 'text' => 'dojrzewających, twardych serów' ),
				),
				'serve_from'  => 16,
				'serve_to'    => 18,
				'energy'      => '290 kJ / 72 kcal',
			),
		),
		array(
			'slug'   => 'cuvee-no-1',
			'title'  => 'Cuvée №1',
			'color'  => 'czerwone',
			'fields' => $common + array(
				'pair'        => 'wrzosowe-pole',
				'sweetness'   => 'wytrawne',
				'grapes'      => 'Léon Millot, Maréchal Foch',
				'lot'         => 'L-CUV/01/26',
				'description' => '<p>Kupaż odmian Léon Millot i Maréchal Foch, leżakowany w beczce dębowej. Wyczuwalne ciemne owoce, nuty ziół oraz głębia nadana przez dąb. Wytrawne, o pełnej strukturze, miękkości i wyrazistym finiszu.</p>',
				'note_1'      => 'wytrawne',
				'note_2'      => 'beczkowe',
				'note_3'      => 'treściwe',
				'pairings'    => array(
					array( 'icon' => 'meat', 'text' => 'pieczeni i duszonych mięs' ),
					array( 'icon' => 'mushroom', 'text' => 'dań z grzybami leśnymi' ),
					array( 'icon' => 'cheese', 'text' => 'dojrzewających serów i wędlin' ),
				),
				'serve_from'  => 16,
				'serve_to'    => 18,
				'energy'      => '274 kJ / 66 kcal',
			),
		),
		array(
			'slug'   => 'frankovka-modra',
			'title'  => 'Frankovka Modrá',
			'color'  => 'czerwone',
			'fields' => $common + array(
				'pair'        => 'lesne-runo',
				'sweetness'   => 'wytrawne',
				'grapes'      => 'Frankovka Modrá',
				'description' => '<p>' . WN_TODO . '</p>',
			),
		),
	);
}

/**
 * Strony i ich sekcje (układ strony głównej wg projektu ze Stitch).
 *
 * @param array<string,string> $urls  Adresy stron.
 * @param array<string,int>    $wines ID win wg sluga.
 * @return array<string,array<string,mixed>>
 */
function wn_demo_pages( array $urls, array $wines ): array {
	$label_text = 'Aurum Terra to rodzinna winnica, której uprawy zlokalizowane są na stokach okolic Złotego Stoku, u podnóża Gór Złotych. Chłodniejsze noce oraz górski mikroklimat pozwalają nam zachować intensywną świeżość i wyrazisty aromat owoców.';
	$todo_card  = array(
		'meta'        => WN_TODO,
		'description' => WN_TODO,
		'includes'    => WN_TODO,
		'button'      => wn_demo_link( 'Zapytaj o termin', $urls['contact'] ),
		'featured'    => 0,
	);
	$look       = static fn( string $bg = 'mist', array $extra = array() ): array => array_merge(
		array(
			'background' => $bg,
			'wine_pair'  => 'wrzosowe-pole',
			'anchor'     => '',
			'sygnet'     => 0,
		),
		$extra
	);
	$visit_cta  = array_merge(
		array(
			'acf_fc_layout'    => 'cta',
			'overline'         => 'Odwiedź nas',
			'heading'          => 'Zapraszamy do Złotego Stoku',
			'text'             => 'ul. Staszica 16/1, 57-250 Złoty Stok',
			'button'           => wn_demo_link( 'Zapytaj o wizytę', $urls['contact'] ),
			'button_secondary' => wn_demo_link( 'Jak dojechać', $urls['contact'] . '#dojazd' ),
		),
		$look( 'wine-light', array( 'sygnet' => 1 ) )
	);
	$varieties  = array_merge(
		array(
			'acf_fc_layout' => 'varieties',
			'overline'      => 'Winnica',
			'heading'       => 'Na stokach okolic Złotego Stoku',
			'text'          => $label_text,
			'items'         => array(
				array( 'name' => 'Solaris', 'type' => 'white', 'description' => '' ),
				array( 'name' => 'Seyval Blanc', 'type' => 'white', 'description' => '' ),
				array( 'name' => 'Cabernet Cortis', 'type' => 'red', 'description' => '' ),
				array( 'name' => 'Léon Millot', 'type' => 'red', 'description' => '' ),
				array( 'name' => 'Maréchal Foch', 'type' => 'red', 'description' => '' ),
				array( 'name' => 'Frankovka Modrá', 'type' => 'red', 'description' => '' ),
			),
		),
		$look( 'basalt', array( 'sygnet' => 1 ) )
	);
	$map        = array_merge(
		array(
			'acf_fc_layout' => 'map',
			'overline'      => 'Dojazd',
			'heading'       => 'Jak do nas trafić',
			'text'          => '<p>' . WN_TODO . '</p>',
			'show_contact'  => 1,
			'map_image'     => 0,
		),
		$look( 'mist', array( 'anchor' => 'dojazd' ) )
	);

	return array(
		'strona-glowna'           => array(
			'sections' => array(
				array_merge(
					array(
						'acf_fc_layout'    => 'hero',
						'overline'         => '',
						'region'           => 1,
						'heading'          => 'Złota Ziemia u podnóża Gór Złotych',
						'text'             => 'Rodzinna winnica na stokach okolic Złotego Stoku.',
						'button'           => wn_demo_link( 'Odkryj nasze wina', $urls['wines'] ),
						'button_secondary' => wn_demo_link( 'O winnicy', $urls['about'] ),
						'image'            => 0,
						'video'            => '',
						'height'           => 'full',
					),
					$look( 'basalt', array( 'sygnet' => 1 ) )
				),
				array_merge(
					array(
						'acf_fc_layout' => 'facts',
						'heading'       => '',
						'items'         => array(
							array( 'label' => 'Położenie', 'value' => 'Podnóże Gór Złotych' ),
							array( 'label' => 'Region', 'value' => 'Sudety' ),
							array( 'label' => 'Rocznik', 'value' => '2026' ),
							array( 'label' => 'Nasze wina', 'value' => '5 win' ),
						),
					),
					$look()
				),
				array_merge(
					array(
						'acf_fc_layout' => 'wines',
						'overline'      => 'Nasze wina',
						'heading'       => 'Rocznik 2026',
						'text'          => 'Każde wino ma swój kolor – ten sam, co na etykiecie.',
						'wines'         => array_values( array_filter( array( $wines['solaris'] ?? 0, $wines['seyval-blanc'] ?? 0, $wines['cabernet-cortis'] ?? 0, $wines['cuvee-no-1'] ?? 0 ) ) ),
						'button'        => wn_demo_link( 'Wszystkie wina', $urls['wines'] ),
					),
					$look()
				),
				$varieties,
				array_merge(
					array(
						'acf_fc_layout' => 'offers',
						'overline'      => 'Zwiedzanie i degustacje',
						'heading'       => 'Przyjedź do Złotego Stoku',
						'text'          => WN_TODO,
						'cards'         => array(
							array( 'title' => 'Spacer po winnicy' ) + $todo_card,
							array( 'title' => 'Degustacja w winiarni', 'featured' => 1 ) + $todo_card,
							array( 'title' => 'Wizyta dla grup' ) + $todo_card,
						),
					),
					$look()
				),
				$visit_cta,
			),
		),
		'o-winnicy'               => array(
			'excerpt'  => 'Rodzinna winnica u podnóża Gór Złotych.',
			'sections' => array(
				array_merge(
					array(
						'acf_fc_layout' => 'text_image',
						'overline'      => 'Historia',
						'heading'       => 'Rodzinna winnica',
						'text'          => '<p>' . $label_text . '</p><p>' . WN_TODO . '</p>',
						'button'        => null,
						'image'         => 0,
						'image_side'    => 'right',
					),
					$look()
				),
				array_merge(
					array(
						'acf_fc_layout' => 'quote',
						'overline'      => '',
						'quote'         => WN_TODO . ' – cytat lub krótka historia winnicy',
						'author'        => WN_TODO,
						'image'         => 0,
					),
					$look( 'wine', array( 'wine_pair' => 'lesne-runo', 'sygnet' => 1 ) )
				),
				array_merge(
					array(
						'acf_fc_layout' => 'text_image',
						'overline'      => 'Ludzie',
						'heading'       => 'Kto stoi za Aurum Terra',
						'text'          => '<p>' . WN_TODO . '</p>',
						'button'        => null,
						'image'         => 0,
						'image_side'    => 'left',
					),
					$look()
				),
				$varieties,
				array_merge(
					array(
						'acf_fc_layout' => 'cta',
						'overline'      => 'Nasze wina',
						'heading'       => 'Poznaj wina ze Złotego Stoku',
						'text'          => '',
						'button'        => wn_demo_link( 'Odkryj nasze wina', $urls['wines'] ),
						'button_secondary' => null,
					),
					$look( 'wine-light', array( 'wine_pair' => 'gorska-laka', 'sygnet' => 1 ) )
				),
			),
		),
		'zwiedzanie-i-degustacje' => array(
			'excerpt'  => 'Spacery po winnicy i degustacje w Złotym Stoku.',
			'sections' => array(
				array_merge(
					array(
						'acf_fc_layout' => 'offers',
						'overline'      => '',
						'heading'       => 'Wybierz formę wizyty',
						'text'          => WN_TODO,
						'cards'         => array(
							array( 'title' => 'Spacer po winnicy' ) + $todo_card,
							array( 'title' => 'Degustacja w winiarni', 'featured' => 1 ) + $todo_card,
							array( 'title' => 'Wizyta dla grup' ) + $todo_card,
						),
					),
					$look()
				),
				array_merge(
					array(
						'acf_fc_layout' => 'faq',
						'overline'      => '',
						'heading'       => 'Pytania',
						'text'          => '',
						'items'         => array(
							array( 'question' => 'Czy trzeba się wcześniej umówić?', 'answer' => '<p>' . WN_TODO . '</p>' ),
							array( 'question' => 'Ile trwa wizyta?', 'answer' => '<p>' . WN_TODO . '</p>' ),
							array( 'question' => 'Czy można przyjechać z grupą?', 'answer' => '<p>' . WN_TODO . '</p>' ),
						),
					),
					$look()
				),
				$map,
				$visit_cta,
			),
		),
		'wina'                    => array(
			'template' => 'templates/nasze-wina.php',
			'excerpt'  => 'Każde nasze wino ma swój kolor – ten sam, co na etykiecie.',
			'sections' => array( $visit_cta ),
		),
		'kontakt'                 => array(
			'template' => 'templates/kontakt.php',
			'excerpt'  => 'Napisz, zadzwoń albo przyjedź do Złotego Stoku.',
			'sections' => array( array_merge( $map, array( 'show_contact' => 0 ) ) ),
		),
		'aktualnosci'             => array(
			'excerpt' => 'Co słychać w winnicy.',
		),
		'polityka-prywatnosci'    => array(
			'content' => '<!-- wp:paragraph --><p>' . WN_TODO . ' – treść polityki prywatności.</p><!-- /wp:paragraph -->',
		),
	);
}
