<?php
/**
 * Bramka wieku 18+. Okno renderowane zawsze (gdy włączone), ukryte do czasu,
 * aż JS sprawdzi localStorage – dzięki temu działa z cache strony.
 * Bez JS strona jest dostępna (bramka to deklaracja, nie weryfikacja).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

/**
 * Czy bramka ma się pokazać na tej stronie.
 */
function wn_age_gate_enabled(): bool {
	$enabled = (bool) wn_option( 'age_gate_enabled', true );

	// Strona polityki prywatności musi być dostępna bez deklaracji wieku.
	if ( $enabled && is_page() && (int) get_option( 'wp_page_for_privacy_policy' ) === get_queried_object_id() ) {
		$enabled = false;
	}

	/**
	 * Pozwala wyłączyć bramkę na wybranych stronach.
	 *
	 * @param bool $enabled Czy pokazać.
	 */
	return (bool) apply_filters( 'wn_age_gate_enabled', $enabled );
}

add_action( 'wp_footer', 'wn_age_gate_render', 5 );

/**
 * Markup okna bramki.
 */
function wn_age_gate_render(): void {
	if ( is_admin() || is_404() || ! wn_age_gate_enabled() ) {
		return;
	}

	$title    = (string) wn_option( 'age_gate_title', '' ) ?: __( 'Czy masz ukończone 18 lat?', 'winnica' );
	$text     = (string) wn_option( 'age_gate_text', '' );
	$redirect = (string) wn_option( 'age_gate_redirect', '' );
	$privacy  = get_privacy_policy_url();
	?>
	<div class="age-gate" data-age-gate hidden>
		<div class="age-gate__dialog surface surface--basalt has-sygnet-bg" role="dialog" aria-modal="true" aria-labelledby="age-gate-title" aria-describedby="age-gate-text" tabindex="-1">
			<?php echo wn_logo( 'pionowe', wn_site_name(), 'age-gate__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<h2 class="age-gate__title" id="age-gate-title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( $text ) : ?>
				<p class="age-gate__text" id="age-gate-text"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
			<div class="age-gate__actions">
				<button type="button" class="button button--solid" data-age-gate-yes><?php esc_html_e( 'Tak, mam 18 lat', 'winnica' ); ?></button>
				<?php if ( $redirect ) : ?>
					<a class="button button--outline" href="<?php echo esc_url( $redirect ); ?>" rel="nofollow"><?php esc_html_e( 'Nie', 'winnica' ); ?></a>
				<?php else : ?>
					<button type="button" class="button button--outline" data-age-gate-no aria-controls="age-gate-denied"><?php esc_html_e( 'Nie', 'winnica' ); ?></button>
				<?php endif; ?>
			</div>
			<p class="age-gate__denied" id="age-gate-denied" role="status" data-age-gate-denied hidden>
				<?php esc_html_e( 'Przykro nam – treści o winie są przeznaczone wyłącznie dla osób pełnoletnich.', 'winnica' ); ?>
			</p>
			<?php if ( $privacy ) : ?>
				<p class="age-gate__note">
					<?php esc_html_e( 'Twoją odpowiedź zapamiętamy w tej przeglądarce (localStorage), bez plików cookies.', 'winnica' ); ?>
					<a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'Polityka prywatności', 'winnica' ); ?></a>
				</p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
