<?php
/**
 * Complète UNE fois les actualités importées du site statique : résumé des cartes
 * et cadrage de la photo (inc/actus-complement.json, généré par build-wp-import.js).
 * Ne remplit que les champs encore vides : une modification faite dans l'admin n'est jamais écrasée.
 */
if (!defined('ABSPATH')) exit;

function ce_actus_complement_appliquer() {
    if (get_option('ce_actus_complement_v1') || !function_exists('update_field')) return;
    $fichier = __DIR__ . '/actus-complement.json';
    $data = is_readable($fichier) ? json_decode((string) file_get_contents($fichier), true) : null;
    if (!is_array($data)) return;

    foreach ($data as $slug => $c) {
        $post = get_page_by_path($slug, OBJECT, 'actualite');
        if (!$post) continue;
        $id = $post->ID;
        if (!empty($c['resume']) && (string) get_field('resume', $id) === '') {
            update_field('resume', $c['resume'], $id);
        }
        if (!empty($c['cadrage']) && $c['cadrage'] !== 'center' && !get_field('cadrage_photo', $id)) {
            update_field('cadrage_photo', $c['cadrage'], $id);
        }
        if (!empty($c['entiere']) && !get_field('photo_entiere', $id)) {
            update_field('photo_entiere', 1, $id);
        }
    }
    update_option('ce_actus_complement_v1', gmdate('c'), false);
}
add_action('admin_init', 'ce_actus_complement_appliquer');
