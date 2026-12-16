<?php
/**
 * Articolo "Adeguati assetti ex art. 2086 c.c." (23 novembre 2026).
 *
 * Contiene:
 * - il rendering del corpo articolo (partial HTML in inc/articolo-2086.html);
 * - la firma degli autori e la figura di apertura (quadro di Bosch);
 * - il seed idempotente del post (categoria Notizie) alla prima apertura della bacheca;
 * - il titolo e l'estratto inglesi in fase di visualizzazione.
 *
 * Lo shortcode [anello_pdf] è invece definito una sola volta nel modulo
 * dell'articolo sul deadlock (inc/anello-articolo-deadlock.php): entrambi gli
 * articoli lo riusano con percorsi diversi.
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
function anello_2086_slug() {
	return 'adeguati-assetti-art-2086-cc-governo-del-rischio';
}

/**
 * Percorso, relativo alla root del tema, del PDF allegato.
 *
 * @return string
 */
function anello_2086_pdf_rel() {
	return 'assets/documenti/2026-11-23-adeguati-assetti-2086.pdf';
}

/**
 * Percorso, relativo alla root del tema, della figura di apertura
 * (il dipinto a piena tavola).
 *
 * @return string
 */
function anello_2086_cover_rel() {
	return 'assets/images/news-anello-nave-dei-folli-bosch.jpg';
}

/**
 * Percorso, relativo alla root del tema, dell'immagine usata nelle card
 * delle liste e per la condivisione social: il dipinto è molto più alto che
 * largo, quindi la card usa un ritaglio 4:3 sulla scena della barca.
 *
 * @return string
 */
function anello_2086_card_rel() {
	return 'assets/images/news-anello-nave-dei-folli-bosch-copertina.jpg';
}

/**
 * Abstract dell'articolo (usato anche come excerpt del post).
 *
 * @return string
 */
function anello_2086_abstract() {
	return 'La riforma della governance delle società per azioni (D.Lgs. 27 marzo 2026, n. 47) riporta al centro del dibattito il ruolo degli adeguati assetti organizzativi, amministrativi e contabili, che il nuovo art. 2380-bis c.c. colloca espressamente tra i compiti esclusivi degli amministratori. Il contributo ne ricostruisce la funzione - non presidio emergenziale, ma "cruscotto" dell\'impresa da utilizzare mentre l\'impresa è ancora in bonis - e la incidenza sul perimetro della Business Judgment Rule: l\'assenza di un sistema informativo idoneo rende assai più difficile invocare l\'insindacabilità delle scelte gestorie. L\'analisi si sofferma sul nesso di causalità tra omessa predisposizione degli assetti e danno risarcibile, sul ruolo dell\'amministratore non esecutivo e dell\'organo di controllo e sui limiti delle polizze D&O, che non possono sostituire una corretta organizzazione dell\'impresa.';
}

/**
 * Corpo dell'articolo salvato nel database: sempre in italiano.
 *
 * Il contenuto inglese non viene mai salvato nel post, ma sostituito in fase di
 * visualizzazione da anello_2086_filter_content().
 *
 * @return string
 */
function anello_2086_content() {
	$file = get_template_directory() . '/inc/articolo-2086.html';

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
function anello_2086_content_lang() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		$file_en = get_template_directory() . '/inc/articolo-2086-en.html';
		if ( file_exists( $file_en ) ) {
			$html = file_get_contents( $file_en ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( false !== $html ) {
				return $html;
			}
		}
	}

	return anello_2086_content();
}

/**
 * Riga "aggiornato il ..." della firma, nella lingua attiva.
 *
 * @return string
 */
function anello_2086_byline_updated() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'updated on 23 November 2026';
	}

	return 'aggiornato il 23 novembre 2026';
}

/**
 * Firma degli autori dell'articolo: avatar con il nome sotto ciascuno.
 *
 * Riusa il meccanismo della firma dell'articolo sul deadlock
 * (anello_prof_photo / anello_prof_url) così le due firme restano identiche.
 *
 * @return string
 */
function anello_2086_byline() {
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

	$out .= '<p class="article-byline__updated">' . esc_html( anello_2086_byline_updated() ) . '</p>';

	$out .= '</div>';

	return $out;
}
add_shortcode( 'anello_firma_2086', 'anello_2086_byline' );

