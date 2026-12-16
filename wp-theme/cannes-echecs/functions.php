<?php
/**
 * Cannes Échecs — functions.php
 * Thème multi-pages : CPT Actualité public, options ACF, données JS injectées,
 * metas SEO/OG par page, création des pages à l'activation.
 */

// ══════════════════════════════════════════════════════════
// THEME SETUP
// ══════════════════════════════════════════════════════════
function ce_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['script', 'style', 'gallery', 'caption', 'search-form', 'comment-list', 'comment-form']);
}
add_action('after_setup_theme', 'ce_setup');

// ══════════════════════════════════════════════════════════
// ENQUEUE CSS + JS (+ données ACF injectées avant main.js)
// ══════════════════════════════════════════════════════════
function ce_enqueue() {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style('ce-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,700;1,400;1,700&family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Montserrat:wght@500;600;700&display=swap', [], null);
    wp_enqueue_style('ce-main', $uri . '/assets/css/main.css', ['ce-fonts'], '2.0.' . filemtime($dir . '/assets/css/main.css'));
    wp_enqueue_script('ce-main', $uri . '/assets/js/main.js', [], '2.0.' . filemtime($dir . '/assets/js/main.js'), true);
    wp_add_inline_script('ce-main', ce_site_data_js(), 'before');
}
add_action('wp_enqueue_scripts', 'ce_enqueue');

// Désactiver les styles WordPress inutiles (optimisation)
function ce_dequeue_bloat() {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('classic-theme-styles');
    wp_dequeue_style('global-styles');
}
add_action('wp_enqueue_scripts', 'ce_dequeue_bloat', 100);

// ══════════════════════════════════════════════════════════
// CUSTOM POST TYPE : ACTUALITÉ — public, archive /actualites/
// ══════════════════════════════════════════════════════════
function ce_register_cpts() {
    register_post_type('actualite', [
        'labels' => [
            'name'               => 'Actualités',
            'singular_name'      => 'Actualité',
            'add_new'            => 'Ajouter',
            'add_new_item'       => 'Ajouter une actualité',
            'edit_item'          => 'Modifier l\'actualité',
            'new_item'           => 'Nouvelle actualité',
            'view_item'          => 'Voir l\'actualité',
            'search_items'       => 'Rechercher',
            'not_found'          => 'Aucune actualité trouvée',
            'not_found_in_trash' => 'Aucune actualité dans la corbeille',
            'all_items'          => 'Toutes les actualités',
            'menu_name'          => 'Actualités',
        ],
        'public'        => true,
        'show_in_rest'  => true,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
        'menu_icon'     => 'dashicons-megaphone',
        'menu_position' => 5,
        'has_archive'   => 'actualites',
        'rewrite'       => ['slug' => 'actualites', 'with_front' => false],
    ]);
}
add_action('init', 'ce_register_cpts');

// Archive actualités : tous les articles dans la page (le JS en montre 12, puis « Voir plus »)
function ce_actualite_archive_query($q) {
    if (!is_admin() && $q->is_main_query() && $q->is_post_type_archive('actualite')) {
        $q->set('posts_per_page', -1);
    }
}
add_action('pre_get_posts', 'ce_actualite_archive_query');

// ══════════════════════════════════════════════════════════
// ACTIVATION — création des pages statiques + permaliens
// ══════════════════════════════════════════════════════════
function ce_after_switch_theme() {
    $pages = [
        'club'         => 'Le Club',
        'activites'    => 'Nos Activités',
        'horaires'     => 'Horaires & Tarifs',
        'adhesion'     => 'Adhésion',
        'contact'      => 'Contact',
        'tournois'     => 'Tournois',
        'fij'          => 'FIJ',
        'partenaires'  => 'Partenaires',
        'agenda'       => 'Agenda',
        'direct'       => 'En direct',
    ];
    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post([
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_name'    => $slug,
                'post_title'   => $title,
                'post_content' => '',
            ]);
        }
    }
    // Permaliens « Nom de l'article » si non configurés
    if (!get_option('permalink_structure')) {
        update_option('permalink_structure', '/%postname%/');
    }
    ce_register_cpts();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'ce_after_switch_theme');

// Thème remplacé par téléversement (pas de réactivation) : crée la page « En direct » si elle manque
add_action('admin_init', function () {
    if (get_option('ce_page_direct_v1')) return;
    if (!get_page_by_path('direct')) {
        wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'direct', 'post_title' => 'En direct', 'post_content' => '']);
    }
    update_option('ce_page_direct_v1', 1, false);
});

// ══════════════════════════════════════════════════════════
// ACF OPTIONS PAGES (nécessite Secure Custom Fields — gratuit — ou ACF Pro)
// ══════════════════════════════════════════════════════════
// Avertissement si Secure Custom Fields / ACF Pro manque — hooké sur admin_notices directement,
// car acf/init ne se déclenche jamais quand ACF est absent.
add_action('admin_notices', function() {
    if (!function_exists('acf_add_options_page')) {
        echo '<div class="notice notice-warning"><p><strong>Cannes Échecs :</strong> l’extension gratuite <em>Secure Custom Fields</em> doit être installée et activée (Extensions › Ajouter) pour accéder aux réglages du site (FIJ, HelloAsso, Infos club) et aux champs des actualités.</p></div>';
    }
});

