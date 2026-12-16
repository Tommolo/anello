<?php
/**
 * Pagina 404.
 *
 * @package Anello
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Errore 404', 'anello' ); ?></span>
		<h1><?php esc_html_e( 'Pagina non trovata', 'anello' ); ?></h1>
	</div>
</section>

<section class="section section--soft">
	<div class="container">
		<p style="text-align:center;color:var(--color-muted);max-width:560px;margin:0 auto 28px;">
			<?php esc_html_e( 'La pagina che cerchi non esiste o è stata spostata. Torna alla home o usa la ricerca.', 'anello' ); ?>
		</p>
		<div style="text-align:center;max-width:480px;margin:0 auto;">
			<a class="btn btn--gold" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Torna alla home', 'anello' ); ?></a>
			<div style="margin-top:20px;"><?php get_search_form(); ?></div>
		</div>
	</div>
</section>

<?php
get_footer();