/**
 * Figure di apertura dell'articolo: «La nave dei folli» di Bosch.
 *
 * Il dipinto è verticale (960 × 1792): viene mostrato intero ma con una
 * larghezza massima ridotta, così non occupa l'intero schermo.
 *
 * @return string
 */
function anello_2086_figure() {
	$rel = anello_2086_cover_rel();
	$abs = get_template_directory() . '/' . $rel;
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	$size = @getimagesize( $abs ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	$w    = ( $size && ! empty( $size[0] ) ) ? (int) $size[0] : 960;
	$h    = ( $size && ! empty( $size[1] ) ) ? (int) $size[1] : 1792;

	$out  = '<figure class="article-figure article-figure--portrait">';
	$out .= '<img src="' . esc_url( anello_asset_url( $rel ) ) . '"';
	$out .= ' alt="' . esc_attr( anello_2086_figure_alt() ) . '"';
	$out .= ' width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async">';
	$out .= '<figcaption class="article-figure__caption">';
	$out .= '<span class="article-figure__quote">' . esc_html( anello_2086_figure_quote() ) . '</span>';
	$out .= '<span class="article-figure__credit">' . esc_html( anello_2086_figure_credit() ) . '</span>';
	$out .= '</figcaption>';
	$out .= '</figure>';

	return $out;
}
add_shortcode( 'anello_figura_2086', 'anello_2086_figure' );

/**
 * Testo alternativo della figura, nella lingua attiva.
 *
 * @return string
 */
function anello_2086_figure_alt() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'The Ship of Fools by Hieronymus Bosch: a small boat crowded with figures drinking, singing and feasting, with a tree rising from the mast';
	}

	return '«La nave dei folli» di Hieronymus Bosch: una barca affollata di figure che bevono, cantano e banchettano, con un albero che si innalza dall\'imbarcazione';
}

/**
 * Citazione nella didascalia della figura, nella lingua attiva.
 *
 * @return string
 */
function anello_2086_figure_quote() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«Without adequate structures, the business sails with no one at the helm»';
	}

	return '«Senza assetti adeguati, l\'impresa naviga senza timone»';
}

/**
 * Credito dell'opera nella didascalia, nella lingua attiva.
 *
 * @return string
 */
function anello_2086_figure_credit() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«The Ship of Fools» (Das Narrenschiff) by Hieronymus Bosch, 1494 — Musée du Louvre, Paris';
	}

	return '«La nave dei folli» (Das Narrenschiff) di Hieronymus Bosch, 1494 — Museo del Louvre, Parigi';
}

/**
 * Indica se il post corrente è l'articolo sugli adeguati assetti
 * (individuato dallo slug, stabile anche se il titolo cambia).
 *
 * @param int $post_id ID del post (opzionale).
 * @return bool
 */
function anello_is_2086_post( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	return (string) get_post_field( 'post_name', $post_id ) === anello_2086_slug();
}

/**
 * Mostra l'articolo in inglese quando la lingua attiva è EN.
 *
 * @param string $content Contenuto del post.
 * @return string
 */
function anello_2086_filter_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $content;
	}

	if ( ! anello_is_2086_post() ) {
		return $content;
	}

	$en = anello_2086_content_lang();

	return ( '' !== $en ) ? $en : $content;
}
add_filter( 'the_content', 'anello_2086_filter_content', 9 );

/**
 * Titolo inglese dell'articolo quando la lingua attiva è EN.
 *
 * @param string $title Titolo.
 * @param int    $post_id ID del post.
 * @return string
 */
function anello_2086_filter_title( $title, $post_id = 0 ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $title;
	}

	if ( ! anello_is_2086_post( $post_id ) ) {
		return $title;
	}

	return 'Adequate organisational structures under Article 2086 of the Italian Civil Code: organising the business to govern risk and prevent liability';
}
add_filter( 'the_title', 'anello_2086_filter_title', 10, 2 );

/**
 * Estratto inglese dell'articolo quando la lingua attiva è EN.
 *
 * @param string $excerpt Estratto.
 * @return string
 */
