<?php
/**
 * Contact Form 7: antyspam bez zewnętrznych usług (RODO) –
 * honeypot + minimalny czas wypełnienia (znacznik czasu podpisany HMAC).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

const WN_FORM_MIN_SECONDS = 4;              // Szybciej wypełnia tylko bot.
const WN_FORM_MAX_SECONDS = 7 * DAY_IN_SECONDS; // Margines na strony z cache.

/**
 * Podpisany znacznik czasu wyświetlenia formularza.
 *
 * @param int $time Czas.
 */
function wn_form_token( int $time ): string {
	return $time . '.' . substr( wp_hash( 'wn_form|' . $time, 'nonce' ), 0, 20 );
}

add_filter( 'wpcf7_form_hidden_fields', 'wn_form_hidden_fields' );

/**
 * Ukryte pole ze znacznikiem czasu.
 *
 * @param array<string,string> $fields Pola ukryte CF7.
 * @return array<string,string>
 */
function wn_form_hidden_fields( array $fields ): array {
	$fields['wn_ts'] = wn_form_token( time() );
	return $fields;
}

add_filter( 'wpcf7_form_elements', 'wn_form_honeypot' );

/**
 * Pole-pułapka: niewidoczne dla ludzi i czytników ekranu, boty je wypełniają.
 *
 * @param string $html Pola formularza.
 */
function wn_form_honeypot( string $html ): string {
	return $html . '<div class="form-hp" aria-hidden="true"><label>' . esc_html__( 'Zostaw to pole puste', 'winnica' ) . '<input type="text" name="wn_website" value="" tabindex="-1" autocomplete="off"></label></div>';
}

add_filter( 'wpcf7_spam', 'wn_form_is_spam', 10, 2 );

/**
 * Odrzuca wysyłki z wypełnionym honeypotem albo z podejrzanym czasem.
 *
 * @param bool  $spam       Czy już uznane za spam.
 * @param mixed $submission Wysyłka CF7.
 */
function wn_form_is_spam( bool $spam, $submission = null ): bool {
	if ( $spam ) {
		return true;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- CF7 weryfikuje wysyłkę; tu tylko odczyt pól antyspamowych.
	$honeypot = isset( $_POST['wn_website'] ) ? trim( (string) wp_unslash( $_POST['wn_website'] ) ) : '';
	$token    = isset( $_POST['wn_ts'] ) ? sanitize_text_field( wp_unslash( $_POST['wn_ts'] ) ) : '';
	// phpcs:enable

	$reason = '';
	if ( '' !== $honeypot ) {
		$reason = 'honeypot';
	} else {
		$time    = (int) strtok( $token, '.' );
		$elapsed = time() - $time;
		if ( ! $time || ! hash_equals( wn_form_token( $time ), $token ) ) {
			$reason = 'token';
		} elseif ( $elapsed < WN_FORM_MIN_SECONDS || $elapsed > WN_FORM_MAX_SECONDS ) {
			$reason = 'time';
		}
	}

	if ( '' === $reason ) {
		return false;
	}

	if ( $submission instanceof WPCF7_Submission ) {
		$submission->add_spam_log(
			array(
				'agent'  => 'winnica',
				'reason' => $reason,
			)
		);
	}

	return true;
}

/*
 * CF7: bez automatycznych <p>/<br> wokół pól (układ robi motyw).
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );
