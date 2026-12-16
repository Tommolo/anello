# SPEC — Nuovo articolo "Contributo unificato e disservizi ministeriali" (Corte cost. n. 137/2026)

> Documento di ripresa. Serve a non dover rianalizzare il tema: indica **cosa creare, dove, come** e i comandi da eseguire.
> Stato: **non ancora implementato** (nessun file del tema è stato creato/modificato per questo articolo).

## 1. Obiettivo

Pubblicare sul tema `anello-partners-blue-city` (repo `C:\Users\t.pierucci\Desktop\MyGit\Anello-wordpress`) un nuovo articolo in **italiano + inglese**, categoria `notizie`, autore **Avv. Timoteo Pierucci (Associato)**, data **15 dicembre 2026**, sul blocco nazionale dei servizi di pagamento del Ministero della Giustizia del 14–15 dicembre 2026 e sulla sentenza **Corte cost. n. 137/2026**, e ricostruire i due ZIP in `dist\`.

### Materiale sorgente (già estratto, UTF-8)
- `C:\Users\t.pierucci\AppData\Local\Temp\opencode\docx.txt` — testo integrale dell'articolo (18 paragrafi, da `malfunzionamento e legge di bilancio.docx`). **Usare questo file** (la console PowerShell mostra male gli accenti; leggere con il tool `read`).
- `C:\Users\t.pierucci\AppData\Local\Temp\opencode\pdf.txt` — testo del certificato di malfunzionamento (Ministero della Giustizia, D.G. servizi applicativi, art. 196 quater disp. att. c.p.c.; inizio 14/12/2026 ore 08:45, in corso, intero territorio nazionale, "Servizi di pagamento"; Roma 15/12/2026 09:57, Ida Simona Citrigno; provvisorio).
- Originali: `C:\Users\t.pierucci\Downloads\CertificatoMalfunzionamento_IDC5390_signed.pdf` e `malfunzionamento e legge di bilancio.docx`.

### Contenuti da rispettare
- **Titolo**: `Contributo unificato e disservizi ministeriali: i limiti dell'automatismo preclusivo alla luce di Corte cost. n. 137/2026`
- **Occhiello** (dal testo social fornito dall'utente): «Il blocco nazionale dei servizi ministeriali di pagamento del 14 e 15 dicembre 2026 mette alla prova la recente sentenza della Corte costituzionale n. 137/2026…» (adattare in frase completa).
- **Struttura in 4 sezioni** (fedele al docx, correggendo refusi tipo "la tempestività"):
  1. Il malfunzionamento e la certificazione ex art. 196 quater disp. att. c.p.c. (fatti 14–15/12/2026; art. 1 co. 812 lett. a) n. 2) L. 207/2024 che introduce il co. 3.1 nell'art. 14 d.P.R. 115/2002: iscrizione a ruolo subordinata al pagamento del contributo minimo di 43 € salvo esenzioni; domanda: e se l'Amministrazione rende impossibile il pagamento?).
  2. Corte cost. n. 137 del 21 luglio 2026: questioni non fondate; tre argomenti (funzionalità del tributo al finanziamento della giustizia; modicità di 43 €; inefficienza strutturale del recupero coattivo — recuperi scaglione minimo 2025 −89% sul 2024); § 14.1: la Corte riconosce che l'attribuzione al cancelliere del potere di impedire l'iscrizione a ruolo «si pone effettivamente in contrasto con i parametri evocati dai rimettenti», ma dichiara inammissibile la questione per riserva di discrezionalità al legislatore; salvato l'onere tributario, non la costituzionalità del meccanismo amministrativo.
  3. Il § 13.1 e l'aggettivo «ingiustificato»: giustificabile la «compressione del diritto di agire in giudizio in presenza di un ingiustificato inadempimento del dovere tributario»; l'impossibilità oggettiva non imputabile alla parte fa venir meno il presupposto. Rimedi: art. 192 co. 1-sexies d.P.R. 115/2002 (bonifico bancario/postale in caso di malfunzionamento attestato — presuppone coordinate disponibili e prova del versamento, non sempre realizzabili nell'imminenza di una scadenza); rimessione in termini ex art. 153 co. 2 c.p.c. (Cassazione sul mancato perfezionamento del deposito telematico: oggettività dell'impedimento, incidenza causale, tempestività della reazione); la certificazione ministeriale è prova qualificata ma va dimostrata l'impraticabilità delle modalità alternative; il rimedio non è automatico (difensore deve documentare, rinnovare il deposito, presentare istanza, subire contraddittorio), lasciando incertezza sul successivo accertamento giudiziale.
  4. Il paradosso dei 43 €: una norma pensata per ridurre i costi di riscossione genera contenzioso sulla non imputabilità dell'impedimento, tempestività, presupposti; aggravio di costi amministrativi/professionali/giurisdizionali superiore all'importo; la vicenda non smentisce la Consulta ma ne evidenzia il limite applicativo e rende urgente l'intervento legislativo auspicato dalla Corte; non è in discussione il dovere tributario ma la ragionevolezza del sistema (persino quando l'inadempimento dipende da una disfunzione dello Stato).
