<?php
// Tests de inc/helloasso.php (sans WordPress ni réseau) : php _dev/test-helloasso.php
define('CE_TEST', true);
require __DIR__ . '/../inc/helloasso.php';

$nb = 0; $fail = 0;
function ok($cond, $msg) { global $nb, $fail; $nb++; if (!$cond) { $fail++; echo "  ✗ $msg\n"; } else echo "  ✓ $msg\n"; }

$H = 'https://www.helloasso.com/associations/association-cannes-echecs/evenements/';
// Réponse type de GET /v5/organizations/association-cannes-echecs/forms (champs documentés)
$forms = [
    ['formType' => 'Event', 'state' => 'Public', 'title' => 'TOURNOI PICO - SAMEDI 16 Janvier - CANNES ECHECS', 'startDate' => '2027-01-16T13:30:00+01:00', 'endDate' => '2027-01-16T18:30:00+01:00', 'url' => $H . 'tournoi-pico-samedi-16-janvier-cannes-echecs', 'description' => 'Pointage 13h30'],
    ['formType' => 'Event', 'state' => 'Public', 'title' => 'TOURNOI PICO DE NOEL - SAMEDI 12 DECEMBRE - CANNES ECHECS', 'startDate' => '2026-12-12T12:30:00Z', 'endDate' => '2026-12-12T17:30:00Z', 'url' => $H . 'tournoi-pico-samedi-12-decembre-cannes-echecs-2'],
    ['formType' => 'Event', 'state' => 'Public', 'title' => 'Stage ado du 21 au 24 décembre 2026', 'startDate' => '2026-12-21T09:00:00', 'endDate' => '2026-12-24T16:30:00', 'url' => $H . 'stage-ado-du-21-au-24-decembre-2026', 'description' => 'Collégiens et lycéens'],
    ['formType' => 'Event', 'state' => 'Public', 'title' => 'OPEN DE PÂQUES - CANNES ECHECS', 'startDate' => '2027-04-03T00:00:00+02:00', 'endDate' => '2027-04-05T00:00:00+02:00', 'url' => $H . 'open-de-paques-2027'],
    ['formType' => 'Event', 'state' => 'Public', 'title' => 'PICO de juin 2026', 'startDate' => '2026-06-13T13:30:00+02:00', 'endDate' => '2026-06-13T18:00:00+02:00', 'url' => $H . 'pico-juin-2026'],       // passé
    ['formType' => 'Membership', 'state' => 'Public', 'title' => 'Adhésion 2026/2027', 'startDate' => '2026-09-01T00:00:00', 'url' => 'https://x/adhesion'],                                                            // pas une billetterie
    ['formType' => 'Event', 'state' => 'Draft', 'title' => 'Brouillon', 'startDate' => '2027-03-01T10:00:00', 'url' => $H . 'brouillon'],
];
$now = new DateTimeImmutable('2026-12-09T15:00:00+01:00');

echo "Normalisation\n";
$ha = ce_ha_normaliser($forms, $now);
ok(count($ha['pico']) === 2, '2 PICO à venir (le PICO passé, l\'adhésion et le brouillon sont écartés)');
ok(count($ha['evenements']) === 2, '2 autres événements (stage + open)');
$p16 = array_values(array_filter($ha['pico'], fn($p) => $p['date'] === '2027-01-16'))[0] ?? null;
ok($p16 && $p16['heure'] === '13h30' && $p16['nom'] === '', 'PICO du 16 janvier : 13h30, nom laissé vide (« PICO Janvier »)');
$p12 = array_values(array_filter($ha['pico'], fn($p) => $p['date'] === '2026-12-12'))[0] ?? null;
ok($p12 && $p12['heure'] === '13h30', 'heure en UTC (12:30Z) convertie à l\'heure de Paris (13h30)');
$stage = $ha['evenements'][0]['date'] === '2026-12-21' ? $ha['evenements'][0] : $ha['evenements'][1];
ok($stage['fin'] === '2026-12-24' && $stage['heure'] === '9h00' && $stage['cat'] === 'stages', 'stage : du 21 au 24, 9h00, catégorie Stages');
$open = $ha['evenements'][0]['date'] === '2027-04-03' ? $ha['evenements'][0] : $ha['evenements'][1];
ok($open['titre'] === 'Open de pâques' && $open['heure'] === '' && $open['cat'] === 'tournois', 'titre en majuscules adouci, sans « - CANNES ECHECS », sans heure (minuit)');
ok(ce_ha_titre('TOURNOI PICO DE NOEL - SAMEDI 12 DECEMBRE - CANNES ECHECS') === 'Tournoi PICO de noel - samedi 12 decembre', 'majuscules → phrase, PICO gardé en capitales');
ok(ce_ha_titre('Stage ado du 21 au 24 décembre 2026') === 'Stage ado du 21 au 24 décembre 2026', 'titre déjà propre inchangé');

