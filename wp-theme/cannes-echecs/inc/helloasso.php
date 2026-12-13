<?php
/**
 * Calendrier ← HelloAsso
 *
 * Lit les événements publics du club sur HelloAsso (API officielle v5) et les ajoute
 * au calendrier du site (PICO, Agenda, .ics), en plus de ce qui est saisi à la main
 * dans Réglages CE › Calendrier. La saisie manuelle a toujours le dernier mot :
 *  - un PICO saisi à la main à la même date garde son nom ; HelloAsso ne fait que
 *    compléter son lien d'inscription s'il est vide ;
 *  - un « autre événement » saisi à la main avec le même lien d'inscription remplace
 *    la version HelloAsso (pour renommer, réécrire la description, ou la masquer).
 *
 * La clé API (client_id / client_secret) est saisie dans l'admin, onglet HelloAsso :
 * elle est enregistrée dans la base WordPress, JAMAIS dans ce fichier.
 * Les fonctions ce_ha_normaliser() et ce_cal_fusion() n'appellent pas WordPress :
 * elles sont testées par _dev/test-helloasso.php (php _dev/test-helloasso.php).
 */

if (!defined('ABSPATH') && !defined('CE_TEST')) exit;

const CE_HA_API      = 'https://api.helloasso.com';
const CE_HA_CACHE_S  = 3600;          // liste des événements relue au plus une fois par heure
const CE_HA_TZ       = 'Europe/Paris';
const CE_PICO_SEUIL  = 30;            // l'accueil n'affiche « N jeunes déjà inscrits » qu'à partir de ce nombre

/* ───────────────────────── Fonctions pures (testées) ───────────────────────── */

/** Lien comparable : sans paramètres, sans « / » final, en minuscules. */
function ce_ha_lien_cle(string $url): string {
    $url = strtolower(trim($url));
    $url = preg_replace('~[?#].*$~', '', $url);
    return rtrim($url, '/');
}

/** Minuscules / majuscules UTF-8, même sans l'extension mbstring. */
function ce_ha_casse(string $s, bool $maj): string {
    if (function_exists('mb_strtoupper')) return $maj ? mb_strtoupper($s, 'UTF-8') : mb_strtolower($s, 'UTF-8');
    $min = ['à','â','ä','ç','é','è','ê','ë','î','ï','ô','ö','ù','û','ü','œ'];
    $ma  = ['À','Â','Ä','Ç','É','È','Ê','Ë','Î','Ï','Ô','Ö','Ù','Û','Ü','Œ'];
    return $maj ? str_replace($min, $ma, strtoupper($s)) : str_replace($ma, $min, strtolower($s));
}

/** Titre HelloAsso rendu lisible : sans « - CANNES ECHECS », sans majuscules criardes. */
function ce_ha_titre(string $t): string {
    $t = trim(preg_replace('~\s+~u', ' ', $t));
    $t = preg_replace('~\s*[-–—|:]\s*cannes\s*[ée]checs\s*$~iu', '', $t);
    $lettres = preg_replace('~[^\p{L}]~u', '', $t);
    if ($lettres !== '' && $lettres === ce_ha_casse($lettres, true)) {
        $t = ce_ha_casse($t, false);
        $t = preg_replace_callback('~^\X~u', fn($m) => ce_ha_casse($m[0], true), $t);
        $t = preg_replace_callback('~\b(pico|fij|ffe|fide)\b~u', fn($m) => strtoupper($m[1]), $t);
    }
    return $t;
}

