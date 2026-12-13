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
