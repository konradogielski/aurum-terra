<?php
/**
 * Karta wydarzenia.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_start = function_exists( 'get_field' ) ? (string) get_field( 'event_start' ) : '';
$wn_place = function_exists( 'get_field' ) ? (string) get_field( 'place' ) : '';
$wn_time  = wn_local_timestamp( $wn_start );
?>
<article <?php post_class( 'event-card' ); ?> data-reveal>
	<?php if ( $wn_time ) : ?>
		<p class="event-card__date">
			<time datetime="<?php echo esc_attr( wp_date( 'c', $wn_time, wp_timezone() ) ); ?>">
				<span class="event-card__day"><?php echo esc_html( wp_date( 'j', $wn_time, wp_timezone() ) ); ?></span>
				<span class="event-card__month"><?php echo esc_html( wp_date( 'F Y', $wn_time, wp_timezone() ) ); ?></span>
			</time>
		</p>
	<?php endif; ?>
	<div class="event-card__body">
		<h2 class="event-card__title"><a class="post-card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="event-card__meta">
			<?php echo esc_html( implode( ' · ', array_filter( array( $wn_time ? wp_date( 'H:i', $wn_time, wp_timezone() ) : '', $wn_place ) ) ) ); ?>
		</p>
		<?php if ( has_excerpt() ) : ?>
			<p class="event-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</article>
