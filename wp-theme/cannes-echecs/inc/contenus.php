<?php
/**
 * Contenus modifiables dans Réglages CE (tarifs, créneaux de cours, chiffres clés,
 * palmarès, scolaire, tarifs FIJ, Open de Pâques).
 * Chaque fonction a une valeur par défaut identique au site d'origine : tant que
 * rien n'est saisi dans l'admin, la page ne change pas.
 *
 * Fichier écrit à la main (pas généré par build-wp-theme.js) ; les pages y font
 * appel via les remplacements de build-wp-theme.js.
 */
if (!defined('ABSPATH')) exit;

/** Répéteur SCF/ACF des options (tableau de lignes), ou $defaut s'il est vide. */
function ce_rep(string $cle, array $defaut): array {
    if (!empty($GLOBALS['ce_capture_defaut'])) { $GLOBALS['ce_capture_defaut'] = $defaut; throw new RuntimeException('ce_capture'); }
    $v = function_exists('get_field') ? get_field($cle, 'option') : null;
    return (is_array($v) && $v) ? $v : $defaut;
}
function ce_lignes(string $txt): array {
    return array_values(array_filter(array_map('trim', preg_split('/\R/', $txt))));
}
/** « 200 € » → « 200€ » (écriture du site), « 200 » → « 200€ » */
function ce_euros(string $p): string {
    $p = trim(str_replace(' ', '', $p));
    return $p === '' ? '' : (preg_match('/€$/u', $p) ? $p : $p . '€');
}