/** Date HelloAsso (ISO, avec ou sans fuseau) → DateTimeImmutable à l'heure de Paris. */
function ce_ha_date(?string $iso): ?DateTimeImmutable {
    if (!$iso) return null;
    try {
        $tz = new DateTimeZone(CE_HA_TZ);
        $d = new DateTimeImmutable($iso, $tz);       // sans fuseau : lu comme heure de Paris
        return $d->setTimezone($tz);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Formulaires HelloAsso (réponse de /v5/organizations/{slug}/forms) → entrées du calendrier.
 * Ne garde que les billetteries (Event) publiques qui ne sont pas terminées.
 * Retour : ['pico' => [...], 'evenements' => [...]] au format de CALENDRIER.
 */
function ce_ha_normaliser(array $forms, DateTimeImmutable $maintenant): array {
    $out = ['pico' => [], 'evenements' => []];
    $auj = $maintenant->setTimezone(new DateTimeZone(CE_HA_TZ))->format('Y-m-d');
    foreach ($forms as $f) {
        if (!is_array($f)) continue;
        if (($f['formType'] ?? 'Event') !== 'Event') continue;
        if (isset($f['state']) && $f['state'] !== 'Public') continue;
        $debut = ce_ha_date($f['startDate'] ?? null);
        $url   = (string) ($f['url'] ?? '');
        if (!$debut || $url === '') continue;
        $fin   = ce_ha_date($f['endDate'] ?? null) ?: $debut;
        if ($fin->format('Y-m-d') < $auj) continue;                       // déjà passé
        $heure = $debut->format('H:i') === '00:00' ? '' : $debut->format('G\hi');
        $titre = ce_ha_titre((string) ($f['title'] ?? ''));
        if (stripos($titre, 'pico') !== false) {
            $out['pico'][] = ['date' => $debut->format('Y-m-d'), 'heure' => $heure, 'nom' => '', 'lien' => $url];
            continue;
        }
        $out['evenements'][] = [
            'date'        => $debut->format('Y-m-d'),
            'fin'         => $fin->format('Y-m-d') > $debut->format('Y-m-d') ? $fin->format('Y-m-d') : '',
            'heure'       => $heure,
            'titre'       => $titre,
            'desc'        => trim((string) ($f['description'] ?? '')),
            'cat'         => preg_match('~\bstages?\b~iu', $titre) ? 'stages' : 'tournois',
            'lien'        => '',
            'inscription' => $url,
            'lieu'        => '',
            'vedette'     => false,
        ];
    }
    return $out;
}

/** Calendrier saisi à la main + événements HelloAsso normalisés → calendrier affiché. */
function ce_cal_fusion(array $cal, array $ha): array {
    $cal += ['pico' => [], 'rapide' => [], 'evenements' => []];

    // PICO : une seule ligne par date ; la ligne manuelle garde son nom, HelloAsso complète le lien
    foreach ($ha['pico'] ?? [] as $p) {
        $trouve = false;
        foreach ($cal['pico'] as &$m) {
            if (($m['date'] ?? '') === $p['date']) {
                $trouve = true;
                if (empty($m['lien'])) $m['lien'] = $p['lien'];
                if (empty($m['heure'])) $m['heure'] = $p['heure'];
                break;
            }
        }
        unset($m);
        if (!$trouve) $cal['pico'][] = $p;
    }

    // Autres événements : la version manuelle (même lien d'inscription) l'emporte
    $liens_manuels = [];
    foreach ($cal['evenements'] as $e) {
        if (!empty($e['inscription'])) $liens_manuels[ce_ha_lien_cle($e['inscription'])] = true;
    }
    foreach ($ha['evenements'] ?? [] as $e) {
        if (isset($liens_manuels[ce_ha_lien_cle($e['inscription'])])) continue;
        $double = false;
        foreach ($cal['evenements'] as &$m) {
            if (($m['date'] ?? '') === $e['date'] && ce_ha_casse(trim($m['titre'] ?? ''), false) === ce_ha_casse($e['titre'], false)) {
                if (empty($m['inscription'])) $m['inscription'] = $e['inscription'];
                $double = true;
                break;
            }
        }
        unset($m);
        if (!$double) $cal['evenements'][] = $e;
    }

    // « Ne pas afficher » coché : l'événement sert seulement à masquer sa version HelloAsso
    $cal['evenements'] = array_values(array_filter($cal['evenements'], fn($e) => empty($e['masquer'])));
    foreach ($cal['evenements'] as &$e) unset($e['masquer']);
    unset($e);

    foreach (['pico', 'rapide', 'evenements'] as $k) {
        usort($cal[$k], fn($a, $b) => strcmp($a['date'] ?? '', $b['date'] ?? ''));
    }
    return $cal;
}

/* ───────────────────────── Appels à l'API (WordPress) ───────────────────────── */

if (defined('CE_TEST')) return;

function ce_ha_config(): array {
    return [
        'actif'  => (bool) ce_opt('ha_auto', false),
        'slug'   => trim((string) ce_opt('ha_slug', 'association-cannes-echecs')),
        'id'     => trim((string) ce_opt('ha_client_id', '')),
        'secret' => trim((string) ce_opt('ha_client_secret', '')),
    ];
}

function ce_ha_statut(string $message, bool $ok): void {
    update_option('ce_ha_statut', ['ok' => $ok, 'message' => $message, 'quand' => current_time('mysql')], false);
}

/** Jeton d'accès (valable 30 min, gardé en cache : on n'en redemande pas à chaque visite). */
function ce_ha_jeton(array $cfg): ?string {
    $jeton = get_transient('ce_ha_jeton');
    if ($jeton) return $jeton;
    $r = wp_remote_post(CE_HA_API . '/oauth2/token', [
        'timeout' => 8,
        'body'    => ['grant_type' => 'client_credentials', 'client_id' => $cfg['id'], 'client_secret' => $cfg['secret']],
    ]);
    if (is_wp_error($r)) { ce_ha_statut('HelloAsso injoignable : ' . $r->get_error_message(), false); return null; }
    $code = wp_remote_retrieve_response_code($r);
    $json = json_decode(wp_remote_retrieve_body($r), true);
    if ($code !== 200 || empty($json['access_token'])) {
        ce_ha_statut('Clé API refusée par HelloAsso (code ' . $code . '). Vérifiez le Client ID et le Client Secret.', false);
        return null;
    }
    set_transient('ce_ha_jeton', $json['access_token'], max(60, (int) ($json['expires_in'] ?? 1800) - 120));
    return $json['access_token'];
}

/** Événements HelloAsso du club, normalisés ; [] si la synchronisation est coupée. */
function ce_ha_evenements(): array {
    $cfg = ce_ha_config();
    if (!$cfg['actif'] || $cfg['id'] === '' || $cfg['secret'] === '' || $cfg['slug'] === '') return [];
    $forms = get_transient('ce_ha_forms');
    if (!is_array($forms)) {
        $forms = null;
        $jeton = ce_ha_jeton($cfg);
        if ($jeton) {
            $url = CE_HA_API . '/v5/organizations/' . rawurlencode($cfg['slug']) . '/forms?formTypes=Event&states=Public&pageSize=100';
            $r = wp_remote_get($url, ['timeout' => 8, 'headers' => ['Authorization' => 'Bearer ' . $jeton]]);
            $code = is_wp_error($r) ? 0 : wp_remote_retrieve_response_code($r);
            $json = $code === 200 ? json_decode(wp_remote_retrieve_body($r), true) : null;
            if (is_array($json) && isset($json['data']) && is_array($json['data'])) {
                $forms = $json['data'];
                update_option('ce_ha_forms_ok', $forms, false);
                ce_ha_statut(count($forms) . ' billetterie(s) publique(s) lue(s) sur HelloAsso.', true);
            } else {
                if ($code === 401) delete_transient('ce_ha_jeton');
                ce_ha_statut(is_wp_error($r) ? 'HelloAsso injoignable : ' . $r->get_error_message()
                    : 'Lecture des événements impossible (code ' . $code . '). Vérifiez le nom HelloAsso du club.', false);
            }
        }
        if ($forms === null) {
            $forms = get_option('ce_ha_forms_ok', []);      // panne : on garde la dernière liste lue
            set_transient('ce_ha_forms', $forms, 600);       // et on réessaie dans 10 min
        } else {
            set_transient('ce_ha_forms', $forms, CE_HA_CACHE_S);
        }
    }
    return ce_ha_normaliser(is_array($forms) ? $forms : [], new DateTimeImmutable('now'));
}

/**
 * Nombre de billets valides d'une billetterie HelloAsso (lien https://www.helloasso.com/…/evenements/{slug}).
 * null si la synchronisation est coupée, le lien n'est pas une billetterie du club, ou HelloAsso ne répond pas.
 * Gardé 15 min en cache : une visite de l'accueil ne déclenche pas un appel à chaque fois.
 */
function ce_ha_nb_inscrits(string $lien): ?int {
    $cfg = ce_ha_config();
    if (!$cfg['actif'] || $cfg['id'] === '' || $cfg['secret'] === '' || $cfg['slug'] === '') return null;
    if (!preg_match('~helloasso\.com/associations/([^/?#]+)/evenements/([^/?#]+)~i', $lien, $m)) return null;
    if (strtolower($m[1]) !== strtolower($cfg['slug'])) return null;
    $cle = 'ce_ha_nb_' . md5(strtolower($m[2]));
    $cache = get_transient($cle);
    if (is_array($cache)) return $cache['n'];
    $jeton = ce_ha_jeton($cfg);
    if (!$jeton) return null;
    $exclus = ['Canceled', 'Refunded', 'Contested', 'Abandoned'];
    $n = 0; $token = ''; $pages = 0;
    do {
        $url = CE_HA_API . '/v5/organizations/' . rawurlencode($cfg['slug']) . '/forms/Event/' . rawurlencode($m[2])
             . '/items?tierTypes=Registration&pageSize=100' . ($token !== '' ? '&continuationToken=' . rawurlencode($token) : '');
        $r = wp_remote_get($url, ['timeout' => 8, 'headers' => ['Authorization' => 'Bearer ' . $jeton]]);
        $code = is_wp_error($r) ? 0 : wp_remote_retrieve_response_code($r);
        $json = $code === 200 ? json_decode(wp_remote_retrieve_body($r), true) : null;
        if (!is_array($json) || !isset($json['data']) || !is_array($json['data'])) {
            if ($code === 401) delete_transient('ce_ha_jeton');
            set_transient($cle, ['n' => null], 600);              // panne : on n'affiche rien, nouvel essai dans 10 min
            return null;
        }
        foreach ($json['data'] as $it) {
            if (!in_array($it['state'] ?? '', $exclus, true)) $n++;
        }
        $suivant = (string) ($json['pagination']['continuationToken'] ?? '');
        $fini = count($json['data']) < 100 || $suivant === '' || $suivant === $token;
        $token = $suivant;
    } while (!$fini && ++$pages < 10);
    set_transient($cle, ['n' => $n], 900);
    return $n;
}

/** Prochain PICO (aujourd'hui → 12 jours, comme l'encart d'accueil) avec son lien d'inscription : ['date' => 'Y-m-d', 'n' => int] ou null. */
function ce_pico_inscrits_semaine(): ?array {
    if (!function_exists('ce_calendrier')) return null;
    $auj = wp_date('Y-m-d');
    $limite = wp_date('Y-m-d', strtotime('+12 days', current_time('timestamp')));
    foreach (ce_calendrier()['pico'] ?? [] as $p) {
        $d = (string) ($p['date'] ?? '');
        if ($d < $auj || $d > $limite || empty($p['lien'])) continue;
        $n = ce_ha_nb_inscrits((string) $p['lien']);
        return $n === null ? null : ['date' => $d, 'n' => $n];
    }
    return null;
}

// Enregistrement de la page Calendrier : relire HelloAsso tout de suite
add_action('acf/save_post', function ($post_id) {
    if ($post_id !== 'options') return;
    delete_transient('ce_ha_forms');
    delete_transient('ce_ha_jeton');
}, 20);

// État de la synchronisation affiché dans l'onglet HelloAsso
add_filter('acf/load_field/key=field_cal_ha_statut', function ($field) {
    $s = get_option('ce_ha_statut');
    if (!ce_ha_config()['actif']) {
        $field['message'] = 'Synchronisation désactivée.';
    } elseif (!is_array($s)) {
        $field['message'] = 'Pas encore de lecture : enregistrez la page, puis ouvrez l\'Agenda du site.';
    } else {
        $field['message'] = ($s['ok'] ? '✅ ' : '⚠️ ') . esc_html($s['message']) . '<br><small>Dernière tentative : ' . esc_html($s['quand']) . '</small>';
        // Inscrits du prochain PICO (affichés sur l'accueil dès 12 jours avant le PICO, à partir de CE_PICO_SEUIL)
        $auj = wp_date('Y-m-d');
        foreach (function_exists('ce_calendrier') ? (ce_calendrier()['pico'] ?? []) : [] as $p) {
            if (($p['date'] ?? '') < $auj || empty($p['lien'])) continue;
            $n = ce_ha_nb_inscrits((string) $p['lien']);
            $field['message'] .= '<br>👥 PICO du ' . esc_html(wp_date('j/m', strtotime($p['date']))) . ' : '
                . ($n === null ? 'nombre d\'inscrits non lu (lien d\'inscription hors HelloAsso ?)' : $n . ' inscrit' . ($n > 1 ? 's' : '') . ' sur HelloAsso')
                . ' <small>(affiché sur l\'accueil dès 12 jours avant le PICO, à partir de ' . CE_PICO_SEUIL . ')</small>';
            break;
        }
    }
    return $field;
});
