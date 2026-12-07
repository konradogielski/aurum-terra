<?php
/**
 * Wydarzenia – tylko nadchodzące (zapytanie w inc/cpt.php).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_intro = (string) wn_option( 'events_intro', '' );

get_header();
?>
<header class="page-header">
	<div class="container">
		<h1 class="page-header__title"><?php post_type_archive_title(); ?></h1>
		<?php if ( $wn_intro ) : ?>
			<p class="page-header__lead lead"><?php echo esc_html( $wn_intro ); ?></p>
		<?php endif; ?>
	</div>
</header>

<section class="section section--list" aria-label="<?php esc_attr_e( 'Nadchodzące wydarzenia', 'winnica' ); ?>">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="event-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/event-card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Na razie nie mamy zaplanowanych wydarzeń. Zajrzyj tu za jakiś czas.', 'winnica' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