// ══════════════════════════════════════════════════════════
// TARIFS D'ADHÉSION (Réglages CE › 💶 Tarifs et cours)
// ══════════════════════════════════════════════════════════
function ce_formules(): array {
    return ce_rep('formules', [
        ['nom' => 'Pitchounets',  'public' => '4–6 ans',        'prix' => '220', 'details' => "1 h d'atelier ludique par semaine\nLicence FFE incluse\nMercredi 13h30–14h30", 'vedette' => 0, 'badge' => ''],
        ['nom' => 'Compétition',  'public' => 'Tous âges',      'prix' => '140', 'details' => "Adhésion sans cours\nInterclubs FFE inclus\nLicence FFE incluse", 'vedette' => 0, 'badge' => ''],
        ['nom' => 'École Échecs', 'public' => 'Enfants',        'prix' => '290', 'details' => "1 h de cours collectif + 1 h de pratique\nMardi 17h–19h ou mercredi 13h30–17h30\nLicence FFE incluse", 'vedette' => 0, 'badge' => ''],
        ['nom' => 'Cours adultes','public' => 'Échecs Adultes', 'prix' => '290', 'details' => "Cours collectif du mercredi\nDébutants 17h30–18h30, confirmés 18h30–20h\nLicence FFE incluse", 'vedette' => 0, 'badge' => ''],
        ['nom' => 'École Famille','public' => '2 membres',      'prix' => '550', 'details' => "2 membres du même foyer\nLicences FFE incluses\n3 membres : **830€**", 'vedette' => 1, 'badge' => 'Famille'],
        ['nom' => 'Licence A',    'public' => 'Accès libre',    'prix' => '60',  'details' => "Adhésion sans cours ni interclubs\nAccès libre au club\nParticipation PICO gratuite", 'vedette' => 0, 'badge' => ''],
        ['nom' => 'Licence B',    'public' => 'Loisir',         'prix' => '10',  'details' => "Adhésion au club\nLicence FFE B incluse\nTournois rapides et blitz", 'vedette' => 0, 'badge' => ''],
    ]);
}
/** Prix le plus bas des formules (« Dès 60€/an »). */
/** Prix mis en avant (« Dès 60€/an ») : Réglages CE › Tarifs et cours, 60 par défaut (la Licence B à 10 € n'est pas un prix d'appel) */
function ce_prix_appel(): float {
    $v = (float) str_replace([',', ' ', '€'], ['.', '', ''], (string) ce_opt('prix_appel', '60'));
    return $v > 0 ? $v : 60.0;
}
function ce_prix_min(): string {
    return rtrim(rtrim(number_format(ce_prix_appel(), 2, ',', ''), '0'), ',') . '€';
}
/** « **750€** » → <strong>750€</strong> (seule mise en forme autorisée) */
function ce_gras(string $t): string {
    return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', esc_html($t));
}
function ce_html_formules(): string {
    $h = '';
    foreach (ce_formules() as $f) {
        $lignes = ce_lignes((string) ($f['details'] ?? ''));
        $h .= "\n        <div class=\"pcard" . (!empty($f['vedette']) ? ' feature' : '') . "\">\n";
        if (!empty($f['badge'])) $h .= '          <div style="position:absolute;top:-12px;left:24px"><div class="badge badge-gold">' . esc_html($f['badge']) . "</div></div>\n";
        $h .= '          <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">'
            . '<div><div style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px">' . esc_html($f['nom'] ?? '') . '</div>'
            . '<div style="font-family:\'Cormorant Garamond\',serif;font-size:22px;font-weight:700;color:var(--bleu)">' . esc_html($f['public'] ?? '') . '</div></div>'
            . '<div style="font-family:\'Cormorant Garamond\',serif;font-size:48px;font-weight:700;color:var(--bleu);line-height:.9;font-variant-numeric:tabular-nums">' . esc_html(ce_euros((string) ($f['prix'] ?? ''))) . "</div></div>\n";
        $h .= '          <ul style="list-style:none;margin-bottom:20px">';
        foreach ($lignes as $i => $l) {
            $h .= '<li style="font-size:13px;color:var(--text);padding:5px 0' . ($i < count($lignes) - 1 ? ';border-bottom:1px solid var(--border)' : '') . '">' . ce_gras($l) . '</li>';
        }
        $h .= "</ul>\n";
        $h .= '          <button class="btn btn-gold btn-full" onclick="haOpen(HELLOASSO.adhesion,\'_blank\',\'noopener,noreferrer\')">S\'inscrire via HelloAsso</button>' . "\n        </div>\n";
    }
    return $h;
}
function ce_cours_part(string $qui): string {
    return ce_euros((string) ce_opt($qui === 'adh' ? 'cours_part_adherent' : 'cours_part_exterieur', $qui === 'adh' ? '40' : '50'));
}

