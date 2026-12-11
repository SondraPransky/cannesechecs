<?php
/**
 * Template de la page « Horaires & Tarifs » (slug WordPress : horaires).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-horaires" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Horaires & Tarifs</span></div>
      <h1><?php echo ce_txt_riche('horaires_78abeb41'); ?></h1>
      <p style="font-size:14px;color:var(--muted);margin-top:4px;font-style:italic"><?php echo ce_txt('horaires_ef844630'); ?> <?php echo esc_html(ce_saison()); ?><?php echo ce_txt('horaires_e09a748d'); ?> <?php echo ce_saison_an1(); ?></p>
    </div>
  </section>

  <!-- Horaires + infos -->
  <section style="padding:80px 0;background:#fff">
    <div class="container">
      <div style="display:grid;grid-template-columns:60% 40%;gap:48px;align-items:start">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:24px"><?php echo ce_txt('horaires_c66ee86e'); ?></h2>
          <table style="width:100%;border-collapse:collapse;font-size:14px;font-family:'Inter',sans-serif">
            <thead><tr style="background:var(--bleu);color:#fff"><th scope="col" style="padding:12px 16px;text-align:left;font-family:'Montserrat',sans-serif;font-size:12px;letter-spacing:.08em;text-transform:uppercase"><?php echo ce_txt('horaires_45760b53'); ?></th><th scope="col" style="padding:12px 16px;text-align:left;font-family:'Montserrat',sans-serif;font-size:12px;letter-spacing:.08em;text-transform:uppercase"><?php echo ce_txt('horaires_990e1f56'); ?></th><th scope="col" style="padding:12px 16px;text-align:left;font-family:'Montserrat',sans-serif;font-size:12px;letter-spacing:.08em;text-transform:uppercase"><?php echo ce_txt('horaires_d76c8848'); ?></th></tr></thead>
            <tbody id="horaires-tbody"></tbody>
          </table>
        </div>
        <div style="background:var(--bleu);border-radius:16px;padding:32px;color:rgba(255,255,255,.85)">
          <div style="margin-bottom:22px;padding-bottom:22px;border-bottom:1px solid rgba(255,255,255,.1)">
            <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:6px"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-pin"/></svg> <?php echo ce_txt('horaires_50d46c2f'); ?></div>
            <div style="font-size:15px;font-weight:500"><?php echo ce_txt_riche('horaires_701c0f45'); ?></div>
            <a href="https://www.google.com/maps/search/3+Avenue+du+Petit+Juas+06400+Cannes" target="_blank" rel="noopener" style="font-size:12px;color:var(--gold);cursor:pointer;display:block;margin-top:6px"><?php echo ce_txt('horaires_912273e8'); ?></a>
          </div>

          <div style="margin-bottom:22px;padding-bottom:22px;border-bottom:1px solid rgba(255,255,255,.1)">
            <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:6px"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-phone"/></svg> <?php echo ce_txt('horaires_301dc874'); ?></div>
            <a href="tel:<?php echo esc_attr(ce_club_tel_lien()); ?>" style="font-size:15px;font-weight:500;color:inherit;text-decoration:none"><?php echo esc_html(ce_club_tel()); ?></a>
          </div>
          <div>
            <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:6px"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-mail"/></svg> <?php echo ce_txt('horaires_ce8ae9da'); ?></div>
            <a href="mailto:<?php echo esc_attr(ce_club_email()); ?>" style="font-size:14px;color:inherit;text-decoration:none"><?php echo esc_html(ce_club_email()); ?></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Carte Google Maps -->
  <div style="line-height:0;background:var(--ivoire2)">
    <iframe src="https://maps.google.com/maps?q=3%20Avenue%20du%20Petit%20Juas%2006400%20Cannes&z=15&output=embed" width="100%" height="320" style="border:0;display:block" loading="lazy" title="Cannes Échecs — 3 Avenue du Petit Juas, 06400 Cannes"></iframe>
  </div>

  <!-- Tarifs -->
  <section style="padding:80px 0;background:var(--ivoire)">
    <div class="container">
      <div class="section-header center" style="margin-bottom:36px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('horaires_e79faacb'); ?></h2>
        <p style="font-size:15px;color:var(--muted);margin-top:12px;max-width:560px;margin-left:auto;margin-right:auto"><?php echo ce_txt('horaires_9eca7e17'); ?></p>
      </div>
      <!-- Aperçu tarifs — 3 prix repères, la page Adhésion reste la source unique -->
      <div style="max-width:960px;margin:0 auto;background:var(--bleu);border-radius:16px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:24px">
        <div style="max-width:240px">
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:4px"><?php echo count(ce_formules()); ?> <?php echo ce_txt('horaires_4882d96b'); ?></div>
          <div style="font-size:13px;color:rgba(255,255,255,.6);line-height:1.5"><?php echo ce_txt('horaires_f9ea57d3'); ?></div>
        </div>
        <div class="tarifs-chiffres" style="display:flex;gap:28px;flex-wrap:wrap"><?php echo ce_html_tarifs_reperes(); ?></div>
        <button class="btn btn-gold" style="flex-shrink:0" onclick="goTo('adhesion')"><?php echo ce_txt('horaires_3cd883c3'); ?> <?php echo count(ce_formules()); ?> <?php echo ce_txt('horaires_f59de633'); ?></button>
      </div>
    </div>
  </section>


  <section class="section-cta">
    <div class="cta-inner">
      <h2><?php echo ce_txt_riche('horaires_84492001'); ?></h2>
      <p><?php echo ce_txt('horaires_ff04990f'); ?></p>
      <div class="cta-btns"><button class="btn btn-gold btn-lg" onclick="goTo('adhesion')"><?php echo ce_txt('horaires_220e1ede'); ?></button></div>
    </div>
  </section>
</div><!-- fin page-horaires -->

<?php get_footer(); ?>
