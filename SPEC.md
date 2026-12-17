# SPEC — Sito WordPress Anello & Partners ("anello-partners-blue-city")

> **Scopo del documento**: mappa completa e operativa del repository e del tema WordPress, per poter richiedere/modificare qualsiasi cosa senza dover rianalizzare il codice.
> **Ultima analisi**: 17 dicembre 2026 · tema alla versione **2.98.0**.
> **Nota**: il precedente `SPEC.md` (piano operativo one-shot per l'articolo Corte cost. 137/2026) è stato preservato come `SPEC-articolo-137.md`.

---

## 0. Colpo d'occhio

| Voce | Valore |
|---|---|
| Percorso repo | `C:\Users\t.pierucci\Desktop\MyGit\anello` |
| Tema | `anello-partners-blue-city/` — nome "Anello & Partners Blue" |
| Autore | Tommaso Pierucci |
| Versione | `ANELLO_VERSION` = `2.98.0` (in `functions.php`, `style.css`, `readme.txt`) |
| Requisiti | WordPress ≥ 5.9, PHP ≥ 7.4, Tested up to WP 6.5, licenza GPLv2+ |
| Text domain | `anello` |
| Plugin richiesti | **Nessuno**. Form contatti, cookie banner, switch lingua IT/EN, articoli, SEO base sono tutti nel tema. L'unico plugin citato è "WordPress Importer" per importare `demo-notizie.xml` (opzionale). |
| Distribuzione | Due ZIP in `dist/`: full (`anello-partners-blue-city.zip`, 93 file) e light (`-light.zip`, 92 file = full senza `assets/video/loop-home.mp4`, 24 MB) |
| Contenuto repo extra | `assets/news/img/` (immagini di lavoro non usate dal tema), `README.md` minimale |
| Git | Repo con 3 commit; working tree con modifiche non committate su molti file del tema |
| Lingue | Italiano (default) + Inglese via cookie/query `?lang=en` (nessun plugin multilingua) |

---

## 1. Struttura del repository

```
anello/
├── README.md                      # descrizione minima del progetto
├── SPEC.md                        # questo documento
├── SPEC-articolo-137.md           # vecchio piano one-shot articolo 137
├── assets/news/img/               # materiale di lavoro (deadlock_decisionale.png, giocatori_di_scacchi.jpg) — NON nel tema
├── dist/
│   ├── anello-partners-blue-city.zip        # tema completo
│   └── anello-partners-blue-city-light.zip  # tema senza video loop-home.mp4
└── anello-partners-blue-city/     # TEMA WORDPRESS (radice dello ZIP)
    ├── style.css                  # header tema + TUTTO il CSS (2541 righe, ~6 sezioni)
    ├── functions.php              # cuore del tema (2621 righe): setup, customizer, helper, lingua, pagine, form
    ├── header.php / footer.php    # shell HTML, header sticky, lang switch, cookie banner/modal, office modal
    ├── front-page.php             # homepage (hero, intro, aree, stats, sedi, professionisti, news, contatti)
    ├── single.php                 # articolo singolo (Notizie / Studi di caso)
    ├── home.php                   # "Pagina degli articoli": richiama l'archivio News condiviso
    ├── page.php                   # fallback pagine statiche
    ├── index.php                  # fallback elenco post
    ├── archive.php                # archivio categorie/data (news-grid)
    ├── search.php / searchform.php / 404.php
    ├── professionista.php         # profilo singolo /professionisti/<slug>/
    ├── page-chi-siamo.php         # Template: Chi Siamo / Lo Studio  (slug /studio/)
    ├── page-aree-di-attivita.php  # Template: Aree di Attività       (slug /aree-di-attivita/)
    ├── page-i-professionisti.php  # Template: Professionisti         (slug /professionisti/)
    ├── page-notizie-pubblicazioni.php # Template: News e Studi di caso (slug /notizie/)
    ├── page-lavora-con-noi.php    # Template: Lavora con noi         (slug /lavora-con-noi/)
    ├── page-contatti.php          # Template: Contatti               (slug /contatti/)
    ├── demo-notizie.xml           # export WXR demo (11 articoli + pagine)
    ├── screenshot.png
    ├── readme.txt                 # readme WP + CHANGELOG (fino a 2.98.0)
    ├── inc/
    │   ├── anello-articoli-condivisi.php   # [anello_pdf] shortcode + helper file
    │   ├── anello-news-archive.php         # markup condiviso archivio News / Studi di caso
    │   ├── anello-articolo-deadlock.php + articolo-deadlock.html + articolo-deadlock-en.html
    │   ├── anello-articolo-2086.php     + articolo-2086.html     + articolo-2086-en.html
    │   ├── anello-articolo-accise.php   + articolo-accise.html   + articolo-accise-en.html
    │   ├── anello-studio-caso-postergazione.php + studio-caso-postergazione.html + studio-caso-postergazione-en.html
    │   └── anello-articolo-137.php      + articolo-137.html      + articolo-137-en.html
    └── assets/
        ├── js/main.js             # tutte le interazioni front-end (705 righe)
        ├── js/articolo-deadlock.js# scroll-spy indice articoli lunghi (182 righe)
        ├── js/vendor/             # gsap.min.js, ScrollTrigger.min.js, split-type.min.js
        ├── video/loop-home.mp4    # video hero homepage (unico file escluso dallo ZIP light)
        ├── images/                # brand, news/copertine, professionisti/, sedi/, studio/
        └── documenti/             # PDF degli articoli (IT + EN) e allegati
```

---

## 2. `functions.php` — architettura (8 sezioni)

### 2.1 Costanti e require (righe 12–27)
- `define('ANELLO_VERSION', '2.98.0');`
- Require in ordine: `anello-articoli-condivisi.php`, `anello-news-archive.php`, `anello-articolo-deadlock.php`, `anello-articolo-2086.php`, `anello-articolo-accise.php`, `anello-studio-caso-postergazione.php`, `anello-articolo-137.php`.

### 2.2 Setup tema (`anello_setup`, hook `after_setup_theme`)
- textdomain `/languages`, `title-tag`, `post-thumbnails`, `automatic-feed-links`, `custom-logo` (90×320, flex), `html5`, `responsive-embeds`.
- Immagine custom `anello-card` (900 px larghezza, altezza proporzionale).
- Menu registrati: `primary` (Menu principale), `footer` (Menu footer — registrato ma il footer usa `primary`).

### 2.3 Asset front-end (`anello_assets`, hook `wp_enqueue_scripts`)
- Google Fonts **Inter** (pesi 200–700).
- `style.css` con versione = `filemtime` (cache busting automatico).
- Vendor JS: `gsap.min.js` 3.12.5, `ScrollTrigger.min.js`, `split-type.min.js` 0.3.4; poi `main.js` con versione = `filemtime`.
- `anello_asset_url($rel)` aggiunge `?v=<filemtime>` a qualsiasi asset del tema.
- `comment-reply` solo se commenti aperti.
- `articolo-deadlock.js` viene accodato da `anello_deadlock_assets()` su **qualsiasi pagina singolare** (lo script esce subito se non trova `.article-index`).

### 2.4 Meta social (`anello_social_meta`, hook `wp_head` priorità 1)
- Iniettata a mano solo se nessun plugin SEO noto è attivo (Yoast, Rank Math, AIOSEO, SEOPress, AIO).
- Open Graph (`og:type`, `og:site_name`, `og:title`, `og:description`, `og:url`, `og:image` + width/height, `article:published_time`, `article:modified_time`, `article:section`) e Twitter card (`summary_large_image`).
- Immagine: 1) copertina "interna al tema" via `anello_post_theme_cover()`, 2) featured image, 3) fallback logo `brand-anello-notizie-300x80.gif`.

