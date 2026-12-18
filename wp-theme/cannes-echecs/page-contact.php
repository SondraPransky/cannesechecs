<?php
/**
 * Template de la page « Contact » (slug WordPress : contact).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-contact" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Contact</span></div>
      <h1><?php echo ce_txt_riche('contact_614766be'); ?></h1>
      <p class="hero-desc"><?php echo ce_txt('contact_be38a973'); ?></p>
    </div>
  </section>

  <!-- Bande contacts rapides -->
  <div style="background:var(--gold);padding:22px 0">
    <div class="container" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
      <div style="display:flex;align-items:center;gap:14px;justify-content:center">
        <div style="font-size:24px"><svg class="ic-lg" style="stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round" viewBox="0 0 24 24"><use href="#ic-phone"/></svg></div>
        <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(0,0,0,.5);margin-bottom:2px"><?php echo ce_txt('contact_301dc874'); ?></div><a href="tel:<?php echo esc_attr(ce_club_tel_lien()); ?>" style="font-size:15px;font-weight:600;color:var(--noir);text-decoration:none"><?php echo esc_html(ce_club_tel()); ?></a></div>
      </div>
      <div style="display:flex;align-items:center;gap:14px;justify-content:center">
        <div style="font-size:24px"><svg class="ic-lg" style="stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round" viewBox="0 0 24 24"><use href="#ic-mail"/></svg></div>
        <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(0,0,0,.5);margin-bottom:2px"><?php echo ce_txt('contact_1e884e30'); ?></div><a href="mailto:<?php echo esc_attr(ce_club_email()); ?>" style="font-size:15px;font-weight:600;color:var(--noir);text-decoration:none"><?php echo esc_html(ce_club_email()); ?></a></div>
      </div>
      <div style="display:flex;align-items:center;gap:14px;justify-content:center">
        <div style="font-size:24px"><svg class="ic-lg" style="stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round" viewBox="0 0 24 24"><use href="#ic-pin"/></svg></div>
        <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(0,0,0,.5);margin-bottom:2px"><?php echo ce_txt('contact_1a99a861'); ?></div><a href="https://www.google.com/maps/search/3+Avenue+du+Petit+Juas+06400+Cannes" target="_blank" rel="noopener" style="font-size:15px;font-weight:600;color:var(--noir);text-decoration:underline;text-underline-offset:3px"><?php echo ce_txt('contact_dd5811b9'); ?><span class="sr-only"> <?php echo ce_txt('contact_a156c202'); ?></span></a></div>
      </div>
    </div>
  </div>

  <!-- Formulaire + infos -->
  <section style="padding:80px 0;background:#fff">
    <div class="container">
      <div style="display:grid;grid-template-columns:60% 40%;gap:48px;align-items:start">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:28px"><?php echo ce_txt_riche('contact_6ec3f3d4'); ?></h2>
          <form id="contact-form" onsubmit="sendContact(event)" novalidate>
          <input type="text" id="cf-honey" name="_honey" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;height:0;width:0;opacity:0">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
            <div><label for="cf-nom" style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:6px"><?php echo ce_txt('contact_2621c019'); ?></label><input id="cf-nom" type="text" name="nom" autocomplete="name" required placeholder="Votre nom" style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;background:var(--ivoire);outline:none;transition:border-color .2s,box-shadow .2s"></div>
            <div><label for="cf-email" style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:6px"><?php echo ce_txt('contact_2800934e'); ?></label><input id="cf-email" type="email" name="email" autocomplete="email" required placeholder="votre@email.fr" style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;background:var(--ivoire);outline:none;transition:border-color .2s,box-shadow .2s"></div>
          </div>
          <div style="margin-bottom:16px"><label for="cf-sujet" style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:6px"><?php echo ce_txt('contact_62b0a539'); ?></label>
            <select id="cf-sujet" name="sujet" style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;background:var(--ivoire);outline:none;color:var(--noir);transition:border-color .2s,box-shadow .2s">
              <option value="cours"><?php echo ce_txt('contact_beb3f87a'); ?></option>
              <option value="tarifs"><?php echo ce_txt('contact_c584615a'); ?></option>
              <option value="partenariat"><?php echo ce_txt('contact_00d6b3f8'); ?></option>
              <option value="scolaire"><?php echo ce_txt('contact_23b8cb7f'); ?></option>
              <option value="stage"><?php echo ce_txt('contact_23949349'); ?></option>
              <option value="presse"><?php echo ce_txt('contact_8a1b768f'); ?></option>
              <option value="autre"><?php echo ce_txt('contact_977a7223'); ?></option>
            </select>
          </div>
          <div style="margin-bottom:16px"><label for="cf-message" style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:6px"><?php echo ce_txt('contact_44f689bd'); ?></label><textarea id="cf-message" name="message" rows="5" required placeholder="Votre message..." style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;background:var(--ivoire);outline:none;resize:vertical;transition:border-color .2s,box-shadow .2s"></textarea></div>
          <div style="margin-bottom:20px;display:flex;align-items:flex-start;gap:10px"><input id="cf-rgpd" type="checkbox" name="rgpd" required style="margin-top:3px;accent-color:var(--gold);width:16px;height:16px;flex-shrink:0"><label for="cf-rgpd" style="font-size:13px;color:var(--muted)"><?php echo ce_txt('contact_927d4091'); ?> <a href="<?php echo esc_url(home_url('/confidentialite/')); ?>" style="color:inherit;text-decoration:underline"><?php echo ce_txt('contact_d52ee99f'); ?></a></label></div>
          <div id="cf-feedback" role="status" aria-live="polite" style="display:none;padding:14px 18px;border-radius:8px;margin-bottom:16px;font-size:14px;font-weight:600"></div>
          <button type="submit" class="btn btn-gold btn-full" style="font-size:13px;padding:16px"><?php echo ce_txt('contact_20c37d48'); ?></button>
          </form>
        </div>
        <div>
          <div class="ct-trouver" style="background:var(--ivoire);border-radius:14px;padding:24px;margin-bottom:14px;border:1px solid rgba(201,168,76,.3)">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--bleu);margin-bottom:14px"><?php echo ce_txt('contact_db15ae45'); ?></h3>
            <div style="font-size:14px;color:var(--text);line-height:1.7;margin-bottom:12px"><?php echo ce_txt_riche('contact_701c0f45'); ?></div>
            <a href="https://www.google.com/maps/search/3+Avenue+du+Petit+Juas+06400+Cannes" target="_blank" rel="noopener" style="font-size:12px;color:var(--gold-text);cursor:pointer;font-family:'Montserrat',sans-serif;font-weight:600;letter-spacing:.06em;text-transform:uppercase"><?php echo ce_txt('contact_7db811de'); ?></a>
          </div>
          <div style="background:var(--ivoire);border-radius:14px;padding:24px;margin-bottom:14px;border:1px solid rgba(201,168,76,.3)">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--bleu);margin-bottom:14px"><?php echo ce_txt('contact_4beabebb'); ?></h3>
            <div style="font-size:14px;color:var(--text);line-height:1.8"><?php echo ce_txt_riche('contact_d43e227d'); ?></div>
          </div>
          <div class="ct-specialises" style="background:var(--bleu);border-radius:14px;padding:24px;color:#fff">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--gold);margin-bottom:14px"><?php echo ce_txt('contact_bbaff128'); ?></h3>
            <div style="font-size:13px;color:rgba(255,255,255,.7)"><svg class="ic" style="color:var(--gold)" viewBox="0 0 24 24"><use href="#ic-mail"/></svg> <a href="mailto:<?php echo esc_attr(ce_club_email()); ?>" style="color:var(--gold)"><?php echo esc_html(ce_club_email()); ?></a></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Carte Google Maps -->
  <div style="line-height:0;background:var(--ivoire2)">
    <iframe src="https://maps.google.com/maps?q=3%20Avenue%20du%20Petit%20Juas%2006400%20Cannes&z=15&output=embed" width="100%" height="320" style="border:0;display:block" loading="lazy" title="Cannes Échecs — 3 Avenue du Petit Juas, 06400 Cannes"></iframe>
  </div>
</div><!-- fin page-contact -->

<?php get_footer(); ?>
