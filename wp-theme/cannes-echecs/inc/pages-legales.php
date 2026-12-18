<?php
/**
 * Pages « Mentions légales » et « Confidentialité ».
 * Créées une seule fois (si elles n'existent pas) avec un texte de départ, puis modifiables
 * par les bénévoles dans Pages › Modifier. Le thème ne réécrit jamais une page existante.
 * Affichage : page.php. Liens : bas de page (footer.php).
 */
if (!defined('ABSPATH')) exit;

function ce_bloc_titre(string $t): string {
    return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $t . "</h2>\n<!-- /wp:heading -->\n\n";
}
function ce_bloc_para(string $t): string {
    return "<!-- wp:paragraph -->\n<p>" . $t . "</p>\n<!-- /wp:paragraph -->\n\n";
}
function ce_bloc_liste(array $items): string {
    $h = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
    foreach ($items as $i) $h .= "<!-- wp:list-item -->\n<li>" . $i . "</li>\n<!-- /wp:list-item -->";
    return $h . "</ul>\n<!-- /wp:list -->\n\n";
}

function ce_contenu_mentions(): string {
    $mail = '<a href="mailto:info@cannes-echecs.fr">info@cannes-echecs.fr</a>';
    return ce_bloc_titre('Éditeur du site')
        . ce_bloc_para('Association Cannes Échecs, association loi 1901<br>3 avenue du Petit Juas, 06400 Cannes<br>Téléphone : 04 93 39 41 39<br>E-mail : ' . $mail)
        . ce_bloc_titre('Directrice de la publication')
        . ce_bloc_para('Mathilde Choisy, présidente de l\'association.')
        . ce_bloc_titre('Hébergement')
        . ce_bloc_para('o2switch<br>Chemin des Pardiaux, 63000 Clermont-Ferrand, France<br>Téléphone : 04 44 44 60 40<br>Site : <a href="https://www.o2switch.fr">www.o2switch.fr</a>')
        . ce_bloc_titre('Textes et photos')
        . ce_bloc_para('Les textes, photos et logos de ce site appartiennent à l\'association Cannes Échecs ou à leurs auteurs. Merci de nous demander l\'autorisation avant de les reprendre.')
        . ce_bloc_para('Les photos sont prises pendant les activités du club. Si vous figurez sur une photo et souhaitez qu\'elle soit retirée, écrivez-nous à ' . $mail . ' : nous la retirons rapidement.')
        . ce_bloc_titre('Liens vers d\'autres sites')
        . ce_bloc_para('Le site renvoie vers d\'autres sites (HelloAsso pour les inscriptions, Fédération Française des Échecs, chess-results…). Nous ne sommes pas responsables de leur contenu.');
}

