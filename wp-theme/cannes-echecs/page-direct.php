<?php
/**
 * Template de la page « En direct » (slug WordPress : direct).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-direct" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>En direct</span></div>
      <div class="direct-tete">
        <div>
          <h1>Les Cannois en tournoi</h1>
          <p class="hero-desc">Les résultats des joueurs du club, ronde par ronde, mis à jour automatiquement.</p>
        </div>
        <div class="suivi-direct direct-outils" data-suivi-barre></div>
      </div>
    </div>
  </section>
  <section style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire)">
    <div class="container">
      <?php echo shortcode_exists('suivi_tournoi') ? do_shortcode('[suivi_tournoi]') : '<p>Le suivi des joueurs sera bientôt disponible.</p>'; ?>
    </div>
  </section>
</div><!-- fin page-direct -->

<?php get_footer(); ?>
