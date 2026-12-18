/**
 * build-wp-theme.js — Génère le thème WordPress multi-pages depuis index.html.
 *
 * index.html reste la source de vérité du site statique (GitHub Pages).
 * Ce script en extrait CSS, JS et HTML pour produire wp-theme/cannes-echecs/ :
 *   - assets/css/main.css        (copie du <style>)
 *   - assets/js/main.js          (JS épuré du routeur SPA + shim navigation WP)
 *   - header.php / footer.php    (navbar et footer avec vrais liens <a href>)
 *   - page-{slug}.php × 10       (pages statiques)
 *   - front-page.php             (accueil, avec la boucle PHP des 4 dernières actus)
 *   - assets/video/              (film de l'accueil, copié depuis video/)
 *   - _dev/fragment-*.html       (actualites, article — à convertir en PHP à la main)
 *
 * Usage : node build-wp-theme.js
 */
const fs = require('fs');
const path = require('path');

const SRC = path.join(__dirname, 'index.html');
const THEME = path.join(__dirname, 'wp-theme', 'cannes-echecs');
const DEV = path.join(THEME, '_dev');

const html = fs.readFileSync(SRC, 'utf8');
const lines = html.split('\n');

// ─────────────────────────────────────────────────────────────
// Helpers
// ─────────────────────────────────────────────────────────────
function extractBetween(startMarker, endMarker, from = 0) {
  const s = html.indexOf(startMarker, from);
  if (s === -1) throw new Error('Marqueur introuvable : ' + startMarker);
  const e = html.indexOf(endMarker, s + startMarker.length);
  if (e === -1) throw new Error('Fin introuvable : ' + endMarker);
  return html.slice(s, e + endMarker.length);
}

const PAGES = ['home','club','actualites','article','activites','horaires','adhesion','contact','tournois','fij','partenaires','agenda','direct'];
const STATIC_PAGES = ['club','activites','horaires','adhesion','contact','tournois','fij','partenaires','agenda','direct'];

function phpUrl(slug) {
  return slug === 'home'
    ? "<?php echo esc_url(home_url('/')); ?>"
    : "<?php echo esc_url(home_url('/" + slug + "/')); ?>";
}

