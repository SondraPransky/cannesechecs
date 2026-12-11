<?php
/**
 * Template de la page « Agenda » (slug WordPress : agenda).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-agenda" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Agenda</span></div>
      <h1><?php echo ce_txt('agenda_49098c06'); ?></h1>
      <p class="hero-desc"><?php echo ce_txt('agenda_3fcb96cb'); ?></p>
    </div>
  </section>

  <!-- Filtres catégories -->
  <div style="background:#fff;border-bottom:2px solid var(--border);position:sticky;top:64px;z-index:100;padding:14px 0">
    <div class="container" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
      <button class="filtre-btn active-gold">Tous</button>
      <button class="filtre-btn">Tournois</button>
      <button class="filtre-btn">Cours & Formation</button>
      <button class="filtre-btn">Stages</button>
      <button class="filtre-btn">Soirées</button>
      <button class="filtre-btn">Compétitions FFE</button>
    </div>
  </div>

  <section style="padding:var(--sp-8) 0;background:var(--ivoire)">
    <div class="container">
      <div style="display:grid;grid-template-columns:65% 35%;gap:40px;align-items:start">
        <!-- Liste événements -->
        <div>
          <h2 class="agenda-titre" style="font-size:28px;color:var(--bleu);margin-bottom:20px"><?php echo ce_txt('agenda_61617ffd'); ?></h2>
          <div id="agenda-events" style="display:flex;flex-direction:column;gap:12px">
            <p id="agenda-empty" style="display:none;text-align:center;color:var(--muted);font-style:italic;padding:32px 0"><?php echo ce_txt('agenda_52f65dce'); ?></p>
          </div>
        </div>
        <!-- Sidebar -->
        <div>
          <div class="agenda-prochain" style="background:var(--bleu);border-radius:14px;padding:22px;margin-bottom:16px;color:#fff">
            <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--gold-pale);margin-bottom:6px"><?php echo ce_txt('agenda_43d0a5ed'); ?></div>
            <div id="ag-next-titre" style="font-family:'Cormorant Garamond',serif;font-size:22px;margin-bottom:4px"><?php echo ce_txt('agenda_96473106'); ?></div>
            <div id="ag-next-date" style="font-size:13px;color:rgba(255,255,255,.72);margin-bottom:4px"><?php echo esc_html(ce_reprise_txt()); ?></div>
            <div id="ag-next-desc" style="font-size:13px;color:rgba(255,255,255,.72);margin-bottom:16px"><?php echo ce_txt('agenda_2c2f599d'); ?> <?php echo esc_html(ce_saison()); ?></div>
            <div id="ag-next-puis" style="border-top:1px solid rgba(255,255,255,.1);padding-top:14px;margin-bottom:8px">
              <div style="font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--gold-pale);margin-bottom:6px"><?php echo ce_txt('agenda_422dae45'); ?></div>
              <div style="font-size:13px;color:rgba(255,255,255,.75);margin-bottom:4px"><?php echo ce_txt('agenda_643e61be'); ?></div>
              <div style="font-size:13px;color:rgba(255,255,255,.75)"><?php echo ce_txt('agenda_f8c43b02'); ?></div>
            </div>
          </div>
          <div style="background:var(--ivoire2);border-radius:14px;padding:22px;text-align:center">
            <div style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--bleu);margin-bottom:8px"><?php echo ce_txt('agenda_4ee04624'); ?></div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;line-height:1.6"><?php echo ce_txt('agenda_250841d3'); ?></p>
            <div style="display:flex;flex-direction:column;gap:8px">
              <button class="btn btn-gold btn-sm btn-full" onclick="downloadICS()"><?php echo ce_txt('agenda_f8494c88'); ?></button>
              <button class="btn btn-outline-dark btn-sm btn-full" onclick="openGoogleCalendar()"><?php echo ce_txt('agenda_6889704a'); ?></button>
            </div>
            <p style="font-size:12px;color:var(--muted);margin-top:10px;font-style:italic"><?php echo ce_txt('agenda_e81af486'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>
</div><!-- fin page-agenda -->

<?php get_footer(); ?>
