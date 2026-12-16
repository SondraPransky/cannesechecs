<?php
/**
 * Anciennes adresses du site WMaker (…_a557.html pour les articles, …_r12.html pour les rubriques).
 *
 * Avant : le .htaccess les renvoyait toutes vers /actualites/ → Google y voyait des « soft 404 ».
 * L'ancien site et le nouveau n'ont aucun contenu en commun : ces adresses répondent donc
 * « 410 Gone » (page qui n'existe plus) et Google les oublie proprement.
 * Prérequis : la ligne _aNNN/_rNN est retirée du .htaccess, pour que WordPress reçoive ces adresses.
 */
if (!defined('ABSPATH')) exit;

add_action('template_redirect', function () {
    if (!is_404()) return;
    $chemin = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
    if (!preg_match('~^/[^/]*_[ar]\d+\.html$~u', $chemin)) return;
    status_header(410); // la page 404 du thème s'affiche quand même pour les visiteurs
    nocache_headers();
}, 0);
