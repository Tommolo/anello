<?php
/**
 * Articolo "Contributo unificato e disservizi ministeriali: i limiti dell'automatismo preclusivo alla luce di Corte cost. n. 137/2026"
 * (15 dicembre 2026).
 *
 * Contiene:
 * - il rendering del corpo articolo (partial HTML in inc/articolo-137.html);
 * - la firma dell'autore (Avv. Timoteo Pierucci) e la figura di apertura (Iustitia di Raffaello);
 * - il seed idempotente del post (categoria Notizie) alla prima visita;
 * - il titolo e l'estratto inglesi in fase di visualizzazione.
 *
 * Lo shortcode [anello_pdf] è definito una sola volta in
 * inc/anello-articoli-condivisi.php: tutti gli articoli lo riusano con percorsi
 * diversi.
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
function anello_137_slug() {
	return 'contributo-unificato-disservizi-ministeriali-corte-cost-137-2026';
}

/**
 * Percorso, relativo alla root del tema, del PDF allegato.
 *
 * @return string
 */
function anello_137_pdf_rel() {
	return 'assets/documenti/2026-12-15-contributo-unificato-disservizi-ministeriali.pdf';
}

/**
 * Percorso, relativo alla root del tema, della figura di apertura.
 *
 * @return string
 */
function anello_137_cover_rel() {
	return 'assets/images/news-anello-iustitia-raffaello.jpg';
}

/**
 * Percorso, relativo alla root del tema, dell'immagine usata nelle card delle
 * liste e per la condivisione social: la figura di apertura è già in formato
 * 4:3, la card usa un ritaglio 4:3 più stretto sulla figura di Iustitia.
 *
 * @return string
 */
function anello_137_card_rel() {
	return 'assets/images/news-anello-iustitia-raffaello-copertina.jpg';
}

/**
 * Abstract dell'articolo (usato anche come excerpt del post).
 *
 * @return string
 */
function anello_137_abstract() {
	return 'Il malfunzionamento dei servizi informatici di pagamento del Ministero della Giustizia registrato sull\'intero territorio nazionale dal 14 dicembre 2026 offre un banco di prova per la tenuta della sentenza della Corte costituzionale n. 137/2026. Con quella pronuncia la Consulta ha dichiarato non fondate le questioni relative alla subordinazione dell\'iscrizione a ruolo civili al previo versamento del contributo unificato minimo di 43 euro, introdotta dall\'art. 1, comma 812, lett. a), n. 2), della Legge n. 207/2024, valorizzando la funzionalità del tributo, la modicità dell\'importo e l\'inefficienza delle procedure di recupero coattivo. Al § 14.1 la Corte ha però riconosciuto che l\'attribuzione al cancelliere del potere di impedire l\'iscrizione a ruolo contrasta con i parametri evocati dai rimettenti, dichiarando la questione inammissibile per riserva di discrezionalità al legislatore. Il § 13.1 ammette la compressione del diritto di azione solo in presenza di un «ingiustificato inadempimento del dovere tributario»: l\'impossibilità oggettiva di pagare per una disfunzione dello Stato fa venir meno quel presupposto. Il contributo esamina le strade residue — il bonifico bancario o postale ex art. 192, comma 1-sexies, del d.P.R. n. 115/2002 e la rimessione in termini ex art. 153, comma 2, c.p.c. — e mostra come entrambe lascino la parte esposta a un\'incertezza che, per garantire la riscossione di 43 euro, rischia di produrre costi amministrativi, professionali e giurisdizionali ben superiori.';
}

/**
 * Corpo dell'articolo salvato nel database: sempre in italiano.
 *
 * @return string
 */
function anello_137_content() {
	$file = get_template_directory() . '/inc/articolo-137.html';

	if ( ! file_exists( $file ) ) {
		return '';
	}
	$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return ( false === $html ) ? '' : $html;
}

/**
 * Titolo del post dell'articolo.
 *
 * @return string
 */
function anello_137_title() {
	return 'Contributo unificato e disservizi ministeriali: i limiti dell\'automatismo preclusivo alla luce di Corte cost. n. 137/2026';
}

/**
 * Data di pubblicazione editoriale dell'articolo (mai "relativa").
 *
 * @return string Data locale MySQL (Y-m-d H:i:s).
 */
function anello_137_publish_date() {
	return '2026-12-15 10:00:00';
}