function anello_2086_filter_excerpt( $excerpt ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $excerpt;
	}

	if ( ! anello_is_2086_post() ) {
		return $excerpt;
	}

	return 'The reform of the governance of joint-stock companies (Legislative Decree No. 47 of 27 March 2026) brings back to the centre of the debate the role of adequate organisational, administrative and accounting structures, which the new Article 2380-bis of the Italian Civil Code expressly places among the exclusive duties of directors.';
}
add_filter( 'get_the_excerpt', 'anello_2086_filter_excerpt', 10, 1 );

/**
 * Titolo del post dell'articolo.
 *
 * @return string
 */
function anello_2086_title() {
	return 'Adeguati assetti ex art. 2086 c.c.: organizzare l\'impresa per governare il rischio e prevenire la responsabilità';
}

/**
 * Data di pubblicazione editoriale dell'articolo (mai "relativa").
 *
 * Se la data è ancora nel futuro il post viene programmato: WordPress lo
 * pubblica da sé allo scadere, così l'articolo non compare in anticipo.
 *
 * @return string Data locale MySQL (Y-m-d H:i:s).
 */
function anello_2086_publish_date() {
	return '2026-11-23 10:00:00';
}

/**
 * Stato del post coerente con la data di pubblicazione: `future` finché la
 * data non è arrivata, `publish` dopo.
 *
 * @param string $date Data locale MySQL.
 * @return string
 */
function anello_2086_status_for( $date ) {
	return ( $date > current_time( 'mysql' ) ) ? 'future' : 'publish';
}

/**
 * ID di un utente valido da usare come autore del post.
 *
 * @return int
 */