// ══════════════════════════════════════════════════════════
// CRÉNEAUX DES COURS (page Activités › Cours)
// ══════════════════════════════════════════════════════════
function ce_creneaux(): array {
    return ce_rep('creneaux', [
        ['groupe' => 'jeunes',  'nom' => 'Pitchounets',              'precision' => '4–6 ans',          'horaire' => 'Mer. 13h30–14h30'],
        ['groupe' => 'jeunes',  'nom' => 'Débutants et intermédiaires', 'precision' => '1 h de cours + 1 h de pratique', 'horaire' => 'Mar. 17h–19h'],
        ['groupe' => 'jeunes',  'nom' => 'Débutants à avancés',      'precision' => 'tous niveaux',     'horaire' => 'Mer. 13h30–17h30'],
        ['groupe' => 'adultes', 'nom' => 'Adultes débutants',        'precision' => '',                 'horaire' => 'Mer. 17h30–18h30'],
        ['groupe' => 'adultes', 'nom' => 'Adultes confirmés',        'precision' => '',                 'horaire' => 'Mer. 18h30–20h'],
        ['groupe' => 'adultes', 'nom' => 'Cours particuliers',       'precision' => 'sur rendez-vous, {cours_particuliers_ext} / h non-adhérents',  'horaire' => '{cours_particuliers}'],
    ]);
}
function ce_html_creneaux(): string {
    $groupes = ['jeunes' => ['Enfants &amp; jeunes', 'De 4 à 18 ans'], 'adultes' => ['Adultes', 'Débutant à confirmé']];
    $h = '';
    foreach ($groupes as $g => [$titre, $sous]) {
        $h .= "\n        <div class=\"card\" style=\"padding:24px 26px\">\n"
            . '          <div style="font-family:\'Cormorant Garamond\',serif;font-size:22px;font-weight:700;color:var(--bleu)">' . $titre . "</div>\n"
            . '          <div style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--gold-text);margin-bottom:14px">' . $sous . "</div>\n";
        foreach (ce_creneaux() as $c) {
            if (($c['groupe'] ?? 'jeunes') !== $g) continue;
            $hor = str_replace('{cours_particuliers}', ce_cours_part('adh') . ' / h', (string) ($c['horaire'] ?? ''));
            $c['precision'] = str_replace('{cours_particuliers_ext}', ce_cours_part('ext'), (string) ($c['precision'] ?? ''));
            $h .= '          <div style="display:flex;align-items:baseline;gap:12px;padding:12px 0;border-top:1px solid var(--border)">'
                . '<span style="flex:1;font-weight:700;color:var(--bleu);font-size:14px">' . esc_html($c['nom'] ?? '')
                . (!empty($c['precision']) ? ' <span style="font-weight:400;color:var(--muted);font-size:12px">' . esc_html($c['precision']) . '</span>' : '') . '</span>'
                . '<span style="font-family:\'Cormorant Garamond\',serif;font-size:15px;font-weight:700;color:var(--gold-text);white-space:nowrap">' . esc_html($hor) . "</span></div>\n";
        }
        $h .= "        </div>";
    }
    return $h;
}

// ══════════════════════════════════════════════════════════
// CHIFFRES CLÉS ET PALMARÈS (Réglages CE › Infos club › Chiffres clés)
// ══════════════════════════════════════════════════════════
function ce_membres(): string { return (string) ce_opt('chiffre_membres', '200'); }
function ce_ans_scolaire(): string { return (string) ce_opt('chiffre_ans_scolaire', '30'); }
function ce_titres(): array {
    preg_match_all('/\d{4}/', (string) ce_opt('titres_annees', '2007, 2008, 2009, 2010, 2011, 2012, 2015, 2019, 2020, 2022'), $m);
    $a = array_map('intval', $m[0]); sort($a);
    return array_values(array_unique($a));
}
function ce_nb_titres(): int { return count(ce_titres()); }
function ce_nb_mot(int $n): string {
    $m = ['zéro','un','deux','trois','quatre','cinq','six','sept','huit','neuf','dix','onze','douze','treize','quatorze','quinze','seize','dix-sept','dix-huit','dix-neuf','vingt'];
    return $m[$n] ?? (string) $n;
}
/** Puces du palmarès : la plus longue série d'années consécutives (≥ 3) à part, avec « N titres consécutifs, un record ». */
function ce_html_palmares(): string {
    $t = ce_titres();
    $best = [0, 0]; $i = 0;
    while ($i < count($t)) {
        $j = $i; while ($j + 1 < count($t) && $t[$j + 1] === $t[$j] + 1) $j++;
        if ($j - $i + 1 > $best[1]) $best = [$i, $j - $i + 1];
        $i = $j + 1;
    }
    $chip = fn($y) => '<div class="palm-chip"><span class="y">' . $y . '</span><span class="l">Champion</span></div>';
    $groupe = fn(array $ys, string $tag = '') => "\n          <div class=\"palm-group\">\n            <div class=\"palm-chips\">\n              "
        . implode("\n              ", array_map($chip, $ys)) . "\n            </div>" . ($tag ? "\n            <span class=\"streak-tag\">" . esc_html($tag) . '</span>' : '') . "\n          </div>";
    if ($best[1] >= 3) {
        $serie = array_slice($t, $best[0], $best[1]);
        $reste = array_values(array_diff($t, $serie));
        $avant = array_values(array_filter($reste, fn($y) => $y < $serie[0]));
        $apres = array_values(array_filter($reste, fn($y) => $y > $serie[0]));
        return ($avant ? $groupe($avant) : '') . $groupe($serie, $best[1] . ' titres consécutifs, un record') . ($apres ? $groupe($apres) : '') . "\n        ";
    }
    return $groupe($t) . "\n        ";
}
function ce_html_palmares_second(): string {
    $liste = function (string $k, string $def) { preg_match_all('/\d{4}/', (string) ce_opt($k, $def), $m); return $m[0]; };
    $v = $liste('vice_annees', '1995, 1998, 2013, 2016');
    $b = $liste('bronze_annees', '1990, 2005, 2006, 2017, 2018');
    $p = [];
    if ($v) $p[] = '<strong>' . count($v) . '× vice-champion</strong> (' . implode(', ', $v) . ')';
    if ($b) $p[] = '<strong>' . count($b) . '× médaille de bronze</strong> (' . implode(', ', $b) . ')';
    return $p ? 'Également ' . implode(' et ', $p) . '.' : '';
}