// Transforme les onclick de navigation SPA en vrais liens crawlables.
function transformLinks(frag) {
  // <a onclick="goTo('x')" ...> → <a href="..." ...>
  frag = frag.replace(/<a\b([^>]*?)onclick="goTo\('(\w+)'\)"([^>]*)>/g,
    (m, pre, slug, post) => '<a' + pre + 'href="' + phpUrl(slug) + '"' + post + '>');
  // <a onclick="goToTab('x','y')" ...> → <a href="...#x-y" ...>
  frag = frag.replace(/<a\b([^>]*?)onclick="goToTab\('(\w+)','([\w-]+)'\)"([^>]*)>/g,
    (m, pre, page, tab, post) => '<a' + pre + 'href="' + phpUrl(page) + '#' + page + '-' + tab + '"' + post + '>');
  // Boutons navbar → liens
  frag = frag.replace(/<button class="(nav-link[^"]*)" id="(nav-\w+)" onclick="goTo\('(\w+)'\)">([\s\S]*?)<\/button>/g,
    (m, cls, id, slug, label) => '<a class="' + cls + '" id="' + id + '" href="' + phpUrl(slug) + '">' + label + '</a>');
  frag = frag.replace(/<button class="nav-cta" onclick="goTo\('(\w+)'\)">([\s\S]*?)<\/button>/g,
    (m, slug, label) => '<a class="nav-cta" href="' + phpUrl(slug) + '">' + label + '</a>');
  // Menu mobile → liens
  frag = frag.replace(/<button class="((?:nav-mobile-link|nav-mobile-cta)[^"]*)" onclick="mobileGoTo\('(\w+)'\)">([\s\S]*?)<\/button>/g,
    (m, cls, slug, label) => '<a class="' + cls + '" href="' + phpUrl(slug) + '">' + label + '</a>');
  frag = frag.replace(/<button class="(nav-mobile-link[^"]*)" onclick="mobileGoTo\('(\w+)','([\w-]+)'\)">([\s\S]*?)<\/button>/g,
    (m, cls, page, tab, label) => '<a class="' + cls + '" href="' + phpUrl(page) + '#' + page + '-' + tab + '">' + label + '</a>');
  // Photo de présentation du club (modifiable dans Réglages CE)
  frag = frag.replace(/src="photos\/francejeunes_albi13\.jpg"/g, 'src="<?php echo esc_url(ce_photo_club_url()); ?>"');
  frag = frag.replace(/src="photos\/tenue-club\.jpg"/g, 'src="<?php echo esc_url(ce_photo_tenue_url()); ?>"');
  frag = frag.replace(/src="photos\/FIJ2027\.jpg"/g, 'src="<?php echo esc_url(ce_fij_affiche_url()); ?>"');
  // ── Contenus modifiables (inc/contenus.php) : remplacés AVANT les années ci-dessous ──
  frag = frag.replace('<strong style="color:var(--bleu)">Pour tous les membres :</strong> accès libre au club et à la bibliothèque, participation gratuite aux tournois PICO, licence FFE incluse.</p>', '<strong style="color:var(--bleu)">Pour tous les membres :</strong> <?php echo esc_html(ce_opt(\'tous_membres\', \'accès libre au club et à la bibliothèque, participation gratuite aux tournois PICO, licence FFE incluse.\')); ?></p>');
  frag = frag.replace(/<!-- Pitchounets -->[\s\S]*?(\n      <\/div>\n      (?:<p class="tous-membres"[\s\S]*?<\/p>\n      )?<!-- Cours particuliers -->)/, '<?php echo ce_html_formules(); ?>$1');
  frag = frag.replace(/>40€<\/div>(<div style="font-size:12px;color:var\(--muted\)">\/ heure \(adhérents\))/, '><?php echo esc_html(ce_cours_part(\'adh\')); ?></div>$1');
  frag = frag.replace(/>50€<\/div>(<div style="font-size:12px;color:var\(--muted\)">\/ heure \(non-adhérents\))/, '><?php echo esc_html(ce_cours_part(\'ext\')); ?></div>$1');
  frag = frag.replace(/(<div class="cours-creneaux"[^>]*>)[\s\S]*?(\n      <\/div>\n\n      <div style="background:var\(--bleu\))/, '$1<?php echo ce_html_creneaux(); ?>$2');
  frag = frag.replace('<div class="sb-num">200+</div>', '<div class="sb-num"><?php echo esc_html(ce_membres()); ?>+</div>')
             .replace('<div class="sb-num">10×</div>', '<div class="sb-num"><?php echo ce_nb_titres(); ?>×</div>')
             .replace('<div class="sb-num">30+</div>', '<div class="sb-num"><?php echo esc_html(ce_ans_scolaire()); ?>+</div>')
             .replace('une équipe jeunes dix fois championne de France. Un club de plus de 200 membres', 'une équipe jeunes <?php echo ce_nb_mot(ce_nb_titres()); ?> fois championne de France. Un club de plus de <?php echo esc_html(ce_membres()); ?> membres')
             .replace('Plus de 200 membres et dix titres de champion', 'Plus de <?php echo esc_html(ce_membres()); ?> membres et <?php echo ce_nb_mot(ce_nb_titres()); ?> titres de champion')
             .replace('<div class="palm-x">10×</div>', '<div class="palm-x"><?php echo ce_nb_titres(); ?>×</div>')
             .replace(/(<div class="palm-groups">)[\s\S]*?(<\/div>\n        <div class="palm-second">)/, '$1<?php echo ce_html_palmares(); ?>$2')
             .replace(/Également <strong>4× vice-champion<\/strong>[^<]*<strong>5× médaille de bronze<\/strong>[^<]*\./, '<?php echo ce_html_palmares_second(); ?>')
             .replace(/Dès \d+€\/an/, 'Dès <?php echo esc_html(ce_prix_min()); ?>/an');
  // Scolaire
  frag = frag.replace('depuis plus de 30 ans. Nos formateurs', 'depuis plus de <?php echo esc_html(ce_ans_scolaire()); ?> ans. Nos formateurs')
             .replace(/(font-weight:700">)12(<\/div><div[^>]*>Écoles partenaires)/, '$1<?php echo esc_html(ce_scol(\'ecoles\')); ?>$2')
             .replace(/(font-weight:700">)600\+(<\/div><div[^>]*>Élèves\/an)/, '$1<?php echo esc_html(ce_scol(\'eleves\')); ?>$2')
             .replace(/(font-weight:700">)30\+(<\/div><div[^>]*>Ans de partenariat)/, '$1<?php echo esc_html(ce_ans_scolaire()); ?>+$2')
             .replace('margin-bottom:2px">Bilan 2025–2026</div>', 'margin-bottom:2px">Bilan <?php echo esc_html(ce_scol(\'bilan_saison\')); ?></div>')
             .replace(/(letter-spacing:\.04em">)Saison terminée, 5 titres majeurs(<\/div>\n\s*<div style="display:flex;flex-direction:column;gap:10px">)[\s\S]*?(<\/div>\n\s*<button class="btn btn-outline-white btn-sm btn-full")/, '$1<?php echo esc_html(ce_scol(\'bilan_resume\')); ?>$2<?php echo ce_html_scolaire_bilan(); ?>$3');
  // Tarifs FIJ
  frag = frag.replace(/<div class="fij-tarif" data-jusqua="2027-01-01T00:00:00">[\s\S]*?data-jusqua="2027-03-01T00:00:00">.*?Tarif actuel<\/div><\/div>/, '<?php echo ce_html_fij_tarifs(); ?>');
  // Programme du FIJ (dates des rondes) et aperçu des tarifs (page Horaires)
  frag = frag.replace(/(<div class="fij-prog"[^>]*>\n\s*<div style="position:absolute;left:10px[^>]*><\/div>)[\s\S]*?(<\/div>\n      <p class="fij-rappel-bye")/, '$1<?php echo ce_html_fij_programme(); ?>$2');
  frag = frag.replace(/(<div class="tarifs-chiffres"[^>]*>)[\s\S]*?(<\/div>\n\s*<button class="btn btn-gold" style="flex-shrink:0")/, '$1<?php echo ce_html_tarifs_reperes(); ?>$2')
             .replace(/>\d+ formules d'adhésion</, '><?php echo count(ce_formules()); ?> formules d\'adhésion<')
             .replace(/>Voir les \d+ formules</, '>Voir les <?php echo count(ce_formules()); ?> formules<');
  // Bloc FIJ de l'accueil (Réglages CE › FIJ › Accueil)
  frag = frag.replace("<p class=\"desc\">Chaque février au Palais des Festivals, Cannes Échecs organise les tournois d'échecs du plus grand festival de jeux du monde.</p>", "<p class=\"desc\"><?php echo esc_html(ce_opt('fij_accueil_texte', 'Chaque février au Palais des Festivals, Cannes Échecs organise les tournois d\\'échecs du plus grand festival de jeux du monde.')); ?></p>")
             .replace('<dd>2 100 Elo et plus</dd>', "<dd><?php echo esc_html(ce_opt('fij_open_a', '2 100 Elo et plus')); ?></dd>")
             .replace('<dd>de 1 600 à 2 200</dd>', "<dd><?php echo esc_html(ce_opt('fij_open_b', 'de 1 600 à 2 200')); ?></dd>")
             .replace('<dd>moins de 1 700</dd>', "<dd><?php echo esc_html(ce_opt('fij_open_c', 'moins de 1 700')); ?></dd>")
             .replace('<p class="fij-bonus"><a class="cs-lien" href="https://chessstalker.com/" target="_blank" rel="noopener" aria-label="ChessStalker"><span class="cs-logo"><svg viewBox="0 0 115 115" fill="currentColor" aria-hidden="true"><path d="M92.18,99.11c-7.44-4.37-12.86-10.71-16.5-19.31,8.8-5.4,14.61-12.77,14.99-13.25l1.14-1.47-1.14-1.47c-.42-.54-7.43-9.41-17.76-14.82.26-7.840,1.95-15.47,5.06-22.72l3.43-7.99c.49-1.14.17-2.43-.78-3.21-.96-.78-2.29-.84-3.31-.14l-12.48,8.59-4.33-5.12,3.06-4.570c1.75-2.61,1.89-6.08.09-8.66-1.42-2.04-3.7-3.22-6.15-3.22-2.68,0-5.16,1.42-6.53,3.82-1.42,2.5-1.16,5.63.44,8.03l3.09,4.61-4.33,5.12-12.48-8.59c-1.02-.7-2.35-.65-3.31.14-.96.78-1.27,2.08-.78,3.21l3.43,7.99c3.11,7.25,4.8,14.88,5.06,22.72-10.33,5.4-17.34,14.28-17.75,14.82l-1.23,1.58,1.34,1.49c.14.15,3.47,3.84,8.89,7.68,6.89,4.9,16.21,3.73,21.67-2.71l-3.66-3.1c-3.78,4.45-10.47,5.29-15.24,1.910-2.95-2.1-5.25-4.16-6.63-5.49,3.78-4.24,15.04-15.48,28.02-15.48s24.43,11.45,28.12,15.6c-3.69,4.15-15.06,15.61-28.13,15.61-12.71.07-21.42,3.43-27.4,10.57-2.68,3.2-5.570,6.2-7.73,8.01l-1.54,1.3,7.39,12.7h58.89l7.09-12.97-2-1.18ZM55.43,7.52c1.03-1.26,3.14-1.26,4.17,0,.75.92.81,2.2.15,3.19l-2.23,3.34-2.23-3.34c-.66-.99-.6-2.27.15-3.19ZM46.8,46.7c-.48-7.76-2.25-15.32-5.35-22.53l-.64-1.49,10.23,7.04,6.47-7.65,6.47,7.65,10.23-7.04-.64,1.49c-3.09,7.21-4.87,14.76-5.35,22.53-3.35-1.24-6.94-2.02-10.71-2.02s-7.36.78-10.71,2.02ZM84.25,108.47H30.96l-4-6.88c2.09-1.94,4.49-4.5,6.81-7.26,5.01-5.98,12.56-8.8,23.74-8.85,5.01,0,9.72-1.37,13.930-3.37,3.72,8.6,9.09,15.15,16.33,19.91l-3.52,6.45Z"/><path d="M57.51,74.91c-5.42,0-9.83-4.41-9.83-9.83s4.41-9.83,9.83-9.83,9.83,4.41,9.83,9.83-4.41,9.83-9.83,9.83ZM57.51,60.05c-2.770,0-5.03,2.26-5.03,5.03s2.26,5.03,5.03,5.03,5.03-2.26,5.03-5.03-2.26-5.03-5.03-5.03Z"/></svg><span><span class="cs-c">chess</span><span class="cs-s">stalker</span></span></span></a><span><strong>En plus des prix :</strong> <a href="https://chessstalker.com/" target="_blank" rel="noopener">10 abonnements PRO offerts par notre partenaire ChessStalker</a></span></p>', "<?php $ce_bonus = ce_opt('fij_bonus_texte', '10 abonnements PRO offerts par notre partenaire ChessStalker'); $ce_bonus_url = ce_opt('fij_bonus_lien', 'https://chessstalker.com/'); if ($ce_bonus) : ?><p class=\"fij-bonus\"><?php if (stripos($ce_bonus_url . $ce_bonus, 'chessstalker') !== false) : ?><a class=\"cs-lien\" href=\"https://chessstalker.com/\" target=\"_blank\" rel=\"noopener\" aria-label=\"ChessStalker\"><span class=\"cs-logo\"><svg viewBox=\"0 0 115 115\" fill=\"currentColor\" aria-hidden=\"true\"><path d=\"M92.18,99.11c-7.44-4.37-12.86-10.71-16.5-19.31,8.8-5.4,14.61-12.77,14.99-13.25l1.14-1.47-1.14-1.47c-.42-.54-7.43-9.41-17.76-14.82.26-7.840,1.95-15.47,5.06-22.72l3.43-7.99c.49-1.14.17-2.43-.78-3.21-.96-.78-2.29-.84-3.31-.14l-12.48,8.59-4.33-5.12,3.06-4.570c1.75-2.61,1.89-6.08.09-8.66-1.42-2.04-3.7-3.22-6.15-3.22-2.68,0-5.16,1.42-6.53,3.82-1.42,2.5-1.16,5.63.44,8.03l3.09,4.61-4.33,5.12-12.48-8.59c-1.02-.7-2.35-.65-3.31.14-.96.78-1.27,2.08-.78,3.21l3.43,7.99c3.11,7.25,4.8,14.88,5.06,22.72-10.33,5.4-17.34,14.28-17.75,14.82l-1.23,1.58,1.34,1.49c.14.15,3.47,3.84,8.89,7.68,6.89,4.9,16.21,3.73,21.67-2.71l-3.66-3.1c-3.78,4.45-10.47,5.29-15.24,1.910-2.95-2.1-5.25-4.16-6.63-5.49,3.78-4.24,15.04-15.48,28.02-15.48s24.43,11.45,28.12,15.6c-3.69,4.15-15.06,15.61-28.13,15.61-12.71.07-21.42,3.43-27.4,10.57-2.68,3.2-5.570,6.2-7.73,8.01l-1.54,1.3,7.39,12.7h58.89l7.09-12.97-2-1.18ZM55.43,7.52c1.03-1.26,3.14-1.26,4.17,0,.75.92.81,2.2.15,3.19l-2.23,3.34-2.23-3.34c-.66-.99-.6-2.27.15-3.19ZM46.8,46.7c-.48-7.76-2.25-15.32-5.35-22.53l-.64-1.49,10.23,7.04,6.47-7.65,6.47,7.65,10.23-7.04-.64,1.49c-3.09,7.21-4.87,14.76-5.35,22.53-3.35-1.24-6.94-2.02-10.71-2.02s-7.36.78-10.71,2.02ZM84.25,108.47H30.96l-4-6.88c2.09-1.94,4.49-4.5,6.81-7.26,5.01-5.98,12.56-8.8,23.74-8.85,5.01,0,9.72-1.37,13.930-3.37,3.72,8.6,9.09,15.15,16.33,19.91l-3.52,6.45Z\"/><path d=\"M57.51,74.91c-5.42,0-9.83-4.41-9.83-9.83s4.41-9.83,9.83-9.83,9.83,4.41,9.83,9.83-4.41,9.83-9.83,9.83ZM57.51,60.05c-2.770,0-5.03,2.26-5.03,5.03s2.26,5.03,5.03,5.03,5.03-2.26,5.03-5.03-2.26-5.03-5.03-5.03Z\"/></svg><span><span class=\"cs-c\">chess</span><span class=\"cs-s\">stalker</span></span></span></a><?php endif; ?><span><strong>En plus des prix :</strong> <?php if ($ce_bonus_url) : ?><a href=\"<?php echo esc_url($ce_bonus_url); ?>\" target=\"_blank\" rel=\"noopener\"><?php echo esc_html($ce_bonus); ?></a><?php else : echo esc_html($ce_bonus); endif; ?></span></p><?php endif; ?>")
             .replace(/<span class="fij-cadence-t fij-rondes-t">[^<]*<\/span>/g, "<span class=\"fij-cadence-t fij-rondes-t\"><?php echo esc_html(ce_opt('fij_rondes', '9 rondes homologuées FIDE')); ?></span>")
             .replace(/<span class="fij-cadence-t">[^<]*<\/span>/g, "<span class=\"fij-cadence-t\"><?php echo esc_html(ce_opt('fij_cadence', '1h30/40 coups + 30 min, +30 s/coup')); ?></span>")
             .replace('<p class="fij-opens-note">Normes de MI et de GMI possibles.</p>', "<p class=\"fij-opens-note\"><?php echo esc_html(ce_opt('fij_accueil_note', 'Normes de MI et de GMI possibles.')); ?></p>")
             .replace('<div class="fij-talon-d">22 – 28 février 2027<br><span>Palais des Festivals</span></div>', "<div class=\"fij-talon-d\"><?php echo esc_html(ce_fij_dates_court()); ?><br><span><?php echo esc_html(ce_opt('fij_lieu_court', 'Palais des Festivals')); ?></span></div>")
             .replace('alt="Affiche du Festival International des Jeux de Cannes 2027"', 'alt="Affiche du Festival International des Jeux de Cannes <?php echo ce_fij_annee(); ?>"');
  // Open de Pâques
  frag = frag.replace('Samedi 27 au dimanche 28 mars 2027', '<?php echo esc_html(ce_paques_dates_txt()); ?>')
             .replace('<button class="btn btn-gold" onclick="haOpen(HELLOASSO.paques,\'_blank\',\'noopener,noreferrer\')">S\'inscrire via HelloAsso</button>', '<?php echo ce_html_paques_bouton(); ?>');
  // ── États du site : années et dates tirées des Réglages CE (inc/club-admin.php) ──
  frag = frag.replace('Merci à tous les participants.<br>Rendez-vous pour le FIJ 2028 !', '<?php echo ce_fij_bilan_html(); ?>');
  // Menu FIJ caché entre deux éditions
  frag = frag.replace(/(<a class="nav-link nav-link-fij"[^]*?<\/a>)/, '<?php if (ce_fij_visible()) : ?>$1<?php endif; ?>');
  frag = frag.replace(/(<a class="nav-mobile-link gold" href="[^"]*\/fij\/[^"]*">[^<]*<\/a>)/, '<?php if (ce_fij_visible()) : ?>$1<?php endif; ?>');
  frag = frag.replace(/(<li><a href="[^"]*\/fij\/[^"]*">FIJ 2027<\/a><\/li>)/, '<?php if (ce_fij_visible()) : ?>$1<?php endif; ?>');
  frag = frag.replace(/du 22 au 28 février 2027/g, '<?php echo esc_html(ce_fij_dates_txt()); ?>');
  frag = frag.replace(/data-jusqua="2027-01-01T00:00:00"/g, 'data-jusqua="<?php echo ce_fij_tarif_date(1); ?>"')
             .replace(/data-jusqua="2027-02-22T00:00:00"/g, 'data-jusqua="<?php echo ce_fij_tarif_date(2); ?>"')
             .replace(/data-jusqua="2027-03-01T00:00:00"/g, 'data-jusqua="<?php echo ce_fij_tarif_date(3); ?>"');
  frag = frag.replace(/(FIJ|Jeux) 2027/g, '$1 <?php echo ce_fij_annee(); ?>');
  frag = frag.replace(/2026–2027/g, '<?php echo esc_html(ce_saison()); ?>');
  frag = frag.replace(/2025–2026/g, '<?php echo esc_html(ce_saison_prec()); ?>');
  frag = frag.replace(/(Hiver|Pâques|Été) 2027/g, '$1 <?php echo ce_saison_an2(); ?>');
  frag = frag.replace(/septembre 2026/g, 'septembre <?php echo ce_saison_an1(); ?>');
  frag = frag.replace(/Mercredi 9 septembre <\?php echo ce_saison_an1\(\); \?>/g, '<?php echo esc_html(ce_reprise_txt()); ?>');
  frag = frag.replace(/© 2026/g, '© <?php echo date(\'Y\'); ?>');
  // Logo du thème
  frag = frag.replace(/src="logo-cannes-echecs\.png"/g,
    'src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-cannes-echecs.png"');
  return frag;
}

// ─────────────────────────────────────────────────────────────
// 1. CSS
// ─────────────────────────────────────────────────────────────
const cssStart = html.indexOf('<style>') + '<style>'.length;
const cssEnd = html.indexOf('</style>');
const css = html.slice(cssStart, cssEnd).trim() + `

/* =====================================================
   ADDITIONS WORDPRESS (multi-pages)
   ===================================================== */
.actu-card{display:block}
.archive-grid-section .navigation.pagination{margin-top:36px}
.archive-grid-section .nav-links{display:flex;gap:8px;justify-content:center;flex-wrap:wrap}
.archive-grid-section .page-numbers{display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;padding:0 12px;border:1.5px solid var(--border);border-radius:8px;background:#fff;color:var(--bleu);font-family:'Montserrat',sans-serif;font-size:13px;font-weight:600;text-decoration:none}
.archive-grid-section .page-numbers.current{background:var(--bleu);color:#fff;border-color:var(--bleu)}
.archive-grid-section .page-numbers:hover:not(.current){border-color:var(--gold)}
.article-nav{display:flex;justify-content:space-between;gap:16px;margin-top:28px;padding-top:24px;border-top:1px solid var(--border)}
.article-nav a{font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;color:var(--bleu);max-width:48%}
.article-nav a:hover{color:var(--gold-text)}
`;

// ─────────────────────────────────────────────────────────────
// 2. JS — extraction du dernier <script> + chirurgie
// ─────────────────────────────────────────────────────────────
const jsStart = html.lastIndexOf('<script>') + '<script>'.length;
const jsEnd = html.lastIndexOf('</script>');
let jsLines = html.slice(jsStart, jsEnd).split('\n');

// Blocs à retirer : données fournies par PHP (ACF) ou logique SPA obsolète.
// Chaque entrée : regex de la ligne de départ + terminateur exact en colonne 0
// (null = déclaration sur une seule ligne).
const REMOVALS = [
  { start: /^const FIJ_INSCRITS = \{/,   end: '};' },
  { start: /^const SAISON = /,           end: null },
  { start: /^const HORAIRES = \[/,       end: '];' },
  { start: /^const EQUIPE = \[/,         end: '];' },
  { start: /^const HELLOASSO = \{/,      end: '};' },
  { start: /^const CALENDRIER = \{/,     end: '};' },
  { start: /^function goToTab\(/,        end: '}' },
  { start: /^function goToContactSujet\(/, end: '}' },
  { start: /^const pages = /,            end: null },
  { start: /^const PAGE_TITLES = \{/,    end: '};' },
  { start: /^function goTo\(/,           end: '}' },
  { start: /^function updateNavActive\(/, end: '}' },
  { start: /^function routeFromHash\(/, end: '}' },
  { start: /^const FIJ_DATE = /,         end: null },
  { start: /^const FIJ_OPEN = /,         end: null },
  { start: /^const FIJ_FIN {2}= /,       end: null },
  { start: /^const FIJ_RONDES = \[/,     end: '];' },
  { start: /^const ARTICLES = \{/,       end: '};' },
  { start: /^const ARCHIVE_ORDER = \[/,  end: '];' },
  { start: /^const EXTRAITS = \{/,       end: '};' },
  { start: /^function getCover\(/,       end: '}' },
  { start: /^function buildCard\(/,      end: '}' },
  { start: /^function renderArchiveGrid\(/, end: '}' },
  { start: /^function renderHomeActus\(/,   end: '}' },
  { start: /^function goToArticle\(/,    end: '}' },
  { start: /^function articleIntrouvable\(/, end: '}' },
];

function removeBlock(startRe, terminator, mustContain) {
  const i = jsLines.findIndex(l => startRe.test(l));
  if (i === -1) { console.warn('⚠ Bloc non trouvé : ' + startRe); return; }
  if (mustContain && !(jsLines[i + 1] || '').includes(mustContain)) {
    console.warn('⚠ IIFE ignorée (contenu inattendu) : ' + mustContain); return;
  }
  if (terminator === null) { jsLines.splice(i, 1); return; }
  const end = jsLines.findIndex((l, j) => j > i && l === terminator);
  if (end === -1) throw new Error('Terminateur "' + terminator + '" introuvable pour ' + startRe);
  jsLines.splice(i, end - i + 1);
}

REMOVALS.forEach(r => removeBlock(r.start, r.end));
// IIFE admin (?admin) et IIFE widget localStorage — remplacées par WP admin / ACF
removeBlock(/^\(function\(\)\{$/, '})();', 'admin');
removeBlock(/^\(function\(\)\{$/, '})();', 'ace_widget');
// Appels d'init devenus obsolètes
jsLines = jsLines.filter(l => !['renderArchiveGrid();', 'renderHomeActus();', "goTo('home');", 'routeFromHash({initial: true});'].includes(l.trim()));
// Doc "comment ajouter un article" (obsolète sous WP : les articles sont des posts)
const docStart = jsLines.findIndex(l => l.includes('4. ARTICLES / ACTUALITÉS'));
if (docStart > 0) {
  const docEnd = jsLines.findIndex((l, j) => j > docStart && l.includes('Résumés affichés dans les cartes'));
  if (docEnd > docStart) jsLines.splice(docStart - 1, docEnd - docStart + 2);
}

const shim = `
// ═══════════════════════════════════════════════════════════
// WORDPRESS — NAVIGATION MULTI-PAGES (remplace le routeur SPA)
// CE_URLS, CE_HERO_MODE et les données ACF sont injectés par
// functions.php (wp_add_inline_script, avant ce fichier).
// ═══════════════════════════════════════════════════════════
function goTo(id) {
  if (window.CE_URLS && CE_URLS[id]) window.location.href = CE_URLS[id];
}
function goToTab(page, tab) {
  if (window.CE_URLS && CE_URLS[page]) window.location.href = CE_URLS[page] + (tab ? '#' + page + '-' + tab : '');
}
function goToArticle(slug) {
  if (window.CE_URLS && CE_URLS.actualites) window.location.href = CE_URLS.actualites + slug + '/';
}
function goToContactSujet(sujet) {
  if (window.CE_URLS && CE_URLS.contact) window.location.href = CE_URLS.contact + '#sujet-' + sujet;
}
function renderHomeActus() {}   // rendu côté PHP — front-page.php
function renderArchiveGrid() {} // rendu côté PHP — archive-actualite.php

// Lien de nav actif selon l'URL courante
(function() {
  if (!window.CE_URLS) return;
  var path = location.pathname;
  var map = { club:'nav-club', actualites:'nav-club', horaires:'nav-club',
              adhesion:'nav-club', contact:'nav-club', activites:'nav-activites', tournois:'nav-tournois',
              fij:'nav-fij', partenaires:'nav-club', agenda:'nav-agenda', direct:'nav-direct' };
  Object.keys(map).forEach(function(slug) {
    if (path.indexOf('/' + slug) === 0) {
      var el = document.getElementById(map[slug]);
      if (el) el.classList.add('active');
    }
  });
})();

// Hash à l'arrivée (et quand il change sur la même page, ex. menu Tournois › Rapide) : #page-onglet ou #sujet-xxx
function ceOngletDuHash() {
  var hash = location.hash.replace('#', '');
  if (!hash) return;
  if (hash.indexOf('sujet-') === 0) {
    var s = document.getElementById('cf-sujet');
    if (s) s.value = hash.slice(6);
    return;
  }
  var i = hash.indexOf('-');
  if (i > 0) {
    var btn = document.querySelector('[data-tab="' + hash.slice(i + 1) + '"]');
    if (btn) btn.click();
  }
}
ceOngletDuHash();
window.addEventListener('hashchange', ceOngletDuHash);

// Widget héro — mode choisi dans WP admin (Réglages CE → Infos Club)
(function() {
  if (!document.getElementById('hero-widget')) return;
  var mode = window.CE_HERO_MODE;
  // Événement choisi à la main : une fois passé, l'encart repasse en Auto
  var aVenir = calTous().filter(function (e) { return !calFini(e, calAujourdhui()); });
  var isoDe = function (d) { return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); };
  var trouve = function (cle) { return aVenir.some(function (e) { var iso = isoDe(e.d); return cle === (e.type === 'pico' ? 'p|' + iso : e.type === 'rapide' ? 'r|' + iso : 'e|' + iso + '|' + e.titre); }); };
  if (mode === 'evenement' && window.CE_HERO_DATA && CE_HERO_DATA.cle && !trouve(CE_HERO_DATA.cle)) mode = null;
  if (mode && typeof HERO_WIDGETS !== 'undefined' && HERO_WIDGETS[mode]) { setHeroWidget(mode, window.CE_HERO_DATA); return; }
  // Auto (choix de Mathilde, 2026-12-10) :
  //   15 juin → reprise des cours : Rentrée
  //   reprise → ouverture des inscriptions FIJ : prochain événement
  //   ouverture → fin du FIJ : FIJ
  //   dès 12 jours avant un PICO : ce PICO (Mathilde, 2026-12-13), quelle que soit la période
  //   fin du FIJ → reprise : le prochain stage (Mathilde, 2026-12-13), sinon Open de Pâques
  //   jusqu'à fin avril s'il a son lien d'inscription, sinon prochain événement
  //   mai → 14 juin : prochain événement
  var now = new Date(), y = now.getFullYear(), m = now.getMonth() + 1;
  var debEte = new Date(y, 5, 15);
  var rep = window.CE_REPRISE ? new Date(CE_REPRISE + 'T00:00:00') : null;
  var finEte = (rep && rep > debEte) ? rep : new Date(y, 8, 15);
  var ouvFij = typeof FIJ_OPEN !== 'undefined' ? FIJ_OPEN : null, finFij = typeof FIJ_FIN !== 'undefined' ? FIJ_FIN : null;
  var cle = 'evenement', data;
  var limitePico = calAujourdhui(); limitePico.setDate(limitePico.getDate() + 12);
  var pico = aVenir.filter(function (e) { return e.type === 'pico' && e.d <= limitePico; })[0];
  if (pico) { cle = 'evenement'; data = { cle: 'p|' + isoDe(pico.d) }; }
  else if (now >= debEte && now < finEte) cle = 'rentree';
  else if (ouvFij && finFij && now >= ouvFij && now <= finFij) cle = 'fij';
  else if (finFij && now > finFij && (function () {
    var stages = aVenir.filter(function (e) { return e.cat === 'stages'; });
    var st = stages.filter(function (e) { return calLienOk(e.inscription); })[0] || stages[0];
    if (st) data = { cle: 'e|' + isoDe(st.d) + '|' + st.titre };
    return !!st;
  })()) cle = 'evenement';
  else if (finFij && now > finFij && m <= 4 && window.PAQUES_OUVERT) cle = 'paques';
  setHeroWidget(HERO_WIDGETS[cle] ? cle : 'fij', data);
})();

// Galerie d'article (single-actualite.php) + bouton de partage natif
(function() {
  if (window.CE_GALLERY && window.CE_GALLERY.length) currentGallery = window.CE_GALLERY;
  var bn = document.getElementById('share-native');
  if (bn && navigator.share) bn.style.display = 'inline-flex';
})();
`;

let js = jsLines.join('\n').replace(/\n{4,}/g, '\n\n\n') + '\n' + shim;
// États du site : années tirées des Réglages CE (FIJ_ANNEE, SAISON_AN2, REPRISE_TXT injectés par functions.php)
js = js.replace("new Date('2027-01-01T00:00:00')", "new Date(FIJ_ANNEE + '-01-01T00:00:00')")
       .replace("Inscrits FIJ 2027</h3>'", "Inscrits FIJ ' + FIJ_ANNEE + '</h3>'")
       .replace('<h2>Festival International des Jeux 2027</h2>', '<h2>Festival International des Jeux ${FIJ_ANNEE}</h2>')
       .replace("Découvrir le FIJ 2027</button>", "Découvrir le FIJ ${FIJ_ANNEE}</button>")
       .replace('margin-bottom:6px">Mercredi 9 septembre 2026</div>', 'margin-bottom:6px">${REPRISE_TXT}</div>')
       .replace('Tournoi open de Pâques 2027</div>', 'Tournoi open de Pâques ${SAISON_AN2}</div>')
       .replace('<div class="l">2027</div></div>', '<div class="l">${PAQUES_ANNEE}</div></div>')
       .replace("Tournoi open de Pâques ${SAISON_AN2}</div>", "Tournoi open de Pâques ${PAQUES_ANNEE}</div>")
       .replace(`margin-bottom:6px;cursor:pointer" onclick="goTo('agenda')">Voir l'agenda</div>
    <div style="font-size:12px;color:rgba(255,255,255,.55);margin-bottom:18px;line-height:1.7">Tournoi open homologué`, `margin-bottom:6px">\${PAQUES_TXT}</div>
    <div style="font-size:12px;color:rgba(255,255,255,.55);margin-bottom:18px;line-height:1.7">Tournoi open homologué`)
       .replace(`<button class="btn btn-gold btn-full btn-sm" onclick="haOpen(HELLOASSO.paques,'_blank','noopener,noreferrer')">S'inscrire sur HelloAsso</button>`, `\${PAQUES_OUVERT ? '<button class="btn btn-gold btn-full btn-sm" onclick="haOpen(HELLOASSO.paques,\\'_blank\\',\\'noopener,noreferrer\\')">S\\'inscrire sur HelloAsso</button>' : '<button class="btn btn-gold btn-full btn-sm" disabled style="opacity:.6;cursor:default">Inscriptions à venir</button>'}`)
       .replace(/<div class="n">Dès \d+€<\/div>/, '<div class="n">Dès ${PRIX_MIN}</div>');

// Équipe : sous WP les photos sont des URLs absolues, pas des chemins photos/
js = js.replace("m.avatar.indexOf('photos/') === 0", "/^(https?:|photos\\/)/.test(m.avatar)");

// ─────────────────────────────────────────────────────────────
// 3. Fragments HTML : navbar, footer, lightbox, pages
// ─────────────────────────────────────────────────────────────
const spriteStart = html.indexOf('<svg width="0" height="0"');
const sprite = spriteStart === -1 ? '' : html.slice(spriteStart, html.indexOf('</svg>', spriteStart) + '</svg>'.length);
const navbar = transformLinks(extractBetween('<nav class="navbar">', '</nav>')).replace(/ nav-wp-only/g, '');
const footer = transformLinks(extractBetween('<footer class="footer">', '</footer>'));
const lightbox = extractBetween('<div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Photo agrandie">', 'lb-counter"></div>\n</div>');

const pageFragments = {};
for (const id of PAGES) {
  const startTag = '<div id="page-' + id + '" class="page">';
  const endTag = '</div><!-- fin page-' + id + ' -->';
  let frag = extractBetween(startTag.replace(' class="page">', ' class="page'), endTag);
  // class="page" ou class="page active" (home) → class="page active"
  frag = frag.replace(/^<div id="page-\w+" class="page( active)?">/,
    m => m.replace('class="page"', 'class="page active"'));
  // Onglets réservés à WordPress (ex. « En direct ») : visibles une fois la classe
  // retirée ; leur contenu vient d'un shortcode de plugin.
  frag = frag.replace(/ tab-wp-only/g, '')
    .replace('<!--SUIVI_TOURNOI-->', "<?php echo shortcode_exists('suivi_tournoi') ? do_shortcode('[suivi_tournoi]') : '<p>Le suivi des joueurs sera bientôt disponible.</p>'; ?>");
  // Classement Pico Elo : copié dans le thème (voir plus bas), l'iframe pointe dessus
  // (publié depuis l'admin avec le plugin « Classement Pico » s'il est actif, sinon la copie du thème)
  frag = frag.replace('src="classement.html"', `src="<?php echo esc_url((function_exists('ce_pico_classement_url') && ce_pico_classement_url()) ? ce_pico_classement_url() : get_template_directory_uri() . '/assets/classement.html'); ?>"`);
  pageFragments[id] = transformLinks(frag);
}

// ─────────────────────────────────────────────────────────────
// 4. Écriture des fichiers
// ─────────────────────────────────────────────────────────────
// ─────────────────────────────────────────────────────────────
// TOUT LE TEXTE MODIFIABLE : chaque texte visible des pages devient un champ de
// Réglages CE › 📝 Textes des pages (valeur par défaut = texte d'index.html).
// Clé = page + empreinte du texte : modifier index.html crée un nouveau champ,
// sans jamais appliquer un ancien texte au mauvais endroit.
// ─────────────────────────────────────────────────────────────
const crypto = require('crypto');
const TEXTES = {};          // page → [{ k, def, sect }]
const TEXTES_DEF = {};      // clé → texte par défaut
const ENT = { nbsp: '\u00a0', amp: '&', quot: '"', lt: '<', gt: '>', apos: "'", rsquo: '’', laquo: '«', raquo: '»', hellip: '…', ndash: '–', mdash: '—', middot: '·' };
function decodeEnt(t) {
  return t.replace(/&#(\d+);/g, (m, n) => String.fromCharCode(+n)).replace(/&#x([0-9a-f]+);/gi, (m, n) => String.fromCharCode(parseInt(n, 16)))
          .replace(/&([a-z]+);/gi, (m, n) => ENT[n] !== undefined ? ENT[n] : m);
}
function coordonnees(code) {
  // Coordonnées du club centralisées dans Réglages CE › Infos club
  return code
    .replace(/mailto:info@cannes-echecs\.fr/g, 'mailto:<?php echo esc_attr(ce_club_email()); ?>')
    .replace(/tel:\+33493394139/g, 'tel:<?php echo esc_attr(ce_club_tel_lien()); ?>')
    .replace(/https:\/\/www\.facebook\.com\/canneschessclub/g, '<?php echo esc_url(ce_club_facebook()); ?>')
    .replace(/https:\/\/www\.instagram\.com\/cannes_echecs/g, '<?php echo esc_url(ce_club_instagram()); ?>')
    .replace(/>(\s*)info@cannes-echecs\.fr(\s*)</g, '>$1<?php echo esc_html(ce_club_email()); ?>$2<')
    .replace(/>(\s*)04 93 39 41 39(\s*)</g, '>$1<?php echo esc_html(ce_club_tel()); ?>$2<');
}
function textesModifiables(code, page) {
  code = coordonnees(code);
  const keep = [];
  const hold = m => { keep.push(m); return '\u0001' + (keep.length - 1) + '\u0002'; };
  // jamais touchés : PHP, scripts, styles, SVG, commentaires, boutons de filtre (leur libellé sert au tri)
  let c = code.replace(/<\?php[\s\S]*?\?>/g, hold)
              .replace(/<script[\s\S]*?<\/script>|<style[\s\S]*?<\/style>|<svg[\s\S]*?<\/svg>|<!--[\s\S]*?-->/g, hold)
              .replace(/<button class="filtre-btn[^"]*"[^>]*>[^<]*<\/button>/g, hold)
              .replace(/<div class="breadcrumb">[\s\S]*?<\/div>/g, hold)
              // textes réécrits par main.js au chargement (compte à rebours, billet FIJ, prochain rendez-vous) : pas de champ trompeur
              .replace(/<div class="cd-title">[^<]*<\/div>/g, hold)
              .replace(/<(\w+)\b[^>]*\bid="(?:ag-next-(?:titre|date|desc)|fij-talon-[ntb][a-z]*)"[^>]*>(?:[^<]|<br\s*\/?>)*<\/\1>/g, hold)
              .replace(/(<div id="ag-next-puis"[^>]*>\s*<div[^>]*>[^<]*<\/div>)((?:\s*<div[^>]*>[^<]*<\/div>)*)/, (m, a, b) => a + hold(b));
  const titres = [];
  c.replace(/<h[1-3][^>]*>([\s\S]*?)<\/h[1-3]>/g, (m, t, off) => {
    const txt = decodeEnt(t.replace(/\u0001\d+\u0002/g, '').replace(/<[^>]+>/g, ' ')).replace(/\s+/g, ' ').trim();
    if (txt) titres.push([off, txt]);
    return m;
  });
  const vus = {}; TEXTES[page] = TEXTES[page] || [];
  const enregistre = (def, off, riche) => {
    const h = crypto.createHash('md5').update(def).digest('hex').slice(0, 8);
    // Texte en double sur la page : la clé dépend de l'élément à id le plus proche (pas de l'ordre d'apparition),
    // pour qu'un texte ajouté plus haut ne récupère jamais la modification faite ailleurs.
    let k = page + '_' + h;
    if (vus[h]) {
      const ids = c.slice(0, off).match(/\bid="([^"]+)"/g);
      const ancre = ids ? ids[ids.length - 1].slice(4, -1) : 'debut';
      const base = k + '_' + crypto.createHash('md5').update(ancre).digest('hex').slice(0, 4);
      k = base; let n = 2; while (TEXTES_DEF[k] !== undefined) k = base + '_' + n++;
    }
    vus[h] = (vus[h] || 0) + 1;
    let sect = ''; for (const [o, t] of titres) { if (o <= off) sect = t; else break; }
    TEXTES[page].push({ k, def, sect, riche: !!riche }); TEXTES_DEF[k] = def;
    return k;
  };
  // Phrases avec mots en valeur (<em>, <strong>, <br>) : un seul champ, mise en forme par repères *…* / **…**
  c = c.replace(/(<(h[1-6]|p|li|a|span|div|button|td|th|label|small)\b[^>]*>)((?:[^<\u0001]|<(?:em|strong|br)\s*\/?>|<\/(?:em|strong)>)*)(<\/\2>)/g, (m, open, tag, inner, close, off) => {
    if (!/<(em|strong|br)\b/.test(inner)) return m;
    const def = decodeEnt(inner.replace(/<br\s*\/?>\s*/g, '\n').replace(/<\/?strong>/g, '**').replace(/<\/?em>/g, '*')).replace(/[ \t\r]+/g, ' ').replace(/ ?\n ?/g, '\n').trim();
    if (!/[A-Za-zÀ-ÿ0-9]/.test(def)) return m;
    const k = enregistre(def, off, true);
    return open + hold("<?php echo ce_txt_riche('" + k + "'); ?>") + close;
  });
  c = c.replace(/>([^<>]+)</g, (m, inner, off) => {
    const out = inner.split(/(\u0001\d+\u0002)/).map(seg => {
      if (/^\u0001\d+\u0002$/.test(seg)) return seg;
      const lead = seg.match(/^\s*/)[0], trail = seg.match(/\s*$/)[0];
      const raw = seg.trim();
      const def = decodeEnt(raw).replace(/\s+/g, ' ');
      if (!raw || !/[A-Za-zÀ-ÿ0-9]/.test(def) || def.length < 2) return seg;
      const k = enregistre(def, off);
      return lead + "<?php echo ce_txt('" + k + "'); ?>" + trail;
    }).join('');
    return '>' + out + '<';
  });
  for (let i = 0; i < 3; i++) c = c.replace(/\u0001(\d+)\u0002/g, (m, n) => keep[+n]);
  // Ordre et rubriques lus sur le gabarit final : les champs suivent exactement l'ordre de la page
  const resout = t => decodeEnt(t.replace(/<\?php echo ce_txt(?:_riche)?\('([^']+)'\); \?>/g, (x, k) => TEXTES_DEF[k] || '')
    .replace(/<\?php[\s\S]*?\?>/g, '').replace(/<[^>]+>/g, ' ')).replace(/\*+/g, '').replace(/\s+/g, ' ').trim();
  const rubriques = [...c.matchAll(/<h[1-3][^>]*>([\s\S]*?)<\/h[1-3]>/g)].map(m => [m.index, resout(m[1])]).filter(x => x[1]);
  TEXTES[page].forEach(it => {
    it.pos = c.indexOf("('" + it.k + "')");
    it.sect = ''; for (const [o, t] of rubriques) { if (o <= it.pos) it.sect = t; else break; }
  });
  TEXTES[page].sort((a, b) => a.pos - b.pos);
  return c;
}

// Écrit inc/textes-defaut.php + acf-json/group_textes.json (appelé en fin de build)
function ecrireTextes() {
  const NOMS = { accueil: 'Accueil', club: 'Le Club', activites: 'Activités', horaires: 'Horaires & Tarifs', adhesion: 'Adhésion', contact: 'Contact',
                 tournois: 'Tournois', fij: 'FIJ', partenaires: 'Partenaires', agenda: 'Agenda', direct: 'En direct', pied: 'Pied de page (toutes les pages)' };
  const phpStr = t => "'" + t.replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";
  let php = "<?php\n/** Textes par défaut des pages (générés depuis index.html par build-wp-theme.js — ne pas éditer). */\nreturn [\n";
  for (const [k, d] of Object.entries(TEXTES_DEF)) php += '    ' + phpStr(k) + ' => ' + phpStr(d) + ',\n';
  fs.writeFileSync(path.join(THEME, 'inc', 'textes-defaut.php'), php + '];\n');
  const fields = [{ key: 'field_txt_aide', label: '', name: '', type: 'message', new_lines: '', esc_html: 0,
    message: "<p>Tous les textes du site, page par page et dans l'ordre de la page. Modifiez un texte puis cliquez sur <strong>Mettre à jour</strong>. Un champ vidé reprend le texte d'origine. Les champs marqués <strong>« mise en forme possible »</strong> acceptent <code>*mots*</code> (mots en valeur, italique doré dans les titres), <code>**mots**</code> (gras) et les retours à la ligne ; ailleurs, le texte s'affiche tel quel. Les tarifs, horaires, dates, l'équipe, le palmarès, le calendrier et les partenaires se modifient dans leurs propres pages de Réglages CE.</p>" }];
  const ORDRE = Object.keys(NOMS);
  for (const [page, items] of Object.entries(TEXTES).sort((x, y) => ORDRE.indexOf(x[0]) - ORDRE.indexOf(y[0]))) {
    if (!items.length) continue;
    fields.push({ key: 'field_txt_tab_' + page, label: NOMS[page] || page, name: '', type: 'tab', placement: 'left', endpoint: 0 });
    let sect = null; const deja = new Set();
    for (const it of items) {
      if (deja.has(it.k)) continue; deja.add(it.k);
      if (it.sect !== sect) {
        sect = it.sect;
        if (sect) fields.push({ key: 'field_txt_s_' + crypto.createHash('md5').update(page + '|' + sect + '|' + it.k).digest('hex').slice(0, 10), label: '', name: '', type: 'message', new_lines: '', esc_html: 0,
          message: '<h3 style="margin:18px 0 0;padding-top:10px;border-top:1px solid #ddd;color:#1E3A5F">' + sect.replace(/</g, '&lt;') + '</h3>' });
      }
      const long = it.def.length > 70 || it.def.includes('\n');
      fields.push({ key: 'field_txt_' + it.k, label: it.def.length > 48 ? it.def.slice(0, 46).trim() + '…' : it.def, name: 'txt_' + it.k,
        type: long ? 'textarea' : 'text', rows: long ? Math.min(6, Math.ceil(it.def.length / 90)) : undefined, new_lines: long ? '' : undefined,
        default_value: it.def, placeholder: it.def, instructions: it.riche ? 'Mise en forme possible : *mots en valeur*, **gras**, retour à la ligne.' : '' });
    }
  }
  const group = { key: 'group_textes', title: 'Textes des pages', fields, location: [[{ param: 'options_page', operator: '==', value: 'textes-pages' }]],
    menu_order: 0, position: 'normal', style: 'seamless', label_placement: 'top', instruction_placement: 'label', active: true, modified: Math.floor(Date.now() / 1000) };
  fs.writeFileSync(path.join(THEME, 'acf-json', 'group_textes.json'), JSON.stringify(group, null, 2) + '\n');
  console.log('✓ Textes modifiables : ' + Object.keys(TEXTES_DEF).length + ' champs (' + Object.entries(TEXTES).map(([p, a]) => p + ' ' + new Set(a.map(x => x.k)).size).join(', ') + ')');
}

fs.mkdirSync(path.join(THEME, 'assets', 'css'), { recursive: true });
fs.mkdirSync(path.join(THEME, 'assets', 'js'), { recursive: true });
fs.mkdirSync(DEV, { recursive: true });

fs.writeFileSync(path.join(THEME, 'assets', 'css', 'main.css'), css);
// Coordonnées du club (Réglages CE › Infos club) : toutes les occurrences sont dans des chaînes entre apostrophes
{
  const avant = (js.match(/info@cannes-echecs\.fr|\+33493394139|04 93 39 41 39/g) || []).length;
  js = js.replace(/tel:\+33493394139/g, "tel:' + CE_TELL + '").replace(/info@cannes-echecs\.fr/g, "' + CE_MAIL + '").replace(/04 93 39 41 39/g, "' + CE_TEL + '");
  js = "var CE_MAIL = (window.CE_CLUB && CE_CLUB.email) || 'info@cannes-echecs.fr', CE_TEL = (window.CE_CLUB && CE_CLUB.tel) || '04 93 39 41 39', CE_TELL = (window.CE_CLUB && CE_CLUB.telLien) || '+33493394139';\n" + js;
  console.log('✓ Coordonnées du club branchées dans main.js (' + avant + ' occurrences)');
}
fs.writeFileSync(path.join(THEME, 'assets', 'js', 'main.js'), js);

const headerPhp = `<?php
/**
 * header.php — Cannes Échecs
 * <head> + navbar. Metas SEO/OG : ce_meta_tags() dans functions.php (hook wp_head).
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-cannes-echecs.png">
<link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-cannes-echecs.png">
<meta name="theme-color" content="#1E3A5F">
<script defer data-domain="cannes-echecs.fr" src="https://plausible.io/js/script.js"></script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link" href="#app">Aller au contenu principal</a>

` + sprite + `

` + navbar + `

<main id="app" tabindex="-1">
`;

const footerPhp = `<?php
/**
 * footer.php — Cannes Échecs
 * Footer + lightbox partagée (galeries d'articles).
 */
?>
</main>

` + textesModifiables(footer, 'pied')
  .replace(`<a onclick="showLegal('mentions')">`, `<a href="<?php echo esc_url(home_url('/mentions-legales/')); ?>">`)
  .replace(`<a onclick="showLegal('confidentialite')">`, `<a href="<?php echo esc_url(home_url('/confidentialite/')); ?>">`) + `

` + lightbox + `

<?php wp_footer(); ?>
</body>
</html>
`;

fs.writeFileSync(path.join(THEME, 'header.php'), headerPhp);
fs.writeFileSync(path.join(THEME, 'footer.php'), footerPhp);

const PAGE_TITLES = {
  club: 'Le Club', activites: 'Nos Activités', horaires: 'Horaires & Tarifs',
  adhesion: 'Adhésion', contact: 'Contact', tournois: 'Tournois', fij: 'FIJ',
  partenaires: 'Partenaires', agenda: 'Agenda', direct: 'En direct',
};

for (const slug of STATIC_PAGES) {
  const tpl = `<?php
/**
 * Template de la page « ${PAGE_TITLES[slug]} » (slug WordPress : ${slug}).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

${textesModifiables(pageFragments[slug].replace(/<!-- PARTENAIRES:DEBUT -->[\s\S]*?<!-- PARTENAIRES:FIN -->/, '<?php echo ce_html_partenaires(); ?>'), slug).replace(/src="logos\//g, 'src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logos/')
  // lien vers la vraie page WordPress (dans index.html : fenêtre showLegal)
  .replace(/href="#confidentialite" data-lien-legal="confidentialite" onclick="showLegal\('confidentialite'\);return false"/g, `href="<?php echo esc_url(home_url('/confidentialite/')); ?>"`)}

<?php get_footer(); ?>
`;
  fs.writeFileSync(path.join(THEME, 'page-' + slug + '.php'), tpl);
}

// Accueil : front-page.php généré depuis index.html (plus d'édition à la main).
const ACTUS_LOOP = `<div class="actu-grid" id="home-actus-grid">
        <?php
        $latest = get_posts(['post_type' => 'actualite', 'numberposts' => 4, 'post_status' => 'publish']);
        if ($latest) {
            foreach ($latest as $p) { echo ce_actu_card($p, false); }
        } else {
            echo '<p style="color:var(--muted);font-style:italic">Les premières actualités arrivent bientôt.</p>';
        }
        ?>
      </div>`;
const homeGrid = '<div class="actu-grid" id="home-actus-grid"></div>';
if (!pageFragments.home.includes(homeGrid)) throw new Error("Grille des actus de l'accueil introuvable dans index.html");
const homeFrag = textesModifiables(pageFragments.home, 'accueil')
  .replace(homeGrid, ACTUS_LOOP)
  .replace(/(src|poster)="video\//g, '$1="<?php echo esc_url(get_template_directory_uri()); ?>/assets/video/')
  .replace(/src="accueil\/accueil-(\w+)\.jpg"/g, 'src="<?php echo esc_url(ce_photo_accueil(\'$1\')); ?>"');
fs.writeFileSync(path.join(THEME, 'front-page.php'), `<?php
/**
 * front-page.php — Accueil Cannes Échecs.
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer ici.
 * Les 4 dernières actualités sont rendues côté PHP (ce_actu_card).
 * Le widget héro est piloté par ACF (Réglages CE → Encart d'accueil) via CE_HERO_MODE.
 */
get_header(); ?>

${homeFrag}

<?php get_footer(); ?>
`);
// Vidéo de l'accueil (film du club) copiée dans le thème
const VIDEO_SRC = path.join(__dirname, 'video');
if (fs.existsSync(VIDEO_SRC)) {
  fs.mkdirSync(path.join(THEME, 'assets', 'video'), { recursive: true });
  for (const f of fs.readdirSync(VIDEO_SRC)) fs.copyFileSync(path.join(VIDEO_SRC, f), path.join(THEME, 'assets', 'video', f));
}

// Calendrier par défaut (PICO, Rapide, événements) : repris tel quel du site statique,
// utilisé par functions.php tant que Réglages CE › Calendrier est vide
{
  const src = fs.readFileSync(path.join(__dirname, 'index.html'), 'utf8');
  const m = /\nconst CALENDRIER = (\{[\s\S]*?\n\});/.exec(src);
  if (!m) throw new Error('const CALENDRIER introuvable dans index.html');
  const cal = new Function('return ' + m[1])();
  fs.writeFileSync(path.join(THEME, 'calendrier-defaut.json'), JSON.stringify(cal, null, 2) + '\n');
  console.log('✓ calendrier-defaut.json (' + cal.pico.length + ' PICO, ' + cal.rapide.length + ' Rapide, ' + cal.evenements.length + ' événements)');
}

// Logos des partenaires (page Partenaires) copiés dans le thème
const LOGOS_SRC = path.join(__dirname, 'logos');
if (fs.existsSync(LOGOS_SRC)) {
  fs.mkdirSync(path.join(THEME, 'assets', 'logos'), { recursive: true });
  for (const f of fs.readdirSync(LOGOS_SRC)) fs.copyFileSync(path.join(LOGOS_SRC, f), path.join(THEME, 'assets', 'logos', f));
}

// Photos de l'équipe (page Club) : valeurs par défaut tant que Réglages CE › Infos club › Équipe est vide
fs.mkdirSync(path.join(THEME, 'assets', 'img', 'equipe'), { recursive: true });
fs.copyFileSync(path.join(__dirname, 'photos', 'francejeunes_albi13.jpg'), path.join(THEME, 'assets', 'img', 'club-presentation.jpg'));
fs.copyFileSync(path.join(__dirname, 'photos', 'FIJ2027.jpg'), path.join(THEME, 'assets', 'img', 'fij-affiche.jpg'));
for (const f of ['joffrey.jpg', 'delphine.jpg', 'romuald_photostaff.jpg', 'marlies.jpg']) {
  fs.copyFileSync(path.join(__dirname, 'photos', f), path.join(THEME, 'assets', 'img', 'equipe', f));
}

// Photos des 4 cartes « Apprendre, jouer, progresser » (accueil) : valeurs par défaut de Réglages CE › Encart › Cartes
fs.mkdirSync(path.join(THEME, 'assets', 'img', 'accueil'), { recursive: true });
for (const f of fs.readdirSync(path.join(__dirname, 'accueil'))) fs.copyFileSync(path.join(__dirname, 'accueil', f), path.join(THEME, 'assets', 'img', 'accueil', f));

// Classement Pico Elo publié (classement.html, autonome) copié dans le thème
if (fs.existsSync(path.join(__dirname, 'classement.html'))) {
  fs.copyFileSync(path.join(__dirname, 'classement.html'), path.join(THEME, 'assets', 'classement.html'));
}

// Fragments à convertir manuellement en PHP (boucles WP)
fs.writeFileSync(path.join(DEV, 'fragment-home.html'), pageFragments.home);
fs.writeFileSync(path.join(DEV, 'fragment-actualites.html'), pageFragments.actualites);
fs.writeFileSync(path.join(DEV, 'fragment-article.html'), pageFragments.article);

console.log('✓ CSS       : ' + css.split('\n').length + ' lignes');
console.log('✓ JS        : ' + js.split('\n').length + ' lignes (routeur SPA retiré, shim WP ajouté)');
console.log("✓ header.php / footer.php (+ sprite d'icônes)");
console.log('✓ front-page.php (accueil généré, vidéo dans assets/video)');
console.log('✓ ' + STATIC_PAGES.length + ' templates page-{slug}.php');
console.log('✓ 3 fragments dans _dev/ (home, actualites, article)');
const residual = (js.match(/ARTICLES|ARCHIVE_ORDER|EXTRAITS\b/g) || []).length;
console.log(residual === 0 ? '✓ Aucune référence résiduelle à ARTICLES/EXTRAITS dans main.js'
                           : '⚠ ' + residual + ' références résiduelles ARTICLES/EXTRAITS à vérifier dans main.js');

ecrireTextes();

// ── Garde-fou : chaque bloc modifiable dans l'admin doit être branché (sinon le texte reste figé en dur) ──
{
  const attendus = [
    ['page-adhesion.php', 'ce_html_formules()'], ['page-adhesion.php', "ce_cours_part('adh')"], ['page-adhesion.php', "ce_opt('tous_membres'"],
    ['page-activites.php', 'ce_html_creneaux()'], ['page-partenaires.php', 'ce_html_partenaires()'],
    ['page-tournois.php', 'ce_paques_dates_txt()'], ['page-fij.php', 'ce_html_fij_tarifs()'], ['page-fij.php', "ce_opt('fij_cadence'"],
    ['page-club.php', 'ce_html_palmares()'], ['front-page.php', 'ce_membres()'],
  ];
  const manquants = attendus.filter(([f, n]) => !fs.readFileSync(path.join(THEME, f), 'utf8').includes(n));
  if (manquants.length) { console.error('✗ Blocs NON branchés sur l\'admin :'); manquants.forEach(([f, n]) => console.error('   ' + f + ' : ' + n)); process.exit(1); }
  console.log('✓ Garde-fou : ' + attendus.length + ' blocs modifiables bien branchés');
}
