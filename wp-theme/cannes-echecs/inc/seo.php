<?php
/**
 * Référencement Google : titre et description de chaque page.
 *
 * Chaque page a un titre et une description proposés par défaut (ci-dessous).
 * Romuald et Marlies peuvent les remplacer sans code :
 *  - pages : Pages › (la page) › encadré « Google : titre et description » ;
 *  - accueil : Réglages CE › Infos du club › onglet « Google (accueil) » ;
 *  - articles : le champ « Résumé (cartes) » sert aussi de description Google.
 * Le texte par défaut s'affiche en gris dans les champs vides.
 */
if (!defined('ABSPATH')) exit;

/** Titres (≤ 60 signes) et descriptions (≤ 155 signes) par défaut, par page. */
function ce_seo_defauts(): array {
    $tel = function_exists('ce_club_tel') ? ce_club_tel() : '04 93 39 41 39';
    return [
        'accueil' => ["Cannes Échecs – Club d'échecs à Cannes depuis 1985",
            "Club d'échecs en centre-ville de Cannes : cours enfants dès 4 ans et adultes, compétitions FFE, tournois jeunes et Festival International des Jeux."],
        'club' => ["Le club : histoire, palmarès et équipe – Cannes Échecs",
            "Fondé en 1985, Cannes Échecs accueille débutants et joueurs classés en plein cœur de Cannes. Plus de 200 membres, dix titres de champion de France jeunes."],
        'activites' => ["Cours d'échecs à Cannes, enfants et adultes – Cannes Échecs",
            "Cours d'échecs pour les enfants dès 4 ans et pour les adultes, débutants à confirmés, stages pendant les vacances et échecs à l'école, à Cannes."],
        'horaires' => ["Horaires et tarifs – Cannes Échecs",
            "Horaires d'ouverture du club, 3 avenue du Petit Juas à Cannes, et tarifs de la saison : 7 formules d'adhésion, licence FFE incluse dans chacune."],
        'adhesion' => ["S'inscrire au club d'échecs – Cannes Échecs",
            "Inscription en ligne sur HelloAsso, confirmation immédiate. Pitchounets, école d'échecs, cours adultes, compétition, formule famille : choisissez la vôtre."],
        'tournois' => ["Tournois PICO, Rapide du vendredi, Open – Cannes Échecs",
            "PICO mensuel des jeunes, Rapide du vendredi ouvert à tous, Open de Pâques et classement Pico Elo : les tournois d'échecs organisés par le club à Cannes."],
        'fij' => ["FIJ : les tournois d'échecs du Festival des Jeux de Cannes",
            "Opens A, B et C du Festival International des Jeux, chaque février au Palais des Festivals de Cannes : programme, tarifs, inscrits et inscription en ligne."],
        'agenda' => ["Agenda des tournois, cours et stages – Cannes Échecs",
            "Tous les rendez-vous du club d'échecs de Cannes : PICO, Rapide du vendredi, stages, compétitions FFE. Abonnez-vous à l'agenda pour ne rien manquer."],
        'direct' => ["En direct : les Cannois en tournoi – Cannes Échecs",
            "Suivez en direct les joueurs de Cannes Échecs dans les tournois FFE : ronde en cours, adversaires et résultats, mis à jour automatiquement."],
        'partenaires' => ["Nos partenaires – Cannes Échecs",
            "Ville de Cannes, Fédération Française des Échecs, Département des Alpes-Maritimes… Ils soutiennent le club. Devenez vous aussi partenaire de Cannes Échecs."],
        'contact' => ["Contact et accès au club – Cannes Échecs",
            "Cannes Échecs, 3 avenue du Petit Juas, Cannes. Téléphone $tel, e-mail ou formulaire : une question sur les cours ou les tarifs ? Réponse sous 48 h."],
        'mentions-legales' => ["Mentions légales – Cannes Échecs",
            "Mentions légales du site de Cannes Échecs, club d'échecs de Cannes : éditeur, directrice de publication et hébergeur."],
        'confidentialite' => ["Confidentialité – Cannes Échecs",
            "Comment Cannes Échecs utilise et protège les données personnelles de ses adhérents et des visiteurs du site, et comment exercer vos droits."],
    ];
}

