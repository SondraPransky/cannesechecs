<?php
/**
 * archive-actualite.php — /actualites/
 * Toutes les actualités dans la page (cartes crawlables) ; le JS en montre 12
 * puis le bouton « Voir plus d'actualités », comme le site statique.
 * Les filtres et la recherche portent sur tous les articles.
 */
get_header(); ?>

<div id="page-actualites" class="page active">

  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Actualités</span></div>
      <h1>Actualités</h1>
      <p class="hero-desc">Résultats, événements et vie du club.</p>
    </div>
  </section>

  <div class="archive-filtres">
    <div class="container archive-filtres-inner">
      <button class="filtre-btn active-gold">Toutes</button>
      <button class="filtre-btn">Résultats</button>
      <button class="filtre-btn" title="À venir — aucun article de formation pour l'instant">Formation</button>
      <button class="filtre-btn">Tournois</button>
      <button class="filtre-btn">Scolaire</button>
      <button class="filtre-btn">Club</button>
      <div class="archive-search">
        <input type="search" id="actu-search" placeholder="Rechercher un joueur, un tournoi…" aria-label="Rechercher dans les actualités" autocomplete="off">
      </div>
    </div>
  </div>

  <section class="archive-grid-section">
    <div class="container">
      <div class="archive-grid">
        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>
            <?php echo ce_actu_card(get_post(), true); ?>
          <?php endwhile; ?>
        <?php else : ?>
          <p style="grid-column:1/-1;text-align:center;color:var(--muted);font-style:italic;padding:48px 0;font-size:15px">Les premières actualités du club arrivent bientôt.</p>
        <?php endif; ?>
      </div>
      <div class="actu-plus" hidden>
        <button type="button" class="btn btn-outline-dark" id="actu-plus-btn">Voir plus d'actualités</button>
      </div>
    </div>
  </section>
</div><!-- fin page-actualites -->

<?php get_footer(); ?>
