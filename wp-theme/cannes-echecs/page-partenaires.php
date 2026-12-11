<?php
/**
 * Template de la page « Partenaires » (slug WordPress : partenaires).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-partenaires" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Partenaires</span></div>
      <h1>Nos <em>partenaires</em></h1>
      <p class="hero-desc">Ils soutiennent Cannes Échecs et contribuent au rayonnement des échecs sur la Côte d'Azur.</p>
    </div>
  </section>

  <!-- Partenaires principaux -->
  <section style="padding:80px 0;background:#fff">
    <div class="container">
      <div class="section-header center" style="margin-bottom:48px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)">Ils nous font confiance</h2>
      </div>
      <div class="part-grid">
<?php echo ce_html_partenaires(); ?>
      </div>

    </div>
  </section>

  <!-- Devenir partenaire -->
  <section class="part-cta">
    <div class="container part-cta-in">
      <div>
        <h2>Devenez partenaire de Cannes Échecs</h2>
        <p>Entreprise ou commerce, soutenez un club formateur cannois et ses événements. Parlons&#8209;en&nbsp;: nous construisons chaque partenariat avec vous.</p>
      </div>
      <div class="part-cta-act">
        <button class="btn btn-gold" onclick="goToContactSujet('partenariat')">Nous contacter</button>
        <a href="mailto:info@cannes-echecs.fr">info@cannes-echecs.fr</a>
      </div>
    </div>
  </section>
</div><!-- fin page-partenaires -->

<?php get_footer(); ?>
