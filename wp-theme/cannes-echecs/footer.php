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
          <li><span class="ico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-pin"/></svg></span> 3 Av. du Petit Juas, 06400 Cannes</li>
          <li><span class="ico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-clock"/></svg></span> <span><span class="nw">Lun/Jeu/Ven 13h30–18h30</span> · <span class="nw">Mar 17h–19h</span> · <span class="nw">Mer 13h30–20h</span></span></li>
          <li><span class="ico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-mail"/></svg></span> <a href="mailto:info@cannes-echecs.fr" style="color:inherit;text-decoration:none">info@cannes-echecs.fr</a></li>
          <li><span class="ico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-phone"/></svg></span> <a href="tel:+33493394139" style="color:inherit;text-decoration:none">04 93 39 41 39</a></li>
        </ul>
        <div class="footer-social">
          <a href="https://www.facebook.com/canneschessclub" target="_blank" rel="noopener noreferrer" aria-label="Cannes Échecs sur Facebook"><svg class="ic-social" viewBox="0 0 24 24" aria-hidden="true"><use href="#ic-facebook"/></svg></a>
          <a href="https://www.instagram.com/cannes_echecs" target="_blank" rel="noopener noreferrer" aria-label="Cannes Échecs sur Instagram"><svg class="ic-social" viewBox="0 0 24 24" aria-hidden="true"><use href="#ic-instagram"/></svg></a>
          <a href="https://x.com/CannesChessClub" target="_blank" rel="noopener noreferrer" aria-label="Cannes Échecs sur X (Twitter)"><svg class="ic-social" viewBox="0 0 24 24" aria-hidden="true"><use href="#ic-x"/></svg></a>
        </div>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Le Club</div>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/club/')); ?>">Présentation</a></li>
          <li><a href="<?php echo esc_url(home_url('/actualites/')); ?>">Actualités</a></li>
          <li><a href="<?php echo esc_url(home_url('/agenda/')); ?>">Agenda</a></li>
          <li><a href="<?php echo esc_url(home_url('/adhesion/')); ?>">Adhésion</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Activités</div>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-cours">Cours & Formation</a></li>
          <li><a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-stages">Stages</a></li>
          <li><a href="<?php echo esc_url(home_url('/activites/')); ?>#activites-scolaire">Scolaire</a></li>
          <li><a href="<?php echo esc_url(home_url('/tournois/')); ?>">Tournois</a></li>
          <li><a href="<?php echo esc_url(home_url('/fij/')); ?>">FIJ 2027</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="container footer-bottom">
    <div style="max-width:900px;margin:0 auto;width:100%;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
      <p class="footer-copy">© 2026 Cannes Échecs — Tous droits réservés</p>
      <div class="footer-links">
        <a onclick="showLegal('mentions')">Mentions légales</a>
        <a onclick="showLegal('confidentialite')">Confidentialité</a>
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
