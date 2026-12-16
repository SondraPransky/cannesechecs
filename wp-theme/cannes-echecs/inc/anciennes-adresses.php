<?php
/**
 * Anciennes adresses du site WMaker (…_a557.html pour les articles, …_r12.html pour les rubriques).
 *
 * Avant : le .htaccess les renvoyait toutes vers /actualites/ → Google y voyait des « soft 404 ».
 * Maintenant (la ligne _aNNN/_rNN est retirée du .htaccess, c'est WordPress qui les reçoit) :
 *  - les quelques anciens articles repris à l'identique sur le nouveau site → redirection 301 vers eux ;
 *  - tous les autres → « 410 Gone » (page qui n'existe plus) : Google les oublie proprement.
 * Pas de correspondance automatique par les titres : testée, elle se trompait (PICO d'avril → PICO de mars…).
 */
if (!defined('ABSPATH')) exit;

/** Numéro d'article WMaker → chemin sur le nouveau site. */
const CE_ANCIENS_ARTICLES = [
    557 => '/actualites/pico-noel/',   // PICO de Noël 2025 : une centaine d'enfants, Julia, Maximilian et Thomas
    309 => '/fij/',                    // FIJ 2027 : le programme complet
];

add_action('template_redirect', function () {
    if (!is_404()) return;
    $chemin = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
    if (!preg_match('~^/[^/]*_([ar])(\d+)\.html$~u', $chemin, $m)) return;
    if ($m[1] === 'a' && isset(CE_ANCIENS_ARTICLES[(int) $m[2]])) {
        wp_safe_redirect(home_url(CE_ANCIENS_ARTICLES[(int) $m[2]]), 301);
        exit;
    }
    status_header(410); // la page 404 du thème s'affiche quand même pour les visiteurs
    nocache_headers();
}, 0);