// ══════════════════════════════════════════════════════════
// SCOLAIRE (Réglages CE › 🏫 Scolaire)
// ══════════════════════════════════════════════════════════
function ce_scol(string $k): string {
    $d = ['ecoles' => '12', 'eleves' => '1 000+', 'bilan_saison' => '2025–2026', 'bilan_resume' => 'Saison terminée, 5 titres majeurs'];
    return (string) ce_opt('scolaire_' . $k, $d[$k] ?? '');
}
function ce_html_scolaire_bilan(): string {
    $lignes = ce_rep('scolaire_bilan', [
        ['texte' => 'Stanislas : champion de France des collèges', 'icone' => 'trophy'],
        ['texte' => "Sainte-Marie : championne d'académie, qualifiée pour la finale nationale", 'icone' => 'medal'],
        ['texte' => 'Stanislas : champion académique collèges', 'icone' => 'medal'],
        ['texte' => 'Stanislas : champion départemental écoles et collèges', 'icone' => 'medal'],
    ]);
    $h = '';
    foreach (array_values($lignes) as $i => $l) {
        $fond = $i === 0 ? 'rgba(201,168,76,.18)' : 'rgba(255,255,255,.07)';
        $coul = $i === 0 ? 'var(--gold-pale)' : '#fff';
        $ic = ($l['icone'] ?? 'medal') === 'trophy' ? 'trophy' : 'medal';
        $h .= "\n            <div style=\"background:$fond;border-radius:8px;padding:12px 16px\"><div style=\"font-size:13px;font-weight:600;color:$coul\"><svg class=\"ic\" style=\"color:var(--gold-pale)\" viewBox=\"0 0 24 24\"><use href=\"#ic-$ic\"/></svg> " . esc_html($l['texte'] ?? '') . '</div></div>';
    }
    return $h . "\n          ";
}

// ══════════════════════════════════════════════════════════
// TARIFS DU FIJ (Réglages CE › FIJ › Tarifs)
// ══════════════════════════════════════════════════════════
function ce_html_fij_tarifs(): string {
    $per = [1 => "Jusqu'au 31 décembre", 2 => 'À partir du 1er janvier', 3 => 'Sur place'];
    $def = [1 => ['45', '75'], 2 => ['55', '85'], 3 => ['60', '95']];
    $h = '';
    foreach ($per as $n => $lib) {
        $j = ce_euros((string) ce_opt("fij_tarif_{$n}_junior", $def[$n][0]));
        $s = ce_euros((string) ce_opt("fij_tarif_{$n}_senior", $def[$n][1]));
        $j = str_replace('€', ' €', $j); $s = str_replace('€', ' €', $s);
        $h .= ($n > 1 ? "\n              " : '') . '<div class="fij-tarif" data-jusqua="' . ce_fij_tarif_date($n) . '"><div class="fij-tarif-per">' . preg_replace('/\b1er\b/u', '1<span class="ord">er</span>', esc_html($lib)) . '</div><div class="fij-tarif-prix"><b>' . esc_html($j) . '</b> junior</div><div class="fij-tarif-prix"><b>' . esc_html($s) . '</b> senior</div><div class="fij-tarif-badge">Tarif actuel</div></div>';
    }
    return $h;
}

