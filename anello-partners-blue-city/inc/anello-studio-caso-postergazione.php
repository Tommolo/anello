<?php
/**
 * Studio di caso "Socio pubblico e postergazione del credito verso la società
 * partecipata" (10 dicembre 2026).
 *
 * Contiene:
 * - il rendering del corpo (partial HTML in inc/studio-caso-postergazione.html);
 * - la firma degli autori e la figura di apertura (Allegoria del Buon Governo
 *   di Ambrogio Lorenzetti);
 * - il seed idempotente del post nella categoria "Studi di caso";
 * - il titolo e l'estratto inglesi in fase di visualizzazione.
 *
 * Il post appartiene a una categoria propria ("Studi di caso") e non a
 * "Notizie": è questo che permette alla pagina "News e Studi di caso" di
 * separare i due elenchi con i due pulsanti.
 *
 * Lo shortcode [anello_pdf] è definito una sola volta in
 * inc/anello-articoli-condivisi.php. Il decreto del Tribunale è allegato in
 * italiano in entrambe le versioni: non viene tradotto.
 *
 * @package Anello
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug del post.
 *
 * @return string
 */
function anello_caso_slug() {
	return 'socio-pubblico-postergazione-credito-societa-partecipata';
}

/**
 * Slug della categoria dedicata agli studi di caso.
 *
 * @return string
 */
function anello_caso_cat_slug() {
	return 'studi-di-caso';
}

/**
 * Percorso, relativo alla root del tema, del PDF dello studio di caso (IT).
 *
 * @return string
 */
function anello_caso_pdf_rel() {
	return 'assets/documenti/2026-12-10-socio-pubblico-postergazione.pdf';
}

/**
 * Percorso del PDF dello studio di caso in inglese.
 *
 * @return string
 */
function anello_caso_pdf_en_rel() {
	return 'assets/documenti/2026-12-10-socio-pubblico-postergazione-en.pdf';
}

/**
 * Percorso del decreto del Tribunale (identico nelle due versioni).
 *
 * @return string
 */
function anello_caso_decreto_rel() {
	return 'assets/documenti/2026-12-10-decreto-tribunale-postergazione.pdf';
}

/**
 * Percorso della figura di apertura.
 *
 * @return string
 */
function anello_caso_cover_rel() {
	return 'assets/images/news-anello-allegoria-buon-governo-lorenzetti.jpg';
}

/**
 * Percorso dell'immagine usata nelle card: ritaglio 4:3 del dipinto.
 *
 * @return string
 */
function anello_caso_card_rel() {
	return 'assets/images/news-anello-allegoria-buon-governo-lorenzetti-copertina.jpg';
}

/**
 * Abstract dello studio di caso (usato anche come excerpt del post).
 *
 * @return string
 */
function anello_caso_abstract() {
	return 'In un concordato preventivo liquidatorio di una società mista pubblico-privata il piano collocava il credito dell\'ente locale socio in posizione postergata ai sensi dell\'art. 2467 c.c., sostenendo che la mancata riscossione protratta per l\'intera durata della concessione equivalesse a un finanziamento di fatto della società partecipata. Il Tribunale ha ritenuto la qualificazione «non condivisibile»: la volontà negoziale di un ente pubblico non può formarsi per comportamenti concludenti e gli artt. 42, 183 e 191 del T.U.E.L. impongono che ogni impegno di spesa risulti da atti formali e tipici, a pena di nullità. L\'inerzia nella riscossione non può dunque convertire un credito commerciale in un finanziamento o in un apporto di capitale di rischio.';
}

/**
 * Corpo del post salvato nel database: sempre in italiano.
 *
 * @return string
 */
function anello_caso_content() {
	$file = get_template_directory() . '/inc/studio-caso-postergazione.html';

	if ( ! file_exists( $file ) ) {
		return '';
	}
	$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return ( false === $html ) ? '' : $html;
}

/**
 * Titolo del post.
 *
 * @return string
 */
function anello_caso_title() {
	return 'Società miste e servizi pubblici: il socio ente locale non può essere «postergato» per inerzia nella riscossione del proprio credito verso la società partecipata';
}

/**
 * Data di pubblicazione editoriale (mai "relativa").
 *
 * @return string Data locale MySQL (Y-m-d H:i:s).
 */
function anello_caso_publish_date() {
	return '2026-12-10 09:00:00';
}