- Chiusura tipica dello studio (es. "Lo Studio segue con attenzione…") opzionale, coerente con gli altri articoli.
- **Inglese**: traduzione completa fedele (titolo EN, occhiello, abstract, indice, sezioni, didascalie, box PDF).

## 2. Pattern del tema (fonte di verità: modulo `inc/anello-articolo-accise.php`)

Per un nuovo articolo **copiare `inc/anello-articolo-accise.php`** e sostituire ovunque il prefisso `accise` con `137` (o `corte137`) tenendo identica la logica. Componenti:

| Elemento | File / punto |
|---|---|
| Modulo PHP | `inc/anello-articolo-137.php` (seed idempotente, shortcode firma/figura, filtri EN, thumbnail, publish_due, sync, admin notice) |
| Partial IT | `inc/articolo-137.html` (salvato in DB come `post_content`) |
| Partial EN | `inc/articolo-137-en.html` (servito dal filtro `the_content` quando `anello_lang() === 'en'`) |
| Require | `functions.php` — blocco require in testa (dopo `anello-studio-caso-postergazione.php`) |
| Mappa copertina | `functions.php` → `anello_post_theme_cover()` (array `$map` circa riga 1197): `'<slug>' => 'anello_137_card_rel'` |
| Versione | `functions.php` `define('ANELLO_VERSION', ...)`; `style.css` header `Version:`; `readme.txt` `Stable tag:` + nuova voce `= 2.97.0 =` in cima al Changlog |
| ZIP | `dist/anello-partners-blue-city.zip` e `dist/anello-partners-blue-city-light.zip` (light esclude solo `assets/video/loop-home.mp4`) |

### Funzioni del modulo (elenco da replicare, prefisso `anello_137_`)
`_slug()`, `_pdf_rel()`, `_pdf_en_rel()` (aggiunta se serve), `_cover_rel()`, `_card_rel()`, `_abstract()`, `_content()`, `_title()`, `_publish_date()`, `_status_for()`, `_byline_updated()`, `anello_is_137_post()`, `_byline()` + `add_shortcode('anello_firma_137', ...)`, `_figure()` + `add_shortcode('anello_figura_137', ...)`, `_figure_alt()`, `_figure_quote()`, `_figure_credit()`, `_filter_content()`, `_filter_title()`, `_filter_excerpt()`, `_author_id()`, `_author_emails()` (solo `array('t.pierucci@anello.it')`), `_author_user_ids()`, `_author_name()`, `_category_id()`, `_cover_sig()`, `_set_thumbnail()`, `_fill_post()`, `_content_sig()`, `_seed()` (+ hook `after_switch_theme`, `admin_init`), `_seed_guard()` (+ `wp_loaded`), `_publish_due()` (+ `wp_loaded`), `_action_url()`, `_admin_notice()`, `_force_seed()` (+ `admin_init`), `_sync_content()` (+ `admin_init`, `wp_loaded`). Opzioni DB: `anello_137_seeded`, `_seed_guard`, `_content_ver`, `_date_sync`, `_thumb_ver`, `_thumb_id`.

