<?php
/**
 * Template de la page « Le Club » (slug WordPress : club).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-club" class="page active">

  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Le Club</span></div>
      <h1><?php echo ce_txt_riche('club_aa64c420'); ?></h1>
      <p class="hero-desc"><?php echo ce_txt('club_102ef1a2'); ?></p>
    </div>
  </section>

  <!-- Histoire -->
  <section class="club-histoire">
    <div class="container">
      <div class="club-histoire-grid">
        <div class="club-histoire-text">
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:20px"><?php echo ce_txt_riche('club_1ae9ab9b'); ?></h2>
          <div class="gold-bar"></div>
          <p><?php echo ce_txt('club_a4c272cd'); ?></p>
          <p><?php echo ce_txt('club_d871bcdb'); ?></p>
          <p><?php echo ce_txt('club_09feab04'); ?> <?php echo esc_html(ce_membres()); ?> <?php echo ce_txt('club_25cf92d7'); ?> <?php echo ce_nb_mot(ce_nb_titres()); ?> <?php echo ce_txt('club_9e43a683'); ?></p>
        </div>
        <figure class="club-histoire-img club-histoire-photo"><img src="<?php echo esc_url(ce_photo_club_url()); ?>" alt="Les jeunes de Cannes Échecs au Championnat de France Jeunes à Albi" width="1000" height="750" loading="lazy" decoding="async"><figcaption class="chi-cap"><?php echo ce_txt('club_4bd18f83'); ?></figcaption></figure>
      </div>
    </div>
  </section>

  <!-- Palmarès -->
  <section class="club-palmares">
    <div class="container">
      <div class="palm-in">
        <span class="palm-eyebrow"><?php echo ce_txt('club_9586097f'); ?></span>
        <div class="palm-lead">
          <div class="palm-x"><?php echo ce_nb_titres(); ?>×</div>
          <div class="palm-lead-txt">
            <h2><?php echo ce_txt_riche('club_357ce8e5'); ?></h2>
            <p><?php echo ce_txt_riche('club_8e5476f5'); ?></p>
          </div>
        </div>
        <div class="palm-groups"><?php echo ce_html_palmares(); ?></div>
        <div class="palm-second">
          <?php echo ce_html_palmares_second(); ?>
          <br><a href="https://www.echecs.asso.fr/Tournois/Palmares/TOPJeunes_Palmares.pdf" target="_blank" rel="noopener noreferrer" class="palm-link"><?php echo ce_txt('club_fe3ab5ee'); ?></a>
        </div>
      </div>
    </div>
  </section>

  <!-- Équipe -->
  <section class="club-equipe" style="background:var(--ivoire)">
    <div class="container">
      <div class="section-header center" style="margin-bottom:40px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('club_a81924e0'); ?></h2>
      </div>
      <div class="equipe-grid" id="equipe-grid"></div>
    </div>
  </section>

  <section class="section-cta">
    <div class="cta-inner">
      <h2><?php echo ce_txt_riche('club_dd56e7c6'); ?></h2>
      <p><?php echo ce_txt('club_ea204c52'); ?> <?php echo esc_html(ce_saison()); ?>.</p>
      <div class="cta-btns">
        <button class="btn btn-gold btn-lg" onclick="goTo('adhesion')"><?php echo ce_txt('club_65063d29'); ?></button>
      </div>
    </div>
  </section>
</div><!-- fin page-club -->

<?php get_footer(); ?>