/**
 * Stato del post coerente con la data di pubblicazione: `future` finché la
 * data non è arrivata, `publish` dopo.
 *
 * @param string $date Data locale MySQL.
 * @return string
 */
function anello_137_status_for( $date ) {
	return ( $date > current_time( 'mysql' ) ) ? 'future' : 'publish';
}

/**
 * Riga "aggiornato il ..." della firma, nella lingua attiva.
 *
 * @return string
 */
function anello_137_byline_updated() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'updated on 15 December 2026';
	}

	return 'aggiornato il 15 dicembre 2026';
}

/**
 * Indica se il post corrente è questo articolo (individuato dallo slug).
 *
 * @param int $post_id ID del post (opzionale).
 * @return bool
 */
function anello_is_137_post( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	return (string) get_post_field( 'post_name', $post_id ) === anello_137_slug();
}

/**
 * Firma degli autori dell'articolo: avatar con il nome sotto ciascuno.
 *
 * @return string
 */
function anello_137_byline() {
	$authors = array(
		array(
			'name' => 'Timoteo Pierucci',
			'role' => __( 'Associato', 'anello' ),
			'url'  => anello_prof_url( 'Timoteo Pierucci' ),
		),
	);

	$prefix = ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) ? '' : 'Avv. ';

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

	$out .= '<p class="article-byline__updated">' . esc_html( anello_137_byline_updated() ) . '</p>';

	$out .= '</div>';

	return $out;
}
add_shortcode( 'anello_firma_137', 'anello_137_byline' );

/**
 * Figura di apertura dell'articolo: «Iustitia» di Raffaello Sanzio (Stanza della Segnatura).
 *
 * La figura è proposta in un ritaglio 4:3 (1600 × 1200), a tutta colonna.
 *
 * @return string
 */
function anello_137_figure() {
	$rel = anello_137_cover_rel();
	$abs = get_template_directory() . '/' . $rel;
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	$size = @getimagesize( $abs ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	$w    = ( $size && ! empty( $size[0] ) ) ? (int) $size[0] : 1600;
	$h    = ( $size && ! empty( $size[1] ) ) ? (int) $size[1] : 1200;

	$out  = '<figure class="article-figure article-figure--landscape">';
	$out .= '<img src="' . esc_url( anello_asset_url( $rel ) ) . '"';
	$out .= ' alt="' . esc_attr( anello_137_figure_alt() ) . '"';
	$out .= ' width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async">';
	$out .= '<figcaption class="article-figure__caption">';
	$out .= '<span class="article-figure__quote">' . esc_html( anello_137_figure_quote() ) . '</span>';
	$out .= '<span class="article-figure__credit">' . esc_html( anello_137_figure_credit() ) . '</span>';
	$out .= '</figcaption>';
	$out .= '</figure>';

	return $out;
}
add_shortcode( 'anello_figura_137', 'anello_137_figure' );

/**
 * Testo alternativo della figura, nella lingua attiva.
 *
 * @return string
 */
function anello_137_figure_alt() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'Justice (Iustitia) by Raphael: a seated female figure holding a sword and the scales, flanked by winged putti on a gold mosaic background';
	}

	return 'La Giustizia (Iustitia) di Raffaello: figura femminile seduta con la spada e la bilancia, affiancata da putti alati su fondo musivo dorato';
}

/**
 * Citazione nella didascalia della figura, nella lingua attiva.
 *
 * La didascalia lega l'immagine al tema dell'articolo: la Giustizia raffigurata
 * da Raffaello regge la spada e la bilancia, ma il diritto di agire in giudizio
 * non può dipendere dall'efficienza dell'apparato che dovrebbe garantirla.
 *
 * @return string
 */
function anello_137_figure_quote() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«Justice does not depend on the efficiency of the apparatus that should serve it»';
	}

	return '«La giustizia non può dipendere dall\'efficienza dell\'apparato che dovrebbe servirla»';
}

/**
 * Credito dell'opera nella didascalia, nella lingua attiva.
 *
 * @return string
 */
function anello_137_figure_credit() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«Iustitia» by Raphael, 1508-1511 — Stanza della Segnatura, Vatican Museums';
	}

	return '«Iustitia» di Raffaello Sanzio, 1508-1511 — Stanza della Segnatura, Musei Vaticani';
}

