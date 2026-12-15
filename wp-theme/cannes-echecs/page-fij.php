<?php
/**
 * Template de la page « FIJ » (slug WordPress : fij).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-fij" class="page active">
  <section class="hero-shared hero-sombre" style="background:linear-gradient(160deg,var(--noir) 0%,var(--bleu-deep) 55%,var(--bleu) 100%)">
    <div class="container fij-hero">
      <div class="fij-hero-texte">
        <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>FIJ <?php echo ce_fij_annee(); ?></span></div>
        <h1><?php echo ce_txt_riche('fij_2e5e4cc9'); ?></h1>
        <p class="hero-desc"><?php echo ce_txt('fij_c81a4784'); ?> <?php echo esc_html(ce_fij_dates_txt()); ?></p>
      </div>
      <!-- Compteur — 3 états automatiques selon la date (avant / pendant / après le FIJ) -->
      <div class="fij-cd-hero" id="fij-sidebar" aria-live="off">
          <div id="fij-sidebar-avant">
            <div class="fij-cd-lbl"><?php echo ce_txt('fij_eb9d4bd3'); ?></div>
            <div class="fij-cd-n">
              <div class="u"><span class="n" id="fij-cd-j">--</span><span class="l"><?php echo ce_txt('fij_d828e6c3'); ?></span></div><span class="sep" aria-hidden="true">:</span>
              <div class="u"><span class="n" id="fij-cd-h">--</span><span class="l"><?php echo ce_txt('fij_2618187b'); ?></span></div><span class="sep" aria-hidden="true">:</span>
              <div class="u"><span class="n" id="fij-cd-m">--</span><span class="l"><?php echo ce_txt('fij_78d811e9'); ?></span></div><span class="sep" aria-hidden="true">:</span>
              <div class="u"><span class="n" id="fij-cd-s">--</span><span class="l"><?php echo ce_txt('fij_2d5cc554'); ?></span></div>
            </div>
            <div class="fij-cd-info" id="fij-cd-info"><?php echo ce_txt('fij_f943c9ac'); ?></div>
          </div>
          <!-- ÉTAT 2 : FIJ en cours -->
          <div id="fij-sidebar-encours" style="display:none">
            <div class="fij-cd-lbl"><?php echo ce_txt('fij_54924189'); ?> <?php echo ce_fij_annee(); ?> <?php echo ce_txt('fij_3008164f'); ?></div>
            <div id="fij-sb-inscrits" style="margin-bottom:16px"></div>
            <div style="background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.25);border-radius:10px;padding:16px 18px">
              <div id="fij-sb-ronde-header" style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-pale);margin-bottom:10px;text-align:center"><?php echo ce_txt('fij_29b49931'); ?></div>
              <div id="fij-sb-ronde-label" style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;color:#fff;text-align:center;margin-bottom:12px;line-height:1.3"></div>
              <div id="fij-sb-countdown" class="cd cd-sm">
                <div class="u"><span class="n" id="fij-sb-h">--</span><span class="l">H</span></div>
                <span class="sep">:</span>
                <div class="u"><span class="n" id="fij-sb-m">--</span><span class="l"><?php echo ce_txt('fij_78d811e9_97dd'); ?></span></div>
                <span class="sep">:</span>
                <div class="u"><span class="n" id="fij-sb-s">--</span><span class="l"><?php echo ce_txt('fij_2d5cc554_911c'); ?></span></div>
              </div>
            </div>
          </div>
          <!-- ÉTAT 3 : FIJ terminé -->
          <div id="fij-sidebar-fini" style="display:none">
            <div style="text-align:center;padding:4px 0">
              <div style="font-size:36px;margin-bottom:8px;color:var(--gold)"><svg class="ic-xl" style="stroke:currentColor;fill:none;stroke-width:1.25;stroke-linecap:round;stroke-linejoin:round" viewBox="0 0 24 24"><use href="#ic-trophy"/></svg></div>
              <div style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:#fff;margin-bottom:6px"><?php echo ce_txt('fij_54924189_28c6'); ?> <?php echo ce_fij_annee(); ?> <?php echo ce_txt('fij_9f28820f'); ?></div>
              <div style="font-size:13px;color:rgba(255,255,255,.65);line-height:1.8"><?php echo ce_fij_bilan_html(); ?></div>
            </div>
          </div>
      </div>
      <div class="fij-hero-btns">
        <button class="btn btn-gold btn-lg" onclick="haOpen(HELLOASSO.fij,'_blank','noopener,noreferrer')"><?php echo ce_txt('fij_baf75ae6'); ?></button>
        <button class="btn btn-outline-white btn-lg fij-btn-prog" onclick="document.getElementById('fij-programme').scrollIntoView({behavior:'smooth'})"><?php echo ce_txt('fij_eea83817'); ?></button>
        <a class="fij-lien-prog" onclick="document.getElementById('fij-tarifs').scrollIntoView({behavior:'smooth',block:'center'})"><?php echo ce_txt('fij_8d15aa01'); ?></a>
      </div>
    </div>
  </section>

  <!-- Stats FIJ -->
  <div id="fij-details" style="background:var(--gold);padding:22px 0">
    <div class="container" style="display:grid;grid-template-columns:repeat(4,1fr);text-align:center">
      <div><div style="font-family:'Cormorant Garamond',serif;font-size:44px;font-weight:700;color:var(--noir);line-height:1"><?php echo ce_txt('fij_77f10fba'); ?></div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(0,0,0,.55)"><?php echo ce_txt('fij_fdab51a3'); ?></div></div>
      <div><div style="font-family:'Cormorant Garamond',serif;font-size:44px;font-weight:700;color:var(--noir);line-height:1"><?php echo ce_txt('fij_a30cd012'); ?></div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(0,0,0,.55)"><?php echo ce_txt('fij_4363efd9'); ?></div></div>
      <div><div style="font-family:'Cormorant Garamond',serif;font-size:44px;font-weight:700;color:var(--noir);line-height:1">9</div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(0,0,0,.55)"><?php echo ce_txt('fij_d1996828'); ?></div></div>
      <div><div style="font-family:'Cormorant Garamond',serif;font-size:44px;font-weight:700;color:var(--noir);line-height:1"><?php echo ce_txt('fij_41fa99f3'); ?></div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(0,0,0,.55)"><?php echo ce_txt('fij_f5ea886f'); ?></div></div>
    </div>
  </div>

  <!-- Présentation + Inscription -->
  <section style="padding:80px 0;background:#fff">
    <div class="container">
      <div class="fij-presentation">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:16px"><?php echo ce_txt('fij_1d6e6c65'); ?></h2>
          <div class="gold-bar"></div>
          <div class="fij-intro"><div>
          <p style="font-size:15px;color:var(--text);line-height:1.8;margin-bottom:16px"><?php echo ce_txt_riche('fij_7487ea19'); ?></p>
          <p style="font-size:15px;color:var(--text);line-height:1.8;margin-bottom:28px"><?php echo ce_txt_riche('fij_da817338'); ?></p>
          <div style="background:var(--gold-pale);border:1px solid rgba(201,168,76,.3);border-radius:8px;padding:16px 20px;font-style:italic;color:var(--bleu);font-size:16px;line-height:1.6;margin-bottom:28px"><?php echo ce_txt('fij_a12b0f24'); ?></div>
          </div>
          <figure class="fij-affiche"><img src="<?php echo esc_url(ce_fij_affiche_url()); ?>" alt="Affiche du 40e Festival International des Jeux de Cannes" width="738" height="369" loading="lazy" decoding="async"></figure>
          </div>
          <!-- Catégories + Dotation fusionnées -->
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:26px;color:var(--bleu);margin-bottom:20px"><?php echo ce_txt('fij_56d8d929'); ?></h3>
          <div class="fij-cadence"><p class="fij-cadence-r"><span class="fij-cadence-l"><?php echo ce_txt('fij_d1996828_50cb'); ?></span><span class="fij-cadence-t fij-rondes-t"><?php echo esc_html(ce_opt('fij_rondes', '9 rondes homologuées FIDE')); ?></span></p><p class="fij-cadence-r"><span class="fij-cadence-l"><?php echo ce_txt('fij_bce431d0'); ?></span><span class="fij-cadence-t"><?php echo esc_html(ce_opt('fij_cadence', '1h30/40 coups + 30 min, +30 s/coup')); ?></span></p></div>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">

            <!-- Open A -->
            <div class="fij-open" style="border-radius:14px;overflow:hidden;box-shadow:0 6px 24px rgba(0,0,0,.10)">
              <div style="background:linear-gradient(150deg,#1a0c00,#7a5212);padding:26px 18px 22px;text-align:center;position:relative;overflow:hidden">
                <div style="position:absolute;font-family:'Cormorant Garamond',serif;font-size:120px;font-weight:700;color:#fff;opacity:.06;line-height:1;top:50%;left:50%;transform:translate(-50%,-44%)">A</div>
                <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.65);margin-bottom:4px"><?php echo ce_txt('fij_c3bf447e'); ?></div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:58px;font-weight:700;color:#fff;line-height:1">A</div>
                <div style="display:inline-block;margin-top:10px;background:rgba(201,168,76,.25);border:1px solid rgba(201,168,76,.5);border-radius:20px;padding:3px 12px;font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;color:var(--gold-pale);letter-spacing:.04em"><?php echo ce_txt('fij_e64e6192'); ?></div>
              </div>
              <div style="background:var(--ivoire);padding:18px">
                <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:8px"><?php echo ce_txt('fij_69b849a7'); ?></div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span style="color:var(--muted)"><svg class="ic" style="color:var(--gold);width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_2db659c5'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_f859843b'); ?></span></div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span style="color:var(--muted)"><svg class="ic" style="color:#9AA0AE;width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_bba19fea'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_1b8c0ec8'); ?></span></div>
                <div style="display:flex;justify-content:space-between;font-size:12px"><span style="color:var(--muted)"><svg class="ic" style="color:#C08457;width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_8aee1f74'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_73e42bc1'); ?></span></div>
                <details class="fij-prix-tous"><summary><?php echo ce_txt('fij_6b8d734a'); ?></summary><div class="fij-prix-l"><span><?php echo ce_txt('fij_aea07c4d'); ?></span><span><?php echo ce_txt('fij_d34b26a2'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_18a368e1'); ?></span><span><?php echo ce_txt('fij_7b564583'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_63ebe9d3'); ?></span><span><?php echo ce_txt('fij_4e494f72'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_e746640a'); ?></span><span><?php echo ce_txt('fij_8f7cf842'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_435a5dc2'); ?></span><span><?php echo ce_txt('fij_3d75494d'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_e52660a7'); ?></span><span><?php echo ce_txt('fij_f23ac999'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_79559392'); ?></span><span><?php echo ce_txt('fij_13105797'); ?></span></div><p class="fij-prix-note"><?php echo ce_txt('fij_b765998a'); ?></p></details>
                <div style="border-top:1px solid var(--border);margin:12px 0 10px"></div>
                <div style="font-size:12px;color:#8B6914;font-weight:600"><?php echo ce_txt('fij_e231815b'); ?></div>
              </div>
            </div>

            <!-- Open B -->
            <div class="fij-open" style="border-radius:14px;overflow:hidden;box-shadow:0 6px 24px rgba(0,0,0,.10)">
              <div style="background:linear-gradient(150deg,#060f22,#1a2a5c);padding:26px 18px 22px;text-align:center;position:relative;overflow:hidden">
                <div style="position:absolute;font-family:'Cormorant Garamond',serif;font-size:120px;font-weight:700;color:#fff;opacity:.06;line-height:1;top:50%;left:50%;transform:translate(-50%,-44%)">B</div>
                <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.65);margin-bottom:4px"><?php echo ce_txt('fij_c3bf447e_50cb'); ?></div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:58px;font-weight:700;color:#fff;line-height:1">B</div>
                <div style="display:inline-block;margin-top:10px;background:var(--gold-tint);border:1px solid var(--gold-tint-border);border-radius:20px;padding:3px 12px;font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;color:var(--gold-pale);letter-spacing:.04em"><?php echo ce_txt('fij_13a46909'); ?></div>
              </div>
              <div style="background:var(--ivoire);padding:18px">
                <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:8px"><?php echo ce_txt('fij_29d4b6ce'); ?></div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span style="color:var(--muted)"><svg class="ic" style="color:var(--gold);width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_2db659c5_50cb'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_b01ad4a6'); ?></span></div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span style="color:var(--muted)"><svg class="ic" style="color:#9AA0AE;width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_bba19fea_50cb'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_e69c2c20'); ?></span></div>
                <div style="display:flex;justify-content:space-between;font-size:12px"><span style="color:var(--muted)"><svg class="ic" style="color:#C08457;width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_8aee1f74_50cb'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_7b564583_50cb'); ?></span></div>
                <details class="fij-prix-tous"><summary><?php echo ce_txt('fij_6b8d734a_50cb'); ?></summary><div class="fij-prix-l"><span><?php echo ce_txt('fij_aea07c4d_50cb'); ?></span><span><?php echo ce_txt('fij_4e494f72_50cb'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_18a368e1_50cb'); ?></span><span><?php echo ce_txt('fij_6532a995'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_63ebe9d3_50cb'); ?></span><span><?php echo ce_txt('fij_f23ac999_50cb'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_e52660a7_50cb'); ?></span><span><?php echo ce_txt('fij_32cc978f'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_79559392_50cb'); ?></span><span><?php echo ce_txt('fij_29f802a3'); ?></span></div><p class="fij-prix-note"><?php echo ce_txt('fij_b765998a_50cb'); ?></p></details>
              </div>
            </div>

            <!-- Open C -->
            <div class="fij-open" style="border-radius:14px;overflow:hidden;box-shadow:0 6px 24px rgba(0,0,0,.10)">
              <div style="background:linear-gradient(150deg,#0f0f1e,#2e3350);padding:26px 18px 22px;text-align:center;position:relative;overflow:hidden">
                <div style="position:absolute;font-family:'Cormorant Garamond',serif;font-size:120px;font-weight:700;color:#fff;opacity:.06;line-height:1;top:50%;left:50%;transform:translate(-50%,-44%)">C</div>
                <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.65);margin-bottom:4px"><?php echo ce_txt('fij_c3bf447e_50cb_2'); ?></div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:58px;font-weight:700;color:#fff;line-height:1">C</div>
                <div style="display:inline-block;margin-top:10px;background:rgba(201,168,76,.15);border:1px solid rgba(201,168,76,.3);border-radius:20px;padding:3px 12px;font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;color:var(--gold-pale);letter-spacing:.04em"><?php echo ce_txt('fij_34624595'); ?></div>
              </div>
              <div style="background:var(--ivoire);padding:18px">
                <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:8px"><?php echo ce_txt('fij_4b6ad450'); ?></div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span style="color:var(--muted)"><svg class="ic" style="color:var(--gold);width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_2db659c5_50cb_2'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_4e494f72_50cb_2'); ?></span></div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span style="color:var(--muted)"><svg class="ic" style="color:#9AA0AE;width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_bba19fea_50cb_2'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_6532a995_50cb'); ?></span></div>
                <div style="display:flex;justify-content:space-between;font-size:12px"><span style="color:var(--muted)"><svg class="ic" style="color:#C08457;width:.95em;height:.95em" viewBox="0 0 24 24"><use href="#ic-medal"/></svg> <?php echo ce_txt('fij_8aee1f74_50cb_2'); ?></span><span style="font-weight:600;color:var(--bleu)"><?php echo ce_txt('fij_f23ac999_50cb_2'); ?></span></div>
                <details class="fij-prix-tous"><summary><?php echo ce_txt('fij_6b8d734a_50cb_2'); ?></summary><div class="fij-prix-l"><span><?php echo ce_txt('fij_aea07c4d_50cb_2'); ?></span><span><?php echo ce_txt('fij_32cc978f_50cb'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_18a368e1_50cb_2'); ?></span><span><?php echo ce_txt('fij_4c38a22d'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_63ebe9d3_50cb_2'); ?></span><span><?php echo ce_txt('fij_a0429900'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_e52660a7_50cb_2'); ?></span><span><?php echo ce_txt('fij_a0429900_50cb'); ?></span></div><div class="fij-prix-l"><span><?php echo ce_txt('fij_79559392_50cb_2'); ?></span><span><?php echo ce_txt('fij_6df665c3'); ?></span></div><p class="fij-prix-note"><?php echo ce_txt('fij_b765998a_50cb_2'); ?></p></details>
                <div style="border-top:1px solid var(--border);margin:12px 0 10px"></div>
                <div style="font-size:12px;color:var(--muted)"><?php echo ce_txt('fij_ae3b43c7'); ?></div>
              </div>
            </div>

          </div>
          <?php $ce_bonus = ce_opt('fij_bonus_texte', '10 abonnements PRO offerts par notre partenaire ChessStalker'); $ce_bonus_url = ce_opt('fij_bonus_lien', 'https://chessstalker.com/'); if ($ce_bonus) : ?><p class="fij-bonus"><?php if (stripos($ce_bonus_url . $ce_bonus, 'chessstalker') !== false) : ?><a class="cs-lien" href="https://chessstalker.com/" target="_blank" rel="noopener" aria-label="ChessStalker"><span class="cs-logo"><svg viewBox="0 0 115 115" fill="currentColor" aria-hidden="true"><path d="M92.18,99.11c-7.44-4.37-12.86-10.71-16.5-19.31,8.8-5.4,14.61-12.77,14.99-13.25l1.14-1.47-1.14-1.47c-.42-.54-7.43-9.41-17.76-14.82.26-7.840,1.95-15.47,5.06-22.72l3.43-7.99c.49-1.14.17-2.43-.78-3.21-.96-.78-2.29-.84-3.31-.14l-12.48,8.59-4.33-5.12,3.06-4.570c1.75-2.61,1.89-6.08.09-8.66-1.42-2.04-3.7-3.22-6.15-3.22-2.68,0-5.16,1.42-6.53,3.82-1.42,2.5-1.16,5.63.44,8.03l3.09,4.61-4.33,5.12-12.48-8.59c-1.02-.7-2.35-.65-3.31.14-.96.78-1.27,2.08-.78,3.21l3.43,7.99c3.11,7.25,4.8,14.88,5.06,22.72-10.33,5.4-17.34,14.28-17.75,14.82l-1.23,1.58,1.34,1.49c.14.15,3.47,3.84,8.89,7.68,6.89,4.9,16.21,3.73,21.67-2.71l-3.66-3.1c-3.78,4.45-10.47,5.29-15.24,1.910-2.95-2.1-5.25-4.16-6.63-5.49,3.78-4.24,15.04-15.48,28.02-15.48s24.43,11.45,28.12,15.6c-3.69,4.15-15.06,15.61-28.13,15.61-12.71.07-21.42,3.43-27.4,10.57-2.68,3.2-5.570,6.2-7.73,8.01l-1.54,1.3,7.39,12.7h58.89l7.09-12.97-2-1.18ZM55.43,7.52c1.03-1.26,3.14-1.26,4.17,0,.75.92.81,2.2.15,3.19l-2.23,3.34-2.23-3.34c-.66-.99-.6-2.27.15-3.19ZM46.8,46.7c-.48-7.76-2.25-15.32-5.35-22.53l-.64-1.49,10.23,7.04,6.47-7.65,6.47,7.65,10.23-7.04-.64,1.49c-3.09,7.21-4.87,14.76-5.35,22.53-3.35-1.24-6.94-2.02-10.71-2.02s-7.36.78-10.71,2.02ZM84.25,108.47H30.96l-4-6.88c2.09-1.94,4.49-4.5,6.81-7.26,5.01-5.98,12.56-8.8,23.74-8.85,5.01,0,9.72-1.37,13.930-3.37,3.72,8.6,9.09,15.15,16.33,19.91l-3.52,6.45Z"/><path d="M57.51,74.91c-5.42,0-9.83-4.41-9.83-9.83s4.41-9.83,9.83-9.83,9.83,4.41,9.83,9.83-4.41,9.83-9.83,9.83ZM57.51,60.05c-2.770,0-5.03,2.26-5.03,5.03s2.26,5.03,5.03,5.03,5.03-2.26,5.03-5.03-2.26-5.03-5.03-5.03Z"/></svg><span><span class="cs-c"><?php echo ce_txt('fij_b016f48d'); ?></span><span class="cs-s"><?php echo ce_txt('fij_244dd31c'); ?></span></span></span></a><?php endif; ?><span><strong><?php echo ce_txt('fij_dd533dae'); ?></strong> <?php if ($ce_bonus_url) : ?><a href="<?php echo esc_url($ce_bonus_url); ?>" target="_blank" rel="noopener"><?php echo esc_html($ce_bonus); ?></a><?php else : echo esc_html($ce_bonus); endif; ?></span></p><?php endif; ?>
          <div class="fij-entre"><div class="fij-entre-t"><?php echo ce_txt('fij_92ef2628'); ?></div><div class="fij-entre-l"><b><?php echo ce_txt('fij_13a12911'); ?></b><span><?php echo ce_txt('fij_61c62a99'); ?></span></div><div class="fij-entre-l"><b><?php echo ce_txt('fij_8c1c52ff'); ?></b><span><?php echo ce_txt('fij_d8b6b5b2'); ?></span></div></div>
          <div class="fij-tarifs" id="fij-tarifs">
            <h3 class="fij-tarifs-titre"><?php echo ce_txt('fij_edbbd7a7'); ?> <span><?php echo ce_txt('fij_1043a030'); ?></span></h3>
            <div class="fij-tarifs-grille">
              <?php echo ce_html_fij_tarifs(); ?>
            </div>
            <p class="fij-tarifs-pied"><?php echo ce_txt('fij_8643c827'); ?> <a onclick="haOpen(HELLOASSO.fij,'_blank','noopener,noreferrer')"><?php echo ce_txt('fij_baf75ae6_d6db'); ?></a></p>
          </div>
          <!-- Inscrits FIJ <?php echo ce_fij_annee(); ?> — masquable depuis le panneau admin (?admin) -->
          <div id="fij-inscrits-section"></div>
        </div>

      </div>
    </div>
  </section>

  <!-- Programme -->
  <section id="fij-programme" style="scroll-margin-top:72px;padding:80px 0;background:var(--ivoire)">
    <div class="container">
      <div class="section-header center" style="margin-bottom:40px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('fij_8913b656'); ?></h2>
      </div>
      <p class="fij-rappel-bye" style="max-width:860px;margin:0 auto 40px;padding:20px 28px;text-align:center;text-wrap:balance;background:rgba(201,168,76,.08);border:1px solid var(--gold-tint-border);border-radius:8px;font-size:15px;line-height:1.6;color:var(--text)"><strong style="color:var(--bleu)"><?php echo ce_txt('fij_798979b4'); ?></strong> <?php echo ce_txt('fij_c75d3553'); ?></p>
      <div class="fij-prog" style="max-width:860px;margin:0 auto;position:relative;padding-left:40px">
        <div style="position:absolute;left:10px;top:0;bottom:0;width:2px;background:linear-gradient(to bottom,var(--gold),rgba(201,168,76,.1))"></div>
        <div style="position:relative;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)">
          <div style="position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)"></div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('fij_c6b9c09b'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px"><?php echo ce_txt('fij_fcb6a6c6'); ?></div>
          <div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('fij_626d13de'); ?></div>
        </div>
        <div style="position:relative;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)">
          <div style="position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)"></div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('fij_212313ef'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px"><?php echo ce_txt('fij_c9afce4e'); ?></div>
          <div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('fij_e3486524'); ?></div>
        </div>
        <div style="position:relative;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)">
          <div style="position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)"></div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('fij_a131bdee'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px"><?php echo ce_txt('fij_605bccc4'); ?></div>
          <div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('fij_88ee5383'); ?></div>
        </div>
        <div style="position:relative;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)">
          <div style="position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)"></div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('fij_209a483e'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px"><?php echo ce_txt('fij_1ceaab42'); ?></div>
          <div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('fij_07ab0c4c'); ?></div>
        </div>
        <div style="position:relative;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)">
          <div style="position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)"></div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('fij_c9309658'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px"><?php echo ce_txt('fij_4d4d79ba'); ?></div>
          <div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('fij_88ee5383_5a91'); ?></div>
        </div>
        <div style="position:relative;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)">
          <div style="position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)"></div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('fij_c4ff1640'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px"><?php echo ce_txt('fij_c9c5f6ea'); ?></div>
          <div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('fij_88ee5383_5a91_2'); ?></div>
        </div>
        <div style="position:relative">
          <div style="position:absolute;left:-35px;top:4px;width:12px;height:12px;border-radius:50%;background:var(--gold);border:2px solid #fff;box-shadow:0 0 0 3px rgba(201,168,76,.25)"></div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('fij_11ad0803'); ?></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--bleu);margin-bottom:6px"><?php echo ce_txt('fij_8bb23952'); ?></div>
          <div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('fij_a8c90b17'); ?></div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA FIJ finale -->
  <section style="background:linear-gradient(135deg,var(--noir) 0%,var(--bleu) 100%);padding:80px 0;text-align:center;position:relative;overflow:hidden">
    <div class="container" style="position:relative;z-index:1;max-width:620px">
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:48px;color:#fff;margin-bottom:12px"><?php echo ce_txt('fij_e2b98224'); ?> <br><?php echo ce_txt('fij_8bcc25c9'); ?> <em style="color:var(--gold)"><?php echo ce_txt('fij_54924189_5a91'); ?> <?php echo ce_fij_annee(); ?></em></h2>
      <p style="font-size:15px;color:rgba(255,255,255,.6);margin-bottom:32px"><?php echo ce_txt('fij_a3ea2505'); ?></p>
      <button class="btn btn-gold btn-lg" style="font-size:15px;padding:20px 48px;box-shadow:0 4px 24px var(--gold-tint-border)" onclick="haOpen(HELLOASSO.fij,'_blank','noopener,noreferrer')"><?php echo ce_txt('fij_220e1ede'); ?></button>
      <p style="font-size:13px;color:rgba(255,255,255,.6);margin-top:20px"><?php echo ce_txt('fij_a6e94a16'); ?> <a href="mailto:<?php echo esc_attr(ce_club_email()); ?>" style="color:var(--gold-pale);text-decoration:none"><?php echo esc_html(ce_club_email()); ?></a></p>
    </div>
  </section>
</div><!-- fin page-fij -->

<?php get_footer(); ?>
