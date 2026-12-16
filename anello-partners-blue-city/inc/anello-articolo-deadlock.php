<?php
/**
 * Articolo "Società paritetiche e stallo decisionale" (2 novembre 2026).
 *
 * Contiene:
 * - il rendering del corpo articolo (partial HTML in inc/articolo-deadlock.html);
 * - lo shortcode [anello_pdf] per il box allegato scaricabile;
 * - lo scroll-spy dell'indice e lo script di navigazione delle sezioni;
 * - il seed idempotente del post (categoria Notizie) alla prima apertura della bacheca.
 *
 * @package Anello
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug del post dell'articolo.
 *
 * @return string
 */
function anello_deadlock_slug() {
	return 'societa-paritetiche-stallo-decisionale-deadlock';
}

/**
 * Percorso, relativo alla root del tema, del PDF allegato.
 *
 * @return string
 */
function anello_deadlock_pdf_rel() {
	return 'assets/documenti/2026-11-02-societa-paritetiche-deadlock.pdf';
}

/**
 * Percorso, relativo alla root del tema, dell'immagine di copertina.
 *
 * @return string
 */
function anello_deadlock_cover_rel() {
	return 'assets/images/news-anello-giocatori-scacchi-daumier.jpg';
}

/**
 * Abstract dell'articolo (usato anche come excerpt del post).
 *
 * @return string
 */
function anello_deadlock_abstract() {
	return 'Le società a partecipazione paritetica presentano peculiari criticità sul piano della governance, poiché l\'equilibrio tra i soci può tradursi in situazioni di stallo decisionale (deadlock), compromettendo la continuità e l\'operatività dell\'impresa. Il contributo esamina i principali strumenti giuridici di prevenzione e superamento dello stallo, approfondendo il ruolo dello statuto e dei patti parasociali, la corretta individuazione dei presupposti di attivazione delle clausole antistallo (trigger event) e i meccanismi di risoluzione dei conflitti, tra cui casting vote, amministratore delegato on/off, simul stabunt simul cadent e two to hire, one to fire. Particolare attenzione è riservata al ricorso alle decisioni dei soci, all\'intervento dell\'arbitratore gestionale e alle clausole di separazione partecipativa, con specifico riferimento alla russian roulette. L\'analisi evidenzia come un\'attenta progettazione degli assetti societari costituisca non soltanto uno strumento di prevenzione del contenzioso, ma una scelta strategica essenziale per preservare l\'equilibrio tra soci, garantire l\'efficienza dei processi decisionali e tutelare il valore dell\'impresa.';
}

/**
 * Corpo dell'articolo salvato nel database: sempre in italiano.
 *
 * Il contenuto inglese non viene mai salvato nel post, ma sostituito in fase di
 * visualizzazione da anello_deadlock_filter_content(): così il seed è
 * indipendente dalla lingua con cui l'amministratore apre la bacheca.
 *
 * @return string
 */
function anello_deadlock_content() {
	$file = get_template_directory() . '/inc/articolo-deadlock.html';

	if ( ! file_exists( $file ) ) {
		return '';
	}
	$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return ( false === $html ) ? '' : $html;
}

/**
 * Corpo dell'articolo nella lingua attiva.
 *
 * @return string
 */
function anello_deadlock_content_lang() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		$file_en = get_template_directory() . '/inc/articolo-deadlock-en.html';
		if ( file_exists( $file_en ) ) {
			$html = file_get_contents( $file_en ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( false !== $html ) {
				return $html;
			}
		}
	}

	return anello_deadlock_content();
}

/**
 * Riga "aggiornato il ..." della firma, nella lingua attiva.
 *
 * @return string
 */
function anello_deadlock_byline_updated() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'updated on 2 November 2026';
	}

	return 'aggiornato il 2 novembre 2026';
}

/**
 * Prefisso del nome dell'autore nella firma ("Avv. " in italiano, vuoto in
 * inglese, dove il titolo professionale non si usa).
 *
 * @return string
 */
function anello_deadlock_author_prefix() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '';
	}

	return 'Avv. ';
}

/**
 * Firma degli autori dell'articolo: avatar con il nome sotto ciascuno.
 *
 * Le immagini sono risolte da anello_prof_photo(): stesso meccanismo della
 * pagina "I professionisti", così la firma resta allineata se una foto cambia.
 *
 * @return string
 */
