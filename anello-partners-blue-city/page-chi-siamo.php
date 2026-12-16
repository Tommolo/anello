<?php
/**
 * Template Name: Chi Siamo / Lo Studio
 * Descrizione: pagina "Lo Studio" in stile Orsingher.
 *
 * @package Anello
 */

get_header();

$offices  = anello_offices();
$partners = anello_partners();

$values = array(
	array( 'ic' => '&#10022;', 'title' => __( 'Competenza', 'anello' ), 'text' => __( 'Avvocati e dottori commercialisti con esperienza maturata nei rispettivi settori di competenza.', 'anello' ) ),
	array( 'ic' => '&#9673;', 'title' => __( 'Riservatezza', 'anello' ), 'text' => __( 'Massima riservatezza e discrezione nella gestione di questioni delicate e strategiche.', 'anello' ) ),
	array( 'ic' => '&#10148;', 'title' => __( 'Tempestività', 'anello' ), 'text' => __( 'Risposte rapide e concrete, perché il tempo è una variabile decisiva per le imprese.', 'anello' ) ),
	array( 'ic' => '+', 'title' => __( 'Multidisciplinarietà', 'anello' ), 'text' => __( 'Un approccio integrato che combina competenze legali, fiscali e finanziarie.', 'anello' ) ),
);

if ( 'en' === anello_lang() ) {
	$values = array(
		array( 'ic' => '&#10022;', 'title' => __( 'Expertise', 'anello' ), 'text' => __( 'Lawyers and chartered accountants with experience gained in their respective fields of competence.', 'anello' ) ),
		array( 'ic' => '&#9673;', 'title' => __( 'Confidentiality', 'anello' ), 'text' => __( 'The highest confidentiality and discretion in handling sensitive and strategic matters.', 'anello' ) ),
		array( 'ic' => '&#10148;', 'title' => __( 'Promptness', 'anello' ), 'text' => __( 'Fast, concrete responses, because time is a decisive factor for businesses.', 'anello' ) ),
		array( 'ic' => '+', 'title' => __( 'Multidisciplinary approach', 'anello' ), 'text' => __( 'An integrated approach combining legal, tax and financial expertise.', 'anello' ) ),
	);
}

$studio_text = array(
	__( 'Lo Studio Legale e Tributario Anello &amp; Partners è un’associazione professionale costituita da avvocati e dottori commercialisti. L’esperienza maturata da ciascuno dei suoi membri, nell’ambito dei rispettivi settori di competenza, consente allo Studio di prestare la propria assistenza nelle diverse aree del diritto d’impresa e nei servizi legali e fiscali.', 'anello' ),
	__( 'Il numero dei professionisti che compongono lo Studio consente un’elevata elasticità della struttura, ma soprattutto una spiccata personalizzazione degli interventi richiesti dalla clientela, a cui viene garantita la maggiore accuratezza e riservatezza nella risoluzione delle problematiche legali e tributarie.', 'anello' ),
);
?>

<section class="page-hero">
	<?php echo anello_curves( 'tl', 'gold', 'curves', 'wavy' ); // phpcs:ignore ?>
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Lo Studio', 'anello' ); ?></span>
		<h1><?php the_title(); ?></h1>
		<p><?php esc_html_e( 'Un team di avvocati e commercialisti al servizio delle imprese, banche e istituzioni.', 'anello' ); ?></p>
	</div>
</section>

<section class="section section--white">
	<div class="container">
		<div class="splits" data-reveal>
			<div class="_text">
				<span class="eyebrow"><?php esc_html_e( 'La nostra missione', 'anello' ); ?></span>
				<h2 class="home-title" style="margin-bottom:22px;"><?php esc_html_e( 'Dare soluzioni concrete, anche nelle questioni più complesse.', 'anello' ); ?></h2>
				<?php
				$content = trim( get_the_content() );
				if ( 'en' === anello_lang() ) {
					$texts = array(
						__( 'Anello &amp; Partners is a professional association of lawyers and chartered accountants. The experience gained by each of its members, within their respective fields of competence, allows the Firm to provide assistance across the different areas of corporate law and in legal and tax services.', 'anello' ),
						__( 'The number of professionals making up the Firm ensures great flexibility of structure, but above all a marked personalisation of the services requested by clients, who are guaranteed the utmost accuracy and confidentiality in resolving legal and tax issues.', 'anello' ),
					);
					foreach ( $texts as $paragraph ) {
						echo '<p>' . esc_html( $paragraph ) . '</p>';
					}
				} elseif ( $content && false === stripos( $content, 'Un team di avvocati' ) ) {
					echo wp_kses_post( wpautop( $content ) );
				} else {
					foreach ( $studio_text as $paragraph ) {
						echo '<p>' . esc_html( $paragraph ) . '</p>';
					}
				}
				?>
			</div>
			<div class="_media studio-media">
