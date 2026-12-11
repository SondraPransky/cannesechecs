<?php
/**
 * front-page.php — Accueil Cannes Échecs.
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer ici.
 * Les 4 dernières actualités sont rendues côté PHP (ce_actu_card).
 * Le widget héro est piloté par ACF (Réglages CE → Encart d'accueil) via CE_HERO_MODE.
 */
get_header(); ?>

<div id="page-home" class="page active">

  <!-- Hero -->
  <section class="home-hero">
    <div class="hero-board" aria-hidden="true"></div>
    <div class="hero-light" aria-hidden="true"></div>
    <div class="container">
      <div class="home-hero-grid">
        <div>

          <h1><?php echo ce_txt_riche('accueil_a0247ce9'); ?></h1>
          <p class="sub"><?php echo ce_txt('accueil_3741a804'); ?></p>
          <p class="desc"><?php echo ce_txt('accueil_eec6852f'); ?> <?php echo ce_nb_mot(ce_nb_titres()); ?> <?php echo ce_txt('accueil_e5cbe099'); ?> <?php echo esc_html(ce_membres()); ?> <?php echo ce_txt('accueil_09705d44'); ?></p>
          <div class="home-hero-btns">
            <button class="btn btn-gold" onclick="goTo('adhesion')"><?php echo ce_txt('accueil_b441e8c9'); ?></button>
            <button class="btn btn-outline-white" onclick="goTo('club')"><?php echo ce_txt('accueil_a8c17773'); ?></button>
          </div>
        </div>
        <div class="hero-droite">
          <!-- Film de présentation : chargé seulement au clic (11 Mo), lecture avec le son et les commandes -->
          <div class="film-cadre">
            <video id="film-club" class="film-video" preload="none" playsinline poster="<?php echo esc_url(get_template_directory_uri()); ?>/assets/video/cannes-echecs-1-minute.jpg">
              <source src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/video/cannes-echecs-1-minute.mp4" type="video/mp4">
            </video>
            <button type="button" class="film-play" onclick="lancerFilm()" aria-label="Lire la vidéo de présentation du club (1 minute, avec le son)">
              <span class="film-rond" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
              <span class="film-duree"><?php echo ce_txt('accueil_7adeec60'); ?></span>
            </button>
          </div>
          <div class="fij-hero-card" id="hero-widget">
            <h2><?php echo ce_txt('accueil_894bf915'); ?> <?php echo ce_fij_annee(); ?></h2>
            <div class="cd-title"><?php echo ce_txt('accueil_ac66d7ab'); ?></div>
            <div class="cd cd-sm" style="margin-bottom:20px">
              <div class="u"><span class="n" id="h-cd-j">--</span><span class="l"><?php echo ce_txt('accueil_d828e6c3'); ?></span></div>
              <span class="sep">:</span>
              <div class="u"><span class="n" id="h-cd-h">--</span><span class="l"><?php echo ce_txt('accueil_2618187b'); ?></span></div>
              <span class="sep">:</span>
              <div class="u"><span class="n" id="h-cd-m">--</span><span class="l"><?php echo ce_txt('accueil_78d811e9'); ?></span></div>
            </div>
            <button class="btn btn-gold btn-full btn-sm" onclick="goTo('fij')"><?php echo ce_txt('accueil_7e5f04ab'); ?> <?php echo ce_fij_annee(); ?></button>
            <div class="fij-hero-stats">
              <div class="fij-hs"><div class="n"><?php echo ce_txt('accueil_77f10fba'); ?></div><div class="l"><?php echo ce_txt('accueil_d4862e2c'); ?></div></div>
              <div class="fij-hs"><div class="n"><?php echo ce_txt('accueil_a30cd012'); ?></div><div class="l"><?php echo ce_txt('accueil_f634bdf4'); ?></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Barre stats -->
  <div class="stats-band">
    <div class="container stats-band-inner">
      <div class="sb-item"><div class="sb-num"><?php echo esc_html(ce_membres()); ?>+</div><div class="sb-label"><?php echo ce_txt('accueil_d3ea5c3e'); ?></div></div>
      <div class="sb-item"><div class="sb-num"><?php echo ce_nb_titres(); ?>×</div><div class="sb-label"><?php echo ce_txt('accueil_294d0e60'); ?></div></div>
      <div class="sb-item"><div class="sb-num"><?php echo esc_html(ce_ans_scolaire()); ?>+</div><div class="sb-label"><?php echo ce_txt('accueil_c799eb9b'); ?></div></div>
      <div class="sb-item"><div class="sb-num"><?php echo ce_txt('accueil_94b0470f'); ?></div><div class="sb-label"><?php echo ce_txt('accueil_c17bec59'); ?></div></div>
    </div>
  </div>

  <!-- Dernières actualités -->
  <section class="section-actus">
    <div class="container">
      <div class="section-actus-header">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('accueil_eeff7cc5'); ?></h2>
        </div>
        <a class="link-all" href="<?php echo esc_url(home_url('/actualites/')); ?>"><?php echo ce_txt('accueil_6c313eb0'); ?></a>
      </div>
      <!-- Les 4 dernières actus sont générées automatiquement depuis ARTICLES (JS) -->
      <div class="actu-grid" id="home-actus-grid">
        <?php
        $latest = get_posts(['post_type' => 'actualite', 'numberposts' => 4, 'post_status' => 'publish']);
        if ($latest) {
            foreach ($latest as $p) { echo ce_actu_card($p, false); }
        } else {
            echo '<p style="color:var(--muted);font-style:italic">Les premières actualités arrivent bientôt.</p>';
        }
        ?>
      </div>
    </div>
  </section>

  <!-- Section FIJ : l'affiche en billet de festival, le talon porte le compte à rebours et l'inscription (choix de Mathilde, 2026-12-10) -->
  <section class="section-fij">
    <div class="container">
      <div class="fij-grid">
        <div class="fij-text">
          <h2><?php echo ce_txt_riche('accueil_c77172fb'); ?></h2>
          <div class="gold-bar"></div>
          <p class="desc"><?php echo esc_html(ce_opt('fij_accueil_texte', 'Chaque février au Palais des Festivals, Cannes Échecs organise les tournois d\'échecs du plus grand festival de jeux du monde.')); ?></p>
          <dl class="fij-opens">
            <div><dt><?php echo ce_txt('accueil_9e31b0e5'); ?></dt><dd><?php echo esc_html(ce_opt('fij_open_a', '2 100 Elo et plus')); ?></dd><span class="fij-opens-n" data-open="openA" hidden></span></div>
            <div><dt><?php echo ce_txt('accueil_87a930e3'); ?></dt><dd><?php echo esc_html(ce_opt('fij_open_b', 'de 1 600 à 2 200')); ?></dd><span class="fij-opens-n" data-open="openB" hidden></span></div>
            <div><dt><?php echo ce_txt('accueil_92b83ccd'); ?></dt><dd><?php echo esc_html(ce_opt('fij_open_c', 'moins de 1 700')); ?></dd><span class="fij-opens-n" data-open="openC" hidden></span></div>
          </dl>
          <div class="fij-cadence fij-cadence-sombre"><p class="fij-cadence-r"><span class="fij-cadence-l"><?php echo ce_txt('accueil_d1996828'); ?></span><span class="fij-cadence-t fij-rondes-t"><?php echo esc_html(ce_opt('fij_rondes', '9 rondes homologuées FIDE')); ?></span></p><p class="fij-cadence-r"><span class="fij-cadence-l"><?php echo ce_txt('accueil_bce431d0'); ?></span><span class="fij-cadence-t"><?php echo esc_html(ce_opt('fij_cadence', '1h30/40 coups + 30 min, +30 s/coup')); ?></span></p></div>
          <p class="fij-opens-note"><?php echo esc_html(ce_opt('fij_accueil_note', 'Normes de MI et de GMI possibles.')); ?></p>
          <a class="fij-lien" href="<?php echo esc_url(home_url('/fij/')); ?>"><?php echo ce_txt('accueil_95bf130c'); ?></a>
        </div>
        <div class="fij-cd-col">
          <div class="fij-billet">
            <img class="fij-billet-img" src="<?php echo esc_url(ce_fij_affiche_url()); ?>" alt="Affiche du Festival International des Jeux de Cannes <?php echo ce_fij_annee(); ?>" width="738" height="369" loading="lazy" decoding="async">
            <div class="fij-talon" id="fij-talon">
              <div class="fij-talon-j"><span class="n" id="fij-talon-n">--</span><span class="t" id="fij-talon-t"><?php echo ce_txt_riche('accueil_5a74f896'); ?></span></div>
              <div class="fij-talon-d"><?php echo esc_html(ce_fij_dates_court()); ?><br><span><?php echo esc_html(ce_opt('fij_lieu_court', 'Palais des Festivals')); ?></span></div>
              <button class="btn btn-gold fij-talon-btn" id="fij-talon-btn" onclick="fijTalonAction()"><?php echo ce_txt('accueil_29d88d1c'); ?></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Forces du club : 4 raisons (les chiffres clés sont déjà dans la bande sous le héros) -->
  <section class="section-forces">
    <div class="container" style="position:relative;z-index:1">
      <div class="section-header center">
        <h2 style="font-size:var(--fs-h2)"><?php echo ce_txt('accueil_f4f2f9ff'); ?></h2>
      </div>
      <div class="forces-grid">
        <div class="force-card"><img class="force-img" src="<?php echo esc_url(ce_photo_accueil('cours')); ?>" alt="Un animateur joue aux échecs avec des enfants" width="900" height="675" loading="lazy" decoding="async"><div class="force-corps"><h3 class="force-titre"><?php echo ce_txt('accueil_cf69f3d9'); ?></h3><p class="force-desc"><?php echo ce_txt('accueil_eb1fbb72'); ?></p><button type="button" class="force-link" onclick="goToTab('activites','cours')"><?php echo ce_txt('accueil_7778f81d'); ?></button></div></div>
        <div class="force-card"><img class="force-img" src="<?php echo esc_url(ce_photo_accueil('ecole')); ?>" alt="Championnat scolaire de la Ville de Cannes en plein air" width="900" height="675" loading="lazy" decoding="async"><div class="force-corps"><h3 class="force-titre"><?php echo ce_txt('accueil_a1132cd7'); ?></h3><p class="force-desc"><?php echo ce_txt('accueil_9fb99af7'); ?></p><button type="button" class="force-link" onclick="goToTab('activites','scolaire')"><?php echo ce_txt('accueil_ef28bb9d'); ?></button></div></div>
        <div class="force-card"><img class="force-img" src="<?php echo esc_url(ce_photo_accueil('competition')); ?>" alt="Jeunes du club en partie de compétition" width="900" height="675" loading="lazy" decoding="async"><div class="force-corps"><h3 class="force-titre"><?php echo ce_txt('accueil_87846032'); ?></h3><p class="force-desc"><?php echo ce_txt('accueil_d6dcb60a'); ?></p><button type="button" class="force-link" onclick="goToPalmares()"><?php echo ce_txt('accueil_e8c8cb61'); ?></button></div></div>
        <div class="force-card"><img class="force-img" src="<?php echo esc_url(ce_photo_accueil('fij')); ?>" alt="La grande salle du FIJ au Palais des Festivals" width="900" height="675" loading="lazy" decoding="async"><div class="force-corps"><h3 class="force-titre"><?php echo ce_txt('accueil_7df358c5'); ?></h3><p class="force-desc"><?php echo ce_txt('accueil_196d4b21'); ?></p><button type="button" class="force-link" onclick="goTo('fij')"><?php echo ce_txt('accueil_7e5f04ab_2'); ?></button></div></div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section-cta">
    <div class="cta-inner">
      <h2><?php echo ce_txt_riche('accueil_f7c98cd3'); ?></h2>
      <p><?php echo ce_txt('accueil_01fd6600'); ?> <?php echo esc_html(ce_prix_min()); ?><?php echo ce_txt('accueil_606d8902'); ?></p>
      <div class="cta-btns">
        <button class="btn btn-gold btn-lg" onclick="goTo('adhesion')"><?php echo ce_txt('accueil_220e1ede'); ?></button>
        <button class="btn btn-outline-white btn-lg" onclick="goTo('club')"><?php echo ce_txt('accueil_a8c17773_2'); ?></button>
      </div>
      <p class="cta-note"><?php echo ce_txt('accueil_c3a33f0a'); ?></p>
    </div>
  </section>
</div><!-- fin page-home -->

<?php get_footer(); ?>