function anello_deadlock_byline() {
	$authors = array(
		array(
			'name' => 'Marcello Macaluso',
			'role' => __( 'Senior Partner', 'anello' ),
			'url'  => anello_prof_url( 'Marcello Macaluso' ),
		),
		array(
			'name' => 'Timoteo Pierucci',
			'role' => __( 'Associato', 'anello' ),
			'url'  => anello_prof_url( 'Timoteo Pierucci' ),
		),
	);

	$prefix = anello_deadlock_author_prefix();

	$out = '<div class="article-byline">';

	$out .= '<p class="article-byline__label">' . esc_html__( 'A cura di', 'anello' ) . '</p>';

	$out .= '<div class="article-byline__people">';
	foreach ( $authors as $author ) {
		$photo = function_exists( 'anello_prof_photo' ) ? anello_prof_photo( $author['name'] ) : '';

		$out .= '<a class="article-byline__person" href="' . esc_url( $author['url'] ) . '" title="' . esc_attr( sprintf( '%1$s — %2$s', $author['name'], $author['role'] ) ) . '">';
		$out .= '<span class="article-byline__avatar">';

		if ( $photo ) {
			$out .= '<img src="' . esc_url( $photo ) . '" alt="' . esc_attr( $author['name'] ) . '" loading="lazy" width="64" height="64">';
		} else {
			$initials = '';
			foreach ( preg_split( '/\s+/', $author['name'] ) as $part ) {
				$initials .= ( function_exists( 'mb_substr' ) ? mb_substr( $part, 0, 1 ) : substr( $part, 0, 1 ) );
			}
			$out .= '<span class="article-byline__initials" aria-hidden="true">' . esc_html( $initials ) . '</span>';
		}

		$out .= '</span>';
		$out .= '<span class="article-byline__name">' . esc_html( $prefix . $author['name'] ) . '</span>';
		$out .= '</a>';
	}
	$out .= '</div>';

	$out .= '<p class="article-byline__updated">' . esc_html( anello_deadlock_byline_updated() ) . '</p>';

	$out .= '</div>';

	return $out;
}
add_shortcode( 'anello_firma', 'anello_deadlock_byline' );

/**
 * Figure di apertura dell'articolo (una sola immagine, non invasiva).
 *
 * L'URL è risolto da anello_asset_url(): il partial HTML può quindi contenere
 * un normale tag figure senza percorsi relativi, che nel contenuto del post
 * sarebbero ambigui.
 *
 * @return string
 */
function anello_deadlock_figure() {
	$rel = anello_deadlock_cover_rel();
	$abs = get_template_directory() . '/' . $rel;
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	$out  = '<figure class="article-figure">';
	$out .= '<img src="' . esc_url( anello_asset_url( $rel ) ) . '"';
	$out .= ' alt="' . esc_attr( anello_deadlock_figure_alt() ) . '"';
	$out .= ' width="1000" height="773" loading="lazy" decoding="async">';
	$out .= '<figcaption class="article-figure__caption">';
	$out .= '<span class="article-figure__quote">' . esc_html( anello_deadlock_figure_quote() ) . '</span>';
	$out .= '<span class="article-figure__credit">' . esc_html( anello_deadlock_figure_credit() ) . '</span>';
	$out .= '</figcaption>';
	$out .= '</figure>';

	return $out;
}
add_shortcode( 'anello_figura', 'anello_deadlock_figure' );

/**
 * Testo alternativo della figura, nella lingua attiva.
 *
 * @return string
 */
function anello_deadlock_figure_alt() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'The Chess Players by Honoré Daumier: two elderly men seated at a table, motionless before the chessboard';
	}

	return '«I giocatori di scacchi» di Honoré Daumier: due anziani seduti a un tavolo, immobili davanti alla scacchiera';
}

/**
 * Citazione nella didascalia della figura, nella lingua attiva.
 *
 * @return string
 */
function anello_deadlock_figure_quote() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«When neither player can prevail, the game does not move forward»';
	}

	return '«Quando nessuno può prevalere sull\'altro, la partita non avanza»';
}

/**
 * Credito dell'opera nella didascalia, nella lingua attiva.
 *
 * @return string
 */
function anello_deadlock_figure_credit() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«The Chess Players» (Les Joueurs d\'échecs) by Honoré Daumier, 1867';
	}

	return '«I giocatori di scacchi» (Les Joueurs d\'échecs) di Honoré Daumier, 1867';
}

