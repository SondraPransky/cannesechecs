<?php
/**
 * Template de la page « Le Club » (slug WordPress : club).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-club" class="page active">

  <section class="hero-shared" style="background:linear-gradient(160deg,var(--bleu) 0%,var(--bleu-deep) 100%);min-height:270px">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Le Club</span></div>
      <h1>Le <em>Club</em></h1>
      <p class="hero-desc">Plus de 40 ans d'excellence échiquéenne sur la Côte d'Azur</p>
    </div>
  </section>

  <!-- Histoire -->
  <section class="club-histoire">
    <div class="container">
      <div class="club-histoire-grid">
        <div class="club-histoire-text">
          <span class="surtitre">Notre histoire</span>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:20px">Les échecs à Cannes<br>depuis 1985</h2>
          <div class="gold-bar"></div>
          <p>Fondé en 1985, Cannes Échecs est installé depuis 2006 en plein cœur de Cannes, dans des locaux entièrement rénovés.</p>
          <p>Nous accueillons aussi bien les enfants qui découvrent le jeu que les joueurs classés, et nous enseignons les échecs dans les écoles depuis plus de trente ans.</p>
          <p>Plus de 200 membres et dix titres de champion de France jeunes plus tard, notre ambition reste la même : rendre les échecs accessibles à tous.</p>
        </div>
        <div class="club-histoire-img" aria-hidden="true"><span class="chi-king">♚</span><span class="chi-cap">Cannes · depuis 1985</span></div>
      </div>
    </div>
  </section>

  <!-- Palmarès -->
  <section class="club-palmares">
    <div class="container">
      <div class="palm-in">
        <span class="palm-eyebrow">Palmarès national</span>
        <div class="palm-lead">
          <div class="palm-x">10×</div>
          <div class="palm-lead-txt">
            <h2>Champion de <em>France</em> Jeunes</h2>
            <p>Interclubs Jeunes (Top Jeunes) — le <strong>record national de titres</strong>.</p>
          </div>
        </div>
        <div class="palm-groups">
          <div class="palm-group">
            <div class="palm-chips">
              <div class="palm-chip"><span class="y">2007</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2008</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2009</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2010</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2011</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2012</span><span class="l">Champion</span></div>
            </div>
            <span class="streak-tag">★ 6 titres consécutifs · record</span>
          </div>
          <div class="palm-group">
            <div class="palm-chips">
              <div class="palm-chip"><span class="y">2015</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2019</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2020</span><span class="l">Champion</span></div>
              <div class="palm-chip"><span class="y">2022</span><span class="l">Champion</span></div>
            </div>
          </div>
        </div>
        <div class="palm-second">
          Également <strong>4× vice-champion</strong> (1995, 1998, 2013, 2016) et <strong>5× médaille de bronze</strong> (1990, 2005, 2006, 2017, 2018).
          <br><a href="https://www.echecs.asso.fr/Tournois/Palmares/TOPJeunes_Palmares.pdf" target="_blank" rel="noopener noreferrer" class="palm-link">Palmarès officiel — Fédération Française des Échecs ↗</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Équipe -->
  <section class="club-equipe" style="background:var(--ivoire)">
    <div class="container">
      <div class="section-header center" style="margin-bottom:40px">
        <span class="surtitre">L'équipe</span>
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)">Ceux qui font vivre le club</h2>
      </div>
      <div class="equipe-grid" id="equipe-grid"></div>
    </div>
  </section>

  <section class="section-cta">
    <div class="cta-inner">
      <div class="badge badge-event" style="margin-bottom:20px">Rejoignez-nous</div>
      <h2>Venez jouer<br><em>avec nous</em></h2>
      <p>Enfants, adultes, compétiteurs : trouvez la formule qui vous convient pour la saison 2026–2027.</p>
      <div class="cta-btns">
        <button class="btn btn-gold btn-lg" onclick="goTo('adhesion')">Voir les formules d'adhésion →</button>
      </div>
    </div>
  </section>
</div><!-- fin page-club -->

<?php get_footer(); ?>
