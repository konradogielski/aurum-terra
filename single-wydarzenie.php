<?php
/**
 * Pojedyncze wydarzenie.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$wn_start = wn_local_timestamp( function_exists( 'get_field' ) ? (string) get_field( 'event_start' ) : '' );
	$wn_end   = wn_local_timestamp( function_exists( 'get_field' ) ? (string) get_field( 'event_end' ) : '' );
	$wn_place = function_exists( 'get_field' ) ? (string) get_field( 'place' ) : '';
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="page-header">
			<div class="container">
				<p class="overline">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'wydarzenie' ) ); ?>"><?php esc_html_e( 'Wydarzenia', 'winnica' ); ?></a>
				</p>
				<h1 class="page-header__title"><?php the_title(); ?></h1>
				<?php if ( $wn_start || $wn_place ) : ?>
					<ul class="contact-list article__event-meta">
						<?php if ( $wn_start ) : ?>
							<li>
								<?php echo wn_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<time datetime="<?php echo esc_attr( wp_date( 'c', $wn_start, wp_timezone() ) ); ?>">
									<?php echo esc_html( wp_date( 'j F Y, H:i', $wn_start, wp_timezone() ) . ( $wn_end ? ' – ' . wp_date( wp_date( 'Ymd', $wn_end, wp_timezone() ) === wp_date( 'Ymd', $wn_start, wp_timezone() ) ? 'H:i' : 'j F Y, H:i', $wn_end, wp_timezone() ) : '' ) ); ?>
								</time>
							</li>
						<?php endif; ?>
						<?php if ( $wn_place ) : ?>
							<li>
								<?php echo wn_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $wn_place ); ?></span>
							</li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container article__media">
				<?php echo wn_image( get_post_thumbnail_id(), 'wn-wide', array( 'class' => 'article__image' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
		<div class="container section section--content">
			<div class="prose"><?php the_content(); ?></div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
