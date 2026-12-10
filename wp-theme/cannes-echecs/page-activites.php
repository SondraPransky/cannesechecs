<?php
/**
 * Template de la page « Nos Activités » (slug WordPress : activites).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-activites" class="page active">
  <h1 class="sr-only">Nos activités</h1>
  <!-- Bandeau « Nos activités » retiré (Mathilde, 2026-12-10) : les onglets suffisent ; titre gardé pour les lecteurs d'écran et Google -->

  <!-- Onglets — composant partagé .tab-bar (mêmes que la page Tournois) -->
  <div class="tab-bar">
    <div class="tab-bar-inner">
      <button class="tab-btn tab-active" data-tab="cours">Cours & Formation</button>
      <button class="tab-btn" data-tab="stages">Stages</button>
      <button class="tab-btn" data-tab="scolaire">Scolaire</button>
    </div>
  </div>

  <!-- Onglet Cours -->
  <div class="tab-panel tab-panel-active" id="tab-cours" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire)">
    <div class="container">
      <div class="section-header" style="margin-bottom:32px"><h2 class="titre-onglet" style="font-size:var(--fs-h2);color:var(--bleu)">Cours & Formation</h2></div>
      <p style="font-size:15px;color:var(--text);line-height:1.8;max-width:900px;margin-bottom:28px">Chaque groupe a son créneau : trouvez le vôtre selon l'âge et le niveau. Cours hors vacances scolaires.</p>

      <!-- Grille des créneaux — Enfants & jeunes / Adultes -->
      <div class="cours-creneaux" style="margin-bottom:24px"><?php echo ce_html_creneaux(); ?>
      </div>

      <div style="background:var(--bleu);border-radius:14px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
        <div>
          <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gold);margin-bottom:6px">Saison <?php echo esc_html(ce_saison()); ?> : inscriptions ouvertes</div>
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;color:#fff;font-weight:700">Quel groupe choisir ?</div>
          <div style="font-size:13px;color:rgba(255,255,255,.6);margin-top:6px">Écrivez-nous : nous vous orienterons vers le bon niveau ou conviendrons d'un cours d'essai.</div>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <button class="btn btn-gold btn-sm" onclick="goTo('adhesion')">S'inscrire</button>
          <button class="btn btn-outline-white btn-sm" onclick="goTo('contact')">Nous contacter</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Onglet Stages -->
  <div class="tab-panel" id="tab-stages" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire);display:none">
    <div class="container">
      <div class="section-header" style="margin-bottom:24px"><h2 class="titre-onglet" style="font-size:var(--fs-h2);color:var(--bleu)">Stages</h2></div>
      <p style="font-size:15px;color:var(--text);line-height:1.8;max-width:900px;margin-bottom:20px">Cannes Échecs organise des stages intensifs pendant les vacances scolaires. Tous niveaux, encadrés par nos formateurs agréés. Inscriptions en ligne via HelloAsso à l'ouverture de chaque stage.</p>
      <button class="btn btn-gold" style="margin-bottom:36px" onclick="goToContactSujet('stage')">Être prévenu du prochain stage</button>
      <div class="act-cards-2" id="stages-cards" style="gap:20px">

        <!-- Stage Hiver -->
        <div style="background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;box-shadow:var(--sh-sm)">
          <div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between">
            <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px">Hiver <?php echo ce_saison_an2(); ?></div><div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#fff">Stage Hiver</div></div>
            <span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-snow"/></svg></span>
          </div>
          <div style="padding:20px 22px">
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span><span>Dates à confirmer</span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-users"/></svg></span><span>Enfants, tous niveaux</span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-clock"/></svg></span><span>5 jours · 9h–12h</span></div>
            </div>
            <button class="btn btn-outline-dark btn-sm btn-full" disabled style="opacity:.45;cursor:not-allowed">Inscriptions à venir</button>
          </div>
        </div>

        <!-- Stage Pâques -->
        <div style="background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;box-shadow:var(--sh-sm)">
          <div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between">
            <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px">Pâques <?php echo ce_saison_an2(); ?></div><div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#fff">Stage Pâques</div></div>
            <span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-sprout"/></svg></span>
          </div>
          <div style="padding:20px 22px">
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span><span>Dates à confirmer</span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-users"/></svg></span><span>Enfants, tous niveaux</span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-clock"/></svg></span><span>5 jours · 9h–12h</span></div>
            </div>
            <button class="btn btn-outline-dark btn-sm btn-full" disabled style="opacity:.45;cursor:not-allowed">Inscriptions à venir</button>
          </div>
        </div>

        <!-- Stage Été -->
        <div style="background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;box-shadow:var(--sh-sm)">
          <div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between">
            <div><div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px">Été <?php echo ce_saison_an2(); ?></div><div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#fff">Stage Été</div></div>
            <span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-sun"/></svg></span>
          </div>
          <div style="padding:20px 22px">
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span><span>Dates à confirmer</span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-users"/></svg></span><span>Enfants, tous niveaux</span></div>
              <div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-clock"/></svg></span><span>5 jours · 9h–12h</span></div>
            </div>
            <button class="btn btn-outline-dark btn-sm btn-full" disabled style="opacity:.45;cursor:not-allowed">Inscriptions à venir</button>
          </div>
        </div>

      </div>
      <div style="margin-top:24px;text-align:center">
        <button class="btn btn-outline-dark btn-sm" onclick="goTo('contact')">Être prévenu des prochains stages</button>
      </div>
    </div>
  </div>

  <!-- Onglet Scolaire -->
  <div class="tab-panel" id="tab-scolaire" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire);display:none">
    <div class="container">
      <div style="display:grid;grid-template-columns:55% 45%;gap:60px;align-items:start">
        <div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:20px">Les échecs à l'école</h2>
          <p style="font-size:15px;color:var(--text);line-height:1.8;margin-bottom:16px">Cannes Échecs intervient dans les établissements scolaires du bassin cannois depuis plus de <?php echo esc_html(ce_ans_scolaire()); ?> ans. Nos formateurs agréés par l'Éducation nationale dispensent des séances hebdomadaires d'initiation aux échecs.</p>
          <div style="display:flex;gap:20px;margin:24px 0;flex-wrap:wrap">
            <div style="text-align:center"><div style="font-family:'Cormorant Garamond',serif;font-size:36px;color:var(--gold-text);font-weight:700"><?php echo esc_html(ce_scol('ecoles')); ?></div><div style="font-size:12px;color:var(--muted);text-transform:uppercase;font-family:'Montserrat',sans-serif;font-weight:600;letter-spacing:.08em">Écoles partenaires</div></div>
            <div style="text-align:center"><div style="font-family:'Cormorant Garamond',serif;font-size:36px;color:var(--gold-text);font-weight:700">1 000+</div><div style="font-size:12px;color:var(--muted);text-transform:uppercase;font-family:'Montserrat',sans-serif;font-weight:600;letter-spacing:.08em">Élèves/an</div></div>
            <div style="text-align:center"><div style="font-family:'Cormorant Garamond',serif;font-size:36px;color:var(--gold-text);font-weight:700"><?php echo esc_html(ce_ans_scolaire()); ?>+</div><div style="font-size:12px;color:var(--muted);text-transform:uppercase;font-family:'Montserrat',sans-serif;font-weight:600;letter-spacing:.08em">Ans de partenariat</div></div>
          </div>
          <div style="display:flex;gap:10px;flex-wrap:wrap">
            <button class="btn btn-outline-dark" onclick="goTo('contact')">Faire venir les échecs dans votre école</button>
          </div>
        </div>
        <div style="background:linear-gradient(135deg,var(--bleu),var(--bleu-deep));border-radius:16px;padding:32px;box-shadow:var(--sh-lg);color:#fff">
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;color:var(--gold-pale);margin-bottom:2px">Bilan <?php echo esc_html(ce_scol('bilan_saison')); ?></div>
          <div style="font-size:12px;color:rgba(255,255,255,.65);margin-bottom:18px;letter-spacing:.04em"><?php echo esc_html(ce_scol('bilan_resume')); ?></div>
          <div style="display:flex;flex-direction:column;gap:10px"><?php echo ce_html_scolaire_bilan(); ?></div>
          <button class="btn btn-outline-white btn-sm btn-full" style="margin-top:18px" onclick="goTo('actualites')">Voir tous les résultats</button>
        </div>
      </div>

      <!-- Les tournois scolaires (fusionné depuis l'ancien onglet Tournois › Scolaires) -->
      <div style="border-top:1px solid var(--border);margin-top:48px;padding-top:40px">
        <div class="section-header" style="margin-bottom:20px">
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:30px;color:var(--bleu)">Les tournois scolaires</h3>
        </div>
        <p style="font-size:15px;color:var(--text);line-height:1.8;max-width:none;text-wrap:pretty;margin-bottom:24px">Cannes Échecs organise les tournois inter-établissements pour les élèves du primaire et du secondaire, du niveau départemental au niveau national.</p>
        <div class="scol-tournois">
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-school"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px">Tournoi inter-écoles</div><div style="font-size:12px;color:var(--muted)">En décembre, championnat départemental des écoles</div></div></div>
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-cap"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px">Tournoi inter-collèges</div><div style="font-size:12px;color:var(--muted)">En décembre, championnat départemental des collèges</div></div></div>
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-trophy"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px">Sélection régionale &amp; nationale</div><div style="font-size:12px;color:var(--muted)">De février à avril, championnats académiques et de France</div></div></div>
          <div style="background:#fff;border-radius:10px;padding:16px 18px;border:1px solid var(--border);display:flex;gap:12px;align-items:center"><span style="font-size:20px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-trophy"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px">Championnat scolaire de Cannes</div><div style="font-size:12px;color:var(--muted)">Fin mai, le grand tournoi des écoles de la ville, organisé par le club</div></div></div>
        </div>
        <button class="btn btn-gold" onclick="goTo('contact')">Inscrire votre école</button>
      </div>
    </div>
  </div>

  <section class="section-cta">
    <div class="cta-inner">
      <h2>Choisissez votre <br><em>formule</em></h2>
      <p>Inscription en ligne via HelloAsso pour toutes nos activités.</p>
      <div class="cta-btns"><button class="btn btn-gold btn-lg" onclick="goTo('adhesion')">Voir les formules d'adhésion</button></div>
    </div>
  </section>
</div><!-- fin page-activites -->

<?php get_footer(); ?>
