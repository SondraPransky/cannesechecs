<?php
/**
 * header.php — Cannes Échecs
 * <head> + navbar. Metas SEO/OG : ce_meta_tags() dans functions.php (hook wp_head).
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-cannes-echecs.png">
<link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-cannes-echecs.png">
<meta name="theme-color" content="#1E3A5F">
<script defer data-domain="cannes-echecs.fr" src="https://plausible.io/js/script.js"></script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link" href="#app">Aller au contenu principal</a>

<svg width="0" height="0" style="position:absolute;overflow:hidden" aria-hidden="true" focusable="false">
  <symbol id="ic-trophy" viewBox="0 0 24 24"><path d="M7 4h10v5a5 5 0 0 1-10 0V4Z"/><path d="M7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3"/><path d="M12 14v3M9 21h6M10 21a2 2 0 0 1 4 0"/></symbol>
  <symbol id="ic-cap" viewBox="0 0 24 24"><path d="M12 4 2 9l10 5 10-5-10-5Z"/><path d="M6 11.5V16c0 1 2.7 2.5 6 2.5s6-1.5 6-2.5v-4.5"/><path d="M22 9v4.5"/></symbol>
  <symbol id="ic-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/><path d="M16 5.5a3 3 0 0 1 0 5.5M20.5 20a5.5 5.5 0 0 0-3.5-5.1"/></symbol>
  <symbol id="ic-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.2"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></symbol>
  <symbol id="ic-medal" viewBox="0 0 24 24"><circle cx="12" cy="9" r="5"/><path d="M9 13.3 7.5 21 12 18.5 16.5 21 15 13.3"/></symbol>
  <symbol id="ic-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9.5h18M8 3v4M16 3v4"/></symbol>
  <symbol id="ic-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.2l3 1.8"/></symbol>
  <symbol id="ic-pin" viewBox="0 0 24 24"><path d="M12 21s7-5.7 7-11a7 7 0 0 0-14 0c0 5.3 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
  <symbol id="ic-phone" viewBox="0 0 24 24"><path d="M6 3h3l1.4 5-2 1.4a12 12 0 0 0 6 6l1.4-2 5 1.4v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4 5.2 2 2 0 0 1 6 3Z"/></symbol>
  <symbol id="ic-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/></symbol>
  <symbol id="ic-card" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/></symbol>
  <symbol id="ic-school" viewBox="0 0 24 24"><path d="M4 21V10l8-4.5 8 4.5v11"/><path d="M2 21h20M9.5 21v-4.5h5V21"/><path d="M12 5.5V2.5"/></symbol>
  <symbol id="ic-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3.6"/></symbol>
  <symbol id="ic-bolt" viewBox="0 0 24 24"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/></symbol>
  <symbol id="ic-leaf" viewBox="0 0 24 24"><path d="M4 20c0-8 6-14 16-15C19 14 13 20 5 20"/><path d="M4.5 19.5c3-4 6-6 10-8"/></symbol>
  <symbol id="ic-snow" viewBox="0 0 24 24"><path d="M12 2v20M2 12h20M5 5l14 14M19 5 5 19"/></symbol>
  <symbol id="ic-sprout" viewBox="0 0 24 24"><path d="M12 22v-8.5"/><path d="M12 14c0-3-2-5-6-5 0 4 3 5 6 5Z"/><path d="M12 12.5c0-3 2-5 6-5 0 4-3 5-6 5Z"/></symbol>
  <symbol id="ic-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M5 5l1.8 1.8M17.2 17.2 19 19M19 5l-1.8 1.8M6.8 17.2 5 19"/></symbol>
  <symbol id="ic-facebook" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M15.4 21v-7.4h2.5l.37-2.9h-2.87V8.86c0-.84.23-1.41 1.43-1.41h1.53V4.86c-.26-.03-1.18-.11-2.24-.11-2.22 0-3.74 1.35-3.74 3.84v2.14H9.9v2.9h2.51V21h2.99Z"/></symbol>
  <symbol id="ic-instagram" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4.5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="3.6" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="16.5" cy="7.5" r="1.15" fill="currentColor" stroke="none"/></symbol>
  <symbol id="ic-x" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M17.53 4.5h2.55l-5.57 6.37L21 19.5h-5.13l-4.02-5.25L7.25 19.5H4.7l5.96-6.81L4 4.5h5.26l3.63 4.8L17.53 4.5Zm-.9 13.47h1.42L8.44 5.95H6.92l9.71 12.02Z"/></symbol>
</svg>

<nav class="navbar">
  <div class="container navbar-inner">
    <div class="nav-logo" onclick="goTo('home')" role="link" tabindex="0" aria-label="Cannes Échecs, retour à l'accueil">
      <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-cannes-echecs.png" alt="Cannes Échecs" class="nav-logo-img"
           onerror="this.style.display='none';document.getElementById('nav-logo-fallback').style.display='flex'">
      <div id="nav-logo-fallback" style="display:none;width:54px;height:54px;background:var(--gold);border-radius:8px;align-items:center;justify-content:center;font-size:20px;font-weight:900;color:var(--noir);flex-shrink:0">♟</div>
      <div class="nav-logo-text">
        <span class="l1">Cannes</span>
        <span class="l2">Échecs</span>
      </div>
    </div>
    <div class="nav-menu">
      <div class="nav-item">
        <button class="nav-link" id="nav-club">Club <span class="chevron">▾</span></button>
        <div class="dropdown">
          <a href="<?php echo esc_url(home_url('/actualites/')); ?>">Actualités</a>
          <a href="<?php echo esc_url(home_url('/club/')); ?>">Présentation</a>
          <a href="<?php echo esc_url(home_url('/horaires/')); ?>">Horaires & Tarifs</a>
          <a href="<?php echo esc_url(home_url('/adhesion/')); ?>">Formules d'adhésion</a>
          <a href="<?php echo esc_url(home_url('/partenaires/')); ?>">Partenaires</a>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
        </div>
      </div>
      <div class="nav-item">
        <button class="nav-link" id="nav-tournois">Tournois <span class="chevron">▾</span></button>
        <div class="dropdown">
          <a href="<?php echo esc_url(home_url('/tournois/')); ?>#tournois-t-pico">PICO jeunes</a>
          <a href="<?php echo esc_url(home_url('/tournois/')); ?>#tournois-t-rapide">Rapide du vendredi</a>
          <a href="<?php echo esc_url(home_url('/tournois/')); ?>#tournois-t-paques">Open de Pâques</a>
        </div>
      </div>
      <div class="nav-item">
        <?php if (ce_fij_visible()) : ?><a class="nav-link nav-link-fij" id="nav-fij" href="<?php echo esc_url(home_url('/fij/')); ?>">FIJ <?php echo ce_fij_annee(); ?></a><?php endif; ?>
      </div>
      <div class="nav-item">
        <button class="nav-link" id="nav-activites">Activités <span class="chevron">▾</span></button>
        <div class="dropdown">
          <a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-cours">Cours & Formation</a>
          <a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-stages">Stages</a>
          <a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-scolaire">Interventions scolaires</a>
        </div>
      </div>
      <div class="nav-item">
        <a class="nav-link" id="nav-agenda" href="<?php echo esc_url(home_url('/agenda/')); ?>">Agenda</a>
      </div>
      <!-- « En direct » : réservé à WordPress (données du plugin Suivi tournoi), masqué sur le site statique -->
      <div class="nav-item">
        <a class="nav-link" id="nav-direct" href="<?php echo esc_url(home_url('/direct/')); ?>">En direct</a>
      </div>
    </div>
    <a class="nav-cta" href="<?php echo esc_url(home_url('/adhesion/')); ?>">S'inscrire</a>
    <!-- Hamburger (mobile uniquement) -->
    <button class="nav-hamburger" id="nav-hamburger" onclick="toggleMobileNav()" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
  <!-- Menu mobile overlay -->
  <div class="nav-mobile" id="nav-mobile">
    <!-- Même découpage que le menu ordinateur : Club, Tournois et Activités se déplient -->
    <details class="nav-mobile-groupe">
      <summary class="nav-mobile-link">Club</summary>
      <div class="nav-mobile-sous">
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/actualites/')); ?>">Actualités</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/club/')); ?>">Présentation</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/horaires/')); ?>">Horaires & Tarifs</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/adhesion/')); ?>">Formules d'adhésion</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/partenaires/')); ?>">Partenaires</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
      </div>
    </details>
    <details class="nav-mobile-groupe">
      <summary class="nav-mobile-link">Tournois</summary>
      <div class="nav-mobile-sous">
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/tournois/')); ?>#tournois-t-pico">PICO jeunes</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/tournois/')); ?>#tournois-t-rapide">Rapide du vendredi</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/tournois/')); ?>#tournois-t-paques">Open de Pâques</a>
      </div>
    </details>
    <?php if (ce_fij_visible()) : ?><a class="nav-mobile-link gold" href="<?php echo esc_url(home_url('/fij/')); ?>">FIJ <?php echo ce_fij_annee(); ?></a><?php endif; ?>
    <details class="nav-mobile-groupe">
      <summary class="nav-mobile-link">Activités</summary>
      <div class="nav-mobile-sous">
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/activites/')); ?>#activites-cours">Cours & Formation</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/activites/')); ?>#activites-stages">Stages</a>
        <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/activites/')); ?>#activites-scolaire">Interventions scolaires</a>
      </div>
    </details>
    <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/agenda/')); ?>">Agenda</a>
    <a class="nav-mobile-link" href="<?php echo esc_url(home_url('/direct/')); ?>">En direct</a>
    <a class="nav-mobile-cta" href="<?php echo esc_url(home_url('/adhesion/')); ?>">S'inscrire</a>
  </div>
</nav>

<main id="app" tabindex="-1">