### 2.5 Contenuti statici (array PHP)
- `anello_practice_areas()` — **12 aree** (vedi §3). Ogni voce: `slug`, `title`, `text`, `services[]`, `detail`; tutti sovrascrivibili da theme_mod `anello_areas_{slug}_{title|text|detail|services}` (services = testo multi-riga). In lingua EN titolo/testo/dettagli/servizi vengono da `anello_area_en()`.
- `anello_area_icon($slug)` — SVG line-art 64×64 per ciascuna area (fallback: icona amministrativo).
- `anello_sectors()` — 10 settori (CR, EN, FS, LS, FT, RE, AI, AU, RI, TC); usati dai vecchi markup/switcher.
- `anello_partners()` — 4 partner (Pietro Anello, Maria Grazia Corvaglia, Roberto Salvati, Marcello Macaluso), sovrascrivibili da theme_mod `anello_partner_{1..4}_{name|role|text}`.
- `anello_team()` — gruppi: `partners` (4), `associates` (11: Lucia Adelfio, Maria Giuseppina Valente, Rosanna Zuccato, Giulio Agrò, Anna Catanea, Francesca De Santis, Andrea Bovenzi, Marco Marsella, Andrea Maccaroni, Margherita Zerbini, Timoteo Pierucci), `of_counsel` (3: Valentina Veneroso, Lucio Orlando, Nicola Madia), `paralegal` (2: Francesca Santini, Chiara Verrico). Totale 20 persone.
- `anello_office_defaults()` — 4 sedi: **Roma** (Via Po 102, 00198 Roma; tel 06 84242582; fax 06 8549033; info@anello.it, staff@anello.it), **Milano** (Corso Venezia 24, 20121; 02 46512127; staffmilano@anello.it), **Perugia** (Corso Vannucci 10, 06121; anello.perugia@tiscali.it), **Udine** (Vicolo Brovedan 7, 33100; 0432 509270; fax 06 8549033; info@anello.it).
- `anello_section_blobs($tone)`, `anello_design_lines()`, `anello_curves($orientation,$color,$style,$intensity,$waves_dir)` — decorazioni SVG/CSS (blob animati, curve, onde). Usate in hero/pagine.
- `anello_area_approfondimento($slug)` — testi "Approfondisci" per area (title, summary, lead, items[]) + versione EN tramite `anello_area_en(..., 'deep_*')`; `anello_area_summary($slug)`; `anello_area_label($area,$field)`.

### 2.6 Personalizzazione WordPress (`anello_customize_register`)
Pannello **"Anello — Contenuti homepage"** (`anello_home`) con sezioni:

| Sezione | Theme mod |
|---|---|
| Hero | `anello_hero_eyebrow`, `_title`, `_accent` (sottoriga corsivo), `_text`, `_btn_text`, `_btn_url`, `_image`, `_video` (URL mp4/webm), `_video_off` (checkbox: disattiva video e mostra anelli animati) |
| Sezione intro | `anello_intro_title`, `anello_intro_text` |
| Statistiche | `anello_stat_{1..4}_label`, `anello_stat_{1..4}_value` (default: Sedi 4, Clienti 500, Aree di attività 11, Professionisti = count team 20) |
| Contatti generali | `anello_contact_phone`, `_email`, `_hours`, `anello_map_query`, `anello_social_linkedin`, `anello_contact_form_to` (email destinazione form, separate da virgola) |
| Professionisti — foto | `anello_partner_{1..4}_photo` (URL immagine, altrimenti monogramma) |
| Sedi | `anello_office_{roma|milano|perugia|udine}_{label|address|phone|fax|email}` |
| Intestazioni sezioni | `anello_head_{areas|sedi|prof|news|contatti}_{eyebrow|title|text}` (dove esiste) |
| Aree di attività — contenuti | `anello_areas_{slug}_{title|text|detail|services}` per ciascuna delle 12 aree |
| Professionisti — dati | `anello_partner_{1..4}_{name|role|text}` |
| Footer | `anello_footer_brand`, `_copyright`, `_nav_title`, `_offices_title`, `_contact_title` (default vuoti: il controllo usa fallback in `footer.php`) |

> Nota: `front-page.php` legge anche `anello_hero_caption` (non registrato nel Customizer) con fallback testuale.

