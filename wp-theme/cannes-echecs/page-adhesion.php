<?php
/**
 * Template de la page « Adhésion » (slug WordPress : adhesion).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-adhesion" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Adhésion</span></div>
      <h1><?php echo ce_txt_riche('adhesion_9dbfe1b6'); ?></h1>
      <p class="hero-desc"><?php echo ce_txt('adhesion_57d2064d'); ?></p>
    </div>
  </section>

  <!-- Formules -->
  <section style="padding:80px 0;background:var(--ivoire)">
    <div class="container">
      <div class="section-header center" style="margin-bottom:40px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('adhesion_a12d93a0'); ?></h2>
      </div>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;max-width:1100px;margin:0 auto">

        <?php echo ce_html_formules(); ?>
      </div>
      <p class="tous-membres" style="max-width:1100px;margin:24px auto 0;text-align:center;font-size:15px;color:var(--text)"><strong style="color:var(--bleu)"><?php echo ce_txt('adhesion_3a16e30c'); ?></strong> <?php echo esc_html(ce_opt('tous_membres', 'accès libre au club et à la bibliothèque, participation gratuite aux tournois PICO, licence FFE incluse.')); ?></p>
      <!-- Cours particuliers -->
      <div style="max-width:1100px;margin:24px auto 0;background:var(--ivoire);border-radius:14px;padding:20px 28px;display:flex;align-items:center;justify-content:space-between;border:1px solid var(--border)">
        <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px"><?php echo ce_txt('adhesion_367808a6'); ?></div><div style="font-size:14px;color:var(--muted)"><?php echo ce_txt('adhesion_b5184296'); ?></div></div>
        <div style="display:flex;gap:32px;text-align:center">
          <div><div style="font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;color:var(--bleu)"><?php echo esc_html(ce_cours_part('adh')); ?></div><div style="font-size:12px;color:var(--muted)"><?php echo ce_txt('adhesion_3a74436d'); ?></div></div>
          <div><div style="font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;color:var(--bleu)"><?php echo esc_html(ce_cours_part('ext')); ?></div><div style="font-size:12px;color:var(--muted)"><?php echo ce_txt('adhesion_59b61ff6'); ?></div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Étapes -->
  <section style="padding:80px 0;background:#fff">
    <div class="container">
      <div class="section-header center" style="margin-bottom:48px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)"><?php echo ce_txt('adhesion_dfd76c01'); ?></h2>
      </div>
      <div class="etapes" style="display:grid;grid-template-columns:repeat(3,1fr);gap:0;position:relative">
        <div style="position:absolute;top:32px;left:calc(16.66% + 16px);right:calc(16.66% + 16px);height:2px;background:linear-gradient(90deg,var(--gold),var(--gold-h));z-index:0"></div>
        <div style="text-align:center;padding:32px 24px;position:relative;z-index:1">
          <div style="width:64px;height:64px;border-radius:50%;background:var(--gold);color:var(--noir);font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 0 8px rgba(201,168,76,.15)">1</div>
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--bleu);margin-bottom:8px"><?php echo ce_txt('adhesion_d7d52901'); ?></h3>
          <p style="font-size:13px;color:var(--muted);line-height:1.6"><?php echo ce_txt('adhesion_85068792'); ?></p>
        </div>
        <div style="text-align:center;padding:32px 24px;position:relative;z-index:1">
          <div style="width:64px;height:64px;border-radius:50%;background:var(--gold);color:var(--noir);font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 0 8px rgba(201,168,76,.15)">2</div>
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--bleu);margin-bottom:8px"><?php echo ce_txt('adhesion_a77f674a'); ?></h3>
          <p style="font-size:13px;color:var(--muted);line-height:1.6"><?php echo ce_txt('adhesion_6c6aa3d9'); ?></p>
        </div>
        <div style="text-align:center;padding:32px 24px;position:relative;z-index:1">
          <div style="width:64px;height:64px;border-radius:50%;background:var(--gold);color:var(--noir);font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 0 8px rgba(201,168,76,.15)">3</div>
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--bleu);margin-bottom:8px"><?php echo ce_txt('adhesion_33684781'); ?></h3>
          <p style="font-size:13px;color:var(--muted);line-height:1.6"><?php echo ce_txt('adhesion_f565a646'); ?></p>
        </div>
      </div>
    </div>
  </section>
  <!-- Tenue du club -->
  <section style="padding:72px 0;background:var(--ivoire)">
    <div class="container">
      <div class="tenue-club">
        <img src="<?php echo esc_url(ce_photo_tenue_url()); ?>" alt="Polo et veste bleu marine de Cannes Échecs, logo du club brodé sur la poitrine" width="899" height="1199" loading="lazy" decoding="async">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:14px"><?php echo ce_txt('adhesion_2b13ff74'); ?></h2>
          <p style="font-size:15px;color:var(--text);line-height:1.8;max-width:460px;margin-bottom:24px"><?php echo ce_txt('adhesion_90b080fa'); ?></p>
          <button class="btn btn-gold" onclick="haOpen(HELLOASSO.boutique,'_blank','noopener,noreferrer')"><?php echo ce_txt('adhesion_b8dfe01a'); ?></button>
        </div>
      </div>
    </div>
  </section>
</div><!-- fin page-adhesion -->

<?php get_footer(); ?>