/** Clé de la page courante dans ce_seo_defauts(), ou ''. */
function ce_seo_cle(): string {
    if (is_front_page()) return 'accueil';
    if (is_page()) return (string) get_post_field('post_name', get_queried_object_id());
    return '';
}

/** [titre, description] de la page courante (champ rempli, sinon défaut), ou null. */
function ce_seo_page(): ?array {
    $cle = ce_seo_cle();
    $def = ce_seo_defauts()[$cle] ?? null;
    if ($cle === '') return null;
    if ($cle === 'accueil') {
        $t = function_exists('ce_opt') ? trim((string) ce_opt('seo_accueil_titre', '')) : '';
        $d = function_exists('ce_opt') ? trim((string) ce_opt('seo_accueil_description', '')) : '';
    } else {
        $id = get_queried_object_id();
        $t = function_exists('get_field') ? trim((string) get_field('seo_titre', $id)) : '';
        $d = function_exists('get_field') ? trim((string) get_field('seo_description', $id)) : '';
    }
    $t = $t !== '' ? $t : ($def[0] ?? '');
    $d = $d !== '' ? $d : ($def[1] ?? '');
    return ($t === '' && $d === '') ? null : [$t, $d];
}

// Titre de l'onglet et de Google : le titre complet choisi pour la page.
add_filter('pre_get_document_title', function ($titre) {
    $p = ce_seo_page();
    return ($p && $p[0] !== '') ? $p[0] : $titre;
});

/** Description d'un article : le résumé s'il existe, sinon le début du texte, sans emojis. */
function ce_seo_desc_article(WP_Post $p): string {
    $r = function_exists('get_field') ? trim((string) get_field('resume', $p->ID)) : '';
    $txt = $r !== '' ? $r : wp_strip_all_tags($p->post_content);
    $txt = preg_replace('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}\x{200D}]/u', '', $txt);
    $txt = trim(preg_replace('/\s+/u', ' ', $txt));
    if (mb_strlen($txt) > 155) {
        $txt = mb_substr($txt, 0, 154);
        $txt = preg_replace('/\s+\S*$/u', '', $txt) . '…';
    }
    return $txt;
}

// Champs vides : le texte par défaut s'affiche en gris (placeholder).
add_filter('acf/load_field/name=seo_titre', function ($f) {
    $id = isset($_GET['post']) ? (int) $_GET['post'] : 0;
    $d = ce_seo_defauts()[$id ? get_post_field('post_name', $id) : ''] ?? null;
    if ($d) $f['placeholder'] = $d[0];
    return $f;
});
add_filter('acf/load_field/name=seo_description', function ($f) {
    $id = isset($_GET['post']) ? (int) $_GET['post'] : 0;
    $d = ce_seo_defauts()[$id ? get_post_field('post_name', $id) : ''] ?? null;
    if ($d) $f['placeholder'] = $d[1];
    return $f;
});
add_filter('acf/load_field/name=seo_accueil_titre', function ($f) { $f['placeholder'] = ce_seo_defauts()['accueil'][0]; return $f; });
add_filter('acf/load_field/name=seo_accueil_description', function ($f) { $f['placeholder'] = ce_seo_defauts()['accueil'][1]; return $f; });

/**
 * Adresses des articles et des pages sans emojis ni signes bizarres.
 * WordPress fabrique l'adresse à partir du titre : « ♟️ CANNES ÉCHECS RECRUTE ! » donnait
 * /actualites/%e2%99%9f-cannes-echecs-recrute/. On ne garde que lettres sans accents, chiffres et tirets.
 */
function ce_slug_propre(string $slug): string {
    $s = rawurldecode($slug);
    $s = function_exists('remove_accents') ? remove_accents($s) : $s;
    $s = strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim(preg_replace('/-+/', '-', $s), '-');
}
add_filter('wp_insert_post_data', function ($data) {
    if (!in_array($data['post_type'], ['actualite', 'page', 'post'], true) || $data['post_name'] === '') return $data;
    $propre = ce_slug_propre($data['post_name']);
    if ($propre !== '' && $propre !== $data['post_name']) $data['post_name'] = $propre;
    return $data;
}, 20);
