<?php
/**
 * Template de la page « Tournois » (slug WordPress : tournois).
 * Généré depuis index.html par build-wp-theme.js — ne pas éditer le HTML ici
 * sans reporter la modification dans index.html tant que les deux coexistent.
 */
get_header(); ?>

<div id="page-tournois" class="page active">
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span>Tournois</span></div>
      <h1><?php echo ce_txt_riche('tournois_8cb11ae6'); ?></h1>
      <p class="hero-desc"><?php echo ce_txt('tournois_d520c070'); ?></p>
    </div>
  </section>

  <!-- Onglets tournois -->
  <div class="tab-bar">
    <div class="tab-bar-inner">
      <button class="tab-btn tab-active" data-tab="t-pico"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-target"/></svg> <?php echo ce_txt('tournois_cb918ce2'); ?></button>
      <button class="tab-btn" data-tab="t-rapide"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-bolt"/></svg> <?php echo ce_txt('tournois_1f1e4c5d'); ?></button>
      <button class="tab-btn" data-tab="t-paques"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-sprout"/></svg> <?php echo ce_txt('tournois_ee6f3163'); ?></button>
    </div>
  </div>

  <!-- Tab PICO -->
  <div class="tab-panel tab-panel-active" id="tab-t-pico" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire)">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start">
        <div>
          <div class="badge badge-gold" style="margin-bottom:14px"><?php echo ce_txt('tournois_d43e560d'); ?></div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:12px"><?php echo ce_txt('tournois_01cf372a'); ?></h2>
          <p style="font-size:15px;color:var(--text);line-height:1.8;margin-bottom:20px"><?php echo ce_txt('tournois_92265ff8'); ?></p>
          <div class="t-infos" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px">
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_520d0db3'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_4f23103a'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_d1996828'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_a98ed635'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_ca0aceee'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_40698c0f'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_884ba338'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_7b02e790'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_990e1f56'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_d3008c39'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_8fc3c806'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_9e1f70aa'); ?></div></div>
          </div>
          <div class="pico-next" id="pico-focal">
            <div class="pn-cal"><span class="d"><?php echo ce_txt('tournois_1f0e3dad'); ?></span><span class="m"><?php echo ce_txt('tournois_f04aa701'); ?></span></div>
            <div class="pn-body">
              <div class="pn-lbl"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg> <?php echo ce_txt('tournois_e68b2ad0'); ?></div>
              <div class="pn-date"><?php echo ce_txt('tournois_86f384b1'); ?></div>
            </div>
            <button class="btn btn-gold btn-sm" style="font-size:12px;padding:8px 14px" onclick="var b=document.querySelector('#tab-t-pico .pico-row.is-next button.pico-ins'); if(b) b.click(); else haNotice();"><?php echo ce_txt('tournois_29d88d1c'); ?></button>
          </div>
        </div>
        <div class="pico-cal">
          <div class="pico-cal-h"><span class="t"><?php echo ce_txt('tournois_40d72222'); ?></span><span class="s" id="pico-saison"><?php echo esc_html(ce_saison()); ?></span></div>
          <div class="pico-rows" id="pico-rows"></div>
          <div class="pico-cal-foot"><?php echo ce_txt('tournois_921d7672'); ?></div>
        </div>
      </div>

      <!-- Classement Pico Elo — alimenté par le fichier classement.html à la racine du site.
           Pour mettre à jour : depuis l'outil PicoElo, « Publier sur le site » → remplacer
           classement.html dans ce dossier → git push. L'iframe s'auto-dimensionne (même origine). -->
      <div class="pico-classement" style="margin-top:56px;padding-top:48px;border-top:1px solid var(--border)">
        <div style="text-align:center;max-width:640px;margin:0 auto 28px">
          <div class="badge badge-gold" style="margin-bottom:14px"><?php echo ce_txt('tournois_e13835f8'); ?></div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:10px"><?php echo ce_txt('tournois_8d0c6bb4'); ?></h2>
          <p style="font-size:15px;color:var(--text);line-height:1.8"><?php echo ce_txt('tournois_249f23f4'); ?></p>
        </div>
        <div style="border-radius:16px;overflow:hidden;border:1px solid var(--border);box-shadow:var(--sh-sm);background:var(--ivoire)">
          <iframe id="pico-classement-frame" src="<?php echo esc_url((function_exists('ce_pico_classement_url') && ce_pico_classement_url()) ? ce_pico_classement_url() : get_template_directory_uri() . '/assets/classement.html'); ?>" title="Classement Pico Elo — Cannes Échecs" loading="lazy" scrolling="no" onload="window.fitPicoFrame&&fitPicoFrame(this)" style="display:block;width:100%;height:900px;border:0"></iframe>
        </div>
        <p style="text-align:center;font-size:12px;color:var(--muted);margin-top:12px;font-style:italic"><?php echo ce_txt('tournois_3eaefd4b'); ?></p>
      </div>
      <script>
        // Ajuste la hauteur de l'iframe au contenu (possible car classement.html est même origine).
        // Le classement est dans un onglet masqué au chargement : tant que la section n'est pas
        // affichée, l'iframe mesure 0. On (re)mesure donc à chaque fois qu'elle devient visible
        // (IntersectionObserver) et au chargement de l'iframe, avec quelques essais le temps que
        // les polices web se stabilisent. Cross-origin -> la hauteur par défaut est conservée.
        // Version mobile du classement : injectée ici (et non dans classement.html, réécrit à chaque
        // publication par l'outil Pico Elo). Podium resserré ; colonnes médaille et V/D/N masquées.
        var PICO_CSS_MOBILE='@media(max-width:520px){main{padding:1rem .25rem}.podium{gap:.4rem;margin-bottom:1.25rem}'+
          '.pod{padding:.9rem .3rem;border-radius:12px;min-width:0}.pod.p1{padding:1.2rem .3rem}.medal{font-size:1.4rem}.pod.p1 .medal{font-size:1.8rem}'+
          '.pn{font-size:1rem;overflow-wrap:anywhere}.pv{font-size:1.35rem}.pod.p1 .pv{font-size:1.6rem}'+
          'table{font-size:.8rem}th,td{padding:.55rem .3rem}td.sc{font-size:.72rem}th{letter-spacing:.04em}th:nth-child(2),td:nth-child(2),th:nth-child(n+7),td:nth-child(n+7){display:none}'+
          '.new{display:inline-block;margin:.15rem 0 0}}';
        function fitPicoFrame(f){
          if(!f)return;
          try{
            var dd=f.contentDocument;
            if(dd&&dd.head&&!dd.getElementById('pico-mobile')){var st=dd.createElement('style');st.id='pico-mobile';st.textContent=PICO_CSS_MOBILE;dd.head.appendChild(st);}
          }catch(e){}
          var tries=0;
          (function apply(){
            var h=0;
            try{
              var d=f.contentDocument||f.contentWindow.document;
              // On mesure la hauteur du CONTENU (body). Pas documentElement : <html> remplit
              // le cadre et renverrait la hauteur actuelle de l'iframe, pas celle du contenu.
              h=d.body?d.body.scrollHeight:0;
            }catch(e){return;/* cross-origin : on garde la hauteur fixe */}
            if(h>200){f.style.height=h+'px';return;}
            if(tries++<25)setTimeout(apply,150);
          })();
        }
        (function(){
          var f=document.getElementById('pico-classement-frame');
          if(!f)return;
          if('IntersectionObserver' in window){
            var io=new IntersectionObserver(function(entries){
              entries.forEach(function(en){ if(en.isIntersecting) fitPicoFrame(f); });
            },{threshold:0.01});
            io.observe(f);
          }
          window.addEventListener('resize',function(){fitPicoFrame(f);});
        })();
      </script>
    </div>
  </div>

  <!-- Tab Open de Pâques -->
  <div class="tab-panel" id="tab-t-paques" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire);display:none">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start">
        <div>
          <div class="badge badge-gold" style="margin-bottom:14px"><?php echo ce_txt('tournois_2abf981d'); ?></div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:12px"><?php echo ce_txt('tournois_fba9ceae'); ?></h2>
          <p style="font-size:15px;color:var(--text);line-height:1.8;margin-bottom:20px"><?php echo ce_txt('tournois_a9fdbfd2'); ?></p>
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
            <div style="background:#fff;border-radius:8px;padding:10px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em"><?php echo ce_txt('tournois_520d0db3_e34e'); ?></div><div style="font-size:13px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_95163241'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:10px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em"><?php echo ce_txt('tournois_d1996828_e34e'); ?></div><div style="font-size:13px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_64684164'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:10px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em"><?php echo ce_txt('tournois_2488dda9'); ?></div><div style="font-size:13px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_b365ecf3'); ?></div></div>
          </div>
          <div style="background:var(--gold-pale);border:1px solid rgba(201,168,76,.35);border-radius:8px;padding:14px 18px;margin-bottom:20px">
            <div style="font-size:14px;font-weight:600;color:var(--bleu)"><svg class="ic" style="color:var(--gold)" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg> <?php echo esc_html(ce_paques_dates_txt()); ?></div>
            <div style="font-size:13px;color:var(--muted);margin-top:2px"><?php echo ce_txt('tournois_c265cbd2'); ?></div>
          </div>
          <?php echo ce_html_paques_bouton(); ?>
        </div>
        <div class="card card-lg">
          <div style="font-family:'Cormorant Garamond',serif;font-size:22px;color:var(--bleu);margin-bottom:20px"><?php echo ce_txt('tournois_2dcab2ec'); ?></div>
          <div style="display:flex;flex-direction:column;gap:14px">
            <div style="display:flex;gap:12px;align-items:flex-start"><span style="font-size:20px;flex-shrink:0;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-trophy"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('tournois_bc138131'); ?></div><div style="font-size:13px;color:var(--muted)"><?php echo ce_txt('tournois_6fe1c48e'); ?></div></div></div>
            <div style="display:flex;gap:12px;align-items:flex-start"><span style="font-size:20px;flex-shrink:0;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-user"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('tournois_3d067bed'); ?></div><div style="font-size:13px;color:var(--muted)"><?php echo ce_txt('tournois_2dc78178'); ?></div></div></div>
            <div style="display:flex;gap:12px;align-items:flex-start"><span style="font-size:20px;flex-shrink:0;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-card"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('tournois_edbbd7a7'); ?></div><div style="font-size:13px;color:var(--muted)"><?php echo ce_txt('tournois_7e822001'); ?></div></div></div>
            <div style="display:flex;gap:12px;align-items:flex-start"><span style="font-size:20px;flex-shrink:0;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-pin"/></svg></span><div><div style="font-weight:600;color:var(--bleu);font-size:14px"><?php echo ce_txt('tournois_8145e629'); ?></div><div style="font-size:13px;color:var(--muted)"><?php echo ce_txt('tournois_274ef178'); ?></div></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tab Rapide du vendredi -->
  <div class="tab-panel" id="tab-t-rapide" style="padding:var(--sp-5) 0 var(--sp-8);background:var(--ivoire);display:none">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start">
        <div>
          <div class="badge badge-gold" style="margin-bottom:14px"><?php echo ce_txt('tournois_6c55de03'); ?></div>
          <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:12px"><?php echo ce_txt('tournois_1f1e4c5d_4f53'); ?></h2>
          <p style="font-size:15px;color:var(--text);line-height:1.8;margin-bottom:20px"><?php echo ce_txt('tournois_12d3928e'); ?></p>
          <div class="t-infos" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px">
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_520d0db3_4f53'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_73f19399'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_d1996828_4f53'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_b2140923'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_862be84d'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_db89ba90'); ?></div></div>
            <div style="background:#fff;border-radius:8px;padding:12px 14px;border:1px solid var(--border)"><div style="font-size:12px;color:var(--gold-text);font-family:'Montserrat',sans-serif;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px"><?php echo ce_txt('tournois_884ba338_4f53'); ?></div><div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_e8d174e6'); ?></div></div>
          </div>
          <div style="background:var(--ivoire2);border:1px solid var(--border);border-radius:8px;padding:14px 18px">
            <div style="font-size:14px;color:var(--bleu);font-weight:600"><?php echo ce_txt('tournois_6db734e0'); ?></div>
            <div style="font-size:13px;color:var(--muted);margin-top:2px"><?php echo ce_txt('tournois_1878d0e7'); ?></div>
          </div>
        </div>
        <div style="background:var(--bleu);border-radius:14px;padding:24px">
          <div style="font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--gold);margin-bottom:16px"><?php echo ce_txt('tournois_f33feb3a'); ?></div>
          <div id="rapide-rows" style="display:flex;flex-direction:column;gap:0"></div>
          <div id="rapide-foot" style="margin-top:16px;padding-top:14px;border-top:1px solid rgba(255,255,255,.1);font-size:12px;color:rgba(255,255,255,.45);font-style:italic"><?php echo ce_txt('tournois_003e7ec1'); ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tab Scolaires -->


</div><!-- fin page-tournois -->

<?php get_footer(); ?>