### 2.7 Helper
- `anello_office($slug)`, `anello_offices()`, `anello_office_emails($office)` (split virgola), `anello_office_map_url($label,$address)` → embed Google Maps, `anello_city_key($label)` → roma/milano/perugia/udine/generic, `anello_office_photo($label)` → `assets/images/sedi/sede-anello-{città}.jpg`, `anello_office_marker($label)` → pin con tondino foto.
- `anello_excerpt_length` = 22 parole; `excerpt_more` = `…`.
- `anello_first_char`, `anello_initials`.
- `anello_areas_page_url()`.
- `anello_logo($light)` → custom logo oppure `brand-anello-logo-una-riga.png`.
- `anello_post_theme_cover($post_id)` → mappa slug → funzione che restituisce la copertina interna al tema (vedi §6).
- `anello_card_thumbnail($post_id,$class)` → per le card: prima copertina interna al tema, poi featured image `anello-card` (con fallback all'originale se il ratio è tagliato), altrimenti nulla.
- `anello_category_banner($post_id)` → banner GIF `brand-anello-pubblicazioni-300x80.gif` / `brand-anello-notizie-300x80.gif`.
- `anello_linkedin_url()`, `anello_linkedin_icon()`.
- `anello_body_classes()` aggiunge `with-sidebar-less` ai non-singular.
- `anello_person_slug($name)` = `sanitize_title`, `anello_prof_url($name)` = `/professionisti/<slug>/`.
- `anello_all_people()`, `anello_find_person($slug)`.
- `anello_person_photo($name)` (solo partner da Customizer), `anello_prof_photo($name)` → prima foto Customizer partner, poi mappa file in `assets/images/professionisti/team-anello-<nome>.jpg` (17 file mappati: tutti tranne Lucia Adelfio, Lucio Orlando, Nicola Madia, Valentina Veneroso? — la mappa esplicita contiene 17 nomi, vedi righe ~1393–1411).
- `anello_bio_en_map()` — biografie inglesi hardcoded per i professionisti; `anello_bio_en($name)` (prima meta `_prof_bio_en` di un eventuale CPT `professionista`, poi mappa).
- `anello_bio_preview($text)` (~200 caratteri al taglio di spazio + ` …`), `anello_partner_preview($name)`.

### 2.8 Form contatti senza plugin (`anello_handle_contact_form`, hook `template_redirect`)
- Trigger: POST con campo `anello_contact_nonce` (nonce azione `anello_contact`).
- Campi base: `anello_name`, `anello_email`, `anello_message` (obbligatori); opzionali: `anello_phone`, `anello_city`, `anello_birth`, `anello_university`, `anello_qualifica`, `anello_languages`, checkbox `anello_gdpr`; campo `anello_form` ∈ `contatti | aree | career` (etichetta oggetto).
- Destinatari: theme_mod `anello_contact_form_to` (split virgola) oppure `admin_email`.
- Oggetto: `[NomeSito] <Modulo> — <Nome>`; corpo testuale con tutti i campi + nota GDPR.
- Invio `wp_mail`; redirect al referer con `?contact=ok` o `?contact=err`; i template mostrano il messaggio relativo a `$_GET['contact']`.
- I form sono presenti in: `front-page.php` (sezione Contatti), `page-contatti.php`, `page-aree-di-attivita.php`, `page-lavora-con-noi.php` (candidatura).

### 2.9 Routing professionisti e pagine garantite
- Rewrite: `^professionisti/([^/]+)/?$` e legacy `^i-professionisti/([^/]+)/?$` → query var `anello_prof` → template `professionista.php` (con status 200 forzato).
- `anello_maybe_flush_rules()` (init 99): se `ANELLO_VERSION` cambia, imposta permalink `/%postname%/` se vuoto e fa flush.
- `anello_pages_map()` — pagine canoniche create/ripristinate automaticamente:

| Slug canonico | Titolo | Template | Alias legacy (rinominati + 301) |
|---|---|---|---|
| `studio` | Lo Studio | `page-chi-siamo.php` | `chi-siamo` |
| `aree-di-attivita` | Aree di Attività | `page-aree-di-attivita.php` | — |
| `professionisti` | Professionisti | `page-i-professionisti.php` | `i-professionisti` |
| `notizie` | News e Studi di caso | `page-notizie-pubblicazioni.php` | `notizie-pubblicazioni`, `press-news` |
| `lavora-con-noi` | Lavora con noi | `page-lavora-con-noi.php` | — |
| `contatti` | Sedi e contatti | `page-contatti.php` | `sedi-e-contatti` |

- `anello_get_page($slug)` cerca anche alias; `anello_page_url($slug)` restituisce permalink o `/slug/`.
- `anello_ensure_page()` / `anello_ensure_content()` (hook `after_switch_theme`, `admin_init`) creano/rinominano pagine e riassegnano `_wp_page_template`.
- `anello_ensure_content_once()` (init 20) garantisce le pagine al primo caricamento front-end dopo cambio versione (opzione `anello_content_version`).
- `anello_migrate_old_slugs()` / `anello_migrate_once()` (admin_init, opzione `anello_slugs_migrated`) per installazioni vecchie.
- `anello_redirect_legacy_slugs()` (template_redirect 1): 301 dai 5 vecchi slug ai canonici, preservando query string.
- `anello_remove_demo_posts()` rimuove post demo `hello-world`, `esempio-di-notizia-press-news`, titoli "Press & News…" (una volta con opzione `anello_demo_posts_cleaned`).
- `anello_ensure_news_categories()` (after_switch_theme) crea categorie `notizie` (Notizie), `pubblicazioni` (Pubblicazioni), `studi-di-caso` (Studi di caso).

### 2.10 Sistema lingua IT / EN (nessun plugin)
- Cookie `anello_lang` (30 giorni, valore `it`/`en`), impostato da `?lang=en|it` (funzione `anello_lang_boot` su init); `anello_lang()` legge: variabile globale pre → `?lang` → cookie → default `it`.
- `anello_lang_url($target)` genera URL con `?lang=`.
- Filtro `nav_menu_link_attributes` (`anello_nav_link_lang`): in EN aggiunge `?lang=en` ai link interni del menu.
- `anello_flag($code)` SVG bandiere IT/EN.
- `anello_en_dict()` — dizionario IT→EN (~250 voci) applicato via filtro `gettext` solo per dominio `anello` in lingua EN. **Le stringhe traducibili sono quelle passate da `__()`/`esc_html_e()` con le esatte chiavi del dizionario.**
- `anello_en_theme_mod($key)` + filtri `theme_mod_{key}` per hero, intro, head sezioni, footer, contatti; filtri `theme_mod_anello_stat_*_label`.
- `anello_area_en($slug,$field)` — traduzioni EN per aree: `title`, `text`, `detail`, `services`, `deep_title`, `deep_summary`, `deep_lead`, `deep_items`.
- `anello_en_page_title()` (filtro `the_title`) — titoli pagina EN per slug.
- I template contengono anche testi EN inline con ternari `'en' === anello_lang()`.
- Gli articoli lunghi hanno partial EN dedicati + filtri su titolo/estratto (vedi §6).

---

## 3. Aree di attività (12)

| # | slug | Titolo IT | Titolo EN |
|---|---|---|---|
| 1 | `commerciale-societario` | Diritto commerciale e societario | Corporate and Company Law |
| 2 | `tributario` | Diritto tributario | Tax Law |
| 3 | `bancario-finanziario` | Diritto bancario e finanziario | Banking and Finance Law |
| 4 | `ingegneria-societaria` | Ingegneria societaria e finanziaria | Corporate and Financial Engineering |
| 5 | `fondazioni-bancarie` | Diritto delle fondazioni bancarie | Banking Foundation Law |
| 6 | `pubblico-economia` | Diritto pubblico dell'economia | Public Economic Law |
| 7 | `amministrativo-comunitario` | Diritto amministrativo e pubblico comunitario | Administrative and EU Law |
| 8 | `ambientale` | Diritto ambientale | Environmental Law |
| 9 | `persone-giuridiche-private` | Diritto delle persone giuridiche private | Private Legal Entities Law |
| 10 | `commerciale-internazionale` | Diritto commerciale internazionale | International Commercial Law |
| 11 | `contenzioso-arbitrati` | Contenzioso e arbitrati | Litigation and Arbitration |
| 12 | `privacy-protezione-dati` | Diritto della privacy e protezione dei dati personali | Data Protection and Privacy Law |

- Fonte: `anello_practice_areas()` in `functions.php` (testi IT), `anello_area_en()` (testi EN), `anello_area_approfondimento()` (approfondimenti IT/EN), `anello_area_icon()` (SVG).
- La statistica default "Aree di attività" in homepage è **11** (valore fisso modificabile da Customizer).
- Ancore della pagina Aree: `#area-{slug}`.

---

## 4. Template e pagine

### 4.1 `header.php`
- `.scroll-progress` (barra avanzamento scroll).
- `<header class="site-header">`: logo (`anello_logo(true)` + tagline "Avvocati e Commercialisti"), menu `primary` (fallback `anello_menu_fallback()` con 6 voci), dropdown lingua IT/EN (`#lang-dropdown`), hamburger `nav-toggle`.
- `wp_head()`, `wp_body_open()`.

### 4.2 `footer.php`
- Footer scuro `.site-footer` con 4 colonne: brand (testo `anello_footer_brand` o descrizione sito, filtrato da `anello_footer_text()` che rimuove segnaposto "cani e gatti"), menu `primary` depth 1, elenco sedi (link `.js-office-open` con data-* per il modal), contatti (telefono, email, LinkedIn, link Contatti/Career/Privacy Policy).
- `.footer-bottom`: copyright (o `© anno nome sito - Tutti i diritti riservati.`), "Sviluppato da Tommaso Pierucci", nota cookie tecnici + link Cookie Policy.
- Bottone `#to-top`, **cookie banner** `#cookie-banner` (pulsanti "Solo tecnici" / "Accetta tutti", `data-choice`), **cookie modal** `#cookie-modal` (informativa estesa con tabella cookie `anello_lang` 30gg e `anello_cookie_consent` 365gg), **office modal** `#office-modal` (indirizzo, tel, fax, email, mappa Google embed + pin) e `<template>` per i pin Roma/Milano/Perugia/Udine/generic.
- `wp_footer()`.

### 4.3 `front-page.php` (homepage, ordine sezioni)
1. **Hero** `section.home-hero` — video di sfondo (`assets/video/loop-home.mp4` di default, oppure `anello_hero_video`, disattivabile con `anello_hero_video_off` → anelli animati `.hero-anello`), titolo latin con parole splittate (`.word`), accent corsivo, CTA (`anello_hero_btn_url`), link ancore `#aree`, `#sedi`, indicatore scroll.
2. **Ticker news** `.hero-ticker` — ultimi 8 post, titolo ripetuto 2 volte in loop, link al permalink.
3. **Intro/missione** `#` `.home-intro` — eyebrow "Lo studio", titolo `anello_intro_title`, testo opzionale, bottone verso `/studio/`.
4. **Aree di attività** `#aree` — griglia `.activity-grid` di 12 card `.activity-item` (icona, titolo, "Leggi") → `anello_areas_page_url() . '#area-{slug}'`.
5. **Statistiche** `.stats` — 4 contatori `data-count`.
6. **Sedi** `#sedi` — `.offices-grid` di 4 `.office-card.js-office-open` con foto tondino e data-* per il modal.
7. **Professionisti** `#professionisti` — prime 4 card partner (foto o iniziali, ruolo, anteprima bio, link profilo) + bottone "Tutti i professionisti" → `/professionisti/`.
8. **News** `#notizie` — ultimi 3 post in `ul.news-grid` (categoria, data, titolo) + bottone "Tutte le novità" → `/notizie/`.
9. **Contatti** `#contatti` — info (indirizzo, telefono, email, LinkedIn, orari) + mappa OpenStreetMap embed (bbox Roma) + form contatti (nonce, `anello_form=contatti`).

### 4.4 Pagine template
- **`page-chi-siamo.php`** (`/studio/`): hero con titolo pagina; sezione "Dare soluzioni concrete…" con testo (EN inline) + immagine `assets/images/studio/studio-sede-anello.jpg` + stats (sedi, 11 aree, professionisti); griglia valori `.values-grid` (4 value-card); sezione team (partner in evidenza); CTA contatti.
- **`page-aree-di-attivita.php`** (`/aree-di-attivita/`): hero; intro; indice ancore `#area-{slug}`; sezione dettaglio con accordion `.area-acc` per ogni area (usa `anello_area_approfondimento`, `anello_area_summary`, servizi, pop-up "Approfondisci"); sezione contatti con form (`anello_form=aree`).
- **`page-i-professionisti.php`** (`/professionisti/`): hero; intro; barra filtri per gruppo (`data-prof-group`: partners/associates/of_counsel/paralegal); sezioni per gruppo con card `.partner-card.js-prof-card` (foto, ruolo, categoria, bio preview, link a `/professionisti/<slug>/`); CTA "Vuoi entrare nel team?" → `/lavora-con-noi/`. Usa `anello_team()`.
- **`page-notizie-pubblicazioni.php`** (`/notizie/`): chiama `anello_news_archive_render()` (vedi §7).
- **`home.php`**: identico, per quando la pagina è "Pagina degli articoli" in Impostazioni > Lettura.
- **`page-lavora-con-noi.php`** (`/lavora-con-noi/`): hero; "Cosa cerchiamo" con testo requisiti (IT/EN inline); form candidatura (`anello_form=career`, campi: nome, email, data nascita, città, telefono, università, abilitazione, lingue, messaggio, checkbox GDPR `anello_gdpr`); CTA contatti.
- **`page-contatti.php`** (`/contatti/`): hero; "Siamo a tua disposizione" con contatti + form (`anello_form=contatti`); sezione "Dove trovarci" con card sedi.
- **`single.php`**: hero `.page-hero` con categorie, titolo, data; `article.entry-content` con `the_content()`. **Se il contenuto contiene `[anello_firma` non stampa l'immagine in evidenza** (gli articoli lunghi hanno già firma/figura nel corpo).
- **`professionista.php`**: pagina profilo da `/professionisti/<slug>/`: hero con nome/ruolo, foto o monogramma, bio completa (EN con `anello_bio_en`), link indietro; "Professionista non trovato" se slug inesistente.
- **`page.php`**: pagine generiche (hero + contenuto).
- **`index.php` / `archive.php`**: hero + elenco `.news-grid` (categoria, data, titolo).
- **`search.php` / `searchform.php`**: ricerca base.
- **`404.php`**: "Pagina non trovata" + CTA home/ricerca.

---

## 5. Archivio "News e Studi di caso" (`inc/anello-news-archive.php`)

- Usato da `page-notizie-pubblicazioni.php` e da `home.php` (`anello_news_archive_render()`).
- Categoria "Studi di caso" = slug `studi-di-caso`; tutti gli altri post (Notizie, Pubblicazioni) sono il gruppo "News".
- Query: `post_type=post`, `posts_per_page=24`, `paged` da `paged`/`page`, `ignore_sticky_posts`.
- Dati (`anello_news_archive_data()`): query, `all_count` (found_posts), `case_count` (term count di studi-di-caso).
- Markup: hero con titolo (da `page_for_posts` se impostata — `anello_news_archive_title()`), eyebrow "Anello & Partners", sottotitolo; sezione "Archivio / Tutti i contenuti"; **selettore `.news-notch[data-news-segmented]`** con due tab `data-segment="all"` ("News" + conteggio) e `data-segment="studi-di-caso"` ("Studi di caso" + conteggio); griglia `.news-banner-grid[data-news-list]` di `article.news-banner-item.js-filter-item` con `data-cat` = lista slug categorie (include sempre `all`).
- Card: thumbnail (`anello_card_thumbnail()` se `has_post_thumbnail()`, altrimenti banner `anello_category_banner()`), etichetta `span.case-flag` "Studio di caso" se categoria studi-di-caso, titolo, prima categoria + data, "Leggi tutto".
- Messaggio vuoto `.news-empty[data-news-empty]`; paginazione `.pagination` con base `anello_news_archive_base_url()` e `?page=%#%`.
- JS (`main.js`): filtra le card per `data-cat` al click; supporta deep-link `?vista=studi-di-caso` (rimuove `vista` tornando su News).
- Funzione `anello_is_news_archive()` per capire se siamo nell'archivio.

---

## 6. Sistema "articoli lunghi" (moduli in `inc/`)

### 6.1 Elenco articoli gestiti da codice

| Modulo | Prefisso | Slug post | Titolo | Data editoriale | Categoria | Autori (email editoriali) | Shortcode firma / figura | Copertina (figura) | Card/social |
|---|---|---|---|---|---|---|---|---|---|
| `anello-articolo-deadlock.php` | `anello_deadlock_` | `societa-paritetiche-stallo-decisionale-deadlock` | Società paritetiche e stallo decisionale: quando l'equilibrio tra soci diventa un rischio per l'impresa | 2026-11-02 09:00 (clamp a now) | notizie | t.pierucci@, m.macaluso@ | `[anello_firma]` / `[anello_figura]` (senza suffisso) | `news-anello-giocatori-scacchi-daumier.jpg` | usa la stessa cover |
| `anello-articolo-2086.php` | `anello_2086_` | `adeguati-assetti-art-2086-cc-governo-del-rischio` | Adeguati assetti ex art. 2086 c.c.: organizzare l'impresa per governare il rischio e prevenire la responsabilità | 2026-11-23 10:00 | notizie | t.pierucci@, m.macaluso@ | `[anello_firma_2086]` / `[anello_figura_2086]` | `news-anello-nave-dei-folli-bosch.jpg` | `...-copertina.jpg` |
| `anello-articolo-accise.php` | `anello_accise_` | `accise-gpl-gasolio-zone-non-metanizzate-riscaldamento-processo` | Accise su GPL e gasolio nelle zone non metanizzate e insulari: i profili critici della distinzione tra «riscaldamento d'ambiente» e «riscaldamento di processo» | 2026-11-30 10:00 | notizie | m.macaluso@, l.orlando@ | `[anello_firma_accise]` / `[anello_figura_accise]` | `news-anello-iron-forge-wright.jpg` | `...-copertina.jpg` |
| `anello-studio-caso-postergazione.php` | `anello_caso_` | `socio-pubblico-postergazione-credito-societa-partecipata` | Società miste e servizi pubblici: il socio ente locale non può essere «postergato» per inerzia nella riscossione del proprio credito verso la società partecipata | 2026-12-10 09:00 | **studi-di-caso** | m.macaluso@, t.pierucci@ | `[anello_firma_caso]` / `[anello_figura_caso]` | `news-anello-allegoria-buon-governo-lorenzetti.jpg` | `...-copertina.jpg` |
| `anello-articolo-137.php` | `anello_137_` | `contributo-unificato-disservizi-ministeriali-corte-cost-137-2026` | Contributo unificato e disservizi ministeriali: i limiti dell'automatismo preclusivo alla luce di Corte cost. n. 137/2026 | 2026-12-15 10:00 | notizie | t.pierucci@ | `[anello_firma_137]` / `[anello_figura_137]` | `news-anello-iustitia-raffaello.jpg` | `...-copertina.jpg` |

Partial HTML: `inc/articolo-deadlock(.html|-en.html)`, `articolo-2086…`, `articolo-accise…`, `studio-caso-postergazione(.html|-en.html)`, `articolo-137…`.

PDF in `assets/documenti/` (IT + EN):
- `2026-11-02-societa-paritetiche-deadlock(-en).pdf`
- `2026-11-23-adeguati-assetti-2086(-en).pdf`
- `2026-11-30-accise-gpl-gasolio(-en).pdf`
- `2026-12-10-socio-pubblico-postergazione(-en).pdf` + allegato `2026-12-10-decreto-tribunale-postergazione.pdf` (solo IT, usato in entrambe le versioni)
- `2026-12-15-contributo-unificato-disservizi-ministeriali(-en).pdf`

### 6.2 Come funziona un modulo (pattern, es. `anello-articolo-137.php`)
1. **Funzioni dati**: `_slug()`, `_pdf_rel()`, `_cover_rel()`, `_card_rel()` (assente solo in deadlock), `_abstract()`, `_content()` (legge il partial IT da disco), `_title()`, `_publish_date()`, `_status_for($date)` (`future` se data futura, altrimenti `publish`), `_byline_updated()` (IT/EN).
2. **Firma**: `_byline()` + `add_shortcode('anello_firma_<prefisso>', ...)` — markup `.article-byline` con label "A cura di", foto `anello_prof_photo()`, link profilo `anello_prof_url()`, prefisso "Avv. " solo in IT, riga "aggiornato il …".
3. **Figura**: `_figure()` + shortcode `[anello_figura_<prefisso>]` — `figure.article-figure.article-figure--landscape` con immagine (dimensioni reali) + didascalia `_figure_alt()`, `_figure_quote()`, `_figure_credit()` (IT/EN).
4. **Filtri**: `the_content` priorità 9 → se `is_singular('post')`, main loop, lingua EN e slug corrisponde, restituisce il partial `-en.html`; `the_title` e `get_the_excerpt` restituiscono titolo/estratto EN.
5. **Autore**: `_author_id()` usa l'utente WP corrispondente alla prima email di `_author_emails()` (fallback admin/utente corrente), `_author_user_ids()`, `_author_name()` (filtri `the_author`, `get_the_author_display_name` → email editoriali), `_category_id()` (crea category se manca).
6. **Thumbnail**: `_cover_sig()` (filesize:mtime), `_set_thumbnail()` copia la card in libreria media, la imposta come featured image e aggiorna opzioni `_thumb_id`, `_thumb_ver`.
7. **Seed idempotente**: `_seed()` (hook `after_switch_theme`, `admin_init`): se esiste opzione `anello_<prefisso>_seeded` con post valido aggiorna categoria, thumbnail, data, autore; altrimenti cerca il post per slug (ripara se stato/categoria/contenuto mancanti) o lo crea con titolo, slug, contenuto, excerpt, data, autore, categoria. `_seed_guard()` (hook `wp_loaded`) esegue il seed una volta per `ANELLO_VERSION` (opzione `_seed_guard`); `_publish_due()` (wp_loaded) pubblica il post quando arriva la data editoriale.
8. **Admin**: `_admin_notice()` mostra avviso in bacheca se il post non esiste, con pulsante "Crea articolo ora" (`admin_url('index.php?anello_<prefisso>_seed_now=1')` con nonce); `_force_seed()` azzera le opzioni e rifà seed + fill.
9. **Sync contenuto**: `_sync_content()` (admin_init + wp_loaded) confronta `_content_sig($file)` (per 2086/accise/137: `filemtime` o `ANELLO_VERSION:filemtime`) con opzione `_content_ver` e riscrive `post_content` dal partial.
10. **Opzioni DB per articolo** (prefisso `anello_<prefisso>_`): `seeded`, `seed_guard`, `content_ver`, `date_sync`, `thumb_ver`, `thumb_id`.

### 6.3 Mappa copertine (`anello_post_theme_cover()` in `functions.php`)
Array slug → funzione: deadlock→`anello_deadlock_cover_rel`, 2086→`anello_2086_card_rel`, accise→`anello_accise_card_rel`, caso→`anello_caso_card_rel`, 137→`anello_137_card_rel`.

### 6.4 Struttura standard del partial HTML (IT; l'EN è la traduzione fedele)
```
[anello_firma_<prefisso>]
<p class="article-lead">…occhiello…</p>
[anello_figura_<prefisso>]
<div class="article-abstract">
  <p class="article-abstract__label">Abstract</p>
  <p class="article-abstract__text">…</p>
</div>
<nav class="article-index" id="indice" aria-labelledby="article-index-title">
  <p class="article-index__title" id="article-index-title">Indice</p>
  <ol>
    <li><a href="#sezione-1"><span class="article-index__num">01</span><span class="article-index__text">…</span><span class="article-index__arrow" aria-hidden="true">&rarr;</span></a></li>
    … (una voce per sezione)
  </ol>
</nav>
<p>…paragrafo introduttivo…</p>
<h2 id="sezione-1"><span class="article-h2__num">01</span><span class="article-h2__text">Titolo sezione</span></h2>
<p>…</p> (con <strong>, <em>)
<p class="article-back"><a href="#indice">&uarr; Torna all&#8217;indice</a></p>
… ripetere per sezione-2, sezione-3, …
<div class="article-attachment">
  <p class="article-attachment__text">…</p>
  [anello_pdf file="assets/documenti/…pdf" file_en="assets/documenti/…-en.pdf" label="Scarica l&#8217;articolo in PDF"]
</div>
```
- Accenti e punteggiatura come entità HTML (`&#8217;`, `&laquo;`, `&raquo;`, `&mdash;`, `&rarr;`, `&uarr;`, `&middot;`), file UTF-8.
- In EN: label `Download the article as a PDF`, testo attachment in inglese, `[anello_pdf]` con `file_en` (in EN lo shortcode sceglie automaticamente `file_en` se il file esiste).
- Shortcode condiviso **`[anello_pdf file="" file_en="" label="Scarica il PDF" title="Allegato"]`** (`inc/anello-articoli-condivisi.php`): box `.pdf-download` con icona, titolo, nome file, dimensione (`anello_human_filesize`), pulsante download. Se il file non esiste ma nella cartella c'è un unico PDF con lo stesso nome "logico" senza prefisso data (`anello_pdf_resolve_renamed`), usa quello (rete di sicurezza per rinomine).
- JS `articolo-deadlock.js`: sull'indice `.article-index` gestisce click con scroll morbido e offset header fisso + scroll-spy che evidenzia la sezione visibile. Vale per tutti gli articoli con indice.

### 6.5 Ricetta: aggiungere un nuovo articolo lungo
1. Scegli prefisso univoco (es. `xyz`), slug post, data, titolo, abstract, autori (email), categoria.
2. Crea `inc/articolo-xyz.html` e `inc/articolo-xyz-en.html` seguendo §6.4.
3. Crea `inc/anello-articolo-xyz.php` copiando `inc/anello-articolo-137.php` e rinominando prefisso/funzioni (`anello_xyz_*`) e shortcode (`anello_firma_xyz`, `anello_figura_xyz`); i filtri contenuto/titolo/excerpt devono puntare a `articolo-xyz-en.html`; `_category_id()` usa `notizie` o `studi-di-caso`.
4. Aggiungi le immagini in `assets/images/` (figura + card 4:3, es. 1200×900) e i PDF in `assets/documenti/` (convenzione nome `AAAA-MM-GG-nome.pdf`, `-en.pdf` per l'inglese).
5. In `functions.php`: `require_once ... '/inc/anello-articolo-xyz.php'`; aggiungi `'<slug>' => 'anello_xyz_card_rel'` in `anello_post_theme_cover()`.
6. Aggiorna versione: `ANELLO_VERSION` in `functions.php`, `Version:` in `style.css`, `Stable tag:` + nuova voce changelog in cima al `readme.txt`.
7. Ricostruisci `dist/anello-partners-blue-city.zip` e `dist/anello-partners-blue-city-light.zip` (root `anello-partners-blue-city/`; light esclude solo `assets/video/loop-home.mp4`; niente `.tmp`). Verifica `php -l` sui PHP modificati.
8. Il post viene creato automaticamente (seed) al primo caricamento dopo il rilascio; se la data è futura resta `future` e viene pubblicato da `_publish_due()`.

---

## 7. JavaScript (`assets/js/main.js`)

Tutto in IIFE, senza dipendenze oltre a GSAP/ScrollTrigger/SplitType globali. Funzionalità:
- **Menu mobile** toggle e chiusura su click fuori.
- **Modal sedi**: apertura da `.js-office-open` (pulsanti/card in home, footer, contatti), popola `#office-modal` (titolo, indirizzo, tel, fax, email, iframe Google Maps, pin da `<template id="map-pin-{city}">`), chiusura con overlay/X/Esc.
- **Switcher aree/settori** (legacy `.home-switch`, `.activity-panel`) e filtri news/notizie-pubblicazioni legacy (`.news-panel`, `.news-filter`).
- **Selettore News / Studi di caso** (`[data-news-segmented]`): mostra/nasconde `.js-filter-item` in base a `data-cat`, aggiorna `aria-selected`, aggiorna URL con `?vista=` (rimuove il parametro su "Tutti"), legge `?vista=` al caricamento.
- **Menu attivo "effetto vetro"**, chiusura con Esc.
- **Reveal on scroll** (IntersectionObserver su `[data-reveal]`, con delay `--rd`).
- **Accordion Aree di attività** (`.area-acc`): apertura singola, scroll con offset, apertura da hash (`#area-slug`) e su `hashchange`.
- **Parallasse leggero** delle linee decorative (`.curved-lines`), click sulle curve per animazione extra.
- **Barra avanzamento scroll**, **header compatto** (`.shrunk` oltre 40px), **ripple** sui `.btn`, **back to top** con anello di avanzamento, parallasse anelli hero.
- **Contatori statistiche** (`.stat-num[data-count]`, animazione all'ingresso nel viewport).
- **Dropdown lingua** (`.lang-dropdown.open`, chiusura fuori/Esc).
- **Reveal-type** (SplitType + GSAP: testo che si rivela lettera per lettera su `.reveal-type`).
- **Animazioni premium** GSAP/ScrollTrigger: reveal titoli a maschera, reveal immagini, parallasse, hero cinematografico — disattivate con `prefers-reduced-motion`; scrub/parallasse solo desktop ≥ 992px.
- **Filtro Professionisti** per categoria (`[data-prof-group]` → `.js-prof-card[data-group]`) con fade.
- **Pop-up "Approfondisci" aree** (`.js-area-deep` / `#area-deep-*`): apertura/chiusura.
- **Cookie banner** (`#cookie-banner`) + **informativa** (`#cookie-modal`): bottoni `.cookie-accept[data-choice]`, link `.js-cookie-policy`; cookie `anello_cookie_consent` (365 gg), nasconde il banner se già scelto.

`assets/js/articolo-deadlock.js`: indice articoli lunghi (scroll-spy + smooth scroll con offset header).

---

## 8. CSS (`style.css`)

- Header commento tema in cima (WordPress la legge da lì: non alterare i campi).
- **Palette** (`:root`): teal principale `#327D73` (`--color-teal`, `--color-blue`, `--color-navy`), teal chiaro `#3D9186` (`--color-blue-2`/`--color-teal-2`), teal scuro `#25605A` (`--color-blue-dark`), oro `#c9a227` (`--color-gold`), oro chiaro `#e6cf8a`, ink `#111`, muted `#585e6a`, bg `#fff`, soft `#f4f4f2`, line `#e8e8e6`.
- Font `--font: "Inter", "Segoe UI", system-ui, …`; container `--container: 1320px`; radius 12px.
- Sezioni principali nel file:
  1. Palette + reset/base + header/footer/home (fino ~riga 995)
  2. Pagine interne (Chi Siamo / Aree / Professionisti / Contatti) ~996
  3. Animazioni & extra (scroll progress, ecc.) ~1181
  4. Animazioni dinamiche extra ~1295
  5. Animazioni premium stile HLC ~1542
  6. Articoli lunghi (indice, abstract, firma, figura, box PDF, ecc.) + interazioni articolo ~1821–2541
- Classi chiave ricorrenti: `.container`, `.section`, `.section--white`, `.section--soft`, `.page-hero`, `.eyebrow`, `.home-title`, `.btn` (`--solid`, `--pill`, `--light`), `.conteggio` → `.stats`/`.stat`, `.news-grid`/`.news-item`, `.news-head`, `.news-banner-grid`/`.news-banner-item`, `.news-notch`, `.partners-grid`/`.partner-card`, `.activity-grid`/`.activity-item`, `.offices-grid`/`.office-card`, `.contact-grid`/`.contact-form`, `.article-*` (byline, lead, figure, abstract, index, h2, back, attachment), `.pdf-download`, `.cookie-banner`, `.cookie-modal`, `.site-header`/`.shrunk`, `.curved-lines`.
- Tutto responsive (breakpoint tipici 992px/768px/600px) e con `prefers-reduced-motion`.

---

## 9. Asset e contenuti multimediali

### Immagini (`assets/images/`)
- **Brand**: `brand-anello-logo-anello-r.gif`, `brand-anello-logo-light.svg`, `brand-anello-logo-una-riga.png`, `brand-anello-notizie-300x80.gif`, `brand-anello-pubblicazioni-300x80.gif`.
- **News/copertine**:
  - `news-anello-giocatori-scacchi-daumier.jpg` (1000×773) — deadlock
  - `news-anello-nave-dei-folli-bosch.jpg` (960×1792) + `-copertina.jpg` (1200×900) — 2086
  - `news-anello-iron-forge-wright.jpg` (1500×1377) + `-copertina.jpg` (1200×900) — accise
  - `news-anello-allegoria-buon-governo-lorenzetti.jpg` (1800×973) + `-copertina.jpg` (1600×1200) — studio di caso
  - `news-anello-iustitia-raffaello.jpg` (1600×1200) + `-copertina.jpg` (1200×900) — 137
- **Professionisti** (`professionisti/team-anello-<nome>.jpg`, 17 file): andrea-bovenzi, andrea-maccaroni, anna-catanea, chiara-verrico, francesca-de-santis, francesca-santini, giulio-agro, marcello-macaluso, marco-marsella, margherita-zerbini, maria-giuseppina-valente, maria-grazia-corvaglia, michele-marsella, pietro-anello, roberto-salvati, rosanna-zuccato, timoteo-pierucci.
- **Sedi** (`sedi/`): `sede-anello-roma.jpg`, `sede-anello-milano.jpg`, `sede-anello-perugia.jpg`, `sede-anello-udine.jpg`.
- **Studio**: `studio/studio-sede-anello.jpg`.

### Altri asset
- `assets/video/loop-home.mp4` (24 MB, hero di default; escluso dallo ZIP light).
- `assets/js/vendor/`: `gsap.min.js`, `ScrollTrigger.min.js`, `split-type.min.js`.
- `assets/documenti/`: 10 PDF (vedi §6.1).
- `assets/news/img/` (fuori tema): materiale di lavoro.

---

## 10. Build, versione e distribuzione

- **Versione corrente 2.98.0** nei 3 punti: `functions.php` (`ANELLO_VERSION`), `style.css` (`Version:`), `readme.txt` (`Stable tag:` + voce changelog `= 2.98.0 =`).
- **ZIP** in `dist/`:
  - `anello-partners-blue-city.zip` — 93 file, radice `anello-partners-blue-city/` (~32 MB).
  - `anello-partners-blue-city-light.zip` — 92 file, identico al full tranne `anello-partners-blue-city/assets/video/loop-home.mp4` (~9 MB).
- Procedura di rilascio tipica: modifiche file tema → `php -l` sui PHP toccati → aggiornare versione + changelog → ricostruire entrambi gli ZIP (escludere `.tmp`, `__MACOSX`, ecc.) → verificare che lo ZIP full contenga i file nuovi e il light non contenga `loop-home.mp4`.
- Il tema al primo caricamento dopo il cambio versione: flush rewrite rules, crea/aggiorna pagine canoniche, seed/sync degli articoli, crea categorie.

---

## 11. Convenzioni e punti di attenzione

- **Stringhe traducibili**: usare sempre `__( 'testo', 'anello' )` / `esc_html_e` con testo identico a una chiave di `anello_en_dict()` (o aggiungere la voce al dizionario), altrimenti in EN non vengono tradotte.
- **Encoding**: accenti tipografici italiani nei testi; nei partial HTML usare entità HTML. Non verificare gli accenti con `Get-Content` PowerShell (encoding console): usare editor UTF-8 / Python `-X utf8`.
- **Cache busting**: `style.css` e `main.js` sono versionati con `filemtime`; gli asset via `anello_asset_url()`; le foto professionisti via `?v=ANELLO_VERSION`.
- **Aggiunta/modifica articolo**: se si modifica il partial HTML, il post in DB si aggiorna da solo al caricamento successivo (sync per `filemtime`/`content_sig`); NON modificare il contenuto dal pannello WP perché verrebbe sovrascritto dal partial. Per forzare: pulsante in bacheca o `?anello_<prefisso>_seed_now=1`.
- **Copertine**: per gli articoli "in evidenza" la fonte di verità è il file del tema indicato in `anello_post_theme_cover()`; per questo la card e i meta social leggono il file e non la libreria media (salvo fallback).
- **Titolo/categoria/data articoli**: definiti nel modulo PHP (`_title()`, `_publish_date()`, `_category_id()`), non vanno cambiati da WP.
- **Menu**: il fallback usa `anello_pages_map()`; se esiste un menu WP in posizione `primary` vince quello. In footer e header si usa sempre `primary`.
- **Form**: i destinatari si cambiano da Customizer (`anello_contact_form_to`), altrimenti email admin. C'è protezione nonce ma nessun captcha.
- **Security**: escaping con `esc_html/esc_attr/esc_url/wp_kses_post`, nonce sui form e sull'azione di force-seed, capability `edit_theme_options` per le azioni admin.
- **Dati duplicati da tenere in sync**: aree/professionisti/sedi esistono in array PHP + dizionario EN + eventuali override Customizer; le foto hanno array file in `anello_prof_photo()`; le cover in mappa `anello_post_theme_cover()`.
- **Sedi**: aggiungere una sede richiede voce in `anello_office_defaults()`, controllo Customizer (automatico dal loop), foto in `assets/images/sedi/` e riconoscimento in `anello_city_key()`.
- **Team**: nuova persona in `anello_team()`; nome → slug automatico per l'URL; per foto: file in `assets/images/professionisti/` + riga in mappa `anello_prof_photo()`; per bio EN: voce in `anello_bio_en_map()`.
- **README/readme.txt**: `readme.txt` del tema è la documentazione ufficiale; il changelog è in ordine decrescente di versione.

---

## 12. Stato Git / working tree (al 17/12/2026)

- Ultimi commit: `7129fee add website`, `4fc4394 Revise project name and add description`, `d844749 Initial commit`.
- Presenti modifiche non committate (`git status`): tra i file elencati `README.md`, `archive.php`, `assets/js/main.js`, `demo-notizie.xml`, `inc/anello-articolo-2086.php`, `inc/anello-articolo-deadlock.php`, `inc/articolo-2086(-en).html`, `inc/articolo-deadlock.html`, `index.php` (e altri); non toccare ripristini senza richiesta.
- Nota: `dist/` contiene ZIP datati 15/12/2026 coerenti con la versione 2.98.0.
