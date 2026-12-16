<?php
/**
 * Pagina singolo professionista: /professionista/<nome>/
 * Mostra foto (o monogramma), ruolo e biografia completa.
 *
 * @package Anello
 */

get_header();

$slug   = sanitize_title( (string) get_query_var( 'anello_prof' ) );
$person = anello_find_person( $slug );

$group_labels = array(
	'partners'   => __( 'Partner', 'anello' ),
	'associates' => __( 'Associate', 'anello' ),
	'of_counsel' => __( 'Of Counsel', 'anello' ),
	'paralegal'  => __( 'Paralegal', 'anello' ),
);

$team_url  = anello_page_url( 'professionisti' );
?>

<?php if ( ! $person ) : ?>
	<section class="page-hero">
		<?php echo anello_curves( 'br', 'gold', 'curves', 'med' ); // phpcs:ignore ?>
		<div class="container">
			<span class="eyebrow"><?php esc_html_e( 'I Professionisti', 'anello' ); ?></span>
			<h1><?php esc_html_e( 'Professionista non trovato', 'anello' ); ?></h1>
			<p><?php esc_html_e( 'Il profilo cercato non esiste o è stato spostato.', 'anello' ); ?></p>
			<a class="btn btn--light" href="<?php echo esc_url( $team_url ); ?>"><?php esc_html_e( 'Torna ai professionisti', 'anello' ); ?></a>
		</div>
	</section>
<?php else : ?>

	<section class="page-hero">
		<?php echo anello_curves( 'br', 'gold', 'curves', 'med' ); // phpcs:ignore ?>
		<div class="container">
			<nav class="breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'anello' ); ?></a> &nbsp;/&nbsp;
				<a href="<?php echo esc_url( $team_url ); ?>"><?php esc_html_e( 'I Professionisti', 'anello' ); ?></a> &nbsp;/&nbsp;
				<?php echo esc_html( $person['name'] ); ?>
			</nav>
			<span class="eyebrow"><?php echo esc_html( isset( $group_labels[ $person['group'] ] ) ? $group_labels[ $person['group'] ] : '' ); ?></span>
			<h1><?php echo esc_html( $person['name'] ); ?></h1>
		</div>
	</section>

	<section class="section section--white">
		<div class="container">
			<div class="splits" data-reveal>
				<div class="_media person-media">
					<?php $photo = anello_prof_photo( $person['name'] ); ?>
					<?php if ( $photo ) : ?>
						<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $person['name'] ); ?>">
					<?php else : ?>
						<div class="person-avatar-fallback"><span><?php echo esc_html( $person['initials'] ); ?></span></div>
					<?php endif; ?>
				</div>
				<div class="_text">
					<?php if ( ! empty( $person['role'] ) ) : ?>
						<div class="partner-role" style="font-size:.82rem;"><?php echo esc_html( $person['role'] ); ?></div>
					<?php endif; ?>
					<h2 class="home-title" style="margin-bottom:22px;"><?php echo esc_html( $person['name'] ); ?></h2>
					<?php $anello_bio = anello_bio_en( $person['name'] ); ?>
					<p><?php echo esc_html( $anello_bio ? $anello_bio : $person['text'] ); ?></p>
					<a class="btn btn--pill" href="<?php echo esc_url( $team_url ); ?>"><?php esc_html_e( 'Tutti i professionisti', 'anello' ); ?></a>
					<a class="btn btn--solid" href="<?php echo esc_url( anello_page_url( 'contatti' ) ); ?>"><?php esc_html_e( 'Contattaci', 'anello' ); ?></a>
				</div>
			</div>
		</div>
	</section>

<?php endif; ?>

<?php
get_footer();
