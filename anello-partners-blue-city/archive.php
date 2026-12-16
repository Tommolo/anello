<?php
/**
 * Archivio — elenco articoli Notizie & Pubblicazioni.
 *
 * @package Anello
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#fff;"><?php esc_html_e( 'Home', 'anello' ); ?></a> &nbsp;/&nbsp; <?php the_archive_title(); ?></nav>
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<p style="color:rgba(255,255,255,.7);">', '</p>' ); ?>
	</div>
</section>

<section class="section section--soft">
	<div class="container">
		<div class="news-grid">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'news-card' ); ?>>
						<div class="news-media"><?php anello_card_thumbnail(); ?></div>
						<div class="news-body">
							<div class="news-meta">
								<?php
								$cat = get_the_category();
								if ( ! empty( $cat ) ) {
									echo '<span class="cat">' . esc_html( $cat[0]->name ) . '</span>';
								}
								echo esc_html( get_the_date() );
								?>
							</div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<a class="news-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Leggi tutto', 'anello' ); ?> →</a>
						</div>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nessun articolo pubblicato in questa sezione.', 'anello' ); ?></p>
			<?php endif; ?>
		</div>

		<?php
		the_posts_pagination( array(
			'mid_size'  => 2,
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
		) );
		?>
	</div>
</section>

<?php
get_footer();