require_once get_template_directory() . '/inc/helloasso.php';
require_once get_template_directory() . '/inc/actus-complement.php';
require_once get_template_directory() . '/inc/club-admin.php';
require_once get_template_directory() . '/inc/contenus.php';
require_once get_template_directory() . '/inc/pages-legales.php';
require_once get_template_directory() . '/inc/seo.php';
remove_action('wp_head', 'rel_canonical'); // le thème écrit déjà la balise canonical (ce_meta_tags)

function ce_register_options_pages() {
    if (!function_exists('acf_add_options_page')) return;
    acf_add_options_page([
        'page_title' => 'Réglages du site',
        'menu_title' => 'Réglages CE',
        'menu_slug'  => 'reglages-ce',
        'capability' => 'edit_posts',
        'icon_url'   => 'dashicons-admin-settings',
        'position'   => 3,
        'redirect'   => true,
    ]);
    acf_add_options_sub_page(['page_title' => 'Encart sous la vidéo', 'menu_title' => '🏠 Encart d\'accueil', 'menu_slug' => 'encart-accueil', 'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Réglages du FIJ', 'menu_title' => '♟ FIJ',   'menu_slug' => 'reglages-fij',    'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Liens HelloAsso',   'menu_title' => '🔗 HelloAsso',  'menu_slug' => 'liens-helloasso', 'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Calendrier de la saison', 'menu_title' => '📅 Calendrier', 'menu_slug' => 'calendrier', 'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Infos du Club',     'menu_title' => '🏛 Infos Club', 'menu_slug' => 'infos-club',      'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
}
add_action('acf/init', 'ce_register_options_pages');

// ACF JSON — synchronisation automatique des champs
add_filter('acf/settings/save_json', function() {
    return get_template_directory() . '/acf-json';
});
add_filter('acf/settings/load_json', function($paths) {
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
});

// ══════════════════════════════════════════════════════════
// HELPERS ACF
// ══════════════════════════════════════════════════════════
function ce_opt(string $key, $default = '') {
    if (!function_exists('get_field')) return $default;
    $val = get_field($key, 'option');
    return ($val !== null && $val !== false && $val !== '') ? $val : $default;
}
function ce_opt_int(string $key, int $default = 0): int {
    return intval(ce_opt($key, $default));
}
function ce_opt_date(string $key, string $default): string {
    // ACF date_time_picker retourne 'Y-m-d H:i:s' → ISO pour new Date()
    return str_replace(' ', 'T', ce_opt($key, $default));
}

// Photo de présentation de la page Club (Réglages CE › Infos club › Équipe, sinon photo d'Albi du thème)
function ce_fij_affiche_url(): string {
    $img = function_exists('get_field') ? get_field('fij_affiche', 'option') : null;
    if (is_array($img)) return $img['sizes']['large'] ?? $img['url'];
    return get_template_directory_uri() . '/assets/img/fij-affiche.jpg';
}
/** Photo d'une carte « Apprendre, jouer, progresser » (cours, ecole, competition, fij) : Réglages CE › Encart sous la vidéo, sinon photo du thème. */
function ce_photo_accueil(string $k): string {
    $img = function_exists('get_field') ? get_field('accueil_photo_' . $k, 'option') : null;
    if (is_array($img)) return $img['sizes']['large'] ?? $img['url'];
    return get_template_directory_uri() . '/assets/img/accueil/accueil-' . $k . '.jpg';
}
function ce_photo_club_url(): string {
    $img = function_exists('get_field') ? get_field('photo_presentation', 'option') : null;
    if (is_array($img)) return $img['sizes']['large'] ?? $img['url'];
    return get_template_directory_uri() . '/assets/img/club-presentation.jpg';
}

/** Photo de la tenue du club (page Adhésion) : Réglages CE › HelloAsso, sinon photo du thème. */
function ce_photo_tenue_url(): string {
    $img = function_exists('get_field') ? get_field('tenue_photo', 'option') : null;
    if (is_array($img)) return $img['sizes']['large'] ?? $img['url'];
    return get_template_directory_uri() . '/assets/img/tenue-club.jpg';
}

// URL de l'image principale d'une actualité (ACF, sinon vignette WP)
function ce_actu_image_url(int $post_id, string $size = 'large'): string {
    $img = function_exists('get_field') ? get_field('image_principale', $post_id) : null;
    if (is_array($img)) return $img['sizes'][$size] ?? $img['url'];
    if (has_post_thumbnail($post_id)) return (string) get_the_post_thumbnail_url($post_id, $size);
    return '';
}

// Catégorie affichée → clé de filtre (identique au JS du site statique)
function ce_cat_to_filter(string $cat): string {
    if (stripos($cat, 'tournoi') !== false)  return 'tournois';
    if (stripos($cat, 'scolaire') !== false) return 'scolaire';
    if (stripos($cat, 'vie du club') !== false || stripos($cat, 'animation') !== false) return 'club';
    return 'resultats';
}

// ══════════════════════════════════════════════════════════
// CARTE ACTUALITÉ — même markup que le site statique (buildCard)
// mais en vrai lien <a> crawlable.
// ══════════════════════════════════════════════════════════
// Cadrage de la photo d'une actualité (champs « Cadrage » et « Montrer la photo entière »)
// → même rendu que coverFond()/buildCard() du site statique.
function ce_actu_cadrage(int $post_id): array {
    $f   = function_exists('get_field');
    $pos = ($f ? get_field('cadrage_photo', $post_id) : '') ?: 'center';
    $ent = $f ? (bool) get_field('photo_entiere', $post_id) : false;
    $bg  = ($f ? get_field('bg_gradient', $post_id) : '') ?: 'linear-gradient(135deg,#1e3a5f,#0a1f38)';
    return [
        'pos'  => preg_match('/^[a-z0-9% ]+$/i', $pos) ? $pos : 'center',
        'fit'  => $ent ? 'contain' : 'cover',
        'fond' => $ent ? '#ffffff' : $bg,
    ];
}

// Résumé de carte : champ « Résumé », sinon extrait WP, sinon début du texte
function ce_actu_resume(WP_Post $post, int $mots = 22): string {
    $r = function_exists('get_field') ? (string) get_field('resume', $post->ID) : '';
    if ($r === '') $r = (string) $post->post_excerpt;
    if ($r === '') $r = wp_trim_words(wp_strip_all_tags($post->post_content), $mots, '…');
    return trim($r);
}

function ce_actu_card(WP_Post $post, bool $show_extrait = false): string {
    $cat     = (function_exists('get_field') ? get_field('categorie', $post->ID) : '') ?: 'Actualité';
    $emoji   = (function_exists('get_field') ? get_field('emoji', $post->ID) : '') ?: '♟';
    $badge   = (function_exists('get_field') ? get_field('badge', $post->ID) : '') ?: 'Actualité';
    $img_url = ce_actu_image_url($post->ID);
    $c       = ce_actu_cadrage($post->ID);

    $img_html = $img_url
        ? '<div class="actu-img" style="background:' . esc_attr($c['fond']) . '"><img class="actu-photo" src="' . esc_url($img_url) . '" alt="" loading="lazy" decoding="async" width="640" height="360" style="object-fit:' . esc_attr($c['fit']) . ';object-position:' . esc_attr($c['pos']) . '" onerror="this.remove()"></div>'
        : '<div class="actu-img" style="background:' . esc_attr($c['fond']) . '" role="img" aria-label="' . esc_attr($badge) . '"><span aria-hidden="true">' . esc_html($emoji) . '</span></div>';

    $resume       = ce_actu_resume($post);
    $extrait_html = $show_extrait ? '<p class="actu-extrait">' . esc_html($resume) . '</p>' : '';

    // Index de recherche plein texte (même logique que le site statique :
    // minuscules sans accents), lu par applyArchiveFilters() dans main.js.
    $search = remove_accents(mb_strtolower($post->post_title . ' ' . $cat . ' ' . $resume . ' ' . wp_strip_all_tags($post->post_content)));
    $search = mb_substr(preg_replace('/\s+/', ' ', $search), 0, 2000);

    return '<a class="actu-card" data-cat="' . esc_attr(ce_cat_to_filter($cat)) . '" data-search="' . esc_attr($search) . '" href="' . esc_url(get_permalink($post)) . '">'
        . $img_html
        . '<div class="actu-body">'
        . '<div class="actu-cat">' . esc_html($cat) . '</div>'
        . '<h3 class="actu-title">' . esc_html($post->post_title) . '</h3>'
        . $extrait_html
        . '<div class="actu-footer"><span class="actu-date">' . esc_html(get_the_date('j F Y', $post)) . '</span><span class="actu-lire">Lire</span></div>'
        . '</div></a>';
}

// Calendrier de la saison (Réglages CE › Calendrier, sinon dates par défaut, + HelloAsso)
function ce_calendrier(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    // Calendrier — PICO, Rapide du vendredi, autres événements (Réglages CE › Calendrier).
    // Une liste vide dans l'admin reprend les dates par défaut (calendrier-defaut.json,
    // généré depuis le site statique par build-wp-theme.js).
    $cal_defaut = [];
    $f = get_template_directory() . '/calendrier-defaut.json';
    if (is_readable($f)) $cal_defaut = json_decode((string) file_get_contents($f), true) ?: [];
    $cal_lire = function (string $champ, array $cles) {
        $out = [];
        if (function_exists('have_rows') && have_rows($champ, 'option')) {
            while (have_rows($champ, 'option')) {
                the_row();
                $ligne = [];
                foreach ($cles as $k) {
                    $v = get_sub_field($k);
                    $ligne[$k] = in_array($k, ['vedette', 'masquer'], true) ? (bool) $v : (is_string($v) ? trim($v) : '');
                }
                if (!empty($ligne['date'])) $out[] = $ligne;
            }
        }
        return $out;
    };
    $calendrier = [
        'pico'       => $cal_lire('cal_pico', ['date', 'heure', 'nom', 'lien']),
        'rapide'     => $cal_lire('cal_rapide', ['date', 'heure']),
        'evenements' => $cal_lire('cal_evenements', ['date', 'fin', 'heure', 'titre', 'desc', 'cat', 'lien', 'inscription', 'lieu', 'vedette', 'masquer']),
    ];
    foreach (['pico', 'rapide', 'evenements'] as $k) {
        if (!$calendrier[$k]) $calendrier[$k] = $cal_defaut[$k] ?? [];
    }
    // L'Open de Pâques de l'agenda prend toujours les dates de Réglages CE › Open de Pâques
    foreach ($calendrier['evenements'] as &$ce_ev) {
        if (($ce_ev['lien'] ?? '') === 'tournois/t-paques' && function_exists('ce_paques_debut') && ce_paques_debut()) {
            $ce_ev['date'] = date('Y-m-d', ce_paques_debut());
            $ce_ev['fin']  = ce_paques_fin() > ce_paques_debut() ? date('Y-m-d', ce_paques_fin()) : '';
        }
    }
    unset($ce_ev);
    // + événements publics lus sur HelloAsso (si activé dans l'onglet HelloAsso)
    $calendrier = ce_cal_fusion($calendrier, ce_ha_evenements());
    return $cache = $calendrier;

}

// Encart d'accueil : la liste « Événement à afficher » propose les événements à venir du calendrier
add_filter('acf/load_field/name=hero_evenement', function ($field) {
    $mois = ['janv.','févr.','mars','avr.','mai','juin','juil.','août','sept.','oct.','nov.','déc.'];
    $nomMois = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $auj = wp_date('Y-m-d');
    $fmt = function ($d) use ($mois) { $t = strtotime($d); return $t ? (int) date('j', $t) . ' ' . $mois[(int) date('n', $t) - 1] . ' ' . date('Y', $t) : $d; };
    $choix = ['' => 'Le prochain événement avec inscription ouverte (automatique)'];
    $cal = ce_calendrier();
    $lignes = [];
    foreach ($cal['pico'] ?? [] as $p) {
        if (empty($p['date']) || $p['date'] < $auj) continue;
        $m = $nomMois[(int) date('n', strtotime($p['date'])) - 1];
        $nom = !empty($p['nom']) ? $p['nom'] : 'PICO ' . (preg_match('/^[aeiouéèêâ]/u', $m) ? "d'" : 'de ') . $m;
        $lignes['p|' . $p['date']] = [$p['date'], $fmt($p['date']) . ' — ' . $nom . (empty($p['lien']) ? ' (sans lien d\'inscription)' : '')];
    }
    foreach ($cal['rapide'] ?? [] as $r) {
        if (empty($r['date']) || $r['date'] < $auj) continue;
        $lignes['r|' . $r['date']] = [$r['date'], $fmt($r['date']) . ' — ' . ((int) date('w', strtotime($r['date'])) === 5 ? 'Rapide du vendredi' : 'Open rapide') . ' (sans inscription)'];
    }
    foreach ($cal['evenements'] ?? [] as $e) {
        $fin = !empty($e['fin']) ? $e['fin'] : ($e['date'] ?? '');
        if (empty($e['date']) || $fin < $auj || !empty($e['masquer'])) continue;
        $lignes['e|' . $e['date'] . '|' . ($e['titre'] ?? '')] = [$e['date'], $fmt($e['date']) . ' — ' . ($e['titre'] ?? '') . (empty($e['inscription']) ? ' (sans lien d\'inscription)' : '')];
    }
    uasort($lignes, fn($a, $b) => strcmp($a[0], $b[0]));
    foreach ($lignes as $k => $v) $choix[$k] = $v[1];
    $field['choices'] = $choix;
    return $field;
});

// ══════════════════════════════════════════════════════════
// DONNÉES JS — injectées avant main.js (remplace les const du site statique)
// ══════════════════════════════════════════════════════════
function ce_site_data_js(): string {
    $json = fn($v) => wp_json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    // URLs des pages (utilisées par le shim de navigation)
    $urls = ['home' => home_url('/'), 'actualites' => home_url('/actualites/'), 'article' => home_url('/actualites/')];
    foreach (['club','activites','horaires','adhesion','contact','tournois','fij','partenaires','agenda','direct'] as $s) {
        $urls[$s] = home_url('/' . $s . '/');
    }

    // HelloAsso — le garde-fou haOpen() s'applique tant que les URLs sont vides ('#')
    $helloasso = [
        'adhesion' => ce_opt('ha_adhesion', '#'),
        'fij'      => ce_opt('ha_fij', '#'),
        'paques'   => ce_opt('ha_paques', '#'),
        'boutique' => ce_opt('ha_boutique', 'https://www.helloasso.com/associations/association-cannes-echecs/boutiques/polo-et-veste-cannes-echecs'),
    ];

    $calendrier = ce_calendrier();

    // FIJ
    $fij_inscrits = [];
    foreach (['a' => 'openA', 'b' => 'openB', 'c' => 'openC'] as $k => $key) {
        $fij_inscrits[$key] = [
            'url'      => ce_opt('fij_inscrits_' . $k . '_url', ''),
            'count'    => ce_fij_nb_inscrits(ce_opt('fij_inscrits_' . $k . '_url', '')) ?: ce_opt_int('fij_inscrits_' . $k . '_count', 0),
            'pairings' => ce_opt('fij_inscrits_' . $k . '_pairings', ''),
        ];
    }
    $rondes_defaults = [
        [1, '2027-02-22T16:30:00', 'Ronde 1 · Lun. 22 fév. à 16h30'],
        [2, '2027-02-23T09:00:00', 'Ronde 2 · Mar. 23 fév. à 9h00'],
        [3, '2027-02-23T16:00:00', 'Ronde 3 · Mar. 23 fév. à 16h00'],
        [4, '2027-02-24T15:00:00', 'Ronde 4 · Mer. 24 fév. à 15h00'],
        [5, '2027-02-25T09:00:00', 'Ronde 5 · Jeu. 25 fév. à 9h00'],
        [6, '2027-02-25T16:00:00', 'Ronde 6 · Jeu. 25 fév. à 16h00'],
        [7, '2027-02-26T15:00:00', 'Ronde 7 · Ven. 26 fév. à 15h00'],
        [8, '2027-02-27T15:00:00', 'Ronde 8 · Sam. 27 fév. à 15h00'],
        [9, '2027-02-28T10:00:00', 'Ronde 9 · Dim. 28 fév. à 10h00'],
        [10, '2027-02-28T16:30:00', 'Remise des prix · Dim. 28 fév. à 16h30'],
    ];
    $rondes = [];
    foreach ($rondes_defaults as [$n, $date, $label]) {
        $field = $n === 10 ? 'fij_remise' : 'fij_r' . $n;
        $rondes[] = [
            'n'     => $n,
            'date'  => ce_opt_date($field . '_date', $date),
            'label' => ce_opt($field . '_label', $label),
        ];
    }

    // Horaires — repeater ACF, sinon valeurs par défaut du site statique
    $horaires = [];
    if (function_exists('have_rows') && have_rows('horaires', 'option')) {
        while (have_rows('horaires', 'option')) {
            the_row();
            $horaires[] = [
                'jour'      => (string) get_sub_field('jour'),
                'h'         => (string) get_sub_field('horaires'),
                'detail'    => (string) get_sub_field('detail'),
                'ferme'     => (bool) get_sub_field('ferme'),
                'highlight' => (bool) get_sub_field('highlight'),
            ];
        }
    }
    if (!$horaires) $horaires = ce_horaires_defaut();

    // Équipe — repeater ACF (photo → URL), sinon valeurs par défaut
    $equipe = [];
    if (function_exists('have_rows') && have_rows('equipe', 'option')) {
        while (have_rows('equipe', 'option')) {
            the_row();
            $photo = get_sub_field('photo');
            $equipe[] = [
                'nom'    => (string) get_sub_field('nom'),
                'role'   => (string) get_sub_field('role'),
                'avatar' => is_array($photo) ? ($photo['sizes']['medium'] ?? $photo['url']) : '👤',
            ];
        }
    }
    if (!$equipe) {
        $eq = get_template_directory_uri() . '/assets/img/equipe/';
        $equipe = array_map(function ($m) use ($eq) { return ['nom' => $m['nom'], 'role' => $m['role'], 'avatar' => $eq . $m['fichier']]; }, ce_equipe_defaut());
    }

    // Widget héro — choisi dans WP admin (vide = auto selon la saison)
    $hero_mode = (string) ce_opt('hero_widget', '');
    if ($hero_mode === 'auto') $hero_mode = '';
    $hero_data = null;
    if ($hero_mode === 'evenement') {
        $hero_data = ['cle' => (string) ce_opt('hero_evenement', '')];
    }
    if ($hero_mode === 'actu') {
        $hero_data = [
            'label' => ce_opt('hero_actu_label', 'À la une'),
            'titre' => ce_opt('hero_actu_titre', ''),
            'desc'  => ce_opt('hero_actu_desc', ''),
            'date'  => ce_opt('hero_actu_date', ''),
            'cta'   => ce_opt('hero_actu_cta', 'Lire l\'article'),
            'lien'  => 'actualites',
        ];
    }

    return 'var CE_CLUB = ' . $json(['email' => ce_club_email(), 'tel' => ce_club_tel(), 'telLien' => ce_club_tel_lien()]) . ';'
         . 'var CE_URLS = ' . $json($urls) . ';'
        . 'var CE_HERO_MODE = ' . $json($hero_mode ?: null) . ';'
        . 'var CE_HERO_DATA = ' . $json($hero_data) . ';'
        . 'var CE_PICO_INSCRITS = ' . $json((function () { $p = function_exists('ce_pico_inscrits_semaine') ? ce_pico_inscrits_semaine() : null; return ($p && $p['n'] >= CE_PICO_SEUIL) ? $p : null; })()) . ';'
        . 'const SAISON = ' . $json(ce_saison()) . ';'
        . 'var FIJ_ANNEE = ' . ce_fij_annee() . ';'
        . 'var SAISON_AN2 = ' . ce_saison_an2() . ';'
        . 'var REPRISE_TXT = ' . $json(ce_reprise_txt()) . ';'
        . 'var CE_REPRISE = ' . $json(preg_match('/^(\d{4})(\d{2})(\d{2})$/', (string) ce_opt('reprise_cours', ''), $rp) ? "$rp[1]-$rp[2]-$rp[3]" : null) . ';'
        . 'var PRIX_MIN = ' . $json(ce_prix_min()) . ';'
        . 'var PAQUES_TXT = ' . $json(ce_paques_dates_txt()) . ';'
        . 'var PAQUES_ANNEE = ' . ce_paques_annee() . ';'
        . 'var PAQUES_OUVERT = ' . (ce_paques_ouvert() ? 'true' : 'false') . ';'
        . 'const HORAIRES = ' . $json($horaires) . ';'
        . 'const EQUIPE = ' . $json($equipe) . ';'
        . 'const HELLOASSO = ' . $json($helloasso) . ';'
        . 'const CALENDRIER = ' . $json($calendrier) . ';'
        . 'const FIJ_INSCRITS = ' . $json($fij_inscrits) . ';'
        . 'const FIJ_DATE = new Date(' . $json(ce_opt_date('fij_r1_date', '2027-02-22T16:30:00')) . ');'
        . 'const FIJ_OPEN = new Date(' . $json(ce_opt_date('fij_open_inscriptions', '2026-11-01T00:00:00')) . ');'
        . 'const FIJ_FIN = new Date(' . $json(ce_opt_date('fij_fin', '2027-02-28T19:00:00')) . ');'
        . 'const FIJ_RONDES = ' . $json($rondes) . '.map(function(r){return {n:r.n, date:new Date(r.date), label:r.label};});';
}

// ══════════════════════════════════════════════════════════
// SEO — metas description/OG/Twitter + JSON-LD par page
// ══════════════════════════════════════════════════════════
function ce_meta_tags() {
    $logo    = 'https://cannes-echecs.fr/logo-cannes-echecs.png';
    $desc    = 'Cannes Échecs, club d\'échecs en centre-ville de Cannes depuis 1985. Cours tous niveaux, compétitions FFE, tournois FIJ. Plus de 200 membres, 10× Champion de France Jeunes.';
    $og_type = 'website';
    // Image de partage par défaut (1200×630) ; les actualités utilisent leur propre photo
    $img     = get_template_directory_uri() . '/assets/img/image-lien-1200x630.jpg';
    $url     = home_url('/');

    if (is_singular('actualite')) {
        $p       = get_queried_object();
        $desc    = ce_seo_desc_article($p);
        $og_type = 'article';
        $img     = ce_actu_image_url($p->ID) ?: $img;
        $url     = get_permalink($p);
    } elseif (is_post_type_archive('actualite')) {
        $desc = 'Résultats, événements et vie du club : toutes les actualités de Cannes Échecs.';
        $url  = get_post_type_archive_link('actualite');
    } elseif (is_page()) {
        $url = get_permalink();
    }
    if ($seo = ce_seo_page()) $desc = $seo[1] ?: $desc;

    $title = wp_get_document_title();

    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    // Adresse officielle : une seule balise (celle de WordPress est retirée plus bas),
    // et seulement sur les pages dont on connaît l'adresse (pas sur les 404 ni la recherche).
    if (is_front_page() || is_singular() || is_post_type_archive('actualite')) {
        echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
    }
    echo '<meta property="og:type" content="' . esc_attr($og_type) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
    echo '<meta property="og:locale" content="fr_FR">' . "\n";
    echo '<meta property="og:site_name" content="Cannes Échecs">' . "\n";
    echo '<meta name="twitter:card" content="' . 'summary_large_image' . '">' . "\n";
    echo '<meta name="twitter:site" content="@CannesChessClub">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($img) . '">' . "\n";

    if (is_singular('actualite')) {
        echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c')) . '">' . "\n";
        // Données structurées « article d'actualité » (date, photo, éditeur) pour Google
        $ld_art = [
            '@context'      => 'https://schema.org',
            '@type'         => 'NewsArticle',
            'headline'      => wp_strip_all_tags(get_the_title()),
            'description'   => $desc,
            'image'         => [$img],
            'datePublished' => get_the_date('c'),
            'dateModified'  => get_the_modified_date('c'),
            'mainEntityOfPage' => $url,
            'author'        => ['@type' => 'Organization', 'name' => 'Cannes Échecs', 'url' => home_url('/')],
            'publisher'     => ['@type' => 'Organization', 'name' => 'Cannes Échecs', 'logo' => ['@type' => 'ImageObject', 'url' => $logo]],
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($ld_art, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }

    if (is_front_page()) {
        $ld = [
            '@context'    => 'https://schema.org',
            '@type'       => 'SportsClub',
            'name'        => 'Cannes Échecs',
            'description' => 'Club d\'échecs en centre-ville de Cannes depuis 1985. Cours tous niveaux, compétitions FFE, tournois FIJ.',
            'url'         => home_url('/'),
            'logo'        => $logo,
            'telephone'   => ce_club_tel_lien(),
            'email'       => ce_club_email(),
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => '3 Avenue du Petit Juas',
                'addressLocality' => 'Cannes',
                'postalCode'      => '06400',
                'addressCountry'  => 'FR',
            ],
            // Position exacte de la fiche Google Maps du club
            'geo'         => ['@type' => 'GeoCoordinates', 'latitude' => 43.5553674, 'longitude' => 7.015033],
            'hasMap'      => 'https://maps.google.com/?cid=3316013370213024653',
            'image'       => $img,
            'openingHoursSpecification' => [
                ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Thursday', 'Friday'], 'opens' => '13:30', 'closes' => '18:30'],
                ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Tuesday',   'opens' => '17:00', 'closes' => '19:00'],
                ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Wednesday', 'opens' => '13:30', 'closes' => '20:00'],
            ],
            'sameAs' => [
                ce_club_facebook(),
                'https://x.com/CannesChessClub',
                ce_club_instagram(),
            ],
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
add_action('wp_head', 'ce_meta_tags', 5);

// Calendrier : tant que la page n'a jamais été enregistrée, l'admin affiche les dates
// par défaut (celles que le site montre déjà), au lieu de listes vides.
foreach (['cal_pico' => 'pico', 'cal_rapide' => 'rapide', 'cal_evenements' => 'evenements'] as $ce_champ => $ce_cle) {
    add_filter('acf/load_value/name=' . $ce_champ, function ($value, $post_id, $field) use ($ce_champ, $ce_cle) {
        if (!empty($value) || $post_id !== 'options' || get_option('options_' . $ce_champ) !== false) return $value;
        $f = get_template_directory() . '/calendrier-defaut.json';
        $defaut = is_readable($f) ? (json_decode((string) file_get_contents($f), true) ?: []) : [];
        $cles = [];
        foreach ($field['sub_fields'] ?? [] as $sf) $cles[$sf['name']] = [$sf['key'], $sf['type']];
        $rows = [];
        foreach ($defaut[$ce_cle] ?? [] as $ligne) {
            $row = [];
            foreach ($cles as $nom => [$cle, $type]) {
                $v = $ligne[$nom] ?? '';
                if ($type === 'date_picker' && is_string($v)) $v = str_replace('-', '', $v);
                if ($type === 'true_false') $v = !empty($v) ? 1 : 0;
                $row[$cle] = $v;
            }
            $rows[] = $row;
        }
        return $rows ?: $value;
    }, 10, 3);
}

// Open de Pâques : tant que la page n'a jamais été enregistrée, l'admin montre les dates affichées par le site
foreach (['paques_debut' => '20270327', 'paques_fin' => '20270328'] as $ce_champ => $ce_def) {
    add_filter('acf/load_value/name=' . $ce_champ, function ($value, $post_id) use ($ce_champ, $ce_def) {
        if (!empty($value) || $post_id !== 'options' || get_option('options_' . $ce_champ) !== false) return $value;
        return $ce_def;
    }, 10, 2);
}

/** Équipe affichée quand Réglages CE › Infos club › Équipe est vide. */
function ce_equipe_defaut(): array {
    return [
        ['nom' => 'Joffrey',  'role' => 'Animateur',         'fichier' => 'joffrey.jpg'],
        ['nom' => 'Delphine', 'role' => 'Animatrice',        'fichier' => 'delphine.jpg'],
        ['nom' => 'Romuald',  'role' => 'Directeur sportif', 'fichier' => 'romuald_photostaff.jpg'],
        ['nom' => 'Marlies',  'role' => 'Coordinatrice',     'fichier' => 'marlies.jpg'],
    ];
}
/**
 * Met une image du thème dans la médiathèque (une seule fois) et renvoie son id :
 * ainsi les champs photo de l'admin peuvent l'afficher, et elle reste si l'on enregistre la page.
 */
function ce_media_du_theme(string $relatif): int {
    $fichier = basename($relatif);
    $id = ce_media_par_nom($fichier);
    if ($id) return $id;
    $src = get_template_directory() . '/' . $relatif;
    if (!is_readable($src)) return 0;
    $up = wp_upload_bits($fichier, null, (string) file_get_contents($src));
    if (!empty($up['error'])) return 0;
    $type = wp_check_filetype($up['file']);
    $id = wp_insert_attachment(['post_mime_type' => $type['type'], 'post_title' => pathinfo($fichier, PATHINFO_FILENAME), 'post_status' => 'inherit'], $up['file']);
    if (!$id || is_wp_error($id)) return 0;
    require_once ABSPATH . 'wp-admin/includes/image.php';
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $up['file']));
    return (int) $id;
}
/** Id de la médiathèque d'une image déjà téléversée, retrouvée par son nom de fichier (0 si absente). */
function ce_media_par_nom(string $fichier): int {
    global $wpdb;
    return (int) $wpdb->get_var($wpdb->prepare("SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND (meta_value = %s OR meta_value LIKE %s) ORDER BY post_id DESC LIMIT 1", $fichier, '%/' . $wpdb->esc_like($fichier)));
}

/** Horaires d'ouverture affichés quand Réglages CE › Infos club est vide. */
function ce_horaires_defaut(): array {
    return [
            ['jour' => 'Lundi',    'h' => '13h30–18h30', 'detail' => 'Parties libres, accès au club', 'ferme' => false, 'highlight' => false],
            ['jour' => 'Mardi',    'h' => '17h00–19h00', 'detail' => 'Cours jeunes uniquement', 'ferme' => false, 'highlight' => true],
            ['jour' => 'Mercredi', 'h' => '13h30–20h00', 'detail' => 'Pitchounets 13h30–14h30, jeunes 13h30–17h30, adultes débutants et parties libres 17h30–18h30, adultes confirmés 18h30–20h00', 'ferme' => false, 'highlight' => false],
            ['jour' => 'Jeudi',    'h' => '13h30–18h30', 'detail' => 'Parties libres, accès au club', 'ferme' => false, 'highlight' => false],
            ['jour' => 'Vendredi', 'h' => '13h30–18h30', 'detail' => 'Parties libres, Rapide du vendredi le soir', 'ferme' => false, 'highlight' => false],
            ['jour' => 'Samedi',   'h' => '', 'detail' => 'Fermé (sauf tournois PICO)', 'ferme' => true, 'highlight' => false],
            ['jour' => 'Dimanche', 'h' => '', 'detail' => 'Fermé (sauf tournois)', 'ferme' => true, 'highlight' => false],
    ];
}

// Listes de Réglages CE (formules, créneaux, horaires, bilan scolaire) : tant qu'elles n'ont jamais
// été enregistrées, l'admin affiche ce que le site montre déjà, au lieu de listes vides.
add_action('init', function () {
    $sources = [
        'formules'       => function () { return ce_rep_defaut('ce_formules'); },
        'creneaux'       => function () {
            return array_map(function ($c) {
                foreach (['horaire', 'precision'] as $k) {
                    $c[$k] = str_replace(['{cours_particuliers}', '{cours_particuliers_ext}'], [ce_cours_part('adh') . ' / h', ce_cours_part('ext')], (string) ($c[$k] ?? ''));
                }
                return $c;
            }, ce_rep_defaut('ce_creneaux'));
        },
        'scolaire_bilan' => function () { return ce_rep_defaut('ce_html_scolaire_bilan'); },
        'equipe'         => function () {
            return array_map(function ($m) { $m['photo'] = ce_media_du_theme('assets/img/equipe/' . $m['fichier']) ?: ''; return $m; }, ce_equipe_defaut());
        },
        'partenaires'    => function () {
            return array_map(function ($p) { $p['logo'] = ce_media_du_theme('assets/logos/' . $p['fichier']) ?: ''; return $p; }, ce_partenaires_defaut());
        },
        'horaires'       => function () {
            return array_map(function ($h) { $h['horaires'] = $h['h']; return $h; }, ce_horaires_defaut());
        },
    ];
    // Photos des cartes de l'accueil : l'admin montre la photo actuelle (mise dans la médiathèque au besoin)
    foreach (['cours', 'ecole', 'competition', 'fij'] as $k) {
        add_filter('acf/load_value/name=accueil_photo_' . $k, function ($value, $post_id) use ($k) {
            if (!empty($value) || $post_id !== 'options' || !is_admin() || get_option('options_accueil_photo_' . $k) !== false) return $value;
            return ce_media_du_theme('assets/img/accueil/accueil-' . $k . '.jpg') ?: $value;
        }, 10, 2);
    }
    foreach ($sources as $nom => $source) {
        add_filter('acf/load_value/name=' . $nom, function ($value, $post_id, $field) use ($nom, $source) {
            if (!empty($value) || $post_id !== 'options' || !is_admin() || get_option('options_' . $nom) !== false) return $value;
            $rows = [];
            foreach ($source() as $ligne) {
                $row = [];
                foreach ($field['sub_fields'] ?? [] as $sf) {
                    $v = $ligne[$sf['name']] ?? '';
                    if ($sf['type'] === 'true_false') $v = !empty($v) ? 1 : 0;
                    $row[$sf['key']] = $v;
                }
                $rows[] = $row;
            }
            return $rows ?: $value;
        }, 10, 3);
    }
});

/* ── Adresses (slugs) sans emoji ni symbole ─────────────────────────────
 * Un emoji dans le titre (« ♟️ CANNES ÉCHECS RECRUTE ! ») finissait dans l'adresse.
 * Facebook et d'autres applis « nettoient » l'emoji en partageant le lien, l'adresse
 * ne correspond plus et l'aperçu affichait « Page non trouvée ».
 * 1. Les nouvelles adresses ne gardent que lettres, chiffres et tirets.
 * 2. Une adresse cassée de ce type (déjà partagée) est redirigée vers le bon article.
 */
function ce_slug_propre($slug) {
    $slug = preg_replace('/%[89a-f][0-9a-f]/i', '', $slug);   // octets UTF-8 encodés non ASCII (emoji, symboles)
    $slug = preg_replace('/[^a-z0-9\-]+/', '', strtolower($slug));
    return trim(preg_replace('/-{2,}/', '-', $slug), '-');
}
add_filter('sanitize_title', function ($title, $raw, $context) {
    if ($context !== 'save' || $title === '') return $title;
    $propre = ce_slug_propre($title);
    return $propre !== '' ? $propre : $title;
}, 20, 3);

add_action('template_redirect', function () {
    if (!is_404()) return;
    $chemin = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($chemin === '') return;
    $parts = explode('/', $chemin);
    $dernier = rawurlencode(rawurldecode(end($parts)));       // forme encodée homogène
    $propre = ce_slug_propre($dernier);
    if ($propre === '' || $propre === strtolower(end($parts))) return;
    $post = get_page_by_path($propre, OBJECT, ['actualite', 'post', 'page']);
    if ($post && $post->post_status === 'publish') {
        wp_safe_redirect(get_permalink($post), 301);
        exit;
    }
});

// Ne pas exposer les identifiants de connexion : pas de comptes dans le sitemap,
// et les pages « auteur » (/author/xxx/, ?author=1) renvoient vers l'accueil.
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return 'users' === $name ? false : $provider;
}, 10, 2);
// Priorité 1 : avant redirect_canonical (qui enverrait ?author=1 vers /author/identifiant/).
add_action('template_redirect', function () {
    if (is_author() || isset($_GET['author'])) { wp_safe_redirect(home_url('/'), 301); exit; }
}, 1);
// Liste des comptes de l'API REST réservée aux personnes connectées (l'éditeur s'en sert).
add_filter('rest_endpoints', function ($endpoints) {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\\d]+)']);
    }
    return $endpoints;
});