// ══════════════════════════════════════════════════════════
// OPEN DE PÂQUES (Réglages CE › 🐣 Open de Pâques)
// ══════════════════════════════════════════════════════════
function ce_paques_ts(string $k, string $def): int {
    $v = (string) ce_opt($k, $def);
    return strtotime(strlen($v) === 8 ? substr($v, 0, 4) . '-' . substr($v, 4, 2) . '-' . substr($v, 6, 2) : $v) ?: 0;
}
function ce_paques_debut(): int { return ce_paques_ts('paques_debut', '20270327'); }
function ce_paques_fin(): int { return ce_paques_ts('paques_fin', '20270328'); }
function ce_paques_passe(): bool { return time() > ce_paques_fin() + DAY_IN_SECONDS; }
function ce_paques_lien(): string { return (string) ce_opt('ha_paques', ''); }
function ce_paques_ouvert(): bool {
    $u = ce_paques_lien();
    return !ce_paques_passe() && $u !== '' && $u !== '#' && strpos($u, 'LIEN-') === false;
}
/** « Samedi 27 au dimanche 28 mars 2027 », ou « Prochaine édition : dates à venir » une fois passé. */
function ce_paques_dates_txt(): string {
    if (ce_paques_passe()) return 'Prochaine édition : dates à venir';
    $d = ce_paques_debut(); $f = ce_paques_fin();
    $jours = ['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'];
    $m = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $deb = $jours[(int) date('w', $d)] . ' ' . (int) date('j', $d) . (date('n', $d) !== date('n', $f) ? ' ' . $m[(int) date('n', $d) - 1] : '');
    return ucfirst($deb) . ' au ' . $jours[(int) date('w', $f)] . ' ' . (int) date('j', $f) . ' ' . $m[(int) date('n', $f) - 1] . ' ' . date('Y', $f);
}
function ce_paques_annee(): int { return (int) date('Y', ce_paques_fin()); }
function ce_html_paques_bouton(): string {
    return ce_paques_ouvert()
        ? '<button class="btn btn-gold" onclick="haOpen(HELLOASSO.paques,\'_blank\',\'noopener,noreferrer\')">S\'inscrire via HelloAsso</button>'
        : '<button class="btn btn-gold" disabled style="opacity:.6;cursor:default">Inscriptions à venir</button>';
}

