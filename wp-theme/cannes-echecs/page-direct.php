<?php
/**
 * Template de la page « En direct » (slug WordPress : direct).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-direct" class="page active">
  <section class="hero-shared direct-hero">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>En direct</span></div>
      <div class="direct-tete">
        <div>
          <h1><?php echo ce_txt('direct_c314818c'); ?></h1>
        </div>
        <div class="suivi-direct direct-outils" data-suivi-barre></div>
      </div>
    </div>
  </section>
  <section class="direct-corps" style="background:var(--ivoire)">
    <div class="container">
      <?php echo shortcode_exists('suivi_tournoi') ? do_shortcode('[suivi_tournoi]') : '<p>Le suivi des joueurs sera bientôt disponible.</p>'; ?>
    </div>
  </section>
</div><!-- fin page-direct -->

<?php get_footer(); ?>
