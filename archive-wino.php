<?php
/**
 * Archiwum „Nasze wina” z filtrem koloru.
 * Bez JS: linki ?kolor=… przeładowują stronę (filtr po stronie serwera).
 * Z JS: filtrowanie bez przeładowania (src/js/modules/wine-filter.js).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_archive_url = get_post_type_archive_link( 'wino' );
$wn_colors      = get_terms(
	array(
		'taxonomy'   => 'kolor-wina',
		'hide_empty' => true,
	)
);
$wn_colors      = is_array( $wn_colors ) ? $wn_colors : array();
$wn_active      = isset( $_GET['kolor'] ) ? sanitize_key( wp_unslash( $_GET['kolor'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- publiczny filtr listy.
$wn_active      = in_array( $wn_active, wp_list_pluck( $wn_colors, 'slug' ), true ) ? $wn_active : '';
$wn_intro       = (string) wn_option( 'wines_intro', '' );

get_header();
?>
<header class="page-header">
	<div class="container">
		<?php get_template_part( 'template-parts/components/region-band', null, array( 'class' => 'page-header__region' ) ); ?>
		<h1 class="page-header__title"><?php post_type_archive_title(); ?></h1>
		<?php if ( $wn_intro ) : ?>
			<p class="page-header__lead lead"><?php echo esc_html( $wn_intro ); ?></p>
		<?php endif; ?>
	</div>
</header>

<section class="section section--wine-archive" aria-label="<?php esc_attr_e( 'Lista win', 'winnica' ); ?>">
	<div class="container">
		<?php if ( count( $wn_colors ) > 1 ) : ?>
			<nav class="wine-filter" aria-label="<?php esc_attr_e( 'Filtruj wina według koloru', 'winnica' ); ?>" data-wine-filter>
				<ul class="wine-filter__list">
					<li>
						<a class="wine-filter__link" href="<?php echo esc_url( $wn_archive_url ); ?>" data-filter=""<?php echo '' === $wn_active ? ' aria-current="true"' : ''; ?>>
							<?php esc_html_e( 'Wszystkie', 'winnica' ); ?>
						</a>
					</li>
					<?php foreach ( $wn_colors as $wn_color ) : ?>
						<li>
							<a class="wine-filter__link" href="<?php echo esc_url( add_query_arg( 'kolor', $wn_color->slug, $wn_archive_url ) ); ?>" data-filter="<?php echo esc_attr( $wn_color->slug ); ?>"<?php echo $wn_active === $wn_color->slug ? ' aria-current="true"' : ''; ?>>
								<?php echo esc_html( $wn_color->name ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="screen-reader-text" aria-live="polite" data-wine-filter-status></p>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<ul class="wines__grid" data-wine-grid>
				<?php
				while ( have_posts() ) :
					the_post();
					$wn_slugs = wp_list_pluck( get_the_terms( get_the_ID(), 'kolor-wina' ) ?: array(), 'slug' );
					?>
					<li data-colors="<?php echo esc_attr( implode( ' ', $wn_slugs ) ); ?>"<?php echo $wn_active && ! in_array( $wn_active, $wn_slugs, true ) ? ' hidden' : ''; ?>>
						<?php get_template_part( 'template-parts/components/wine-card', null, array( 'post_id' => get_the_ID(), 'heading_level' => 'h2' ) ); ?>
					</li>
				<?php endwhile; ?>
			</ul>
		<?php else : ?>
			<p><?php esc_html_e( 'Wkrótce pokażemy tu nasze wina.', 'winnica' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