function ce_contenu_confidentialite(): string {
    $mail = '<a href="mailto:info@cannes-echecs.fr">info@cannes-echecs.fr</a>';
    return ce_bloc_titre('Qui est responsable de vos données ?')
        . ce_bloc_para('L\'association Cannes Échecs, 3 avenue du Petit Juas, 06400 Cannes. Pour toute question : ' . $mail . '.')
        . ce_bloc_titre('Le formulaire de contact')
        . ce_bloc_para('Quand vous nous écrivez avec le formulaire de la page Contact, votre nom, votre adresse e-mail, le sujet et votre message nous sont transmis par e-mail grâce à FormSubmit, un service extérieur au club. Nous les utilisons uniquement pour vous répondre, avec votre accord (la case à cocher du formulaire). Ils ne sont ni vendus ni utilisés pour de la publicité.')
        . ce_bloc_titre('Adhésions, licences et inscriptions')
        . ce_bloc_para('Les adhésions, inscriptions aux tournois et stages, et les paiements se font sur HelloAsso, qui applique sa propre politique de confidentialité. Le club reçoit les informations nécessaires à l\'adhésion et à la licence : nom, prénom, date de naissance, coordonnées. Celles-ci sont transmises à la Fédération Française des Échecs pour établir la licence.')
        . ce_bloc_titre('Les mails du club')
        . ce_bloc_para('Le club tient un fichier de ses membres et contacts, rangé dans l\'espace Google Workspace de l\'association. Il sert à envoyer la lettre d\'information aux adhérents de la saison et des rappels pratiques aux personnes inscrites à une activité (PICO, stages, tournois). Vous pouvez demander à ne plus recevoir ces mails à tout moment en écrivant à ' . $mail . '.')
        . ce_bloc_titre('Qui a accès à vos données ?')
        . ce_bloc_para('Seuls les membres du bureau et les bénévoles qui organisent les activités, pour ce dont ils ont besoin. Elles ne sont jamais vendues ni prêtées.')
        . ce_bloc_titre('Résultats, classements et photos')
        . ce_bloc_para('Le site affiche les noms, classements et résultats des joueurs du club, tels que publiés par la Fédération Française des Échecs et chess-results, les résultats en direct des tournois, le classement Pico Elo des jeunes et des photos des activités.')
        . ce_bloc_para('Beaucoup de nos joueurs sont des enfants. Un parent peut demander à tout moment que le nom ou la photo de son enfant soit retiré, en écrivant à ' . $mail . ' : nous le faisons rapidement. Il en va de même pour les adultes.')
        . ce_bloc_titre('Combien de temps nous gardons vos données')
        . ce_bloc_liste([
            'Messages envoyés par le formulaire : 3 ans après notre dernier échange.',
            'Fichier des membres : pendant l\'adhésion, puis 3 ans après la dernière saison (pour vous prévenir de la reprise), avant suppression.',
            'Résultats et classements : ils restent publiés comme sur les sites de la Fédération, sauf demande de retrait.',
            'Photos : tant qu\'elles sont en ligne, et retirées sur simple demande.',
        ])
        . ce_bloc_titre('Mesure d\'audience, cookies et services extérieurs')
        . ce_bloc_liste([
            'Nous comptons les visites avec Plausible, un outil sans cookie qui ne collecte aucune donnée personnelle.',
            'Les polices de caractères du site sont chargées depuis Google Fonts : pour les afficher, votre navigateur transmet votre adresse IP à Google.',
            'La page Contact affiche une carte Google Maps. Pour l\'afficher, votre navigateur se connecte à Google, qui reçoit votre adresse IP et peut déposer ses propres cookies, selon la politique de confidentialité de Google.',
            'Le site lui-même ne dépose aucun cookie publicitaire ou de suivi. Seules les personnes connectées à l\'administration du site reçoivent des cookies techniques.',
        ])
        . ce_bloc_titre('Vos droits')
        . ce_bloc_para('Vous pouvez demander à consulter, corriger ou supprimer les données qui vous concernent, ou vous opposer à leur utilisation, en écrivant à ' . $mail . '. Nous répondons dans un délai d\'un mois. Si vous estimez que vos droits ne sont pas respectés, vous pouvez saisir la CNIL (<a href="https://www.cnil.fr">www.cnil.fr</a>).');
}

// Texte de départ de décembre 2026 : sert seulement à savoir si la page a été retouchée à la main.
function ce_contenu_confidentialite_v1(): string {
    $mail = '<a href="mailto:info@cannes-echecs.fr">info@cannes-echecs.fr</a>';
    return ce_bloc_titre('Qui est responsable de vos données ?')
        . ce_bloc_para('L\'association Cannes Échecs, 3 avenue du Petit Juas, 06400 Cannes. Pour toute question : ' . $mail . '.')
        . ce_bloc_titre('Le formulaire de contact')
        . ce_bloc_para('Quand vous nous écrivez avec le formulaire de la page Contact, votre nom, votre adresse e-mail et votre message nous sont transmis par e-mail grâce au service FormSubmit. Ils servent uniquement à vous répondre et ne sont ni vendus ni utilisés pour de la publicité.')
        . ce_bloc_titre('Adhésions et inscriptions')
        . ce_bloc_para('Les adhésions, inscriptions aux tournois et paiements se font sur HelloAsso, qui applique sa propre politique de confidentialité. Le club reçoit les informations nécessaires à l\'adhésion et à la licence FFE.')
        . ce_bloc_titre('Résultats, classements et photos')
        . ce_bloc_para('Le site affiche les noms, classements et résultats des joueurs du club, tels que publiés par la Fédération Française des Échecs et chess-results, ainsi que le classement Pico Elo des jeunes et des photos des activités. Vous pouvez demander à ne plus y apparaître, pour vous ou pour votre enfant, en écrivant à ' . $mail . '.')
        . ce_bloc_titre('Mesure d\'audience et cookies')
        . ce_bloc_liste([
            'Nous comptons les visites avec Plausible, un outil sans cookie qui ne collecte aucune donnée personnelle.',
            'Les polices de caractères du site sont chargées depuis Google Fonts : pour les afficher, votre navigateur transmet votre adresse IP à Google.',
            'Le site ne dépose aucun cookie publicitaire ou de suivi. Seules les personnes connectées à l\'administration du site reçoivent des cookies techniques.',
        ])
        . ce_bloc_titre('Vos droits')
        . ce_bloc_para('Vous pouvez demander à consulter, corriger ou supprimer les données qui vous concernent, ou vous opposer à leur utilisation, en écrivant à ' . $mail . '. Si vous estimez que vos droits ne sont pas respectés, vous pouvez saisir la CNIL (<a href="https://www.cnil.fr">www.cnil.fr</a>).');
}

