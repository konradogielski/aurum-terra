<?php
/**
 * Szablon awaryjny (lista wpisów / pojedyncza treść).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container section">
	<?php if ( is_singular() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class( 'prose' ); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1><?php echo esc_html( is_home() ? single_post_title( '', false ) : get_the_archive_title() ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class(); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nic tu jeszcze nie ma.', 'winnica' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
<?php
get_footer();
