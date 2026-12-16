<?php
/**
 * Template per le pagine statiche (Lo Studio, Professionisti, Lavora con noi…).
 *
 * @package Anello
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Anello &amp; Partners', 'anello' ); ?></span>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="section section--soft">
	<div class="container">
		<div class="entry-content">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</section>

<?php
get_footer();