### Dati specifici dell'articolo
- Slug post: `contributo-unificato-disservizi-ministeriali-corte-cost-137-2026`
- Data pubblicazione: `2026-12-15 10:00:00` (byline: `aggiornato il 15 dicembre 2026` / `updated on 15 December 2026`)
- Categoria: `notizie` (funzione `_category_id()` identica ad accise)
- Autore: singolo Timoteo Pierucci, ruolo `Associato`; firma con `anello_prof_url('Timoteo Pierucci')` e foto da `anello_prof_photo('Timoteo Pierucci')` (fallback iniziali già nel modulo). In EN niente prefisso `Avv.`; `_author_name()` restituisce l'email editoriale (comportamento di accise).
- Shortcode firma: inizio del partial IT **deve** essere `[anello_firma_137]` (single.php sopprime l'immagine in evidenza quando il contenuto contiene `[anello_firma`).
- Shortcode figura: `[anello_figura_137]`.
- Abstract IT (bozza): sintetizza malfunzionamento 14–15/12/2026, certificazione art. 196 quater disp. att. c.p.c., Corte cost. 137/2026 (onere tributario salvo, meccanismo del cancelliere non conforme ma inammissibile per riserva al legislatore), § 13.1 «ingiustificato inadempimento», rimedi art. 192 co. 1-sexies e rimessione in termini art. 153 co. 2 c.p.c., esito paradossale e urgenza di intervento legislativo. Deve essere usato come `post_excerpt`.
- Titolo EN: es. `Unified court fee and ministerial payment outages: the limits of the automatic bar after Constitutional Court judgment No. 137/2026`.
- Excerpt EN nel filtro `get_the_excerpt`.

### Partial HTML (struttura esatta da `inc/articolo-accise.html` / `articolo-accise-en.html`)
1. `[anello_firma_137]`
2. `<p class="article-lead">…</p>` (occhiello)
3. `[anello_figura_137]`
4. `<div class="article-abstract"><p class="article-abstract__label">Abstract</p><p class="article-abstract__text">…</p></div>`
5. `<nav class="article-index" id="indice" aria-labelledby="article-index-title">` con `<ol>` di 4 `<li><a href="#sezione-N">` (`article-index__num` 01–04, `article-index__text`, `article-index__arrow`)
6. 4 sezioni `<h2 id="sezione-N"><span class="article-h2__num">0N</span><span class="article-h2__text">Titolo</span></h2>` + paragrafi `<p>…</p>`, ciascuna chiusa da `<p class="article-back"><a href="#indice">&uarr; Torna all&#8217;indice</a></p>`
7. `<div class="article-attachment">` con `<p class="article-attachment__text">…</p>` e
   `[anello_pdf file="assets/documenti/2026-12-15-contributo-unificato-disservizi-ministeriali.pdf" file_en="assets/documenti/2026-12-15-contributo-unificato-disservizi-ministeriali-en.pdf" label="Scarica l&#8217;articolo in PDF"]`
   (EN: label "Download the article as PDF", attachment text in inglese).
- Accenti come entità HTML (`&#8217;`, `&laquo;`, `&raquo;`, `&mdash;`, `&rarr;`, `&uarr;`, `&middot;`) come negli altri partial; file in UTF-8.
- Eventuale link al certificato PDF: aggiungere un secondo `[anello_pdf file="assets/documenti/2026-12-15-certificato-malfunzionamento.pdf" ...]` solo se si decide di copiare il certificato in `assets/documenti/` (opzionale, non previsto nel piano iniziale).

### Immagine di apertura (Raffaello, *Iustitia*, Stanza della Segnatura — pubblico dominio)
- Sorgente già scaricata: `C:\Users\t.pierucci\AppData\Local\Temp\opencode\thumburl_iustitia.jpg` (1920×2560, verticale).
- Preview di ritaglio esistenti in temp: `crop_detail.jpg` (1600×967, 4:3) e `crop_square.jpg` (1600×1600) — da valutare.
- File da creare:
  - `assets/images/news-anello-iustitia-raffaello.jpg` (figura apertura; le immagini esistenti sono larghe 1500–1800 px; per il verticale usare ritaglio 4:3 o dettaglio, evitando un'immagine troppo alta: verificare classe `article-figure--landscape`/`article-figure` in `style.css`)
  - `assets/images/news-anello-iustitia-raffaello-copertina.jpg` (card/social 4:3, es. 1600×1200 o 1200×900)
- Funzioni modulo: `anello_137_cover_rel()` → `assets/images/news-anello-iustitia-raffaello.jpg`; `anello_137_card_rel()` → `assets/images/news-anello-iustitia-raffaello-copertina.jpg`.
- Didascalia: `anello_137_figure_alt()`, `_figure_quote()` (es. «La giustizia non può dipendere dall'efficienza dell'apparato che dovrebbe servirla» — inventare citazione coerente), `_figure_credit()` («Iustitia» di Raffaello Sanzio, 1508–1511 — Stanza della Segnatura, Musei Vaticani) con versione EN.
- Nota tecnica: `upload.wikimedia.org` diretto dà 403; usare `thumb.wikimedia.org` con URL da API `iiurlwidth`.

### PDF (IT + EN)
- Script di riferimento: `C:\Users\t.pierucci\AppData\Local\Temp\opencode\build_caso_pdf.py` (legge i partial HTML, Chrome headless, decorazione con PyMuPDF) e `build_accise_pdf.py`.
- Font Charis SIL già in temp: `CharisSIL-Regular.ttf`, `-Bold.ttf`, `-Italic.ttf`, `-BoldItalic.ttf`.
- Logo letterhead: `C:\Users\t.pierucci\AppData\Local\Temp\opencode\anello-logo.png` (o `logo.png`, 1526×351).
- Output:
  - `assets/documenti/2026-12-15-contributo-unificato-disservizi-ministeriali.pdf`
  - `assets/documenti/2026-12-15-contributo-unificato-disservizi-ministeriali-en.pdf`
- Metadati: author/creator/producer `Anello & Partners`; kicker `DIRITTO E SOCIETÀ` (IT) / `LAW AND SOCIETY` (EN); pagina `PAG.` / `PAGE`; subject `Diritto e Società - 15 dicembre 2026`; byline PDF con Avv. Timoteo Pierucci, Associato.
- Verificare: page count, estrazione testo, metadati, anteprima render pagine (`prev-*.png` in temp).

### ZIP e verifiche
- `C:\Users\t.pierucci\AppData\Local\Temp\opencode\build_zips.py`: ricostruisce entrambi gli ZIP (`python -X utf8 build_zips.py`, escludere file `.tmp`; `EXCLUDE_LIGHT = assets/video/loop-home.mp4`). Struttura attesa: root `anello-partners-blue-city/`, full 86 file → con nuovo articolo + file attesi (PDF ×2, immagini ×2, partial ×2, modulo ×1 → +7 file), light = full − 1 (`loop-home.mp4`).
- Verifica con script tipo `check_accise_zip.py` / `inspect_zip.py`.
- Controllo sintassi PHP: `php -l` (binari/zip PHP 8.1 in temp: `php81.zip`, `php.zip`; script `phpcheck*.ps1`).
- Controllo che light non contenga `loop-home.mp4` e contenga i nuovi file.

## 3. Stato del repository e attenzioni
- Repo **già sporco** prima di questo lavoro (non toccare/ripristinare):
  - modificati: `anello-partners-blue-city/functions.php`, `page-notizie-pubblicazioni.php`, `readme.txt`, `style.css`, `dist/*.zip`
  - untracked: `anello-partners-blue-city/home.php`, `inc/anello-news-archive.php`
  - versione corrente 2.96.0 (modifiche in corso per archivio News/Studi di caso).
- Nuova versione da impostare: **2.97.0** (se 2.96.0 non è ancora stata rilasciata, concordare: al momento è quella nei file).
- Aggiungere in `readme.txt` la voce changelog `= 2.97.0 =` in cima descrivendo nuovo articolo, immagini, PDF, versione EN.
- Non usare PowerShell `Get-Content` per verificare accenti (encoding console); usare `read` o Python con `-X utf8`.
- Prossimi passi operativi in ordine: 1) immagini → 2) partial IT/EN → 3) modulo PHP → 4) `functions.php` (require + mappa copertina) e versioni → 5) PDF IT/EN → 6) ZIP + verifiche.