/**
 * Stato del post coerente con la data di pubblicazione.
 *
 * @param string $date Data locale MySQL.
 * @return string
 */
function anello_caso_status_for( $date ) {
	return ( $date > current_time( 'mysql' ) ) ? 'future' : 'publish';
}

/**
 * Riga "aggiornato il ..." della firma, nella lingua attiva.
 *
 * @return string
 */
function anello_caso_byline_updated() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'updated on 10 December 2026';
	}

	return 'aggiornato il 10 dicembre 2026';
}

/**
 * Indica se il post corrente è questo studio di caso (individuato dallo slug).
 *
 * @param int $post_id ID del post (opzionale).
 * @return bool
 */
function anello_is_caso_post( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	return (string) get_post_field( 'post_name', $post_id ) === anello_caso_slug();
}

/**
 * Firma degli autori: avatar con il nome sotto ciascuno.
 *
 * @return string
 */
function anello_caso_byline() {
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

		$out .= '<a class="article-byline__person" href="' . esc_url( $author['url'] ) . '" title="' . esc_attr( sprintf( '%1$s - %2$s', $author['name'], $author['role'] ) ) . '">';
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

	$out .= '<p class="article-byline__updated">' . esc_html( anello_caso_byline_updated() ) . '</p>';

	$out .= '</div>';

	return $out;
}
add_shortcode( 'anello_firma_caso', 'anello_caso_byline' );

/**
 * Figura di apertura: "Allegoria del Buon Governo" di Ambrogio Lorenzetti.
 *
 * L'affresco del 1338-1339 (1800 x 973 nel file del tema) riempie la colonna
 * di testo: mostra le virtù che reggono il governo della città e i cittadini
 * che ne sono destinatari, cioè lo stesso nesso tra potere pubblico e regole
 * scritte che il decreto porta al centro della motivazione.
 *
 * @return string
 */
function anello_caso_figure() {
	$rel = anello_caso_cover_rel();
	$abs = get_template_directory() . '/' . $rel;
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	$size = @getimagesize( $abs ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	$w    = ( $size && ! empty( $size[0] ) ) ? (int) $size[0] : 1800;
	$h    = ( $size && ! empty( $size[1] ) ) ? (int) $size[1] : 973;

	$out  = '<figure class="article-figure article-figure--landscape">';
	$out .= '<img src="' . esc_url( anello_asset_url( $rel ) ) . '"';
	$out .= ' alt="' . esc_attr( anello_caso_figure_alt() ) . '"';
	$out .= ' width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async">';
	$out .= '<figcaption class="article-figure__caption">';
	$out .= '<span class="article-figure__quote">' . esc_html( anello_caso_figure_quote() ) . '</span>';
	$out .= '<span class="article-figure__credit">' . esc_html( anello_caso_figure_credit() ) . '</span>';
	$out .= '</figcaption>';
	$out .= '</figure>';

	return $out;
}
add_shortcode( 'anello_figura_caso', 'anello_caso_figure' );

/**
 * Testo alternativo della figura, nella lingua attiva.
 *
 * @return string
 */
function anello_caso_figure_alt() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return 'Allegory of Good Government by Ambrogio Lorenzetti: the virtues of good government seated around the figure of the Commune, above a crowd of citizens';
	}

	return 'Allegoria del Buon Governo di Ambrogio Lorenzetti: le virtù del buon governo sedute attorno alla figura del Comune, sopra la folla dei cittadini';
}

/**
 * Citazione nella didascalia, nella lingua attiva.
 *
 * @return string
 */
function anello_caso_figure_quote() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«The virtues of good government are written into a rule: justice is not presumed, it is administered»';
	}

	return '«Le virtù del buon governo si iscrivono in una regola: la giustizia non si presume, si amministra»';
}

/**
 * Credito dell'opera nella didascalia, nella lingua attiva.
 *
 * @return string
 */
function anello_caso_figure_credit() {
	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		return '«Allegory of Good Government» by Ambrogio Lorenzetti, 1338-1339 (detail) - Palazzo Pubblico, Siena';
	}

	return '«Allegoria del Buon Governo» di Ambrogio Lorenzetti, 1338-1339 (particolare) - Palazzo Pubblico, Siena';
}

/**
 * Mostra il corpo inglese quando la lingua attiva è EN.
 *
 * @param string $content Contenuto del post.
 * @return string
 */
