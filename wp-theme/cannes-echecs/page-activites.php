<?php
/**
 * Template de la page « Nos Activités » (slug WordPress : activites).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-activites" class="page active">
  <h1 class="sr-only"><?php echo ce_txt('activites_60add237'); ?></h1>
  <!-- Bandeau « Nos activités » retiré (Mathilde, 2026-12-10) : les onglets suffisent ; titre gardé pour les lecteurs d'écran et Google -->

  <!-- Onglets — composant partagé .tab-bar (mêmes que la page Tournois) -->
  <div class="tab-bar">
    <div class="tab-bar-inner">
      <button class="tab-btn tab-active" data-tab="cours"><?php echo ce_txt('activites_fbafacc3'); ?></button>
      <button class="tab-btn" data-tab="stages"><?php echo ce_txt('activites_8a59e368'); ?></button>
      <button class="tab-btn" data-tab="scolaire"><?php echo ce_txt('activites_090777b0'); ?></button>
    </div>
  </div>

  <!-- Onglet Cours -->
  <div class="tab-panel tab-panel-active" id="tab-cours" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire)">
    <div class="container">
      <div class="section-header" style="margin-bottom:32px"><h2 class="titre-onglet" style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('activites_fbafacc3_6fcb'); ?></h2></div>
      <p style="font-size:15px;color:var(--text);line-height:1.8;max-width:900px;margin-bottom:28px"><?php echo ce_txt('activites_0d16843d'); ?></p>

      <!-- Grille des créneaux — Enfants & jeunes / Adultes -->
      <div class="cours-creneaux" style="margin-bottom:24px"><?php echo ce_html_creneaux(); ?>
      </div>

      <div style="background:var(--bleu);border-radius:14px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
        <div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gold);margin-bottom:6px"><?php echo ce_txt('activites_ef844630'); ?> <?php echo esc_html(ce_saison()); ?> <?php echo ce_txt('activites_76e42eff'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;color:#fff;font-weight:700"><?php echo ce_txt('activites_612d64d9'); ?></div>
          <div style="font-size:13px;color:rgba(255,255,255,.6);margin-top:6px"><?php echo ce_txt('activites_422958ee'); ?></div>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <button class="btn btn-gold btn-sm" onclick="goTo('adhesion')"><?php echo ce_txt('activites_29d88d1c'); ?></button>
          <button class="btn btn-outline-white btn-sm" onclick="goTo('contact')"><?php echo ce_txt('activites_c552303a'); ?></button>
        </div>
      </div>
    </div>
  </div>

  <!-- Onglet Stages -->
  <div class="tab-panel" id="tab-stages" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire);display:none">
    <div class="container">
      <div class="section-header" style="margin-bottom:24px"><h2 class="titre-onglet" style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('activites_8a59e368_4be4'); ?></h2></div>
      <p style="font-size:15px;color:var(--text);line-height:1.8;max-width:900px;margin-bottom:20px"><?php echo ce_txt('activites_cde7a0a5'); ?></p>
      <button class="btn btn-gold" style="margin-bottom:36px" onclick="goToContactSujet('stage')"><?php echo ce_txt('activites_9ae37aaa'); ?></button>
      <div class="act-cards-2" id="stages-cards" style="gap:20px">

        <!-- Stage Hiver -->
        <div style="background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;box-shadow:var(--sh-sm)">
          <div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between">
            <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px"><?php echo ce_txt('activites_278ef27b'); ?> <?php echo ce_saison_an2(); ?></div><div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#fff"><?php echo ce_txt('activites_47eeff31'); ?></div></div>
            <span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-snow"/></svg></span>
          </div>
          <div style="padding:20px 22px">
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span><span><?php echo ce_txt('activites_722c2f00'); ?></span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-users"/></svg></span><span><?php echo ce_txt('activites_1083a908'); ?></span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-clock"/></svg></span><span><?php echo ce_txt('activites_208bffb7'); ?></span></div>
            </div>
            <button class="btn btn-outline-dark btn-sm btn-full" disabled style="opacity:.45;cursor:not-allowed"><?php echo ce_txt('activites_0293ddeb'); ?></button>
          </div>
        </div>

        <!-- Stage Pâques -->
        <div style="background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;box-shadow:var(--sh-sm)">
          <div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between">
            <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px"><?php echo ce_txt('activites_f457f17a'); ?> <?php echo ce_saison_an2(); ?></div><div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#fff"><?php echo ce_txt('activites_a9bd8864'); ?></div></div>
            <span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-sprout"/></svg></span>
          </div>
          <div style="padding:20px 22px">
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span><span><?php echo ce_txt('activites_722c2f00_3f87'); ?></span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-users"/></svg></span><span><?php echo ce_txt('activites_1083a908_3f87'); ?></span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-clock"/></svg></span><span><?php echo ce_txt('activites_208bffb7_3f87'); ?></span></div>
            </div>
            <button class="btn btn-outline-dark btn-sm btn-full" disabled style="opacity:.45;cursor:not-allowed"><?php echo ce_txt('activites_0293ddeb_3f87'); ?></button>
          </div>
        </div>

        <!-- Stage Été -->
        <div style="background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;box-shadow:var(--sh-sm)">
          <div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between">
            <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px"><?php echo ce_txt('activites_f3ce910d'); ?> <?php echo ce_saison_an2(); ?></div><div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#fff"><?php echo ce_txt('activites_fca34d7f'); ?></div></div>
            <span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-sun"/></svg></span>
          </div>
          <div style="padding:20px 22px">
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span><span><?php echo ce_txt('activites_722c2f00_3f87_2'); ?></span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-users"/></svg></span><span><?php echo ce_txt('activites_1083a908_3f87_2'); ?></span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-clock"/></svg></span><span><?php echo ce_txt('activites_208bffb7_3f87_2'); ?></span></div>
            </div>
            <button class="btn btn-outline-dark btn-sm btn-full" disabled style="opacity:.45;cursor:not-allowed"><?php echo ce_txt('activites_0293ddeb_3f87_2'); ?></button>
          </div>
        </div>

      </div>
      <div style="margin-top:24px;text-align:center">
        <button class="btn btn-outline-dark btn-sm" onclick="goTo('contact')"><?php echo ce_txt('activites_f1f74d35'); ?></button>
      </div>
    </div>
  </div>

  <!-- Onglet Scolaire -->
  <div class="tab-panel" id="tab-scolaire" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire);display:none">
    <div class="container">
      <div style="display:grid;grid-template-columns:55% 45%;gap:60px;align-items:start">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:20px"><?php echo ce_txt('activites_a1132cd7'); ?></h2>
          <p style="font-size:15px;color:var(--text);line-height:1.8;margin-bottom:16px"><?php echo ce_txt('activites_c35be921'); ?> <?php echo esc_html(ce_ans_scolaire()); ?> <?php echo ce_txt('activites_2e0cc0fd'); ?></p>
          <div style="display:flex;gap:20px;margin:24px 0;flex-wrap:wrap">
            <div style="text-align:center"><div style="font-family:'Cormorant Garamond',serif;font-size:36px;color:var(--gold-text);font-weight:700"><?php echo esc_html(ce_scol('ecoles')); ?></div><div style="font-size:12px;color:var(--muted);text-transform:uppercase;font-family:'Montserrat',sans-serif;font-weight:600;letter-spacing:.08em"><?php echo ce_txt('activites_0517e9b3'); ?></div></div>
            <div style="text-align:center"><div style="font-family:'Cormorant Garamond',serif;font-size:36px;color:var(--gold-text);font-weight:700"><?php echo ce_txt('activites_d06d7f79'); ?></div><div style="font-size:12px;color:var(--muted);text-transform:uppercase;font-family:'Montserrat',sans-serif;font-weight:600;letter-spacing:.08em"><?php echo ce_txt('activites_4dd4765f'); ?></div></div>
            <div style="text-align:center"><div style="font-family:'Cormorant Garamond',serif;font-size:36px;color:var(--gold-text);font-weight:700"><?php echo esc_html(ce_ans_scolaire()); ?>+</div><div style="font-size:12px;color:var(--muted);text-transform:uppercase;font-family:'Montserrat',sans-serif;font-weight:600;letter-spacing:.08em"><?php echo ce_txt('activites_aa38a8c5'); ?></div></div>
          </div>
          <div style="display:flex;gap:10px;flex-wrap:wrap">
            <button class="btn btn-outline-dark" onclick="goTo('contact')"><?php echo ce_txt('activites_e173aa2d'); ?></button>
          </div>
        </div>
        <div style="background:linear-gradient(135deg,var(--bleu),var(--bleu-deep));border-radius:16px;padding:32px;box-shadow:var(--sh-lg);color:#fff">
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;color:var(--gold-pale);margin-bottom:2px"><?php echo ce_txt('activites_4f9cc2ad'); ?> <?php echo esc_html(ce_scol('bilan_saison')); ?></div>
          <div style="font-size:12px;color:rgba(255,255,255,.65);margin-bottom:18px;letter-spacing:.04em"><?php echo esc_html(ce_scol('bilan_resume')); ?></div>
          <div style="display:flex;flex-direction:column;gap:10px"><?php echo ce_html_scolaire_bilan(); ?></div>
          <button class="btn btn-outline-white btn-sm btn-full" style="margin-top:18px" onclick="goTo('actualites')"><?php echo ce_txt('activites_721f40e2'); ?></button>
        </div>
      </div>

      <!-- Les tournois scolaires (fusionné depuis l'ancien onglet Tournois › Scolaires) -->
      <div style="border-top:1px solid var(--border);margin-top:48px;padding-top:40px">
        <div class="section-header" style="margin-bottom:20px">
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:30px;color:var(--bleu)"><?php echo ce_txt('activites_8d99fb4e'); ?></h3>
        </div>
        <p style="font-size:15px;color:var(--text);line-height:1.8;max-width:none;text-wrap:pretty;margin-bottom:24px"><?php echo ce_txt('activites_7aa5c935'); ?></p>
        <div class="scol-tournois">
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-school"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('activites_6b5f4f64'); ?></div><div style="font-size:12px;color:var(--muted)"><?php echo ce_txt('activites_7a72b2ed'); ?></div></div></div>
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-cap"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('activites_aea60f77'); ?></div><div style="font-size:12px;color:var(--muted)"><?php echo ce_txt('activites_e513d0ad'); ?></div></div></div>
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-trophy"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('activites_5083bcb2'); ?></div><div style="font-size:12px;color:var(--muted)"><?php echo ce_txt('activites_3d84156d'); ?></div></div></div>
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-trophy"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('activites_f5a3bead'); ?></div><div style="font-size:12px;color:var(--muted)"><?php echo ce_txt('activites_3615df0e'); ?></div></div></div>
        </div>
        <button class="btn btn-gold" onclick="goTo('contact')"><?php echo ce_txt('activites_fb7afed4'); ?></button>
      </div>
    </div>
  </div>

  <section class="section-cta">
    <div class="cta-inner">
      <h2><?php echo ce_txt_riche('activites_9e951fde'); ?></h2>
      <p><?php echo ce_txt('activites_220cd8e9'); ?></p>
      <div class="cta-btns"><button class="btn btn-gold btn-lg" onclick="goTo('adhesion')"><?php echo ce_txt('activites_65063d29'); ?></button></div>
    </div>
  </section>
</div><!-- fin page-activites -->

<?php get_footer(); ?>