// ══════════════════════════════════════════════════════════
// PROGRAMME DU FIJ (page FIJ) : construit à partir des dates des rondes
// ══════════════════════════════════════════════════════════
function ce_fij_rondes_ts(): array {
    $def = ['2027-02-22 16:30:00','2027-02-23 09:00:00','2027-02-23 16:00:00','2027-02-24 15:00:00','2027-02-25 09:00:00','2027-02-25 16:00:00','2027-02-26 15:00:00','2027-02-27 15:00:00','2027-02-28 10:00:00','2027-02-28 16:30:00'];
    $r = [];
    foreach ($def as $i => $d) {
        $champ = $i === 9 ? 'fij_remise_date' : 'fij_r' . ($i + 1) . '_date';
        $t = strtotime(str_replace('T', ' ', (string) ce_opt($champ, $d)));
        if ($t) $r[$i + 1] = $t;   // 1..9 = rondes, 10 = remise des prix
    }
    return $r;
}
function ce_heure(int $t): string { return (int) date('G', $t) . 'h' . date('i', $t); }
function ce_html_fij_programme(): string {
    $jours = []; foreach (ce_fij_rondes_ts() as $n => $t) $jours[date('Y-m-d', $t)][$n] = $t;
    ksort($jours);
    $noms = ['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'];
    $mois = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $pointage = (string) ce_opt('fij_pointage', 'de 12h00 à 14h30');
    $h = ''; $k = 0; $nb = count($jours);
    foreach ($jours as $jour => $ev) {
        $k++; $t0 = reset($ev);
        $date = ucfirst($noms[(int) date('w', $t0)]) . ' ' . (int) date('j', $t0) . ' ' . $mois[(int) date('n', $t0) - 1] . ($k === $nb ? ' (clôture)' : '');
        $rondes = array_filter(array_keys($ev), fn($n) => $n <= 9);
        $remise = isset($ev[10]);
        if ($k === 1 && in_array(1, $rondes, true)) {
            $titre = 'Pointage et ronde 1';
            $desc = 'Pointage obligatoire ' . $pointage . ', ronde 1 à ' . ce_heure($ev[1]);
        } else {
            $titre = count($rondes) > 1 ? 'Rondes ' . implode(' et ', $rondes) : ($rondes ? 'Ronde ' . reset($rondes) : '');
            if ($remise) $titre = $titre ? $titre . ' et remise des prix' : 'Remise des prix';
            $parts = [];
            foreach ($rondes as $n) $parts[] = 'ronde ' . $n . ' à ' . ce_heure($ev[$n]);
            if ($remise) $parts[] = 'remise des prix et trophées à ' . ce_heure($ev[10]);
            $desc = (count($rondes) === 1 && !$remise) ? 'À ' . ce_heure($ev[reset($rondes)]) : ucfirst(implode(', ', $parts));
        }
        $h .= "\n        <div style=\"position:relative" . ($k < $nb ? ';margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)' : '') . "\">\n"
            . "          <div style=\"position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)\"></div>\n"
            . "          <div style=\"font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px\">" . esc_html($date) . "</div>\n"
            . "          <div style=\"font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px\">" . esc_html($titre) . "</div>\n"
            . "          <div style=\"font-size:14px;color:var(--muted)\">" . esc_html($desc) . "</div>\n        </div>";
    }
    return $h . "\n      ";
}

// ══════════════════════════════════════════════════════════
// APERÇU DES TARIFS (page Horaires) : nombre de formules + 3 prix repères
// ══════════════════════════════════════════════════════════
function ce_html_tarifs_reperes(): string {
    $f = ce_formules();
    $prix = fn($x) => (float) str_replace([',', ' ', '€'], ['.', '', ''], (string) ($x['prix'] ?? ''));
    $iMin = 0; foreach ($f as $i => $x) if ($prix($x) > 0 && $prix($x) < $prix($f[$iMin])) $iMin = $i;
    foreach ($f as $i => $x) if ($prix($x) == ce_prix_appel()) { $iMin = $i; break; }   // la formule du prix mis en avant
    $autres = array_values(array_filter($f, fn($x, $i) => $i !== $iMin, ARRAY_FILTER_USE_BOTH));
    $choix = array_filter([$f[$iMin] ?? null, $autres[0] ?? null, $autres[2] ?? ($autres[1] ?? null)]);
    $lib = fn($x) => (($x['public'] ?? '') === 'Accès libre') ? 'Accès libre' : ($x['nom'] ?? '');
    $h = '';
    foreach ($choix as $x) {
        $h .= "\n          <div style=\"text-align:center\"><div style=\"font-family:'Cormorant Garamond',serif;font-size:34px;font-weight:700;color:var(--gold);line-height:1;font-variant-numeric:tabular-nums\">" . esc_html(ce_euros((string) $x['prix'])) . '</div><div style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.55);margin-top:5px">' . esc_html($lib($x)) . '</div></div>';
    }
    return $h . "\n        ";
}

