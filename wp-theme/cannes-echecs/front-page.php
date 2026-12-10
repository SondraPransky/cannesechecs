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

          <h1>Cannes <em>Échecs</em></h1>
          <p class="sub">Club d'excellence depuis 1985</p>
          <p class="desc">Des cours pour enfants et adultes, des tournois toute la saison et une équipe jeunes <?php echo ce_nb_mot(ce_nb_titres()); ?> fois championne de France. Un club de plus de <?php echo esc_html(ce_membres()); ?> membres, en plein cœur de Cannes.</p>
          <div class="home-hero-btns">
            <button class="btn btn-gold" onclick="goTo('adhesion')">Rejoindre le club</button>
            <button class="btn btn-outline-white" onclick="goTo('club')">Découvrir le club</button>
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
              <span class="film-duree">Le club en une minute</span>
            </button>
          </div>
          <div class="fij-hero-card" id="hero-widget">
            <h2>Festival International des Jeux <?php echo ce_fij_annee(); ?></h2>
            <div class="cd-title">Ouverture des inscriptions dans</div>
            <div class="cd cd-sm" style="margin-bottom:20px">
              <div class="u"><span class="n" id="h-cd-j">--</span><span class="l">Jours</span></div>
              <span class="sep">:</span>
              <div class="u"><span class="n" id="h-cd-h">--</span><span class="l">Heures</span></div>
              <span class="sep">:</span>
              <div class="u"><span class="n" id="h-cd-m">--</span><span class="l">Min</span></div>
            </div>
            <button class="btn btn-gold btn-full btn-sm" onclick="goTo('fij')">Découvrir le FIJ <?php echo ce_fij_annee(); ?></button>
            <div class="fij-hero-stats">
              <div class="fij-hs"><div class="n">100&nbsp;000+</div><div class="l">visiteurs FIJ</div></div>
              <div class="fij-hs"><div class="n">A · B · C</div><div class="l">tournois par Elo</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Barre stats -->
  <div class="stats-band">
    <div class="container stats-band-inner">
      <div class="sb-item"><div class="sb-num"><?php echo esc_html(ce_membres()); ?>+</div><div class="sb-label">Membres actifs</div></div>
      <div class="sb-item"><div class="sb-num"><?php echo ce_nb_titres(); ?>×</div><div class="sb-label">Champion de France Jeunes</div></div>
      <div class="sb-item"><div class="sb-num"><?php echo esc_html(ce_ans_scolaire()); ?>+</div><div class="sb-label">Ans d'intervention scolaire</div></div>
      <div class="sb-item"><div class="sb-num">FFE</div><div class="sb-label">Label Club Formateur</div></div>
    </div>
  </div>

  <!-- Dernières actualités -->
  <section class="section-actus">
    <div class="container">
      <div class="section-actus-header">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu)">Dernières actualités</h2>
        </div>
        <a class="link-all" href="<?php echo esc_url(home_url('/actualites/')); ?>">Toutes les actualités</a>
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

  <!-- Section FIJ -->
  <section class="section-fij">
    <div class="container">
      <div class="fij-grid">
        <div class="fij-text">
          <h2>Festival International <br>des <em>Jeux</em></h2>
          <div class="gold-bar"></div>
          <p class="desc">Le FIJ est le plus grand festival de jeux de société du monde, organisé chaque année au Palais des Festivals de Cannes. Cannes Échecs y organise les tournois d'échecs officiels, homologués FIDE.</p>
          <ul class="fij-list">
            <li>Tournois A (2 100 Elo et +), B (1 600 à 2 200) et C (moins de 1 700), pour tous les niveaux</li>
            <li>9 rondes, 1h30/40 coups + 30 min + 30 s/coup, normes MI et GMI possibles</li>
            <li>Palais des Festivals (Salon des Ambassadeurs), chaque année en février</li>
          </ul>
          <div class="fij-btns">
            <button class="btn btn-gold" onclick="goTo('fij')">Découvrir le FIJ <?php echo ce_fij_annee(); ?></button>
            <button class="btn btn-outline-white" onclick="haOpen(HELLOASSO.fij,'_blank','noopener,noreferrer')">S'inscrire sur HelloAsso</button>
          </div>
          <div class="fij-mini-stats">
            <div class="fij-ms"><div class="n">100&nbsp;000+</div><div class="l">visiteurs du festival</div></div>
            <div class="fij-ms"><div class="n">3</div><div class="l">tournois A / B / C</div></div>
            <div class="fij-ms"><div class="n">9</div><div class="l">rondes</div></div>
          </div>
        </div>
        <div class="fij-cd-col">
          <div class="fij-cd-box">
            <div class="cd-title">FIJ <?php echo ce_fij_annee(); ?> : coup d'envoi dans</div>
            <div class="cd cd-lg" style="margin:16px 0">
              <div class="u"><span class="n" id="f-cd-j">--</span><span class="l">Jours</span></div>
              <span class="sep">:</span>
              <div class="u"><span class="n" id="f-cd-h">--</span><span class="l">Heures</span></div>
              <span class="sep">:</span>
              <div class="u"><span class="n" id="f-cd-m">--</span><span class="l">Min</span></div>
              <span class="sep">:</span>
              <div class="u"><span class="n" id="f-cd-s">--</span><span class="l">Sec</span></div>
            </div>
            <button class="btn btn-gold btn-full" style="margin-bottom:12px" onclick="goTo('fij')">Voir les tarifs & s'inscrire</button>
            <p style="font-size:12px;color:rgba(255,255,255,.6);text-align:center;margin-top:12px;font-style:italic">Inscription sur HelloAsso. Participation gratuite pour les MI et GMI.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Forces du club : 4 raisons (les chiffres clés sont déjà dans la bande sous le héros) -->
  <section class="section-forces">
    <div class="container" style="position:relative;z-index:1">
      <div class="section-header center">
        <h2 style="font-size:var(--fs-h2)">Apprendre, jouer, progresser</h2>
      </div>
      <div class="forces-grid">
        <div class="force-card"><svg class="ic-force" viewBox="0 0 24 24"><use href="#ic-users"/></svg><h3 class="force-titre">Des cours pour tous</h3><p class="force-desc">Du Pitchounet de 4 ans à l'adulte confirmé, un groupe adapté à chaque âge et chaque niveau.</p><button type="button" class="force-link" onclick="goToTab('activites','cours')">Voir les cours</button></div>
        <div class="force-card"><svg class="ic-force" viewBox="0 0 24 24"><use href="#ic-school"/></svg><h3 class="force-titre">Les échecs à l'école</h3><p class="force-desc">Plus de trente ans d'interventions dans les écoles, en partenariat avec l'Éducation nationale.</p><button type="button" class="force-link" onclick="goToTab('activites','scolaire')">Voir le programme scolaire</button></div>
        <div class="force-card"><svg class="ic-force" viewBox="0 0 24 24"><use href="#ic-trophy"/></svg><h3 class="force-titre">La compétition</h3><p class="force-desc">Tournois PICO, rapides, compétitions FFE : nos jeunes visent les titres nationaux.</p><button type="button" class="force-link" onclick="goToPalmares()">Voir le palmarès</button></div>
        <div class="force-card"><svg class="ic-force" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg><h3 class="force-titre">Le Festival International des Jeux</h3><p class="force-desc">Chaque février, le club organise les tournois d'échecs du FIJ au Palais des Festivals.</p><button type="button" class="force-link" onclick="goTo('fij')">Découvrir le FIJ</button></div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section-cta">
    <div class="cta-inner">
      <h2>Rejoignez<br><em>Cannes Échecs</em></h2>
      <p>Inscription en ligne sécurisée via HelloAsso. Dès <?php echo esc_html(ce_prix_min()); ?>/an, licence FFE incluse. Tous niveaux, tous âges.</p>
      <div class="cta-btns">
        <button class="btn btn-gold btn-lg" onclick="goTo('adhesion')">S'inscrire maintenant</button>
        <button class="btn btn-outline-white btn-lg" onclick="goTo('club')">Découvrir le club</button>
      </div>
      <p class="cta-note">Paiement sécurisé, confirmation immédiate, annulation possible.</p>
    </div>
  </section>
</div><!-- fin page-home -->

<?php get_footer(); ?>
