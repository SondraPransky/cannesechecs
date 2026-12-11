<?php
/**
 * Admin simplifié pour le compte du club (Romuald et Marlies) + états du site
 * (saison, FIJ avant / pendant / terminé, menu FIJ caché entre deux éditions).
 *
 * Fichier écrit à la main (pas généré par build-wp-theme.js).
 */
if (!defined('ABSPATH')) exit;

// ══════════════════════════════════════════════════════════
// 1. SAISON ET FIJ — valeurs utilisées partout sur le site
// ══════════════════════════════════════════════════════════
function ce_saison(): string {
    return (string) ce_opt('saison', '2026–2027');
}
/** [2026, 2027] à partir de « 2026–2027 » (ou de la date du jour si le champ est mal saisi). */
function ce_saison_annees(): array {
    if (preg_match('/(\d{4})\D+(\d{4})/', ce_saison(), $m)) return [(int) $m[1], (int) $m[2]];
    $a = (int) wp_date('Y'); if ((int) wp_date('n') < 7) $a--;
    return [$a, $a + 1];
}
function ce_saison_an1(): int { return ce_saison_annees()[0]; }
function ce_saison_an2(): int { return ce_saison_annees()[1]; }
function ce_saison_prec(): string { [$a] = ce_saison_annees(); return ($a - 1) . '–' . $a; }

