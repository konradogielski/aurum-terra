<?php
/**
 * Strona nie istnieje.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="section section--404 has-sygnet-bg">
	<?php get_template_part( 'template-parts/components/sygnet-bg', null, array( 'position' => 'end' ) ); ?>
	<div class="container">
		<p class="overline"><?php esc_html_e( 'Błąd 404', 'winnica' ); ?></p>
		<h1><?php esc_html_e( 'Tej strony tu nie ma', 'winnica' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'Może adres się zmienił. Zacznij od strony głównej albo zajrzyj do naszych win.', 'winnica' ); ?></p>
		<div class="button-group">
			<a class="button button--solid" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Strona główna', 'winnica' ); ?></a>
			<a class="button button--outline" href="<?php echo esc_url( (string) get_post_type_archive_link( 'wino' ) ); ?>"><?php esc_html_e( 'Nasze wina', 'winnica' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
