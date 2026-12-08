<?php
/**
 * Template de la page « Partenaires » (slug WordPress : partenaires).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-partenaires" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Partenaires</span></div>
      <h1>Nos <em>partenaires</em></h1>
      <p class="hero-desc">Ils soutiennent Cannes Échecs et contribuent au rayonnement des échecs sur la Côte d'Azur.</p>
    </div>
  </section>

  <!-- Partenaires principaux -->
  <section style="padding:80px 0;background:#fff">
    <div class="container">
      <div class="section-header center" style="margin-bottom:48px">
        <h2 style="font-size:var(--fs-h2);color:var(--bleu)">Ils nous font confiance</h2>
      </div>
      <div class="part-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-bottom:40px;max-width:960px;margin-left:auto;margin-right:auto">
        <div class="partner-card" style="background:var(--ivoire);border-radius:14px;padding:34px 28px;text-align:center;border:1px solid var(--border);display:flex;flex-direction:column;align-items:center;gap:13px">
          <div class="p-logo"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logos/ville-de-cannes.png" alt="Ville de Cannes – Cannes Côte d'Azur" width="218" height="200" loading="lazy"></div>
          <div style="width:26px;height:2px;background:var(--gold);border-radius:2px"></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:var(--bleu)">Ville de Cannes</div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text)">Partenaire Institutionnel</div>
          <p style="font-size:13px;color:var(--muted);line-height:1.6">Mise à disposition des locaux et subvention annuelle</p>
        </div>
        <div class="partner-card" style="background:var(--bleu);border-radius:14px;padding:34px 28px;text-align:center;border:1px solid var(--bleu);display:flex;flex-direction:column;align-items:center;gap:13px;box-shadow:var(--sh-gold)">
          <div class="p-logo"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logos/ffe.png" alt="Fédération Française des Échecs" width="306" height="200" loading="lazy"></div>
          <div style="width:26px;height:2px;background:var(--gold);border-radius:2px"></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:#fff">Fédération Française des Échecs</div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-pale)">Partenaire Fédéral</div>
          <p style="font-size:13px;color:rgba(255,255,255,.62);line-height:1.6">Homologation, label Club Formateur, soutien aux jeunes</p>
        </div>
        <div class="partner-card" style="background:var(--ivoire);border-radius:14px;padding:34px 28px;text-align:center;border:1px solid var(--border);display:flex;flex-direction:column;align-items:center;gap:13px">
          <div class="p-logo"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logos/departement-06.png" alt="Département des Alpes-Maritimes" width="640" height="160" loading="lazy"></div>
          <div style="width:26px;height:2px;background:var(--gold);border-radius:2px"></div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:var(--bleu)">Département des Alpes-Maritimes</div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text)">Partenaire Départemental</div>
          <p style="font-size:13px;color:var(--muted);line-height:1.6">Soutien aux clubs sportifs et aux actions jeunesse</p>
        </div>
      </div>

      <!-- Bandeau logos associés -->
      <div style="border-top:1px solid var(--border);padding-top:40px">
        <div class="section-header center" style="margin-bottom:28px">
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:30px;color:var(--bleu)">Partenaires associés</h3>
        </div>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:28px">
          <div class="item-hover" style="background:var(--ivoire2);border-radius:8px;padding:11px 20px 11px 12px;border:1px solid var(--border);display:flex;align-items:center;gap:12px"><span class="p-chip">CU</span><span style="font-size:13px;font-weight:600;color:var(--bleu)">Cannes Université</span></div>
          <div class="item-hover" style="background:var(--ivoire2);border-radius:8px;padding:11px 20px 11px 12px;border:1px solid var(--border);display:flex;align-items:center;gap:12px"><span class="p-chip">SM</span><span style="font-size:13px;font-weight:600;color:var(--bleu)">SEMEC</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Devenir partenaire -->
  <section class="part-cta">
    <div class="container part-cta-in">
      <div>
        <h2>Devenez partenaire de Cannes Échecs</h2>
        <p>Entreprise ou commerce, soutenez un club formateur cannois et ses événements. Parlons&#8209;en&nbsp;: nous construisons chaque partenariat avec vous.</p>
      </div>
      <div class="part-cta-act">
        <button class="btn btn-gold" onclick="goToContactSujet('partenariat')">Nous contacter</button>
        <a href="mailto:info@cannes-echecs.fr">info@cannes-echecs.fr</a>
      </div>
    </div>
  </section>
</div><!-- fin page-partenaires -->

<?php get_footer(); ?>
