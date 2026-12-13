<?php
/**
 * footer.php — Cannes Échecs
 * Footer + lightbox partagée (galeries d'articles).
 */
?>
</main>

<footer class="footer">
  <div class="container footer-main">
    <div class="footer-grid" style="max-width:900px;margin:0 auto">
      <div>
        <div class="footer-logo-row">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo-cannes-echecs.png" alt="Cannes Échecs" class="footer-logo-img" loading="lazy" decoding="async"
               onerror="this.style.display='none';document.getElementById('footer-logo-fallback').style.display='flex'">
          <div id="footer-logo-fallback" style="display:none;width:88px;height:88px;background:var(--gold);border-radius:12px;align-items:center;justify-content:center;font-size:40px;color:var(--noir)">♟</div>
        </div>
        <ul class="footer-brand-info">
          <li><span class="ico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-pin"/></svg></span> <?php echo ce_txt('pied_274ef178'); ?></li>
          <li><span class="ico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-mail"/></svg></span> <a href="mailto:<?php echo esc_attr(ce_club_email()); ?>" style="color:inherit;text-decoration:none"><?php echo esc_html(ce_club_email()); ?></a></li>
          <li><span class="ico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-phone"/></svg></span> <a href="tel:<?php echo esc_attr(ce_club_tel_lien()); ?>" style="color:inherit;text-decoration:none"><?php echo esc_html(ce_club_tel()); ?></a></li>
        </ul>
        <div class="footer-social">
          <a href="<?php echo esc_url(ce_club_facebook()); ?>" target="_blank" rel="noopener noreferrer" aria-label="Cannes Échecs sur Facebook"><svg class="ic-social" viewBox="0 0 24 24" aria-hidden="true"><use href="#ic-facebook"/></svg></a>
          <a href="<?php echo esc_url(ce_club_instagram()); ?>" target="_blank" rel="noopener noreferrer" aria-label="Cannes Échecs sur Instagram"><svg class="ic-social" viewBox="0 0 24 24" aria-hidden="true"><use href="#ic-instagram"/></svg></a>
          <a href="https://x.com/CannesChessClub" target="_blank" rel="noopener noreferrer" aria-label="Cannes Échecs sur X (Twitter)"><svg class="ic-social" viewBox="0 0 24 24" aria-hidden="true"><use href="#ic-x"/></svg></a>
        </div>
      </div>
      <div class="footer-col">
        <div class="footer-col-title"><?php echo ce_txt('pied_918cb771'); ?></div>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/club/')); ?>"><?php echo ce_txt('pied_eba846fb'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/actualites/')); ?>"><?php echo ce_txt('pied_d07c9d65'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/agenda/')); ?>"><?php echo ce_txt('pied_49098c06'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/adhesion/')); ?>"><?php echo ce_txt('pied_60fcabfa'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo ce_txt('pied_bbaff128'); ?></a></li>
        </ul>
      </div>
      <div class="footer-col">
        <div class="footer-col-title"><?php echo ce_txt('pied_76868c4f'); ?></div>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-cours"><?php echo ce_txt('pied_fbafacc3'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-stages"><?php echo ce_txt('pied_8a59e368'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-scolaire"><?php echo ce_txt('pied_090777b0'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/tournois/')); ?>"><?php echo ce_txt('pied_9d78f066'); ?></a></li>
          <?php if (ce_fij_visible()) : ?><li><a href="<?php echo esc_url(home_url('/fij/')); ?>"><?php echo ce_txt('pied_54924189'); ?> <?php echo ce_fij_annee(); ?></a></li><?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
  <div class="container footer-bottom">
    <div style="max-width:900px;margin:0 auto;width:100%;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
      <p class="footer-copy">© <?php echo date('Y'); ?> <?php echo ce_txt('pied_90b91e65'); ?></p>
      <div class="footer-links">
        <a href="<?php echo esc_url(home_url('/mentions-legales/')); ?>"><?php echo ce_txt('pied_6ba68484'); ?></a>
        <a href="<?php echo esc_url(home_url('/confidentialite/')); ?>"><?php echo ce_txt('pied_3db25c95'); ?></a>
      </div>
    </div>
  </div>
</footer>

<div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Photo agrandie">
  <button type="button" class="lb-close" onclick="lbClose()" aria-label="Fermer la photo">×</button>
  <button type="button" class="lb-nav lb-prev" onclick="lbNav(-1)" aria-label="Photo précédente">‹</button>
  <img class="lb-img" id="lb-img" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="">
  <button type="button" class="lb-nav lb-next" onclick="lbNav(1)" aria-label="Photo suivante">›</button>
  <div class="lb-counter" id="lb-counter"></div>
</div>

<?php wp_footer(); ?>
</body>
</html>