function anello_caso_filter_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $content;
	}

	if ( ! anello_is_caso_post() ) {
		return $content;
	}

	$file = get_template_directory() . '/inc/studio-caso-postergazione-en.html';
	if ( file_exists( $file ) ) {
		$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( false !== $html && '' !== $html ) {
			return $html;
		}
	}

	return $content;
}
add_filter( 'the_content', 'anello_caso_filter_content', 9 );

/**
 * Titolo inglese quando la lingua attiva è EN.
 *
 * @param string $title Titolo.
 * @param int    $post_id ID del post.
 * @return string
 */
function anello_caso_filter_title( $title, $post_id = 0 ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $title;
	}

	if ( ! anello_is_caso_post( $post_id ) ) {
		return $title;
	}

	return 'Mixed companies and public services: a local authority shareholder cannot be «subordinated» for failing to collect its receivable from the participated company';
}
add_filter( 'the_title', 'anello_caso_filter_title', 10, 2 );

/**
 * Estratto inglese quando la lingua attiva è EN.
 *
 * @param string $excerpt Estratto.
 * @return string
 */
function anello_caso_filter_excerpt( $excerpt ) {
	if ( is_admin() || ! function_exists( 'anello_lang' ) || 'en' !== anello_lang() ) {
		return $excerpt;
	}

	if ( ! anello_is_caso_post() ) {
		return $excerpt;
	}

	return 'In the liquidation-type composition with creditors of a mixed public-private company the plan subordinated the local authority shareholder\'s receivable under Article 2467 of the Civil Code, arguing that a failure to collect sustained throughout the concession amounted to a de facto financing. The Court held that characterisation «not sustainable»: a public body\'s contractual will cannot be formed by conclusive conduct, and Articles 42, 183 and 191 of the Local Authorities Act require every commitment of expenditure to rest on formal, prescribed acts, failing which they are null.';
}
add_filter( 'get_the_excerpt', 'anello_caso_filter_excerpt', 10, 1 );

/**
 * ID di un utente valido da usare come autore del post.
 *
 * @return int
 */
