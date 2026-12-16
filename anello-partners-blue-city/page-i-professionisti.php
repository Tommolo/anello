<?php
/**
 * Template Name: Professionisti
 * Descrizione: pagina "Professionisti" completa (partners, associates, of counsel)
 * con griglia unica e filtri per categoria.
 *
 * @package Anello
 */

get_header();

$team = anello_team();

$group_labels = array(
	'partners'   => __( 'Partner', 'anello' ),
	'associates' => __( 'Associate', 'anello' ),
	'of_counsel' => __( 'Of Counsel', 'anello' ),
	'paralegal'  => __( 'Paralegal', 'anello' ),
);

$filter_labels = array(
	'partners'   => __( 'Partners', 'anello' ),
	'associates' => __( 'Associates', 'anello' ),
	'of_counsel' => __( 'Of Counsel', 'anello' ),
	'paralegal'  => __( 'Paralegal', 'anello' ),
);
?>

<section class="page-hero">
	<?php echo anello_curves( 'br', 'gold', 'curves', 'soft' ); // phpcs:ignore ?>
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Il team', 'anello' ); ?></span>
		<h1><?php the_title(); ?></h1>
		<p><?php esc_html_e( 'Una comprovata preparazione accademica e professionale al servizio delle imprese.', 'anello' ); ?></p>
	</div>
</section>

<section class="section section--white">
	<div class="container">
		<div class="areas-intro" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Il team', 'anello' ); ?></span>
			<h2 class="home-title"><?php esc_html_e( 'Professionisti con esperienza in Italia e all’estero.', 'anello' ); ?></h2>
			<?php if ( 'en' === anello_lang() ) : ?>
				<p><?php esc_html_e( 'Our activity is aimed at assisting Clients in the various issues they present, providing solid support for the achievement of their respective objectives. The professionals of the firm have proven academic and professional preparation and operate in one or more areas of specialisation, based on skills also gained through professional experience abroad.', 'anello' ); ?></p>
				<p><?php esc_html_e( 'In their respective fields, the firm’s professionals currently use, besides Italian, the main foreign languages such as English, French, German and Spanish. Some of the partners have gained significant experience as lecturers on university and post-graduate courses, and collaborate with the main Italian legal journals ("Milano Finanza", "Le Società", "Il Corriere tributario", "Amministrazione e Finanza", "I Contratti", "Il Fisco" and others).', 'anello' ); ?></p>
			<?php else : ?>
				<p><?php esc_html_e( 'La nostra attività è volta ad assistere i Clienti nelle diverse problematiche da essi rappresentate, fornendo loro un solido supporto per il raggiungimento dei rispettivi obiettivi. I professionisti dello Studio hanno una comprovata preparazione accademica e professionale, ed operano in una o più aree di specializzazione, secondo le competenze maturate anche attraverso esperienze professionali effettuate all’estero.', 'anello' ); ?></p>
				<p><?php esc_html_e( 'Nell’ambito dei settori di rispettiva competenza i professionisti dello Studio utilizzano correntemente, oltre all’italiano, le principali lingue straniere, come l’inglese, il francese, il tedesco e lo spagnolo. Alcuni dei partners hanno maturato significative esperienze in qualità di docenti in corsi universitari e post-universitari, e collaborano con le principali riviste giuridiche italiane ("Milano Finanza", "Le Società", "Il Corriere tributario", "Amministrazione e Finanza", "I Contratti", "Il Fisco" e altre).', 'anello' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- Filtri per categoria -->
<section class="section section--white" style="padding-top:0;" aria-label="<?php esc_attr_e( 'Filtra i professionisti per categoria', 'anello' ); ?>">
	<div class="container">
		<div class="prof-filter" role="group" aria-label="<?php esc_attr_e( 'Categoria', 'anello' ); ?>">
			<button type="button" class="active" data-prof-group="all"><?php esc_html_e( 'Tutti', 'anello' ); ?></button>
			<button type="button" data-prof-group="partners"><?php echo esc_html( $filter_labels['partners'] ); ?></button>
			<button type="button" data-prof-group="associates"><?php echo esc_html( $filter_labels['associates'] ); ?></button>
			<button type="button" data-prof-group="of_counsel"><?php echo esc_html( $filter_labels['of_counsel'] ); ?></button>
			<button type="button" data-prof-group="paralegal"><?php echo esc_html( $filter_labels['paralegal'] ); ?></button>
		</div>
	</div>
</section>

<!-- Griglia unica dei professionisti, raggruppata per categoria -->
<section class="section section--white" style="padding-top:0;">
	<div class="container">
		<div data-prof-grid>
			<?php
			$global_idx = 0;
			foreach ( $team as $group_key => $members ) :
				if ( empty( $members ) ) {
					continue;
				}
				?>
				<div class="prof-category" data-prof-category="<?php echo esc_attr( $group_key ); ?>">
					<div class="prof-category-band" role="heading" aria-level="2" data-reveal="soft">
						<span class="prof-category-label"><?php echo esc_html( $filter_labels[ $group_key ] ); ?></span>
					</div>
					<div class="partner-page-grid partner-page-grid--<?php echo esc_attr( $group_key ); ?>" data-reveal="soft">
						<?php foreach ( $members as $i => $member ) : ?>
							<?php
							$photo      = anello_prof_photo( $member['name'] );
							$bio_en     = anello_bio_en( $member['name'] );
							$preview    = ( $bio_en ? $bio_en : $member['text'] );
							$preview    = anello_bio_preview( $preview );
							$person_url = anello_prof_url( $member['name'] );
							?>
							<article class="partner-card js-prof-card" data-group="<?php echo esc_attr( $group_key ); ?>" data-reveal="up" style="--rd:<?php echo esc_attr( ( $global_idx * 80 ) % 480 ); ?>ms">
								<?php if ( $photo ) : ?>
									<div class="partner-photo"><img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" loading="lazy"></div>
								<?php else : ?>
									<div class="partner-avatar"><span><?php echo esc_html( $member['initials'] ); ?></span></div>
								<?php endif; ?>
								<div class="partner-body">
									<div class="partner-cat"><?php echo esc_html( $group_labels[ $group_key ] ); ?></div>
									<h3><?php echo esc_html( $member['name'] ); ?></h3>
									<?php if ( ! empty( $member['role'] ) ) : ?>
										<div class="partner-role"><?php echo esc_html( $member['role'] ); ?></div>
									<?php endif; ?>
									<p class="partner-preview"><?php echo esc_html( $preview ); ?></p>
									<?php if ( '' !== $preview ) : ?>
										<a class="person-more" href="<?php echo esc_url( $person_url ); ?>"><?php esc_html_e( 'Leggi di più', 'anello' ); ?> →</a>
									<?php endif; ?>
								</div>
							</article>
							<?php
							$global_idx++;
						endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--white">
	<div class="container" data-reveal>
		<div class="cta-band">
			<div>
				<h2><?php esc_html_e( 'Vuoi entrare nel team?', 'anello' ); ?></h2>
				<p><?php esc_html_e( 'Scrivici per candidature, collaborazioni e opportunità professionali.', 'anello' ); ?></p>
			</div>
			<a class="btn btn--light" href="<?php echo esc_url( anello_page_url( 'contatti' ) ); ?>"><?php esc_html_e( 'Contattaci', 'anello' ); ?> →</a>
		</div>
	</div>
</section>

<?php
get_footer();
