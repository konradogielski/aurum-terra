<?php
/**
 * Linki do profili społecznościowych (z opcji).
 *
 * Argumenty: class (string).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_labels = array(
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
	'youtube'   => 'YouTube',
);

$wn_profiles = array_filter(
	wn_option_rows( 'social' ),
	static fn( $row ): bool => isset( $wn_labels[ $row['platform'] ?? '' ] ) && ! empty( $row['url'] )
);

if ( ! $wn_profiles ) {
	return;
}
?>
<ul class="social-links <?php echo esc_attr( $args['class'] ?? '' ); ?>">
	<?php foreach ( $wn_profiles as $wn_profile ) : ?>
		<li>
			<a class="social-links__link" href="<?php echo esc_url( $wn_profile['url'] ); ?>" rel="noopener" target="_blank">
				<?php echo wn_icon( $wn_profile['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapowane w wn_icon(). ?>
				<span class="screen-reader-text">
					<?php
					/* translators: %s: nazwa serwisu, np. Instagram. */
					echo esc_html( sprintf( __( '%s (otwiera się w nowej karcie)', 'winnica' ), $wn_labels[ $wn_profile['platform'] ] ) );
					?>
				</span>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