/**
 * Indica se il post corrente è l'articolo "Società paritetiche e stallo
 * decisionale" (individuato dallo slug, stabile anche se il titolo cambia).
 *
 * @param int $post_id ID del post (opzionale).
 * @return bool
 */
function anello_is_deadlock_post( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	return (string) get_post_field( 'post_name', $post_id ) === anello_deadlock_slug();
}

/**
 * Mostra l'articolo in inglese quando la lingua attiva è EN.
 *
 * Il contenuto salvato nel database resta in italiano: la versione inglese vive
 * in inc/articolo-deadlock-en.html e viene sostituita in fase di rendering.
 * Così non ci sono due post da mantenere allineati e il seed non dipende dalla
 * lingua con cui si apre la bacheca.
 *
 * @param string $content Contenuto del post.
 * @return string
 */
function anello_deadlock_filter_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $content;
	}

	if ( ! anello_is_deadlock_post() ) {
		return $content;
	}

	$en = anello_deadlock_content_lang();

	return ( '' !== $en ) ? $en : $content;
}
add_filter( 'the_content', 'anello_deadlock_filter_content', 9 );

/**
 * Titolo inglese dell'articolo quando la lingua attiva è EN.
 *
 * @param string $title Titolo.
 * @param int    $post_id ID del post.
 * @return string
 */
function anello_deadlock_filter_title( $title, $post_id = 0 ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $title;
	}

	if ( ! anello_is_deadlock_post( $post_id ) ) {
		return $title;
	}

	return __( 'Equal-share companies and decision-making deadlock: when the balance between shareholders becomes a risk for the business', 'anello' );
}
add_filter( 'the_title', 'anello_deadlock_filter_title', 10, 2 );

/**
 * Estratto inglese dell'articolo quando la lingua attiva è EN.
 *
 * @param string $excerpt Estratto.
 * @return string
 */
function anello_deadlock_filter_excerpt( $excerpt ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $excerpt;
	}

	if ( ! anello_is_deadlock_post() ) {
		return $excerpt;
	}

	return __( 'Companies held on a 50/50 basis present specific governance weaknesses, since the balance between shareholders may turn into a decision-making impasse (deadlock), undermining the continuity and the operations of the business.', 'anello' );
}
add_filter( 'get_the_excerpt', 'anello_deadlock_filter_excerpt', 10, 1 );

/**
 * Script di navigazione dell'articolo: indice attivo durante lo scorrimento e
 * scroll morbido con offset per l'header fisso.
 *
 * Viene caricato solo sui singolari: lo script esce subito se la pagina non
 * contiene l'indice dell'articolo.
 *
 * @return void
 */