/** Valeurs par défaut d'une liste (formules, créneaux…) telles que le site les affiche quand l'admin est vide. */
function ce_rep_defaut(callable $fonction): array {
    $GLOBALS['ce_capture_defaut'] = true;
    try { $fonction(); } catch (RuntimeException $e) {}
    $d = is_array($GLOBALS['ce_capture_defaut']) ? $GLOBALS['ce_capture_defaut'] : [];
    unset($GLOBALS['ce_capture_defaut']);
    return $d;
}

// ══════════════════════════════════════════════════════════
// PARTENAIRES (Réglages CE › 🤝 Partenaires)
// ══════════════════════════════════════════════════════════
/** Partenaires affichés tant que la liste de l'admin n'a jamais été enregistrée. */
function ce_partenaires_defaut(): array {
    return [
        ['nom' => 'Ville de Cannes', 'etiquette' => 'Partenaire Institutionnel', 'phrase' => 'Mise à disposition des locaux et subvention annuelle', 'lien' => '', 'vedette' => false, 'fichier' => 'ville-de-cannes.png', 'alt' => "Ville de Cannes – Cannes Côte d'Azur"],
        ['nom' => 'Fédération Française des Échecs', 'etiquette' => 'Partenaire Fédéral', 'phrase' => 'Homologation, label Club Formateur, soutien aux jeunes', 'lien' => '', 'vedette' => true, 'fichier' => 'ffe.png', 'alt' => 'Fédération Française des Échecs'],
        ['nom' => 'Département des Alpes-Maritimes', 'etiquette' => 'Partenaire Départemental', 'phrase' => 'Soutien aux clubs sportifs et aux actions jeunesse', 'lien' => '', 'vedette' => false, 'fichier' => 'departement-06.png', 'alt' => 'Département des Alpes-Maritimes'],
        ['nom' => 'Cannes Université', 'etiquette' => 'Partenaire Universitaire', 'phrase' => 'La culture et le savoir à portée de tous !', 'lien' => '', 'vedette' => false, 'fichier' => 'cannes-universite.png', 'alt' => 'Cannes Université'],
        ['nom' => "Résid'Hôtel Les Coralynes", 'etiquette' => 'Partenaire Hébergement', 'phrase' => "Résidence hôtelière à Cannes, partenaire pour l'accueil des joueurs du club et des tournois", 'lien' => 'https://www.residhotel.com/cannes-les-coralynes', 'vedette' => false, 'fichier' => 'residhotel-coralynes.png', 'alt' => "Résid'Hôtel Les Coralynes"],
    ];
}

function ce_partenaires(): array {
    $out = [];
    if (function_exists('have_rows') && have_rows('partenaires', 'option')) {
        while (have_rows('partenaires', 'option')) {
            the_row();
            $logo = get_sub_field('logo');
            $url = is_array($logo) ? ($logo['url'] ?? '') : (is_numeric($logo) ? (string) wp_get_attachment_url((int) $logo) : (string) $logo);
            $nom = trim((string) get_sub_field('nom'));
            if ($nom === '' && $url === '') continue;
            $out[] = ['nom' => $nom, 'etiquette' => trim((string) get_sub_field('etiquette')), 'phrase' => trim((string) get_sub_field('phrase')),
                      'lien' => trim((string) get_sub_field('lien')), 'vedette' => (bool) get_sub_field('vedette'), 'logo' => $url, 'alt' => $nom];
        }
    }
    if (!$out && get_option('options_partenaires') === false) {
        $base = get_template_directory_uri() . '/assets/logos/';
        foreach (ce_partenaires_defaut() as $p) { $p['logo'] = $base . $p['fichier']; $out[] = $p; }
    }
    return $out;
}