function anello_2086_author_id() {
	$editorial = anello_2086_author_user_ids();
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
function anello_2086_author_emails() {
	return array( 't.pierucci@anello.it', 'm.macaluso@anello.it' );
}

/**
 * Utenti WordPress corrispondenti agli autori editoriali, se esistono.
 *
 * @return array Lista di ID utente.
 */
function anello_2086_author_user_ids() {
	$ids = array();
	foreach ( anello_2086_author_emails() as $email ) {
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
function anello_2086_author_name( $name ) {
	$post_id = (int) get_option( 'anello_2086_seeded' );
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

	return implode( ', ', anello_2086_author_emails() );
}
add_filter( 'the_author', 'anello_2086_author_name' );
add_filter( 'get_the_author_display_name', 'anello_2086_author_name' );

/**
 * Garantisce l'esistenza della categoria "Notizie" e ne restituisce l'ID.
 *
 * @return int ID del term (0 se non creabile).
 */
function anello_2086_category_id() {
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
function anello_2086_cover_sig( $abs ) {
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	return (int) filesize( $abs ) . ':' . (int) filemtime( $abs );
}

/**
 * Garantisce che la copertina dell'articolo sia un allegato della libreria
 * media e impostata come immagine in evidenza del post.
 *
 * La copertina è il ritaglio 4:3 (anello_2086_card_rel()), non la tavola
 * intera: le card delle liste hanno rapporto orizzontale.
 *
 * @param int $post_id ID del post.
 * @return void
 */
function anello_2086_set_thumbnail( $post_id ) {
	$post_id = (int) $post_id;
	$rel     = anello_2086_card_rel();
	$abs     = get_template_directory() . '/' . $rel;

	if ( ! $post_id || ! file_exists( $abs ) ) {
		return;
	}

	$sig       = anello_2086_cover_sig( $abs );
	$ver_opt   = 'anello_2086_thumb_ver';
	$id_opt    = 'anello_2086_thumb_id';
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

	$attachment_id = media_handle_sideload( $file, $post_id, __( 'Copertina articolo: Adeguati assetti ex art. 2086 c.c.', 'anello' ) );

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
function anello_2086_fill_post( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return;
	}

	$date = anello_2086_publish_date();
	wp_update_post(
		array(
			'ID'            => $post_id,
			'post_title'    => anello_2086_title(),
			'post_name'     => anello_2086_slug(),
			'post_content'  => anello_2086_content(),
			'post_excerpt'  => anello_2086_abstract(),
			'post_status'   => anello_2086_status_for( $date ),
			'post_date'     => $date,
			'post_date_gmt' => get_gmt_from_date( $date ),
			'post_author'   => anello_2086_author_id(),
		)
	);

	$cat_id = anello_2086_category_id();
	if ( $cat_id ) {
		wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
	}

	anello_2086_set_thumbnail( $post_id );

	$file = get_template_directory() . '/inc/articolo-2086.html';
	if ( file_exists( $file ) ) {
		update_option( 'anello_2086_content_ver', (string) filemtime( $file ) );
	}
}

/**
 * Crea o ripara il post dell'articolo (idempotente e auto-riparante).
 *
 * @return void
 */
function anello_2086_seed() {
	$stored = (int) get_option( 'anello_2086_seeded' );

	if ( $stored && get_post( $stored ) ) {
		$post = get_post( $stored );

		/* Se la data editoriale è ormai passata ma il post è rimasto
		 * programmato (cron non eseguito), lo si pubblica. Negli altri casi
		 * non si tocca nulla: la bacheca non deve riscrivere l'articolo a
		 * ogni caricamento. */
		if ( 'future' === $post->post_status && anello_2086_publish_date() <= current_time( 'mysql' ) ) {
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
			$cat = anello_2086_category_id();
			if ( $cat && ! has_term( $cat, 'category', $stored ) ) {
				wp_set_object_terms( $stored, array( $cat ), 'category', true );
			}

			anello_2086_set_thumbnail( $stored );

			/* Allinea la data editoriale del post già esistente alla data
			 * corrente dell'articolo (una sola volta per versione del tema):
			 * un post creato con la data precedente resterebbe altrimenti
			 * datato nel passato anche dopo l'aggiornamento. */
			if ( (string) get_option( 'anello_2086_date_sync' ) !== ANELLO_VERSION ) {
				$wanted = anello_2086_publish_date();
				if ( 0 !== strpos( (string) $post->post_date, substr( $wanted, 0, 10 ) ) ) {
					wp_update_post(
						array(
							'ID'            => (int) $stored,
							'post_date'     => $wanted,
							'post_date_gmt' => get_gmt_from_date( $wanted ),
						)
					);
				}
				update_option( 'anello_2086_date_sync', ANELLO_VERSION );
			}

			$editorial = anello_2086_author_user_ids();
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
		delete_option( 'anello_2086_seeded' );
	}

	if ( '' === anello_2086_content() ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'any',
			'name'        => anello_2086_slug(),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		$post_id = (int) $existing[0];
		$post    = get_post( $post_id );

		/* Un articolo messo nel cestino dalla redazione non viene riportato
		 * in vita dal seed. */
		if ( 'trash' === $post->post_status ) {
			return;
		}

		$repair  = ( anello_2086_status_for( anello_2086_publish_date() ) !== $post->post_status );

		if ( ! $repair ) {
			$cat = anello_2086_category_id();
			$repair = ( $cat && ! has_term( $cat, 'category', $post_id ) );
		}
		if ( ! $repair ) {
			$repair = ( '' === trim( (string) $post->post_content ) );
		}
		if ( $repair ) {
			anello_2086_fill_post( $post_id );
		}
	} else {
		$date    = anello_2086_publish_date();
		$post_id = wp_insert_post(
			array(
				'post_title'    => anello_2086_title(),
				'post_name'     => anello_2086_slug(),
				'post_content'  => anello_2086_content(),
				'post_excerpt'  => anello_2086_abstract(),
				'post_status'   => anello_2086_status_for( $date ),
				'post_type'     => 'post',
				'post_date'     => $date,
				'post_date_gmt' => get_gmt_from_date( $date ),
				'post_author'   => anello_2086_author_id(),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		$post_id = (int) $post_id;

		$cat_id = anello_2086_category_id();
		if ( $cat_id ) {
			wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
		}

		$file = get_template_directory() . '/inc/articolo-2086.html';
		if ( file_exists( $file ) ) {
			update_option( 'anello_2086_content_ver', (string) filemtime( $file ) );
		}

		if ( 'trash' !== get_post_status( $post_id ) && ! get_post_thumbnail_id( $post_id ) ) {
			anello_2086_fill_post( $post_id );
		}
	}

	update_option( 'anello_2086_seeded', (int) $post_id );
}
add_action( 'after_switch_theme', 'anello_2086_seed' );
add_action( 'admin_init', 'anello_2086_seed' );

/**
 * Esegue il seed anche dal front-end.
 *
 * Il seed su admin_init crea l'articolo solo quando qualcuno apre la bacheca:
 * se il tema viene caricato via zip e si guarda subito il sito, il post non
 * esisterebbe. Questo garantisce la creazione alla prima visita, con un solo
 * controllo su un'opzione (autoload) per richiesta.
 *
 * @return void
 */
function anello_2086_seed_guard() {
	if ( wp_installing() ) {
		return;
	}

	if ( (string) get_option( 'anello_2086_seed_guard' ) === ANELLO_VERSION ) {
		return;
	}

	anello_2086_seed();
	update_option( 'anello_2086_seed_guard', ANELLO_VERSION );
}
add_action( 'wp_loaded', 'anello_2086_seed_guard' );

/**
 * URL dell'azione manuale "Crea articolo ora".
 *
 * @return string
 */
function anello_2086_action_url() {
	return wp_nonce_url(
		admin_url( 'index.php?anello_2086_seed_now=1' ),
		'anello_2086_seed_now'
	);
}

/**
 * Avviso in bacheca con lo stato del seed e un pulsante per forzarlo.
 *
 * @return void
 */
function anello_2086_admin_notice() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$post_id = (int) get_option( 'anello_2086_seeded' );
	$post    = $post_id ? get_post( $post_id ) : null;

	/* Programmato o pubblicato: il post esiste, nessun avviso. */
	if ( $post && in_array( $post->post_status, array( 'publish', 'future' ), true ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Articolo "Adeguati assetti ex art. 2086 c.c." non presente nel database.', 'anello' );
	echo ' <a class="button" href="' . esc_url( anello_2086_action_url() ) . '">' . esc_html__( 'Crea articolo ora', 'anello' ) . '</a>';
	echo '</p></div>';
}
add_action( 'admin_notices', 'anello_2086_admin_notice' );

/**
 * Gestisce il pulsante manuale: azzera i flag e ripete seed + sync.
 *
 * @return void
 */
function anello_2086_force_seed() {
	if ( ! isset( $_GET['anello_2086_seed_now'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	check_admin_referer( 'anello_2086_seed_now' );

	delete_option( 'anello_2086_seeded' );
	delete_option( 'anello_2086_content_ver' );
	anello_2086_seed();

	$post_id = (int) get_option( 'anello_2086_seeded' );
	if ( $post_id && get_post( $post_id ) ) {
		anello_2086_fill_post( $post_id );
		update_option( 'anello_2086_seeded', $post_id );
	}

	wp_safe_redirect( admin_url( 'index.php' ) );
	exit;
}
add_action( 'admin_init', 'anello_2086_force_seed' );

/**
 * Aggiorna il contenuto del post già creato quando il partial HTML cambia.
 *
 * La firma di versione unisce la versione del tema al mtime del partial: il
 * solo mtime non basta, perché aggiornando il tema da zip i tempi di modifica
 * possono restare quelli originali e il contenuto salvato non verrebbe mai
 * riallineato. Includendo ANELLO_VERSION ogni rilascio del tema riscrive il
 * contenuto una volta sola.
 *
 * @return void
 */
function anello_2086_sync_content() {
	$post_id = (int) get_option( 'anello_2086_seeded' );
	if ( ! $post_id || ! get_post( $post_id ) ) {
		return;
	}

	$file = get_template_directory() . '/inc/articolo-2086.html';
	if ( ! file_exists( $file ) ) {
		return;
	}

	$version = ANELLO_VERSION . ':' . (string) filemtime( $file );
	if ( get_option( 'anello_2086_content_ver' ) === $version ) {
		return;
	}

	$content = anello_2086_content();
	if ( '' === $content ) {
		return;
	}

	wp_update_post(
		array(
			'ID'           => $post_id,
			'post_content' => $content,
		)
	);
	update_option( 'anello_2086_content_ver', $version );
}
add_action( 'admin_init', 'anello_2086_sync_content' );

/*
 * Anche dal front-end: senza questo, chi aggiorna il tema e apre subito il
 * sito continuerebbe a vedere il contenuto vecchio salvato nel database (per
 * esempio il box PDF che punta a un file non più esistente, quindi un 404).
 */
add_action( 'wp_loaded', 'anello_2086_sync_content' );