function anello_deadlock_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$rel = 'assets/js/articolo-deadlock.js';
	$abs = get_template_directory() . '/' . $rel;
	if ( ! file_exists( $abs ) ) {
		return;
	}

	wp_enqueue_script(
		'anello-articolo-deadlock',
		get_template_directory_uri() . '/' . $rel,
		array(),
		filemtime( $abs ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'anello_deadlock_assets' );

/**
 * Titolo del post dell'articolo.
 *
 * @return string
 */
function anello_deadlock_title() {
	return 'Società paritetiche e stallo decisionale: quando l\'equilibrio tra soci diventa un rischio per l\'impresa';
}

/**
 * Data di pubblicazione desiderata, mai nel futuro rispetto al server.
 *
 * Se l'orologio del server è indietro rispetto alla data editoriale, il post
 * verrebbe salvato con stato `future` e non sarebbe visibile: in quel caso si
 * usa l'ora corrente.
 *
 * @return string Data locale MySQL (Y-m-d H:i:s).
 */
function anello_deadlock_publish_date() {
	$desired = '2026-11-02 09:00:00';
	$now     = current_time( 'mysql' );
	return ( $desired > $now ) ? $now : $desired;
}

/**
 * ID di un utente valido da usare come autore del post.
 *
 * @return int
 */
function anello_deadlock_author_id() {
	$editorial = anello_deadlock_author_user_ids();
	if ( ! empty( $editorial ) ) {
		return (int) $editorial[0];
	}

	$current = (int) get_current_user_id();
	if ( $current && get_userdata( $current ) ) {
		return $current;
	}
	$admins = get_users(
		array(
			'role'   => 'administrator',
			'number' => 1,
			'fields' => 'ID',
		)
	);
	if ( ! empty( $admins ) ) {
		return (int) $admins[0];
	}
	$users = get_users( array( 'number' => 1, 'fields' => 'ID' ) );
	return ! empty( $users ) ? (int) $users[0] : 1;
}

/**
 * Indirizzi che devono comparire come autori del post.
 *
 * @return array
 */
function anello_deadlock_author_emails() {
	return array( 't.pierucci@anello.it', 'm.macaluso@anello.it' );
}

/**
 * Utenti WordPress corrispondenti agli autori editoriali, se esistono.
 *
 * Serve a evitare che la colonna "Autore" mostri l'account tecnico usato per
 * il seed (es. una casella personale) quando in redazione esiste già l'utente
 * istituzionale del professionista.
 *
 * @return array Lista di ID utente.
 */
function anello_deadlock_author_user_ids() {
	$ids = array();
	foreach ( anello_deadlock_author_emails() as $email ) {
		$user = get_user_by( 'email', $email );
		if ( $user ) {
			$ids[] = (int) $user->ID;
		}
	}
	return $ids;
}

/**
 * Nome autore da mostrare per il post dell'articolo.
 *
 * WordPress consente un solo autore per post: la firma completa è nel corpo
 * dell'articolo, mentre qui si evita che in bacheca (e ovunque sia stampato
 * l'autore) compaia l'account tecnico usato per il seed al posto dei due
 * indirizzi istituzionali.
 *
 * @param string $name Nome visualizzato.
 * @return string
 */
function anello_deadlock_author_name( $name ) {
	$post_id = (int) get_option( 'anello_deadlock_seeded' );
	if ( ! $post_id ) {
		return $name;
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		return $name;
	}

	global $authordata;
	if ( empty( $authordata ) || (int) $authordata->ID !== (int) $post->post_author ) {
		return $name;
	}

	return implode( ', ', anello_deadlock_author_emails() );
}
add_filter( 'the_author', 'anello_deadlock_author_name' );
add_filter( 'get_the_author_display_name', 'anello_deadlock_author_name' );

/**
 * Garantisce l'esistenza della categoria "Notizie" e ne restituisce l'ID.
 *
 * @return int ID del term (0 se non creabile).
 */
function anello_deadlock_category_id() {
	$term = term_exists( 'notizie', 'category' );
	if ( ! $term ) {
		$term = wp_insert_term( 'Notizie', 'category', array( 'slug' => 'notizie' ) );
	}
	if ( is_wp_error( $term ) ) {
		$term = term_exists( 'notizie', 'category' );
	}
	if ( is_array( $term ) && isset( $term['term_id'] ) ) {
		return (int) $term['term_id'];
	}
	return (int) $term;
}

/**
 * Firma del file di copertina (dimensione + data di modifica), usata per capire
 * se la foto nel tema è cambiata dopo l'importazione in libreria.
 *
 * @param string $abs Percorso assoluto del file.
 * @return string
 */
function anello_deadlock_cover_sig( $abs ) {
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	return (int) filesize( $abs ) . ':' . (int) filemtime( $abs );
}

/**
 * Garantisce che la copertina dell'articolo sia un allegato della libreria
 * media e impostata come immagine in evidenza del post.
 *
 * Serve perché le liste (Notizie, archivi, home) usano the_post_thumbnail():
 * senza featured image mostrerebbero il vecchio banner di categoria. Il file
 * vive nel tema, quindi viene importato una sola volta e riusato.
 *
 * Se la foto nel tema cambia, la firma salvata non corrisponde più: il vecchio
 * allegato viene eliminato e la nuova foto reimportata, così il sito non resta
 * con l'immagine precedente.
 *
 * @param int $post_id ID del post.
 * @return void
 */
function anello_deadlock_set_thumbnail( $post_id ) {
	$post_id = (int) $post_id;
	$rel     = anello_deadlock_cover_rel();
	$abs     = get_template_directory() . '/' . $rel;

	if ( ! $post_id || ! file_exists( $abs ) ) {
		return;
	}

	$sig       = anello_deadlock_cover_sig( $abs );
	$ver_opt   = 'anello_deadlock_thumb_ver';
	$id_opt    = 'anello_deadlock_thumb_id';
	$saved_sig = (string) get_option( $ver_opt );
	$thumb     = (int) get_option( $id_opt );
	$current   = (int) get_post_thumbnail_id( $post_id );
	$is_ours   = ( $current && $thumb && $current === $thumb );

	if ( $sig === $saved_sig && ( $is_ours || ! $current ) ) {
		if ( ! $current && $thumb && get_post( $thumb ) ) {
			set_post_thumbnail( $post_id, $thumb );
		}
		return;
	}

	if ( $current && ! $is_ours ) {
		return;
	}

	if ( $is_ours ) {
		wp_delete_attachment( $thumb, true );
		delete_option( $id_opt );
		delete_post_thumbnail( $post_id );
	}

	if ( ! function_exists( 'media_handle_sideload' ) ) {
		foreach ( array( 'media.php', 'file.php', 'image.php' ) as $anello_admin_include ) {
			$anello_admin_path = ABSPATH . 'wp-admin/includes/' . $anello_admin_include;
			if ( file_exists( $anello_admin_path ) ) {
				require_once $anello_admin_path; // phpcs:ignore WordPress.Files.FileName.InvalidClassFileName
			}
		}
	}

	if ( ! function_exists( 'media_handle_sideload' ) ) {
		return;
	}

	$tmp = wp_tempnam( wp_basename( $rel ) );
	if ( ! $tmp || ! copy( $abs, $tmp ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return;
	}

	$file = array(
		'name'     => wp_basename( $rel ),
		'tmp_name' => $tmp,
	);

	$attachment_id = media_handle_sideload( $file, $post_id, __( 'Copertina articolo: Società paritetiche e stallo decisionale', 'anello' ) );

	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
		return;
	}

	update_option( $id_opt, (int) $attachment_id );
	update_option( $ver_opt, $sig );
	set_post_thumbnail( $post_id, (int) $attachment_id );
}

/**
 * Scrive nel post il contenuto, l'estratto e i metadati editoriali.
 *
 * @param int $post_id ID del post.
 * @return void
 */
function anello_deadlock_fill_post( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return;
	}

	$date = anello_deadlock_publish_date();
	wp_update_post(
		array(
			'ID'            => $post_id,
			'post_title'    => anello_deadlock_title(),
			'post_name'     => anello_deadlock_slug(),
			'post_content'  => anello_deadlock_content(),
			'post_excerpt'  => anello_deadlock_abstract(),
			'post_status'   => 'publish',
			'post_date'     => $date,
			'post_date_gmt' => get_gmt_from_date( $date ),
			'post_author'   => anello_deadlock_author_id(),
		)
	);

	$cat_id = anello_deadlock_category_id();
	if ( $cat_id ) {
		wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
	}

	anello_deadlock_set_thumbnail( $post_id );

	$file = get_template_directory() . '/inc/articolo-deadlock.html';
	if ( file_exists( $file ) ) {
		update_option( 'anello_deadlock_content_ver', (string) filemtime( $file ) );
	}
}