function ce_date_fr(int $t, bool $jour = true): string {
    $j = ['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'];
    $m = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $s = ($jour ? $j[(int) date('w', $t)] . ' ' : '') . (int) date('j', $t) . ($jour && (int) date('j', $t) === 1 ? 'er' : '') . ' ' . $m[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
    return $jour ? ucfirst($s) : $s;
}
/** « Mercredi 9 septembre 2026 » : reprise des cours (Réglages CE › Nouvelle saison). */
function ce_reprise_txt(): string {
    $d = (string) ce_opt('reprise_cours', '');
    $t = $d ? strtotime($d) : false;
    return $t ? ce_date_fr($t) : 'Début septembre ' . ce_saison_an1();
}

function ce_fij_fin_ts(): int {
    $t = strtotime(str_replace('T', ' ', ce_opt_date('fij_fin', '2027-02-28T19:00:00')));
    return $t ?: strtotime('2027-02-28 19:00:00');
}
function ce_fij_debut_ts(): int {
    $t = strtotime(str_replace('T', ' ', ce_opt_date('fij_r1_date', '2027-02-22T16:30:00')));
    return $t ?: ce_fij_fin_ts() - 6 * DAY_IN_SECONDS;
}
function ce_fij_annee(): int { return (int) date('Y', ce_fij_fin_ts()); }
/** « du 22 au 28 février 2027 » */
function ce_fij_dates_txt(): string {
    $d = ce_fij_debut_ts(); $f = ce_fij_fin_ts();
    $m = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $debut = (int) date('j', $d) . (date('n', $d) !== date('n', $f) ? ' ' . $m[(int) date('n', $d) - 1] : '');
    return 'du ' . $debut . ' au ' . (int) date('j', $f) . ' ' . $m[(int) date('n', $f) - 1] . ' ' . date('Y', $f);
}
/** « 22 – 28 février 2027 » (billet de l'accueil) */
function ce_fij_dates_court(): string {
    $d = ce_fij_debut_ts(); $f = ce_fij_fin_ts();
    $m = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    return (int) date('j', $d) . (date('n', $d) !== date('n', $f) ? ' ' . $m[(int) date('n', $d) - 1] : '') . ' – ' . (int) date('j', $f) . ' ' . $m[(int) date('n', $f) - 1] . ' ' . date('Y', $f);
}
/** Limites des 3 tarifs FIJ : 1er janvier, 1er jour du tournoi, lendemain de la fin. */
function ce_fij_tarif_date(int $n): string {
    if ($n === 1) return ce_fij_annee() . '-01-01T00:00:00';
    if ($n === 2) return date('Y-m-d', ce_fij_debut_ts()) . 'T00:00:00';
    return date('Y-m-d', ce_fij_fin_ts() + DAY_IN_SECONDS) . 'T00:00:00';
}
/** Le FIJ reste dans le menu jusqu'à 2 semaines après la fin, puis revient dès que les dates de l'édition suivante sont saisies. */
function ce_fij_visible(): bool {
    return time() <= ce_fij_fin_ts() + 14 * DAY_IN_SECONDS;
}
/** Bloc « FIJ terminé » : podiums + liens saisis dans Réglages CE › FIJ › Bilan. */
function ce_fij_bilan_html(): string {
    $h = '';
    foreach (['a' => 'Open A', 'b' => 'Open B', 'c' => 'Open C'] as $k => $nom) {
        $p = array_filter([ce_opt("fij_podium_{$k}_1", ''), ce_opt("fij_podium_{$k}_2", ''), ce_opt("fij_podium_{$k}_3", '')]);
        if (!$p) continue;
        $h .= '<div style="text-align:left;margin:10px 0 0;font-size:13px;color:rgba(255,255,255,.8);line-height:1.6"><strong style="color:var(--gold-pale)">' . esc_html($nom) . '</strong><br>';
        foreach (array_values($p) as $i => $n) $h .= ['🥇', '🥈', '🥉'][$i] . ' ' . esc_html($n) . '<br>';
        $h .= '</div>';
    }
    $liens = '';
    if ($u = ce_opt('fij_bilan_article', '')) $liens .= '<a class="btn btn-gold btn-sm" style="margin:14px 6px 0 0" href="' . esc_url($u) . '">Lire le bilan</a>';
    if ($u = ce_opt('fij_bilan_photos', '')) $liens .= '<a class="btn btn-outline-white btn-sm" style="margin-top:14px" href="' . esc_url($u) . '" target="_blank" rel="noopener">Voir les photos</a>';
    if (!$h && !$liens) return 'Merci à tous les participants.<br>Rendez-vous pour le FIJ ' . (ce_fij_annee() + 1) . ' !';
    return 'Merci à tous les participants !' . $h . $liens;
}

// ══════════════════════════════════════════════════════════
// 2. COMPTE DU CLUB — rôle « Gestion du club », menu réduit
// ══════════════════════════════════════════════════════════
const CE_ROLE_CLUB = 'gestion_club';
add_action('init', function () {
    if ((int) get_option('ce_role_club_v') === 2) return;
    remove_role(CE_ROLE_CLUB);
    add_role(CE_ROLE_CLUB, 'Gestion du club', [
        'read' => true, 'upload_files' => true,
        'edit_posts' => true, 'edit_others_posts' => true, 'edit_published_posts' => true, 'publish_posts' => true,
        'delete_posts' => true, 'delete_others_posts' => true, 'delete_published_posts' => true, 'edit_private_posts' => true, 'read_private_posts' => true,
    ]);
    update_option('ce_role_club_v', 2);
});
function ce_est_compte_club(): bool {
    return is_user_logged_in() && !current_user_can('manage_options');
}
add_action('admin_menu', function () {
    if (!ce_est_compte_club()) return;
    foreach (['edit.php', 'edit-comments.php', 'tools.php', 'edit.php?post_type=page'] as $m) remove_menu_page($m);
}, 999);
// Pas d'accès direct aux écrans masqués
add_action('current_screen', function ($s) {
    if (!ce_est_compte_club()) return;
    if (in_array($s->id, ['edit-post', 'post', 'edit-comments', 'tools'], true) && ($s->post_type ?? '') !== 'actualite') {
        wp_safe_redirect(admin_url()); exit;
    }
});
// Barre du haut épurée
add_action('admin_bar_menu', function ($bar) {
    foreach (['wp-logo', 'comments', 'new-post', 'new-page', 'new-media', 'customize', 'updates', 'search'] as $n) $bar->remove_node($n);
}, 999);

// ══════════════════════════════════════════════════════════
// 3. ACCUEIL DE L'ADMIN — « Que voulez-vous faire ? »
// ══════════════════════════════════════════════════════════
add_action('wp_dashboard_setup', function () {
    remove_action('welcome_panel', 'wp_welcome_panel');
    global $wp_meta_boxes;
    $wp_meta_boxes['dashboard'] = [];
    wp_add_dashboard_widget('ce_accueil_club', 'Que voulez-vous faire ?', 'ce_accueil_club');
}, 999);
add_filter('get_user_option_screen_layout_dashboard', fn() => 1);
add_action('admin_head-index.php', function () {
    echo '<style>#welcome-panel,#dashboard-widgets .postbox-container:not(#postbox-container-1){display:none}#dashboard-widgets #postbox-container-1{width:100%!important}#ce_accueil_club .postbox-header{display:none}#ce_accueil_club .inside{margin:0;padding:24px 26px 26px}'
        . '.ce-etat{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 22px}.ce-etat span{background:#f0ede6;border-radius:999px;padding:6px 12px;font-size:13px;color:#1E3A5F}.ce-etat b{font-weight:600}'
        . '.ce-actions{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:12px}'
        . '.ce-action{display:block;text-decoration:none;background:#fff;border:1px solid #e5e0d8;border-radius:12px;padding:16px 18px;color:#1E3A5F;transition:border-color .15s,box-shadow .15s}'
        . '.ce-action:hover,.ce-action:focus{border-color:#C9A84C;box-shadow:0 4px 14px rgba(30,58,95,.08);color:#1E3A5F}'
        . '.ce-action .t{display:block;font-size:15px;font-weight:600;margin-bottom:4px}.ce-action .d{display:block;font-size:13px;color:#5b5968;line-height:1.45}'
        . '.ce-action.or{background:#1E3A5F;border-color:#1E3A5F;color:#fff}.ce-action.or .d{color:rgba(255,255,255,.75)}.ce-action.or:hover{color:#fff}'
        . '.ce-aide{margin:22px 0 0;font-size:13px;color:#5b5968}'
        . '.ce-rappel{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;background:#fbf4e0;border:1px solid #C9A84C;border-radius:12px;padding:14px 18px;margin:0 0 14px;font-size:14px;color:#1E3A5F;font-weight:600}'
        . '#ce_accueil_club .inside{position:relative}.ce-mode{position:absolute;top:24px;right:26px;font-size:13px;text-decoration:none}</style>';
});
function ce_accueil_club() {
    $now = time(); $fin = ce_fij_fin_ts(); $deb = ce_fij_debut_ts();
    $fij = $now < $deb ? 'à venir (' . ce_fij_dates_txt() . ')' : ($now <= $fin ? 'en cours' : 'terminé' . (ce_fij_visible() ? '' : ', caché du menu'));
    $encart = (string) ce_opt('hero_widget', 'auto');
    $noms = ['auto' => 'Auto', '' => 'Auto', 'fij' => 'FIJ', 'rentree' => 'Rentrée', 'pico' => 'PICO', 'evenement' => 'Événement du calendrier', 'paques' => 'Open de Pâques', 'qualification' => 'Qualifications', 'actu' => 'Actualité à la une'];
    $a = fn($url, $t, $d, $cls = '') => '<a class="ce-action ' . $cls . '" href="' . esc_url($url) . '"><span class="t">' . esc_html($t) . '</span><span class="d">' . esc_html($d) . '</span></a>';
    foreach (ce_rappels() as [$texte, $url, $bouton]) {
        echo '<div class="ce-rappel"><span>' . esc_html($texte) . '</span><a class="button button-primary" href="' . esc_url($url) . '">' . esc_html($bouton) . '</a></div>';
    }
    echo '<a class="ce-mode" href="' . esc_url(admin_url('index.php?page=ce-mode-emploi')) . '">📖 Mode d\'emploi</a>';
    echo '<div class="ce-etat"><span>Saison <b>' . esc_html(ce_saison()) . '</b></span><span>FIJ ' . ce_fij_annee() . ' : <b>' . esc_html($fij) . '</b></span><span>Encart d\'accueil : <b>' . esc_html($noms[$encart] ?? $encart) . '</b></span></div>';
    echo '<div class="ce-actions">'
        . $a(admin_url('post-new.php?post_type=actualite'), '📰 Publier une actualité', 'Un résultat, un événement, une photo : titre, texte, photo, puis « Publier ».', 'or')
        . $a(admin_url('admin.php?page=encart-accueil'), '🏠 Changer l\'encart d\'accueil', 'Ce qui s\'affiche sous la vidéo : Auto, un PICO, un stage, une actualité…')
        . $a(admin_url('admin.php?page=calendrier'), '📅 Calendrier', 'Ajouter ou modifier une date : PICO, Rapide, stage, championnat…')
        . $a(admin_url('admin.php?page=suivi-tournoi'), '♟ Suivi des joueurs en tournoi', 'Ajouter un joueur, masquer un tournoi, voir l\'état du suivi.')
        . $a(admin_url('admin.php?page=classement-pico-outil'), '🏆 Classement Pico', 'Calculer et publier le classement après chaque PICO.')
        . $a(admin_url('admin.php?page=reglages-fij'), '★ FIJ ' . ce_fij_annee(), 'Dates, nombre d\'inscrits, dotation, et le bilan une fois le festival terminé.')
        . $a(admin_url('admin.php?page=nouvelle-saison'), '🍂 Nouvelle saison', 'À faire chaque été : saison, date de reprise des cours, liste des choses à vérifier.')
        . $a(admin_url('admin.php?page=infos-club'), '🏛 Infos du club', 'Horaires des cours, équipe et photos.')
        . $a(admin_url('upload.php'), '🖼 Photos et fichiers', 'Toutes les images envoyées sur le site.')
        . '</div>'
        . '<p class="ce-aide">Le site change tout seul selon la date (encart d\'accueil, compte à rebours du FIJ, PICO passés, stages). Ces pages servent seulement à mettre à jour les informations.</p>';
}

// ══════════════════════════════════════════════════════════
// 4. PAGE « NOUVELLE SAISON » — bouton de préparation
// ══════════════════════════════════════════════════════════
add_action('acf/init', function () {
    if (!function_exists('acf_add_options_sub_page')) return;
    acf_add_options_sub_page(['page_title' => 'Tarifs et cours',  'menu_title' => '💶 Tarifs et cours', 'menu_slug' => 'tarifs-cours',    'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Open de Pâques',   'menu_title' => '🐣 Open de Pâques',  'menu_slug' => 'open-paques',     'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Partenaires',      'menu_title' => '🤝 Partenaires',     'menu_slug' => 'partenaires-ce',  'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Scolaire',         'menu_title' => '🏫 Scolaire',        'menu_slug' => 'scolaire',        'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Textes des pages', 'menu_title' => '📝 Textes des pages', 'menu_slug' => 'textes-pages',  'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
    acf_add_options_sub_page(['page_title' => 'Nouvelle saison',  'menu_title' => '🍂 Nouvelle saison', 'menu_slug' => 'nouvelle-saison', 'parent_slug' => 'reglages-ce', 'capability' => 'edit_posts']);
}, 20);
add_action('acf/input/admin_footer', function () {
    $s = get_current_screen();
    if (!$s || strpos($s->id, 'nouvelle-saison') === false) return; ?>
<script>
(function () {
  var champ = document.querySelector('[data-name="saison"] input');
  var btn = document.getElementById('ce-saison-suivante');
  if (!champ || !btn) return;
  btn.addEventListener('click', function (e) {
    e.preventDefault();
    var m = champ.value.match(/(\d{4})\D+(\d{4})/);
    if (!m) return;
    champ.value = (+m[1] + 1) + '–' + (+m[2] + 1);
    btn.textContent = 'Saison ' + champ.value + ' préparée : choisissez la date de reprise, puis « Mettre à jour »';
    btn.disabled = true;
    var d = document.querySelector('[data-name="reprise_cours"] input.input');
    if (d) { d.value = ''; d.focus(); }
  });
})();
</script>
<?php });

// ══════════════════════════════════════════════════════════
// 5. RAPPELS (accueil de l'admin)
// ══════════════════════════════════════════════════════════
/** [texte, lien, bouton] des choses à faire maintenant. */
function ce_rappels(): array {
    $r = []; $now = time(); $y = (int) wp_date('Y'); $m = (int) wp_date('n'); $j = (int) wp_date('j');
    // Nouvelle saison : à partir du 15 juin, tant que la saison n'a pas été changée
    if (($m > 6 || ($m === 6 && $j >= 15)) && ce_saison_an1() < $y) {
        $r[] = ['C\'est bientôt la rentrée : préparez la saison ' . $y . '–' . ($y + 1) . '.', admin_url('admin.php?page=nouvelle-saison'), 'Préparer la saison'];
    }
    $fin = ce_fij_fin_ts();
    // Bilan du FIJ : dès la fin, jusqu'à ce qu'un podium soit saisi (un mois au plus)
    $podium = ce_opt('fij_podium_a_1', '') || ce_opt('fij_podium_b_1', '') || ce_opt('fij_podium_c_1', '');
    if ($now > $fin && $now < $fin + 30 * DAY_IN_SECONDS && !$podium) {
        $r[] = ['Le FIJ ' . ce_fij_annee() . ' est terminé : ajoutez le podium et les liens.', admin_url('admin.php?page=reglages-fij'), 'Remplir le bilan'];
    }
    // Dates du FIJ suivant : à partir du 1er septembre, tant que ce sont celles du FIJ passé
    if ($now > $fin && ($m >= 9 || $y > (int) date('Y', $fin))) {
        $r[] = ['Saisissez les dates du FIJ ' . (ce_fij_annee() + 1) . ' pour le remettre dans le menu du site.', admin_url('admin.php?page=reglages-fij'), 'Saisir les dates'];
    }
    return $r;
}

// ══════════════════════════════════════════════════════════
// 6. MODE D'EMPLOI (page d'aide imprimable dans l'admin)
// ══════════════════════════════════════════════════════════
add_action('admin_menu', function () {
    add_dashboard_page('Mode d\'emploi du site', '📖 Mode d\'emploi', 'edit_posts', 'ce-mode-emploi', 'ce_mode_emploi');
});
function ce_mode_emploi() {
    $u = fn($p) => esc_url(admin_url($p));
    $fiches = [
        ['📰 Publier une actualité', [
            'Menu <b>Actualités › Ajouter une actualité</b>.',
            'Écrivez le <b>titre</b> et le texte.',
            'À droite, choisissez la <b>catégorie</b>, un <b>résumé</b> d\'une phrase (affiché sur la carte) et la <b>photo principale</b>. Le <b>badge</b> (« 2e U12 », « Champion ») est facultatif.',
            'Cliquez sur <b>Publier</b>. L\'actualité apparaît tout de suite sur le site.',
        ], $u('post-new.php?post_type=actualite')],
        ['🏠 Changer l\'encart sous la vidéo', [
            'Menu <b>Réglages CE › Encart d\'accueil</b>.',
            'Laissez sur <b>🔄 Auto</b> la plupart du temps : l\'encart suit la période (rentrée, FIJ, PICO de la semaine, Pâques…).',
            'Pour annoncer un événement précis, choisissez <b>Événement du calendrier</b> puis l\'événement. Après sa date, l\'encart repasse tout seul en Auto.',
            'Cliquez sur <b>Mettre à jour</b>.',
        ], $u('admin.php?page=encart-accueil')],
        ['📅 Ajouter un PICO ou un événement', [
            'Menu <b>Réglages CE › Calendrier</b>.',
            'Onglet PICO : ajoutez une ligne avec la <b>date</b> et le <b>lien HelloAsso</b> (s\'il n\'existe pas encore, laissez vide : le site affiche « Inscriptions à venir »).',
            'Onglet Événements : stages, championnats, sorties… avec date, heure, lieu et lien d\'inscription.',
            'Cliquez sur <b>Mettre à jour</b>. L\'agenda, la page Tournois et l\'encart se mettent à jour seuls ; un événement passé s\'affiche « Terminé ».',
        ], $u('admin.php?page=calendrier')],
        ['♟ Suivre un joueur en tournoi', [
            'Menu <b>Suivi tournoi › Joueurs</b> : tapez le nom ou le code FFE du joueur, puis <b>Ajouter</b>.',
            'Ses tournois apparaissent sur la page « En direct » du site après la prochaine mise à jour (toutes les quelques heures).',
            'Un tournoi à ne pas montrer ? Onglet <b>Suivi</b>, bouton <b>Masquer</b> sur la ligne. On le réaffiche dans <b>Tournois masqués</b>.',
        ], $u('admin.php?page=suivi-tournoi')],
        ['🏆 Publier le classement Pico', [
            'Après chaque PICO, menu <b>Classement Pico › Calculer le classement</b>.',
            'Déposez les grilles du tournoi (fichiers FFE), vérifiez le classement, puis cliquez sur <b>Publier sur le site</b>.',
        ], $u('admin.php?page=classement-pico-outil')],
        ['🍂 Passer à la nouvelle saison (en juillet)', [
            'Un bandeau doré vous le rappelle sur l\'accueil de l\'admin à partir du 15 juin.',
            'Menu <b>Réglages CE › Nouvelle saison</b> : bouton <b>Préparer la saison suivante</b>, choisissez la <b>date de reprise des cours</b>, puis <b>Mettre à jour</b>. Toutes les années du site suivent.',
            'Suivez ensuite la liste de la page : lien d\'adhésion HelloAsso, tarifs et créneaux, PICO de la saison, bilan scolaire, dates de l\'Open de Pâques.',
        ], $u('admin.php?page=nouvelle-saison')],
        ['★ Le FIJ, avant et après', [
            'Menu <b>Réglages CE › FIJ</b> : dates des rondes, nombre d\'inscrits et liens vers les listes, tarifs.',
            'Après le festival, onglet <b>Bilan</b> : le podium des Opens A, B, C et les liens vers l\'article et les photos. La page FIJ affiche « FIJ terminé » avec ce bilan.',
            'Deux semaines après, le FIJ disparaît du menu ; il revient dès que vous saisissez les dates de l\'édition suivante (un rappel s\'affiche à partir du 1er septembre).',
        ], $u('admin.php?page=reglages-fij')],
    ];
    echo '<div class="wrap ce-guide"><h1>📖 Mode d\'emploi du site</h1>'
        . '<p class="ce-guide-intro">Le site change tout seul selon la date. Ces fiches servent à mettre à jour les informations. <button type="button" class="button" onclick="window.print()">Imprimer</button></p>';
    foreach ($fiches as [$t, $etapes, $lien]) {
        echo '<section class="ce-fiche"><h2>' . esc_html($t) . '</h2><ol>';
        foreach ($etapes as $e) echo '<li>' . wp_kses($e, ['b' => []]) . '</li>';
        echo '</ol><p class="ce-fiche-lien"><a href="' . $lien . '">Ouvrir cette page →</a></p></section>';
    }
    echo '<p class="ce-guide-intro">Un doute, une erreur ? Rien n\'est grave : tout se corrige en revenant sur la même page. Les actualités supprimées restent 30 jours dans la corbeille.</p></div>';
    echo '<style>.ce-guide{max-width:820px}.ce-guide-intro{font-size:14px;color:#3c434a}.ce-fiche{background:#fff;border:1px solid #e5e0d8;border-radius:12px;padding:6px 24px 14px;margin:16px 0;break-inside:avoid}.ce-fiche h2{color:#1E3A5F;font-size:18px}.ce-fiche li{font-size:14px;line-height:1.6;margin-bottom:6px}.ce-fiche-lien{margin:4px 0 0}'
        . '@media print{#adminmenumain,#wpadminbar,#wpfooter,.ce-fiche-lien,.ce-guide-intro .button,.notice{display:none!important}#wpcontent{margin-left:0!important}.ce-fiche{border-color:#999}}</style>';
}

/**
 * Nombre d'inscrits d'un Open du FIJ, compté sur la liste FFE (lien « Joueurs » de la fiche du tournoi).
 * Relu toutes les 3 h ; si la FFE ne répond pas, 0 (le nombre saisi à la main prend alors le relais), réessai dans 1 h.
 */
function ce_fij_nb_inscrits(string $url): int {
    if ($url === '' || stripos($url, 'echecs.asso.fr') === false) return 0;
    $cle = 'ce_fij_insc_' . md5($url);
    $n = get_transient($cle);
    if ($n !== false) return (int) $n;
    $r = wp_remote_get($url, ['timeout' => 5]);
    if (is_wp_error($r) || (int) wp_remote_retrieve_response_code($r) !== 200) {
        set_transient($cle, 0, HOUR_IN_SECONDS);
        return 0;
    }
    $n = (int) preg_match_all('/<tr class="?papi_liste_[cf]"?>/i', (string) wp_remote_retrieve_body($r));
    set_transient($cle, $n, 3 * HOUR_IN_SECONDS);
    return $n;
}

// Menu Réglages CE rangé par usage : contenu du quotidien d'abord, réglages techniques à la fin
add_action('admin_menu', function () {
    global $submenu;
    // Avec « redirect », ACF range les sous-pages sous le slug de la première : on cherche le bon groupe.
    $parent = null;
    foreach ((array) $submenu as $cle => $items) {
        foreach ((array) $items as $it) { if (($it[2] ?? '') === 'textes-pages') { $parent = $cle; break 2; } }
    }
    if ($parent === null) return;
    $ordre = ['reglages-ce', 'encart-accueil', 'calendrier', 'textes-pages', 'tarifs-cours', 'infos-club',
              'reglages-fij', 'open-paques', 'scolaire', 'partenaires-ce', 'liens-helloasso', 'nouvelle-saison'];
    usort($submenu[$parent], function ($x, $y) use ($ordre) {
        $i = array_search($x[2], $ordre, true); $j = array_search($y[2], $ordre, true);
        return ($i === false ? 99 : $i) <=> ($j === false ? 99 : $j);
    });
}, 999);

// Textes des pages : signaler les modifications enregistrées dont le texte d'origine n'existe plus
// (page refaite depuis) — sinon elles disparaîtraient sans prévenir.
add_action('admin_notices', function () {
    if (($_GET['page'] ?? '') !== 'textes-pages') return;
    $f = get_template_directory() . '/inc/textes-defaut.php';
    if (!is_readable($f)) return;
    $def = (array) include $f;
    global $wpdb;
    $orph = [];
    foreach ((array) $wpdb->get_results("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'options\\_txt\\_%'") as $r) {
        $k = substr($r->option_name, 12);
        if (!isset($def[$k]) && trim((string) $r->option_value) !== '') $orph[] = $r->option_value;
    }
    if (!$orph) return;
    echo '<div class="notice notice-warning"><p><strong>' . count($orph) . ' texte(s) modifié(s) ne sont plus affichés</strong> : la page a changé depuis. '
        . 'Recopiez-les dans le bon champ si besoin :</p><ul style="list-style:disc;margin-left:20px">';
    foreach (array_slice($orph, 0, 20) as $t) echo '<li>' . esc_html(wp_trim_words($t, 30)) . '</li>';
    echo '</ul></div>';
});