echo "Fusion avec la saisie manuelle\n";
$manuel = [
    'pico' => [
        ['date' => '2026-12-12', 'heure' => '13h30', 'nom' => 'PICO de Noël', 'lien' => ''],
        ['date' => '2027-01-16', 'heure' => '13h30', 'nom' => '', 'lien' => 'https://lien-manuel'],
        ['date' => '2027-02-13', 'heure' => '13h30', 'nom' => '', 'lien' => ''],
    ],
    'rapide' => [['date' => '2027-01-15', 'heure' => '20h00']],
    'evenements' => [
        ['date' => '2026-12-21', 'fin' => '2026-12-24', 'heure' => '9h00', 'titre' => 'Stage échecs ados', 'desc' => 'Mon texte', 'cat' => 'stages', 'lien' => '', 'inscription' => $H . 'stage-ado-du-21-au-24-decembre-2026/', 'lieu' => '', 'vedette' => false],
        ['date' => '2027-04-03', 'fin' => '', 'heure' => '', 'titre' => 'Masqué', 'desc' => '', 'cat' => 'tournois', 'lien' => '', 'inscription' => $H . 'open-de-paques-2027?utm=x', 'lieu' => '', 'vedette' => false, 'masquer' => true],
        ['date' => '2027-05-01', 'fin' => '', 'heure' => '18h00', 'titre' => 'Soirée blitz gratuite', 'desc' => '', 'cat' => 'soirees', 'lien' => '', 'inscription' => '', 'lieu' => '', 'vedette' => false],
    ],
];
$cal = ce_cal_fusion($manuel, $ha);
ok(count($cal['pico']) === 3, 'pas de PICO en double (12/12 et 16/01 existent déjà à la main)');
ok($cal['pico'][0]['nom'] === 'PICO de Noël' && $cal['pico'][0]['lien'] === $H . 'tournoi-pico-samedi-12-decembre-cannes-echecs-2', 'PICO de Noël : nom manuel gardé, lien HelloAsso ajouté');
ok($cal['pico'][1]['lien'] === 'https://lien-manuel', 'lien saisi à la main jamais écrasé');
$titres = array_column($cal['evenements'], 'titre');
ok($titres === ['Stage échecs ados', 'Soirée blitz gratuite'], 'stage : version manuelle gardée (même lien, « / » final ignoré) ; open masqué ; événement gratuit sans HelloAsso conservé');
ok(!array_key_exists('masquer', $cal['evenements'][0]), 'clé « masquer » retirée avant affichage');
ok(count($cal['rapide']) === 1, 'Rapide intact');

echo "Sans saisie manuelle\n";
$cal2 = ce_cal_fusion(['pico' => [], 'rapide' => [], 'evenements' => []], $ha);
ok(count($cal2['pico']) === 2 && $cal2['pico'][0]['date'] === '2026-12-12', 'PICO HelloAsso ajoutés et triés par date');
ok(count($cal2['evenements']) === 2 && $cal2['evenements'][0]['inscription'] !== '', 'événements HelloAsso ajoutés avec leur bouton S\'inscrire');
ok(ce_cal_fusion($manuel, ['pico' => [], 'evenements' => []])['evenements'][0]['titre'] === 'Stage échecs ados', 'HelloAsso coupé ou en panne : la saisie manuelle s\'affiche seule');

echo "\n" . ($fail ? "ÉCHEC : $fail/$nb\n" : "SUCCÈS : $nb assertions passent\n");
exit($fail ? 1 : 0);