/**
 * Crea o ripara il post dell'articolo (idempotente e auto-riparante).
 *
 * Viene eseguito dopo l'attivazione del tema e a ogni richiesta, ma agisce
 * solo quando il post manca davvero: se l'option punta a un post inesistente
 * (tentativo precedente fallito), il seed viene ripetuto.
 *
 * @return void
 */
function anello_deadlock_seed() {
	$stored = (int) get_option( 'anello_deadlock_seeded' );

	if ( $stored && get_post( $stored ) ) {
		$post = get_post( $stored );
		if ( $post && 'future' === $post->post_status ) {
			anello_deadlock_fill_post( $stored );
			return;
		}
		if ( 'trash' !== $post->post_status ) {
			$cat = anello_deadlock_category_id();
			if ( $cat && ! has_term( $cat, 'category', $stored ) ) {
				wp_set_object_terms( $stored, array( $cat ), 'category', true );
			}

			anello_deadlock_set_thumbnail( $stored );

			$editorial = anello_deadlock_author_user_ids();
			if ( ! empty( $editorial ) && (int) $post->post_author !== (int) $editorial[0] ) {
				wp_update_post(
					array(
						'ID'          => (int) $stored,
						'post_author' => (int) $editorial[0],
					)
				);
			}
		}
		return;
	}

	if ( $stored ) {
		delete_option( 'anello_deadlock_seeded' );
	}

	if ( '' === anello_deadlock_content() ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'any',
			'name'        => anello_deadlock_slug(),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		$post_id = (int) $existing[0];
		$post    = get_post( $post_id );
		$repair  = ( 'publish' !== $post->post_status );

		if ( ! $repair ) {
			$cat = anello_deadlock_category_id();
			$repair = ( $cat && ! has_term( $cat, 'category', $post_id ) );
		}
		if ( ! $repair ) {
			$repair = ( '' === trim( (string) $post->post_content ) );
		}
		if ( $repair ) {
			anello_deadlock_fill_post( $post_id );
		}
	} else {
		$date    = anello_deadlock_publish_date();
		$post_id = wp_insert_post(
			array(
				'post_title'    => anello_deadlock_title(),
				'post_name'     => anello_deadlock_slug(),
				'post_content'  => anello_deadlock_content(),
				'post_excerpt'  => anello_deadlock_abstract(),
				'post_status'   => 'publish',
				'post_type'     => 'post',
				'post_date'     => $date,
				'post_date_gmt' => get_gmt_from_date( $date ),
				'post_author'   => anello_deadlock_author_id(),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		$post_id = (int) $post_id;

		$cat_id = anello_deadlock_category_id();
		if ( $cat_id ) {
			wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
		}

		$file = get_template_directory() . '/inc/articolo-deadlock.html';
		if ( file_exists( $file ) ) {
			update_option( 'anello_deadlock_content_ver', (string) filemtime( $file ) );
		}

		if ( 'publish' !== get_post_status( $post_id ) ) {
			anello_deadlock_fill_post( $post_id );
		}
	}

	update_option( 'anello_deadlock_seeded', (int) $post_id );
}
add_action( 'after_switch_theme', 'anello_deadlock_seed' );
add_action( 'admin_init', 'anello_deadlock_seed' );

/**
 * URL dell'azione manuale "Crea articolo ora".
 *
 * @return string
 */
function anello_deadlock_action_url() {
	return wp_nonce_url(
		admin_url( 'index.php?anello_deadlock_seed_now=1' ),
		'anello_deadlock_seed_now'
	);
}

/**
 * Avviso in bacheca con lo stato del seed e un pulsante per forzarlo.
 *
 * @return void
 */
function anello_deadlock_admin_notice() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$post_id = (int) get_option( 'anello_deadlock_seeded' );
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( $post && 'trash' !== $post->post_status && 'publish' === $post->post_status ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Articolo "Società paritetiche e stallo decisionale" non presente nel database.', 'anello' );
	echo ' <a class="button" href="' . esc_url( anello_deadlock_action_url() ) . '">' . esc_html__( 'Crea articolo ora', 'anello' ) . '</a>';
	echo '</p></div>';
}
add_action( 'admin_notices', 'anello_deadlock_admin_notice' );

/**
 * Gestisce il pulsante manuale: azzera i flag e ripete seed + sync.
 *
 * @return void
 */
function anello_deadlock_force_seed() {
	if ( ! isset( $_GET['anello_deadlock_seed_now'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	check_admin_referer( 'anello_deadlock_seed_now' );

	delete_option( 'anello_deadlock_seeded' );
	delete_option( 'anello_deadlock_content_ver' );
	anello_deadlock_seed();

	$post_id = (int) get_option( 'anello_deadlock_seeded' );
	if ( $post_id && get_post( $post_id ) ) {
		anello_deadlock_fill_post( $post_id );
		update_option( 'anello_deadlock_seeded', $post_id );
	}

	wp_safe_redirect( admin_url( 'index.php' ) );
	exit;
}
add_action( 'admin_init', 'anello_deadlock_force_seed' );

/**
 * Aggiorna il contenuto del post già creato quando il partial HTML cambia.
 *
 * Rispetta il flag `anello_deadlock_content_ver`: il contenuto viene
 * riallineato una sola volta per ogni modifica di inc/articolo-deadlock.html,
 * così le modifiche fatte a mano nell'editor restano intatte fra un rilascio
 * e l'altro.
 *
 * @return void
 */
function anello_deadlock_sync_content() {
	$post_id = (int) get_option( 'anello_deadlock_seeded' );
	if ( ! $post_id || ! get_post( $post_id ) ) {
		return;
	}

	$file = get_template_directory() . '/inc/articolo-deadlock.html';
	if ( ! file_exists( $file ) ) {
		return;
	}

	$version = (string) filemtime( $file );
	if ( get_option( 'anello_deadlock_content_ver' ) === $version ) {
		return;
	}

	$content = anello_deadlock_content();
	if ( '' === $content ) {
		return;
	}

	wp_update_post(
		array(
			'ID'           => $post_id,
			'post_content' => $content,
		)
	);
	update_option( 'anello_deadlock_content_ver', $version );
}
add_action( 'admin_init', 'anello_deadlock_sync_content' );