function anello_caso_author_id() {
	$editorial = anello_caso_author_user_ids();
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
function anello_caso_author_emails() {
	return array( 'm.macaluso@anello.it', 't.pierucci@anello.it' );
}

/**
 * Utenti WordPress corrispondenti agli autori editoriali, se esistono.
 *
 * @return array Lista di ID utente.
 */
function anello_caso_author_user_ids() {
	$ids = array();
	foreach ( anello_caso_author_emails() as $email ) {
		$user = get_user_by( 'email', $email );
		if ( $user ) {
			$ids[] = (int) $user->ID;
		}
	}
	return $ids;
}

/**
 * Nome autore da mostrare per il post.
 *
 * @param string $name Nome visualizzato.
 * @return string
 */
function anello_caso_author_name( $name ) {
	$post_id = (int) get_option( 'anello_caso_seeded' );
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

	return implode( ', ', anello_caso_author_emails() );
}
add_filter( 'the_author', 'anello_caso_author_name' );
add_filter( 'get_the_author_display_name', 'anello_caso_author_name' );

/**
 * Garantisce l'esistenza della categoria "Studi di caso" e ne restituisce l'ID.
 *
 * @return int ID del term (0 se non creabile).
 */
function anello_caso_category_id() {
	$slug = anello_caso_cat_slug();
	$term = term_exists( $slug, 'category' );
	if ( ! $term ) {
		$term = wp_insert_term(
			'Studi di caso',
			'category',
			array(
				'slug'        => $slug,
				'description' => 'Casi seguiti dallo Studio e pronunce commentate, con il provvedimento allegato.',
			)
		);
	}
	if ( is_wp_error( $term ) ) {
		$term = term_exists( $slug, 'category' );
	}
	if ( is_array( $term ) && isset( $term['term_id'] ) ) {
		return (int) $term['term_id'];
	}
	return (int) $term;
}

/**
 * Firma del file di copertina (dimensione + data di modifica).
 *
 * @param string $abs Percorso assoluto del file.
 * @return string
 */
function anello_caso_cover_sig( $abs ) {
	if ( ! file_exists( $abs ) ) {
		return '';
	}

	return (int) filesize( $abs ) . ':' . (int) filemtime( $abs );
}

/**
 * Garantisce che la copertina sia un allegato della libreria media e impostata
 * come immagine in evidenza del post.
 *
 * @param int $post_id ID del post.
 * @return void
 */
function anello_caso_set_thumbnail( $post_id ) {
	$post_id = (int) $post_id;
	$rel     = anello_caso_card_rel();
	$abs     = get_template_directory() . '/' . $rel;

	if ( ! $post_id || ! file_exists( $abs ) ) {
		return;
	}

	$sig       = anello_caso_cover_sig( $abs );
	$ver_opt   = 'anello_caso_thumb_ver';
	$id_opt    = 'anello_caso_thumb_id';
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

	$attachment_id = media_handle_sideload( $file, $post_id, __( 'Copertina studio di caso: socio pubblico e postergazione', 'anello' ) );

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
 * Scrive nel post contenuto, estratto e metadati editoriali.
 *
 * @param int $post_id ID del post.
 * @return void
 */
function anello_caso_fill_post( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return;
	}

	$date = anello_caso_publish_date();
	wp_update_post(
		array(
			'ID'            => $post_id,
			'post_title'    => anello_caso_title(),
			'post_name'     => anello_caso_slug(),
			'post_content'  => anello_caso_content(),
			'post_excerpt'  => anello_caso_abstract(),
			'post_status'   => anello_caso_status_for( $date ),
			'post_date'     => $date,
			'post_date_gmt' => get_gmt_from_date( $date ),
			'post_author'   => anello_caso_author_id(),
		)
	);

	$cat_id = anello_caso_category_id();
	if ( $cat_id ) {
		wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
	}

	anello_caso_set_thumbnail( $post_id );

	$file = get_template_directory() . '/inc/studio-caso-postergazione.html';
	if ( file_exists( $file ) ) {
		update_option( 'anello_caso_content_ver', anello_caso_content_sig( $file ) );
	}
}

/**
 * Firma di versione del contenuto: versione del tema + mtime del partial.
 *
 * @param string $file Percorso assoluto del partial HTML.
 * @return string
 */
function anello_caso_content_sig( $file ) {
	return ANELLO_VERSION . ':' . (string) filemtime( $file );
}

/**
 * Crea o ripara il post (idempotente e auto-riparante).
 *
 * @return void
 */
function anello_caso_seed() {
	$stored = (int) get_option( 'anello_caso_seeded' );

	if ( $stored && get_post( $stored ) ) {
		$post = get_post( $stored );

		if ( 'future' === $post->post_status && anello_caso_publish_date() <= current_time( 'mysql' ) ) {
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
			$cat = anello_caso_category_id();
			if ( $cat && ! has_term( $cat, 'category', $stored ) ) {
				wp_set_object_terms( $stored, array( $cat ), 'category', true );
			}

			anello_caso_set_thumbnail( $stored );

			if ( (string) get_option( 'anello_caso_date_sync' ) !== ANELLO_VERSION ) {
				$wanted = anello_caso_publish_date();
				if ( 0 !== strpos( (string) $post->post_date, substr( $wanted, 0, 10 ) ) ) {
					wp_update_post(
						array(
							'ID'            => (int) $stored,
							'post_date'     => $wanted,
							'post_date_gmt' => get_gmt_from_date( $wanted ),
						)
					);
				}
				update_option( 'anello_caso_date_sync', ANELLO_VERSION );
			}

			$editorial = anello_caso_author_user_ids();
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
		delete_option( 'anello_caso_seeded' );
	}

	if ( '' === anello_caso_content() ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'any',
			'name'        => anello_caso_slug(),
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

		$repair = ( anello_caso_status_for( anello_caso_publish_date() ) !== $post->post_status );

		if ( ! $repair ) {
			$cat    = anello_caso_category_id();
			$repair = ( $cat && ! has_term( $cat, 'category', $post_id ) );
		}
		if ( ! $repair ) {
			$repair = ( '' === trim( (string) $post->post_content ) );
		}
		if ( $repair ) {
			anello_caso_fill_post( $post_id );
		}
	} else {
		$date    = anello_caso_publish_date();
		$post_id = wp_insert_post(
			array(
				'post_title'    => anello_caso_title(),
				'post_name'     => anello_caso_slug(),
				'post_content'  => anello_caso_content(),
				'post_excerpt'  => anello_caso_abstract(),
				'post_status'   => anello_caso_status_for( $date ),
				'post_type'     => 'post',
				'post_date'     => $date,
				'post_date_gmt' => get_gmt_from_date( $date ),
				'post_author'   => anello_caso_author_id(),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		$post_id = (int) $post_id;

		$cat_id = anello_caso_category_id();
		if ( $cat_id ) {
			wp_set_object_terms( $post_id, array( $cat_id ), 'category', true );
		}

		$file = get_template_directory() . '/inc/studio-caso-postergazione.html';
		if ( file_exists( $file ) ) {
			update_option( 'anello_caso_content_ver', anello_caso_content_sig( $file ) );
		}

		if ( 'trash' !== get_post_status( $post_id ) && ! get_post_thumbnail_id( $post_id ) ) {
			anello_caso_fill_post( $post_id );
		}
	}

	update_option( 'anello_caso_seeded', (int) $post_id );
}
add_action( 'after_switch_theme', 'anello_caso_seed' );
add_action( 'admin_init', 'anello_caso_seed' );

/**
 * Esegue il seed anche dal front-end, alla prima visita dopo un rilascio.
 *
 * @return void
 */
function anello_caso_seed_guard() {
	if ( wp_installing() ) {
		return;
	}

	if ( (string) get_option( 'anello_caso_seed_guard' ) === ANELLO_VERSION ) {
		return;
	}

	anello_caso_seed();
	update_option( 'anello_caso_seed_guard', ANELLO_VERSION );
}
add_action( 'wp_loaded', 'anello_caso_seed_guard' );

/**
 * Pubblica il post quando arriva la data editoriale.
 *
 * Il controllo dentro anello_caso_seed() gira una sola volta per versione del
 * tema (protetto da anello_caso_seed_guard). Se in quel momento l'orologio del
 * sito è ancora indietro rispetto alla data editoriale, il post resta in
 * "future" e nessuna visita successiva lo sblocca: è il motivo per cui un
 * articolo programmato può non comparire mai. Questo controllo non è legato
 * alla versione e costa una sola lettura del post, quindi alla prima visita
 * utile il contenuto passa in pubblicazione.
 *
 * @return void
 */
function anello_caso_publish_due() {
	$post_id = (int) get_option( 'anello_caso_seeded' );

	if ( ! $post_id || wp_installing() ) {
		return;
	}

	$post = get_post( $post_id );

	if ( ! $post || 'future' !== $post->post_status ) {
		return;
	}

	if ( anello_caso_publish_date() > current_time( 'mysql' ) ) {
		return;
	}

	wp_update_post(
		array(
			'ID'          => $post_id,
			'post_status' => 'publish',
		)
	);
}
add_action( 'wp_loaded', 'anello_caso_publish_due' );

/**
 * Aggiorna il contenuto del post già creato quando il partial HTML cambia.
 *
 * @return void
 */
function anello_caso_sync_content() {
	$post_id = (int) get_option( 'anello_caso_seeded' );
	if ( ! $post_id || ! get_post( $post_id ) ) {
		return;
	}

	$file = get_template_directory() . '/inc/studio-caso-postergazione.html';
	if ( ! file_exists( $file ) ) {
		return;
	}

	$version = anello_caso_content_sig( $file );
	if ( get_option( 'anello_caso_content_ver' ) === $version ) {
		return;
	}

	$content = anello_caso_content();
	if ( '' === $content ) {
		return;
	}

	wp_update_post(
		array(
			'ID'           => $post_id,
			'post_content' => $content,
		)
	);
	update_option( 'anello_caso_content_ver', $version );
}
add_action( 'admin_init', 'anello_caso_sync_content' );
add_action( 'wp_loaded', 'anello_caso_sync_content' );

/**
 * Rinomina una sola volta la pagina "Notizie & Pubblicazioni" in
 * "News e Studi di caso", lasciando invariato lo slug canonico (/notizie/).
 *
 * @return void
 */
function anello_caso_rename_news_page() {
	if ( (string) get_option( 'anello_caso_page_renamed' ) === ANELLO_VERSION ) {
		return;
	}

	$page = function_exists( 'anello_get_page' ) ? anello_get_page( 'notizie' ) : get_page_by_path( 'notizie-pubblicazioni' );
	if ( $page && 'page' === $page->post_type ) {
		$wanted = 'News e Studi di caso';
		if ( $page->post_title !== $wanted ) {
			wp_update_post(
				array(
					'ID'         => (int) $page->ID,
					'post_title' => $wanted,
				)
			);
		}
	}

	update_option( 'anello_caso_page_renamed', ANELLO_VERSION );
}
add_action( 'admin_init', 'anello_caso_rename_news_page' );
add_action( 'wp_loaded', 'anello_caso_rename_news_page' );
