<?php
/**
 * Stopka strony. Dane kontaktowe, disclaimer i pas regionu z opcji ACF – krok 2.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer surface--basalt">
	<div class="container site-footer__inner">
		<?php echo wn_logo( 'logotyp-deskryptor', get_bloginfo( 'name' ), 'site-footer__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG z plików motywu. ?>
		<p class="site-footer__copy">
			&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