function ce_html_partenaires(): string {
    $h = '';
    foreach (ce_partenaires() as $p) {
        $v = !empty($p['vedette']);
        $nom = esc_html($p['nom']);
        if ($p['lien'] !== '') $nom = '<a href="' . esc_url($p['lien']) . '" target="_blank" rel="noopener" style="color:inherit">' . $nom . '</a>';
        $h .= '<div class="partner-card" style="background:' . ($v ? 'var(--bleu)' : 'var(--ivoire)') . ';border-radius:14px;padding:34px 28px;text-align:center;border:1px solid ' . ($v ? 'var(--bleu)' : 'var(--border)') . ';display:flex;flex-direction:column;align-items:center;gap:13px' . ($v ? ';box-shadow:var(--sh-gold)' : '') . '">'
            . ($p['logo'] !== '' ? '<div class="p-logo"><img src="' . esc_url($p['logo']) . '" alt="' . esc_attr($p['alt'] ?: $p['nom']) . '" loading="lazy"></div>' : '')
            . '<div style="width:26px;height:2px;background:var(--gold);border-radius:2px"></div>'
            . '<div style="font-family:\'Cormorant Garamond\',serif;font-size:20px;font-weight:700;color:' . ($v ? '#fff' : 'var(--bleu)') . '">' . $nom . '</div>'
            . ($p['etiquette'] !== '' ? '<div style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:' . ($v ? 'var(--gold-pale)' : 'var(--gold-text)') . '">' . esc_html($p['etiquette']) . '</div>' : '')
            . ($p['phrase'] !== '' ? '<p style="font-size:13px;color:' . ($v ? 'rgba(255,255,255,.62)' : 'var(--muted)') . ';line-height:1.6">' . esc_html($p['phrase']) . '</p>' : '')
            . '</div>';
    }
    return $h;
}

// ══════════════════════════════════════════════════════════
// TEXTES DES PAGES (Réglages CE › 📝 Textes des pages) et COORDONNÉES (Infos club)
// ══════════════════════════════════════════════════════════
/** Texte n°$k d'une page : valeur saisie dans l'admin, sinon texte d'origine. */
function ce_txt(string $k): string {
    static $def = null;
    if ($def === null) { $f = get_template_directory() . '/inc/textes-defaut.php'; $def = is_readable($f) ? (array) include $f : []; }
    static $saisis = null;
    if ($saisis === null) {   // tous les textes saisis en une seule requête
        global $wpdb;
        $saisis = [];
        foreach ((array) $wpdb->get_results("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'options\\_txt\\_%'") as $r) {
            $saisis[substr($r->option_name, 12)] = $r->option_value;
        }
    }
    $v = trim((string) ($saisis[$k] ?? ''));
    return esc_html($v !== '' ? $v : (string) ($def[$k] ?? ''));
}
function ce_club_email(): string { $v = trim((string) ce_opt('club_email', '')); return is_email($v) ? $v : 'info@cannes-echecs.fr'; }
function ce_club_tel(): string { $v = trim((string) ce_opt('club_tel', '')); return $v !== '' ? $v : '04 93 39 41 39'; }
function ce_club_tel_lien(): string {
    $n = preg_replace('/[^0-9+]/', '', str_replace('(0)', '', ce_club_tel()));
    if (strpos($n, '00') === 0) $n = '+' . substr($n, 2);                       // 0033… → +33…
    if (preg_match('/^0\d{9}$/', $n)) $n = '+33' . substr($n, 1);               // 04 93… → +33 4 93…
    return $n;
}
function ce_club_facebook(): string { $v = trim((string) ce_opt('club_facebook', '')); return $v !== '' ? $v : 'https://www.facebook.com/canneschessclub'; }
function ce_club_instagram(): string { $v = trim((string) ce_opt('club_instagram', '')); return $v !== '' ? $v : 'https://www.instagram.com/cannes_echecs'; }
/** Texte avec mise en forme simple : **gras**, *en valeur*, retours à la ligne. */
function ce_txt_riche(string $k): string {
    $t = ce_txt($k);
    $t = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $t);
    $t = preg_replace('/\*(.+?)\*/su', '<em>$1</em>', $t);
    return nl2br($t, false);
}
