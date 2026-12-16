<?php
/**
 * Template per singolo articolo (Notizie).
 *
 * @package Anello
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<section class="page-hero">
		<?php echo anello_curves( 'tl', 'gold', 'curves', 'med' ); // phpcs:ignore ?>
		<div class="container">
			<?php if ( has_category() ) : ?>
				<span class="eyebrow eyebrow--light"><?php the_category( ' · ' ); ?></span>
			<?php else : ?>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Notizie', 'anello' ); ?></span>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<p style="color:rgba(255,255,255,.7);margin:12px 0 0;"><?php echo esc_html( get_the_date() ); ?></p>
		</div>
	</section>

	<section class="section section--soft">
		<div class="container">
			<article class="entry-content" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php
				/* Gli articoli lunghi portano la propria intestazione (firma,
				 * occhiello, abstract, indice, figura) nel contenuto:
				 * l'immagine in evidenza duplicherebbe il contenuto. Si
				 * stampa solo per gli altri articoli. */
				if ( has_post_thumbnail() && false === strpos( get_the_content(), '[anello_firma' ) ) :
					?>
					<p class="aligncenter"><?php the_post_thumbnail( 'large' ); ?></p>
				<?php endif; ?>
				<?php the_content(); ?>
			</article>
		</div>
	</section>
<?php endwhile; ?>

<?php
get_footer();