<?php $studio_photo = anello_asset_url( 'assets/images/studio/studio-sede-anello.jpg' ); ?>
<?php if ( file_exists( get_template_directory() . '/assets/images/studio/studio-sede-anello.jpg' ) ) : ?>
					<img src="<?php echo esc_url( $studio_photo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy">
				<?php else : ?>
					<div class="_bg"></div>
					<div class="_mono"><?php echo esc_html( anello_first_char( get_bloginfo( 'name' ) ) ); ?></div>
				<?php endif; ?>
				<div class="_stats">
					<div class="_stat"><b data-count="<?php echo esc_attr( count( $offices ) ); ?>">0</b><span><?php esc_html_e( 'Sedi', 'anello' ); ?></span></div>
					<div class="_stat"><b data-count="11">0</b><span><?php esc_html_e( 'Aree di attività', 'anello' ); ?></span></div>
					<div class="_stat"><b data-count="<?php echo esc_attr( count( anello_all_people() ) ); ?>">0</b><span><?php esc_html_e( 'Professionisti', 'anello' ); ?></span></div>
				</div>
			</div>
		</div>

		<div class="values-grid" data-reveal>
			<?php foreach ( $values as $value ) : ?>
				<div class="value-card">
					<div class="_ic"><?php echo $value['ic']; // phpcs:ignore ?></div>
					<h3><?php echo esc_html( $value['title'] ); ?></h3>
					<p><?php echo esc_html( $value['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Professionisti in evidenza -->
<section class="section section--soft" id="team">
	<div class="container">
		<div class="news-head" data-reveal>
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Il team', 'anello' ); ?></span>
				<h2 class="home-title"><?php esc_html_e( 'I professionisti', 'anello' ); ?></h2>
			</div>
			<?php
			$team_url  = anello_page_url( 'professionisti' );
			?>
			<a class="btn btn--solid" href="<?php echo esc_url( $team_url ); ?>"><?php esc_html_e( 'Tutti i professionisti', 'anello' ); ?> →</a>
		</div>
		<div class="partners-grid">
			<?php foreach ( array_slice( $partners, 0, 4 ) as $pindex => $partner ) : ?>
				<?php $partner_photo = anello_prof_photo( $partner['name'] ); ?>
				<?php $person_url    = anello_prof_url( $partner['name'] ); ?>
				<article class="partner-card" data-reveal="up" style="--rd:<?php echo esc_attr( $pindex * 90 ); ?>ms">
					<?php if ( $partner_photo ) : ?>
						<div class="partner-photo"><img src="<?php echo esc_url( $partner_photo ); ?>" alt="<?php echo esc_attr( $partner['name'] ); ?>"></div>
					<?php else : ?>
						<div class="partner-avatar"><span><?php echo esc_html( $partner['initials'] ); ?></span></div>
					<?php endif; ?>
					<div class="partner-body">
						<h3><?php echo esc_html( $partner['name'] ); ?></h3>
						<div class="partner-role"><?php echo esc_html( $partner['role'] ); ?></div>
						<p class="partner-preview"><?php echo esc_html( anello_partner_preview( $partner['name'] ) ); ?></p>
						<a class="person-more" href="<?php echo esc_url( $person_url ); ?>"><?php esc_html_e( 'Leggi di più', 'anello' ); ?> →</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- CTA -->
<section class="section section--white">
	<div class="container" data-reveal>
		<div class="cta-band">
			<div>
				<h2><?php esc_html_e( 'Parliamo del tuo caso', 'anello' ); ?></h2>
				<p><?php esc_html_e( 'Affrontiamo insieme le questioni legali e fiscali più complesse.', 'anello' ); ?></p>
			</div>
			<a class="btn btn--light" href="<?php echo esc_url( anello_page_url( 'contatti' ) ); ?>"><?php esc_html_e( 'Contattaci', 'anello' ); ?> →</a>
		</div>
	</div>
</section>

<?php
get_footer();