/**
 * Mostra il corpo inglese quando la lingua attiva è EN.
 *
 * @param string $content Contenuto del post.
 * @return string
 */
function anello_137_filter_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $content;
	}

	if ( ! anello_is_137_post() ) {
		return $content;
	}

	$file = get_template_directory() . '/inc/articolo-137-en.html';
	if ( file_exists( $file ) ) {
		$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( false !== $html && '' !== $html ) {
			return $html;
		}
	}

	return $content;
}
add_filter( 'the_content', 'anello_137_filter_content', 9 );

/**
 * Titolo inglese dell'articolo quando la lingua attiva è EN.
 *
 * @param string $title Titolo.
 * @param int    $post_id ID del post.
 * @return string
 */
function anello_137_filter_title( $title, $post_id = 0 ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $title;
	}

	if ( ! anello_is_137_post( $post_id ) ) {
		return $title;
	}

	return 'Unified court fee and ministerial payment outages: the limits of the automatic bar after Constitutional Court judgment No. 137/2026';
}
add_filter( 'the_title', 'anello_137_filter_title', 10, 2 );

/**
 * Estratto inglese dell'articolo quando la lingua attiva è EN.
 *
 * @param string $excerpt Estratto.
 * @return string
 */
function anello_137_filter_excerpt( $excerpt ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $excerpt;
	}

	if ( ! anello_is_137_post() ) {
		return $excerpt;
	}

	return 'The malfunction of the Italian Ministry of Justice\'s electronic payment services recorded throughout the country from 14 December 2026 tests the robustness of Constitutional Court judgment No. 137/2026. By that ruling the Court declared unfounded the questions concerning the subordination of the entry of civil proceedings in the court register to the prior payment of the minimum unified fee of EUR 43, relying on the functionality of the tax, the modest amount and the inefficiency of coercive recovery. At § 14.1 it acknowledged that conferring on the court clerk the power to prevent entry in the register conflicts with the parameters invoked by the referring courts, yet declared the question inadmissible as a matter for the legislature. At § 13.1 the restriction of the right of action is accepted only for an «unjustified failure to comply with the tax obligation»: objective impossibility caused by a malfunction of the State removes that premise.';
}
add_filter( 'get_the_excerpt', 'anello_137_filter_excerpt', 10, 1 );

/**
 * ID di un utente valido da usare come autore del post.
 *
 * @return int
 */