// Thème remplacé par téléversement (pas de réactivation) : crée les pages si elles manquent.
add_action('admin_init', function () {
    if (get_option('ce_pages_legales_v1')) return;
    $pages = [
        'mentions-legales' => ['Mentions légales', 'ce_contenu_mentions'],
        'confidentialite'  => ['Confidentialité', 'ce_contenu_confidentialite'],
    ];
    foreach ($pages as $slug => [$titre, $fn]) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $id = wp_insert_post([
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_name'    => $slug,
                'post_title'   => $titre,
                'post_content' => $fn(),
            ]);
        } else {
            $id = $page->ID;
        }
        if ($slug === 'confidentialite' && $id && !is_wp_error($id)) {
            update_option('wp_page_for_privacy_policy', (int) $id);
        }
    }
    update_option('ce_pages_legales_v1', 1, false);
});

// Décembre 2026 : nouveau texte de la page Confidentialité, appliqué une seule fois,
// et seulement si personne ne l'a retouchée depuis sa création (sinon on prévient sans rien écraser).
function ce_texte_compare(string $html): string {
    return preg_replace('/\s+/u', '', html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8'));
}
add_action('admin_init', function () {
    if (get_option('ce_confidentialite_v2')) return;
    if (!get_option('ce_pages_legales_v1')) return;   // pages pas encore créées : elles le seront avec le nouveau texte
    $page = get_page_by_path('confidentialite');
    $etat = 'absente';
    if ($page) {
        $actuel = ce_texte_compare($page->post_content);
        if ($actuel === ce_texte_compare(ce_contenu_confidentialite())) {
            $etat = 'faite';   // déjà le nouveau texte (site neuf)
        } elseif ($actuel === ce_texte_compare(ce_contenu_confidentialite_v1())) {
            $r = wp_update_post(['ID' => $page->ID, 'post_content' => ce_contenu_confidentialite()], true);
            $etat = is_wp_error($r) ? 'erreur' : 'faite';
        } else {
            $etat = 'retouchee';
        }
    }
    update_option('ce_confidentialite_v2', $etat, false);
});
// Si la page n'a pas pu être remplacée automatiquement : un bouton dans l'admin le fait en un clic
// (l'ancien texte reste récupérable dans les révisions de la page).
add_action('admin_notices', function () {
    $etat = get_option('ce_confidentialite_v2');
    if (!in_array($etat, ['retouchee', 'erreur'], true) || !current_user_can('edit_pages')) return;
    if (get_option('ce_confidentialite_v2_vu')) return;
    if (isset($_GET['ce_conf_vu']) && check_admin_referer('ce_conf_vu')) { update_option('ce_confidentialite_v2_vu', 1, false); return; }
    $page = get_page_by_path('confidentialite');
    if (!$page) return;
    if (isset($_GET['ce_conf_maj']) && check_admin_referer('ce_conf_maj')) {
        $r = wp_update_post(['ID' => $page->ID, 'post_content' => ce_contenu_confidentialite()], true);
        if (!is_wp_error($r)) {
            update_option('ce_confidentialite_v2', 'faite', false);
            echo '<div class="notice notice-success"><p><strong>Page Confidentialité mise à jour.</strong> <a href="' . esc_url(get_permalink($page)) . '" target="_blank">Voir la page</a></p></div>';
            return;
        }
    }
    $maj = wp_nonce_url(add_query_arg('ce_conf_maj', 1), 'ce_conf_maj');
    $vu  = wp_nonce_url(add_query_arg('ce_conf_vu', 1), 'ce_conf_vu');
    echo '<div class="notice notice-warning"><p><strong>Page Confidentialité :</strong> un nouveau texte est prêt (mails du club, durées de conservation, carte Google Maps). '
        . 'La page ayant été modifiée depuis sa création, le thème ne l\'a pas remplacée tout seul.</p><p>'
        . '<a class="button button-primary" href="' . esc_url($maj) . '">Mettre le nouveau texte</a> '
        . '<a class="button" href="' . esc_url($vu) . '">Garder le texte actuel</a> '
        . '<span style="margin-left:8px;color:#646970">L\'ancien texte reste récupérable dans les révisions de la page.</span></p></div>';
});
