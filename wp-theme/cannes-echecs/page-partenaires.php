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
      <h1><?php echo ce_txt_riche('partenaires_7557f2d0'); ?></h1>
      <p class="hero-desc"><?php echo ce_txt('partenaires_13472b43'); ?></p>
    </div>
  </section>

  <!-- Partenaires principaux -->
  <section style="padding:80px 0;background:#fff">
    <div class="container">
      <div class="section-header center" style="margin-bottom:48px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('partenaires_09e359b4'); ?></h2>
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
        <h2><?php echo ce_txt('partenaires_f5df963e'); ?></h2>
        <p><?php echo ce_txt('partenaires_677155ae'); ?></p>
      </div>
      <div class="part-cta-act">
        <button class="btn btn-gold" onclick="goToContactSujet('partenariat')"><?php echo ce_txt('partenaires_c552303a'); ?></button>
        <a href="mailto:<?php echo esc_attr(ce_club_email()); ?>"><?php echo esc_html(ce_club_email()); ?></a>
      </div>
    </div>
  </section>
</div><!-- fin page-partenaires -->

<?php get_footer(); ?>