function anello_137_author_id() {
	$editorial = anello_137_author_user_ids();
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
function anello_137_author_emails() {
	return array( 't.pierucci@anello.it' );
}

/**
 * Utenti WordPress corrispondenti agli autori editoriali, se esistono.
 *
 * @return array Lista di ID utente.
 */
function anello_137_author_user_ids() {
	$ids = array();
	foreach ( anello_137_author_emails() as $email ) {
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
 * @param string $name Nome visualizzato.
 * @return string
 */
function anello_137_author_name( $name ) {
	$post_id = (int) get_option( 'anello_137_seeded' );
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

	return implode( ', ', anello_137_author_emails() );
}
add_filter( 'the_author', 'anello_137_author_name' );
add_filter( 'get_the_author_display_name', 'anello_137_author_name' );

/**
 * Garantisce l'esistenza della categoria "Notizie" e ne restituisce l'ID.
 *
 * @return int ID del term (0 se non creabile).
 */
function anello_137_category_id() {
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
function anello_137_cover_sig( $abs ) {
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	return (int) filesize( $abs ) . ':' . (int) filemtime( $abs );
}

/**
 * Garantisce che la copertina dell'articolo sia un allegato della libreria
 * media e impostata come immagine in evidenza del post.
 *
 * @param int $post_id ID del post.
 * @return void
 */
function anello_137_set_thumbnail( $post_id ) {
	$post_id = (int) $post_id;
	$rel     = anello_137_card_rel();
	$abs     = get_template_directory() . '/' . $rel;

	if ( ! $post_id || ! file_exists( $abs ) ) {
		return;
	}

	$sig       = anello_137_cover_sig( $abs );
	$ver_opt   = 'anello_137_thumb_ver';
	$id_opt    = 'anello_137_thumb_id';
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

	$attachment_id = media_handle_sideload( $file, $post_id, __( 'Copertina articolo: 137 GPL e gasolio', 'anello' ) );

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
function anello_137_fill_post( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return;
	}

	$date = anello_137_publish_date();
	wp_update_post(
		array(
			'ID'            => $post_id,
			'post_title'    => anello_137_title(),
			'post_name'     => anello_137_slug(),
			'post_content'  => anello_137_content(),
			'post_excerpt'  => anello_137_abstract(),
			'post_status'   => anello_137_status_for( $date ),
			'post_date'     => $date,
			'post_date_gmt' => get_gmt_from_date( $date ),
			'post_author'   => anello_137_author_id(),
		)
	);

	$cat_id = anello_137_category_id();
	if ( $cat_id ) {
		wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
	}

	anello_137_set_thumbnail( $post_id );

	$file = get_template_directory() . '/inc/articolo-137.html';
	if ( file_exists( $file ) ) {
		update_option( 'anello_137_content_ver', anello_137_content_sig( $file ) );
	}
}

/**
 * Firma di versione del contenuto: versione del tema + mtime del partial.
 *
 * @param string $file Percorso assoluto del partial HTML.
 * @return string
 */
function anello_137_content_sig( $file ) {
	return ANELLO_VERSION . ':' . (string) filemtime( $file );
}

/**
 * Crea o ripara il post dell'articolo (idempotente e auto-riparante).
 *
 * @return void
 */
function anello_137_seed() {
	$stored = (int) get_option( 'anello_137_seeded' );

	if ( $stored && get_post( $stored ) ) {
		$post = get_post( $stored );

		if ( 'future' === $post->post_status && anello_137_publish_date() <= current_time( 'mysql' ) ) {
			wp_update_post(
				array(
					'ID'          => $stored,
					'post_status' => 'publish',
				)
			);
			return;
		}

		if ( 'future' === $post->post_status ) {
			return;
		}

		if ( 'trash' !== $post->post_status ) {
			$cat = anello_137_category_id();
			if ( $cat && ! has_term( $cat, 'category', $stored ) ) {
				wp_set_object_terms( $stored, array( $cat ), 'category', true );
			}

			anello_137_set_thumbnail( $stored );

			if ( (string) get_option( 'anello_137_date_sync' ) !== ANELLO_VERSION ) {
				$wanted = anello_137_publish_date();
				if ( 0 !== strpos( (string) $post->post_date, substr( $wanted, 0, 10 ) ) ) {
					wp_update_post(
						array(
							'ID'            => (int) $stored,
							'post_date'     => $wanted,
							'post_date_gmt' => get_gmt_from_date( $wanted ),
						)
					);
				}
				update_option( 'anello_137_date_sync', ANELLO_VERSION );
			}

			$editorial = anello_137_author_user_ids();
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
		delete_option( 'anello_137_seeded' );
	}

	if ( '' === anello_137_content() ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'any',
			'name'        => anello_137_slug(),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		$post_id = (int) $existing[0];
		$post    = get_post( $post_id );

		if ( 'trash' === $post->post_status ) {
			return;
		}

		$repair = ( anello_137_status_for( anello_137_publish_date() ) !== $post->post_status );

		if ( ! $repair ) {
			$cat    = anello_137_category_id();
			$repair = ( $cat && ! has_term( $cat, 'category', $post_id ) );
		}
		if ( ! $repair ) {
			$repair = ( '' === trim( (string) $post->post_content ) );
		}
		if ( $repair ) {
			anello_137_fill_post( $post_id );
		}
	} else {
		$date    = anello_137_publish_date();
		$post_id = wp_insert_post(
			array(
				'post_title'    => anello_137_title(),
				'post_name'     => anello_137_slug(),
				'post_content'  => anello_137_content(),
				'post_excerpt'  => anello_137_abstract(),
				'post_status'   => anello_137_status_for( $date ),
				'post_type'     => 'post',
				'post_date'     => $date,
				'post_date_gmt' => get_gmt_from_date( $date ),
				'post_author'   => anello_137_author_id(),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		$post_id = (int) $post_id;

		$cat_id = anello_137_category_id();
		if ( $cat_id ) {
			wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
		}

		$file = get_template_directory() . '/inc/articolo-137.html';
		if ( file_exists( $file ) ) {
			update_option( 'anello_137_content_ver', anello_137_content_sig( $file ) );
		}

		if ( 'trash' !== get_post_status( $post_id ) && ! get_post_thumbnail_id( $post_id ) ) {
			anello_137_fill_post( $post_id );
		}
	}

	update_option( 'anello_137_seeded', (int) $post_id );
}
add_action( 'after_switch_theme', 'anello_137_seed' );
add_action( 'admin_init', 'anello_137_seed' );

/**
 * Esegue il seed anche dal front-end, alla prima visita dopo un rilascio.
 *
 * @return void
 */
function anello_137_seed_guard() {
	if ( wp_installing() ) {
		return;
	}

	if ( (string) get_option( 'anello_137_seed_guard' ) === ANELLO_VERSION ) {
		return;
	}

	anello_137_seed();
	update_option( 'anello_137_seed_guard', ANELLO_VERSION );
}
add_action( 'wp_loaded', 'anello_137_seed_guard' );

/**
 * Pubblica l'articolo quando arriva la data editoriale.
 *
 * Il controllo dentro anello_137_seed() gira una sola volta per versione
 * del tema: se in quel momento l'orologio del sito è ancora indietro rispetto
 * alla data editoriale, il post resta in "future" e nessuna visita successiva
 * lo sblocca (l'articolo non compare mai nel sito). Questo controllo non è
 * legato alla versione e costa una sola lettura del post.
 *
 * @return void
 */
function anello_137_publish_due() {
	$post_id = (int) get_option( 'anello_137_seeded' );

	if ( ! $post_id || wp_installing() ) {
		return;
	}

	$post = get_post( $post_id );

	if ( ! $post || 'future' !== $post->post_status ) {
		return;
	}

	if ( anello_137_publish_date() > current_time( 'mysql' ) ) {
		return;
	}

	wp_update_post(
		array(
			'ID'          => $post_id,
			'post_status' => 'publish',
		)
	);
}
add_action( 'wp_loaded', 'anello_137_publish_due' );

/**
 * URL dell'azione manuale "Crea articolo ora".
 *
 * @return string
 */
function anello_137_action_url() {
	return wp_nonce_url(
		admin_url( 'index.php?anello_137_seed_now=1' ),
		'anello_137_seed_now'
	);
}

/**
 * Avviso in bacheca con lo stato del seed e un pulsante per forzarlo.
 *
 * @return void
 */
function anello_137_admin_notice() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$post_id = (int) get_option( 'anello_137_seeded' );
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( $post && in_array( $post->post_status, array( 'publish', 'future' ), true ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Articolo "Contributo unificato e disservizi ministeriali" non presente nel database.', 'anello' );
	echo ' <a class="button" href="' . esc_url( anello_137_action_url() ) . '">' . esc_html__( 'Crea articolo ora', 'anello' ) . '</a>';
	echo '</p></div>';
}
add_action( 'admin_notices', 'anello_137_admin_notice' );

/**
 * Gestisce il pulsante manuale: azzera i flag e ripete seed + sync.
 *
 * @return void
 */
function anello_137_force_seed() {
	if ( ! isset( $_GET['anello_137_seed_now'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	check_admin_referer( 'anello_137_seed_now' );

	delete_option( 'anello_137_seeded' );
	delete_option( 'anello_137_content_ver' );
	anello_137_seed();

	$post_id = (int) get_option( 'anello_137_seeded' );
	if ( $post_id && get_post( $post_id ) ) {
		anello_137_fill_post( $post_id );
		update_option( 'anello_137_seeded', $post_id );
	}

	wp_safe_redirect( admin_url( 'index.php' ) );
	exit;
}
add_action( 'admin_init', 'anello_137_force_seed' );

/**
 * Aggiorna il contenuto del post già creato quando il partial HTML cambia.
 *
 * @return void
 */
function anello_137_sync_content() {
	$post_id = (int) get_option( 'anello_137_seeded' );
	if ( ! $post_id || ! get_post( $post_id ) ) {
		return;
	}

	$file = get_template_directory() . '/inc/articolo-137.html';
	if ( ! file_exists( $file ) ) {
		return;
	}

	$version = anello_137_content_sig( $file );
	if ( get_option( 'anello_137_content_ver' ) === $version ) {
		return;
	}

	$content = anello_137_content();
	if ( '' === $content ) {
		return;
	}

	wp_update_post(
		array(
			'ID'           => $post_id,
			'post_content' => $content,
		)
	);
	update_option( 'anello_137_content_ver', $version );
}
add_action( 'admin_init', 'anello_137_sync_content' );
add_action( 'wp_loaded', 'anello_137_sync_content' );
