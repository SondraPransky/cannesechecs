var CE_MAIL = (window.CE_CLUB && CE_CLUB.email) || 'info@cannes-echecs.fr', CE_TEL = (window.CE_CLUB && CE_CLUB.tel) || '04 93 39 41 39', CE_TELL = (window.CE_CLUB && CE_CLUB.telLien) || '+33493394139';

// ── HELLOASSO — LIENS D'INSCRIPTION ─────────────────
// ⚠️ Remplacer chaque URL provisoire par le vrai lien HelloAsso
// ── INSCRIPTIONS FIJ — à mettre à jour quand les inscriptions ouvrent ───────
// url     : lien echecs.asso.fr liste des inscrits ('' = pas encore disponible)
// count   : nombre d'inscrits actuels (0 = ne pas afficher)
// pairings: lien echecs.asso.fr appariements ('' = pas encore disponible)
// La section disparaît automatiquement si url='' ET count=0 ET pairings='' pour tous les opens.
// Pour masquer manuellement après le FIJ → panneau admin (?admin dans l'URL)

// ══════════════════════════════════════════════════════════════════════════════
// DONNÉES DU SITE — MODIFIER ICI POUR METTRE À JOUR LE CONTENU
// ══════════════════════════════════════════════════════════════════════════════

// 1. SAISON EN COURS ── changer cette seule ligne met à jour tout le site

// 2. HORAIRES DU LOCAL (planning hebdomadaire)
//    ferme:true     → ligne grisée "Fermé"
//    highlight:true → activité affichée en bleu gras

// 3. ÉQUIPE DU CLUB
//    avatar : emoji 👤 ou chemin vers photo (ex: 'photos/joffrey.jpg')


// 3 bis. CALENDRIER DE LA SAISON
//    PICO, Rapide du vendredi et autres événements : UNE LIGNE PAR DATE.
//    Ajouter, retirer ou déplacer une ligne suffit : l'onglet Tournois, l'Agenda,
//    l'encadré de l'accueil et le calendrier à télécharger (.ics) se mettent à jour seuls.
//    Les dates passées s'affichent « Terminé » ou disparaissent de l'Agenda automatiquement.
//    date : 'AAAA-MM-JJ' · heure : '13h30' (vide = sans horaire)
//    PICO  : nom facultatif (vide → « PICO Décembre »), lien = page d'inscription HelloAsso
//    Autres événements : fin = date de fin (facultatif), cat = tournois | formation | stages |
//      soirees | competitions, lien = page du site (ex. 'fij') ou adresse https://… (bouton « Détails »),
//      inscription = page HelloAsso (bouton « S'inscrire »),
//      lieu = vide pour le club, vedette:true = encadré doré.
//    (Sous WordPress : Réglages CE › Calendrier, sans toucher au code.)

// ── HELLOASSO — garde-fou liens non renseignés ──────
// Tant que les URLs réelles ne remplacent pas les LIEN-*, on affiche un
// message au lieu d'envoyer le visiteur vers une page HelloAsso inexistante.
function haOpen(url) {
  if (!url || url === '#' || url.indexOf('LIEN-') > -1) { haNotice(); return; }
  var w = window.open(url, '_blank');
  if (w) { try { w.opener = null; } catch (e) {} }
  else window.location.href = url;   // nouvel onglet bloqué : on ouvre ici
}
function haNotice() {
  var old = document.getElementById('ha-notice');
  if (old) old.remove();
  var n = document.createElement('div');
  n.id = 'ha-notice';
  n.setAttribute('role', 'status');
  n.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:9999;background:var(--bleu);color:#fff;border:1px solid rgba(201,168,76,.5);border-radius:12px;padding:18px 40px 18px 22px;max-width:440px;width:calc(100% - 32px);box-shadow:0 8px 32px rgba(0,0,0,.35);font-size:14px;line-height:1.6';
  n.innerHTML = '<strong style="color:var(--gold)">Inscriptions en ligne bientôt disponibles</strong><br>'
    + 'En attendant, contactez le club : <a href="tel:' + CE_TELL + '" style="color:var(--gold)">' + CE_TEL + '</a> ou '
    + '<a href="mailto:' + CE_MAIL + '" style="color:var(--gold)">' + CE_MAIL + '</a>'
    + '<button class="ha-notice-close" onclick="this.parentElement.remove()" aria-label="Fermer">×</button>';
  document.body.appendChild(n);
  setTimeout(function() { if (n.parentElement) n.remove(); }, 8000);
}

// ── MENU MOBILE ─────────────────────────────────────
function toggleMobileNav() {
  document.querySelector('.navbar').classList.toggle('nav-open');
  document.body.style.overflow = document.querySelector('.navbar').classList.contains('nav-open') ? 'hidden' : '';
}
function mobileGoTo(page, tab) {
  document.querySelector('.navbar').classList.remove('nav-open');
  document.body.style.overflow = '';
  goToTab(page, tab);
}

// Naviguer vers une page ET activer un onglet spécifique

// Naviguer vers Contact avec l'objet du message pré-rempli

// Accueil → page Club, défile jusqu'au bloc palmarès
// (noScroll évite que le scroll-to-top de goTo écrase le scrollIntoView)
function goToPalmares() {
  goTo('club', { noScroll: true });
  setTimeout(function() {
    var el = document.querySelector('.club-palmares');
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 50);
}

// ── ROUTER ──────────────────────────────────────────


// ── Retours à la ligne : un texte court (2 à 6 lignes) dont la dernière ligne est trop courte est rééquilibré (sinon « pretty » suffit) ──
(function () {
  var SEL = 'h1,h2,h3,h4,h5,p,li,dd,dt,td,figcaption,blockquote,div,span,a';
  function lignes(el) {
    var r = document.createRange(); r.selectNodeContents(el);
    var L = [];
    Array.prototype.forEach.call(r.getClientRects(), function (x) {
      if (x.width < 2) return;
      var l = L.filter(function (l) { return Math.abs(l.t - x.top) < 4; })[0];
      if (l) { l.g = Math.min(l.g, x.left); l.d = Math.max(l.d, x.right); } else L.push({ t: x.top, g: x.left, d: x.right });
    });
    return L.map(function (l) { return l.d - l.g; });
  }
  function equilibrer() {
    var page = document.querySelector('[id^="page-"].active') || document.body;
    page.querySelectorAll(SEL).forEach(function (el) {
      if (!el.offsetParent) return;
      var texte = false, bloc = false;
      for (var n = el.firstChild; n; n = n.nextSibling) {
        if (n.nodeType === 3 && n.textContent.trim().length > 3) texte = true;
        else if (n.nodeType === 1 && /^(DIV|P|UL|OL|LI|H[1-6]|TABLE|SECTION|FIGURE)$/.test(n.tagName)) bloc = true;
      }
      if (!texte || bloc) return;
      while (el.parentElement && getComputedStyle(el).display === 'inline') el = el.parentElement;   // le retour à la ligne se règle sur le bloc
      el.classList.remove('eq');
      if (el.scrollHeight > el.clientHeight + 2) return;   // texte coupé (… en fin de ligne) : on n'y touche pas
      if (!/^H[1-6]$/.test(el.tagName) && el.clientWidth > 520) return;   // paragraphe large : pas d'équilibrage (il le rétrécirait)
      if (/^(P|BLOCKQUOTE)$/.test(el.tagName) && lignes(el).length > 3) return;   // long paragraphe : text-wrap:pretty suffit
      var W = lignes(el);
      var mx = Math.max.apply(null, W), der = W[W.length - 1];
      if ((W.length >= 2 && W.length <= 3 && der < mx * 0.55) || (W.length >= 4 && W.length <= 6 && der < mx * 0.35)) el.classList.add('eq');
    });
  }
  var t;
  function plusTard() { clearTimeout(t); t = setTimeout(equilibrer, 120); }
  window.addEventListener('load', plusTard);
  window.addEventListener('resize', plusTard);
  window.addEventListener('popstate', plusTard);
  window.addEventListener('hashchange', plusTard);
  document.addEventListener('click', plusTard);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(plusTard);
})();


// ── COMPTE À REBOURS ────────────────────────────────

function pad(n) { return String(n).padStart(2,'0'); }

var _fijState = null;
function renderFijSbInscrits() {
  var el = document.getElementById('fij-sb-inscrits');
  if (!el) return;
  var opens = [{k:'openA',l:'Open A'},{k:'openB',l:'Open B'},{k:'openC',l:'Open C'}];
  el.innerHTML = '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">'
    + opens.map(function(o) {
        var c = FIJ_INSCRITS[o.k].count;
        return '<div style="background:rgba(255,255,255,.07);border-radius:8px;padding:10px;text-align:center">'
          + '<div style="font-family:\'Cormorant Garamond\',serif;font-size:26px;font-weight:700;color:var(--gold);line-height:1">' + (c || '—') + '</div>'
          + '<div style="font-size:12px;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.06em;margin-top:3px">' + o.l + '</div>'
          + '</div>';
      }).join('') + '</div>';
}
// Accueil, bloc FIJ : nombre d'inscrits au bout de chaque Open (liste FFE, Réglages CE › FIJ › Inscrits) ; caché tant qu'il n'y en a pas
document.querySelectorAll('.fij-opens-n[data-open]').forEach(function (el) {
  var d = typeof FIJ_INSCRITS !== 'undefined' && FIJ_INSCRITS[el.dataset.open];
  var n = d ? +d.count || 0 : 0;
  if (n > 0) { el.innerHTML = '<b>' + n + '</b>' + (n > 1 ? 'inscrits' : 'inscrit'); el.hidden = false; }
});
function fijTalonAction() {
  var t = document.getElementById('fij-talon');
  if (t && t.dataset.etat === 'avant') haOpen(HELLOASSO.fij, '_blank', 'noopener,noreferrer'); else goTo('fij');
}
function updateCountdowns() {
  var now = new Date();
  // ── Home widget (vers ouverture inscriptions) ──
  var avantOuverture = FIJ_OPEN - now > 0;
  var diff1 = (avantOuverture ? FIJ_OPEN : FIJ_DATE) - now;   // inscriptions ouvertes : on compte jusqu'à la 1re ronde
  var hj = document.getElementById('h-cd-j'), titreCd = hj && hj.closest('.cd') && hj.closest('.cd').previousElementSibling;
  if (titreCd && titreCd.classList.contains('cd-title')) {
    titreCd.textContent = avantOuverture ? 'Ouverture des inscriptions dans'
      : diff1 > 0 ? 'Coup d’envoi dans'
      : now < FIJ_FIN ? 'Le festival est en cours' : 'Merci à tous, à l’année prochaine !';
    // Date passée : on masque les compteurs plutôt que d'afficher « -- : -- : -- »
    if (hj.closest('.cd')) hj.closest('.cd').style.display = diff1 > 0 ? '' : 'none';
  }
  if (diff1 > 0) {
    var d1=Math.floor(diff1/86400000), h1=Math.floor((diff1%86400000)/3600000), m1=Math.floor((diff1%3600000)/60000);
    ['h-cd-j','h-cd-h','h-cd-m'].forEach(function(id,i){var el=document.getElementById(id);if(el)el.textContent=pad([d1,h1,m1][i]);});
  }
  // ── Hero widget (vers ronde 1) ──
  var diff2 = FIJ_DATE - now;
  if (diff2 > 0) {
    var d2=Math.floor(diff2/86400000),h2=Math.floor((diff2%86400000)/3600000),m2=Math.floor((diff2%3600000)/60000),s2=Math.floor((diff2%60000)/1000);
    ['f-cd-j','f-cd-h','f-cd-m','f-cd-s'].forEach(function(id,i){var el=document.getElementById(id);if(el)el.textContent=pad([d2,h2,m2,s2][i]);});
  }
  // ── Talon du billet FIJ (accueil) : jours avant la ronde 1, puis « En cours », puis « Terminé » ──
  var talon = document.getElementById('fij-talon');
  if (talon) {
    var tn = document.getElementById('fij-talon-n'), tt = document.getElementById('fij-talon-t'), tb = document.getElementById('fij-talon-btn');
    var etat = diff2 > 0 ? 'avant' : now < FIJ_FIN ? 'encours' : 'fini';
    talon.dataset.etat = etat;
    talon.classList.toggle('sans-n', etat !== 'avant');
    if (etat === 'avant') {
      var jr = Math.floor(diff2 / 86400000), hr2 = Math.floor(diff2 / 3600000);
      tn.textContent = jr >= 1 ? jr : hr2;
      tt.innerHTML = (jr >= 1 ? (jr > 1 ? 'jours' : 'jour') : (hr2 > 1 ? 'heures' : 'heure')) + ' avant<br>la ronde 1';
      tb.textContent = 'S\u2019inscrire';
    } else {
      tt.textContent = etat === 'encours' ? 'En cours' : 'Terminé';
      tb.textContent = etat === 'encours' ? 'Suivre le tournoi' : 'Voir le bilan';
    }
  }
  // ── Tarif FIJ en cours : badge sur la bonne colonne, mention « tarif réduit » tant qu'il court ──
  var actif = null;
  document.querySelectorAll('#fij-tarifs .fij-tarif').forEach(function (t) {
    var fin = new Date(t.dataset.jusqua);
    var on = !actif && now < fin;
    if (on) actif = t;
    t.classList.toggle('is-actif', on);
  });
  var info = document.getElementById('fij-cd-info');
  if (info) info.style.display = now < new Date(FIJ_ANNEE + '-01-01T00:00:00') ? '' : 'none';
  // ── Compteur FIJ de l'en-tête — 3 états ──
  var state = now < FIJ_RONDES[0].date ? 'avant' : now < FIJ_FIN ? 'encours' : 'fini';
  if (state !== _fijState) {
    _fijState = state;
    var avant=document.getElementById('fij-sidebar-avant');
    var encours=document.getElementById('fij-sidebar-encours');
    var fini=document.getElementById('fij-sidebar-fini');
    if(avant)   avant.style.display   = state==='avant'   ? '' : 'none';
    if(encours) encours.style.display = state==='encours' ? '' : 'none';
    if(fini)    fini.style.display    = state==='fini'    ? '' : 'none';
    if(state==='encours') renderFijSbInscrits();
  }
  if (state === 'avant') {
    // Countdown page FIJ (même valeurs que hero widget)
    if (diff2 > 0) {
      var d2b=Math.floor(diff2/86400000),h2b=Math.floor((diff2%86400000)/3600000),m2b=Math.floor((diff2%3600000)/60000),s2b=Math.floor((diff2%60000)/1000);
      ['fij-cd-j','fij-cd-h','fij-cd-m','fij-cd-s'].forEach(function(id,i){var el=document.getElementById(id);if(el)el.textContent=pad([d2b,h2b,m2b,s2b][i]);});
    }
  } else if (state === 'encours') {
    // Ronde en cours si démarrée depuis moins de 2h, sinon prochaine ronde
    var TWO_H = 7200000;
    var currentRonde = null, nextRonde = null;
    for(var i=0;i<FIJ_RONDES.length;i++){
      var r=FIJ_RONDES[i];
      if(r.date<=now && now-r.date<TWO_H){ currentRonde=r; break; }
      if(r.date>now){ nextRonde=r; break; }
    }
    var lbl=document.getElementById('fij-sb-ronde-label');
    var hdr=document.getElementById('fij-sb-ronde-header');
    var cdDiv=document.getElementById('fij-sb-countdown');
    if(currentRonde){
      if(hdr) hdr.textContent='Ronde en cours';
      if(lbl) lbl.textContent=currentRonde.label;
      if(cdDiv) cdDiv.style.display='none';
    } else if(nextRonde){
      if(hdr) hdr.textContent='Prochaine ronde';
      if(lbl) lbl.textContent=nextRonde.label;
      if(cdDiv) cdDiv.style.display='';
      var diffR=nextRonde.date-now;
      var hr=Math.floor(diffR/3600000),mr=Math.floor((diffR%3600000)/60000),sr=Math.floor((diffR%60000)/1000);
      ['fij-sb-h','fij-sb-m','fij-sb-s'].forEach(function(id,i){var el=document.getElementById(id);if(el)el.textContent=pad([hr,mr,sr][i]);});
    }
  }
}


// ── HELPER : catégorie article → filtre CSS ──────────
function catToFilter(cat) {
  if (cat.includes('Tournoi'))                                    return 'tournois';
  if (cat.includes('Scolaire'))                                   return 'scolaire';
  if (cat.includes('Vie du club') || cat.includes('Animation'))  return 'club';
  return 'resultats';
}

// ── HELPER : construit le HTML d'une carte article ───
// showExtrait=true → affiche le résumé (archive, home)
// showExtrait=false → carte compacte (section "À lire aussi")
// Fond posé sous la photo : couleur imgBg (photos « contain ») sinon le dégradé de l'article
function coverFond(a) {
  return a.imgBg ? 'linear-gradient(' + a.imgBg + ',' + a.imgBg + ')' : (a.bg || 'var(--bleu)');
}

// Normalisation pour la recherche : minuscules, sans accents
function ceNormalize(s) {
  return (s || '').toString().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
}


// ── RENDU : grille archive (page Actualités) ─────────

// ── RENDU : 4 dernières actus (page Accueil) ─────────

// ── RENDU : inscrits FIJ (page FIJ) ─────────────────
function renderFijInscrits() {
  var sec = document.getElementById('fij-inscrits-section');
  if (!sec) return;
  var off = false;
  try { off = localStorage.getItem('ace_fij_inscrits') === 'off'; } catch(e) {}
  if (off) { sec.style.display = 'none'; return; }
  var OPENS = [
    { key:'openA', label:'Open A', coul:'#8a5a12' },
    { key:'openB', label:'Open B', coul:'var(--bleu)' },
    { key:'openC', label:'Open C', coul:'#2a2a44' },
  ];
  var fijStarted = new Date() >= FIJ_RONDES[0].date;
  var rows = OPENS.filter(function(o) {
    var d = FIJ_INSCRITS[o.key];
    return d.url || d.pairings || d.count > 0;
  }).map(function(o) {
    var d = FIJ_INSCRITS[o.key];
    var lien = fijStarted ? d.pairings : d.url;
    var libelle = fijStarted ? (d.pairings ? 'Appariements' : 'Appariements à venir') : (d.url ? 'Liste des inscrits' : 'Inscriptions à venir');
    var n = d.count > 0
      ? '<span class="fij-insc-n">' + d.count + '</span><span class="fij-insc-u">' + (d.count > 1 ? 'inscrits' : 'inscrit') + '</span>'
      : '<span class="fij-insc-u">' + (fijStarted ? '' : 'Pas encore d’inscrits') + '</span>';
    var dedans = '<span class="fij-insc-l" style="color:' + o.coul + '">' + o.label.slice(-1) + '</span>'
      + '<span class="fij-insc-c"><span class="fij-insc-t">' + o.label + '</span><span class="fij-insc-chiffre">' + n + '</span></span>'
      + '<span class="fij-insc-lien">' + libelle + (lien ? ' <span aria-hidden="true">›</span>' : '') + '</span>';
    return lien
      ? '<a class="fij-insc" href="' + lien + '" target="_blank" rel="noopener noreferrer">' + dedans + '</a>'
      : '<div class="fij-insc fij-insc-off">' + dedans + '</div>';
  });
  if (rows.length === 0) { sec.style.display = 'none'; return; }
  sec.style.display = '';
  sec.innerHTML = '<h3 style="font-family:\'Cormorant Garamond\',serif;font-size:26px;color:var(--bleu);margin:36px 0 16px">Inscrits FIJ ' + FIJ_ANNEE + '</h3>'
    + '<div class="fij-insc-grille">' + rows.join('') + '</div>';
}

// ── PAGE ARTICLE DYNAMIQUE ────────────────────────────

// ── CALENDRIER — lecture des données (PICO, Rapide, événements) ──
var CAL_MOIS = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
var CAL_MOIS_CHIP = ['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Août','Sep','Oct','Nov','Déc'];
function calData() { return typeof CALENDRIER !== 'undefined' && CALENDRIER ? CALENDRIER : {}; }
var CAL_JOURS = ['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'];
function calEsc(t) { return String(t == null ? '' : t).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
function calDate(iso) { var m = /^(\d{4})-(\d{2})-(\d{2})/.exec(iso || ''); return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null; }
function calMaj(t) { return t.charAt(0).toUpperCase() + t.slice(1); }
function calAujourdhui() { var d = new Date(); d.setHours(0, 0, 0, 0); return d; }
function calLong(d) { return calMaj(CAL_JOURS[d.getDay()]) + ' ' + d.getDate() + ' ' + CAL_MOIS[d.getMonth()] + ' ' + d.getFullYear(); }
function calTrier(liste) { return (liste || []).map(function (e) { return Object.assign({}, e, { d: calDate(e.date) }); }).filter(function (e) { return e.d; }).sort(function (a, b) { return a.d - b.d; }); }
function calNomPico(p) { var m = CAL_MOIS[p.d.getMonth()]; return p.nom ? p.nom : 'PICO ' + (/^[aeiouéèêâ]/i.test(m) ? "d'" : 'de ') + m; }
// Tous les événements de la saison, au même format, triés par date
function calTous() {
  var C = calData(), tous = [];
  calTrier(C.pico).forEach(function (p) {
    tous.push({ d: p.d, fin: null, heure: p.heure || '', cat: 'tournois', type: 'pico', lien: '', inscription: p.lien || '',
      titre: p.nom ? p.nom : 'PICO ' + (/^[aeiouéèêâ]/i.test(CAL_MOIS[p.d.getMonth()]) ? "d'" : 'de ') + CAL_MOIS[p.d.getMonth()] + ' ' + p.d.getFullYear(),
      desc: 'Tournoi des jeunes en 5 rondes. Gratuit pour les adhérents, 5 € sinon.', label: 'Tournoi' });
  });
  calTrier(C.rapide).forEach(function (r) {
    tous.push({ d: r.d, fin: null, heure: r.heure || '', cat: 'soirees', type: 'rapide', lien: '',
      titre: r.d.getDay() === 5 ? 'Rapide du vendredi' : 'Open rapide',
      desc: '5 rondes de 10 min + 3 s, homologué FIDE. 5 €, 50 € de prix, sans inscription.', label: 'Soirée' });
  });
  calTrier(C.evenements).forEach(function (e) {
    var cats = { tournois: 'Tournoi', formation: 'Cours & Formation', stages: 'Stage', soirees: 'Soirée', competitions: 'Compétition FFE' };
    tous.push({ d: e.d, fin: calDate(e.fin), heure: e.heure || '', cat: cats[e.cat] ? e.cat : 'tournois', type: 'evenement', lien: e.lien || '', inscription: e.inscription || '',
      titre: e.titre || '', desc: e.desc || '', label: cats[e.cat] || 'Événement', vedette: !!e.vedette, lieu: e.lieu || '' });
  });
  return tous.sort(function (a, b) { return a.d - b.d; });
}
function calLienOk(u) { return !!u && u !== '#' && u.indexOf('LIEN-') === -1; }
function calFini(e, auj) { return (e.fin || e.d) < (auj || calAujourdhui()); }
function calOuvrir(lien) {
  if (!lien) return;
  if (/^https?:/.test(lien)) window.open(lien, '_blank', 'noopener');
  else if (lien.indexOf('/') > 0) goToTab(lien.split('/')[0], lien.split('/')[1]);   // ex. 'tournois/t-paques' : page + onglet
  else goTo(lien);
}

// Onglet Tournois › PICO : une ligne par date
function renderPicoCal() {
  var cont = document.getElementById('pico-rows');
  if (!cont) return;
  var sais = document.getElementById('pico-saison'); if (sais && typeof SAISON !== 'undefined') sais.textContent = SAISON;
  var picos = calTrier(calData().pico);
  if (!picos.length) { cont.innerHTML = '<div class="pico-row off"><div class="pico-lbl">Les dates de la saison arrivent bientôt.</div></div>'; return; }
  cont.innerHTML = picos.map(function (p, i) {
    return '<div class="pico-row" data-pico="' + calEsc(p.date) + '" data-heure="' + calEsc(p.heure || '') + '">'
      + '<div class="pico-chip"><span class="n">' + ('0' + p.d.getDate()).slice(-2) + '</span><span class="mo">' + CAL_MOIS_CHIP[p.d.getMonth()] + '</span></div>'
      + '<div class="pico-lbl">' + calEsc(calNomPico(p)) + (p.heure ? ' · <strong>' + calEsc(p.heure) + '</strong>' : '') + '</div>'
      + (calLienOk(p.lien) ? '<button class="pico-ins" data-i="' + i + '">S\'inscrire</button>' : '<span class="pico-ins pico-bientot">Inscriptions à venir</span>') + '</div>';
  }).join('');
  cont.querySelectorAll('button.pico-ins').forEach(function (b) {
    b.addEventListener('click', function () { haOpen(picos[+b.getAttribute('data-i')].lien, '_blank', 'noopener,noreferrer'); });
  });
}

// Onglet Tournois › Rapide : les prochaines dates
function renderRapide() {
  var cont = document.getElementById('rapide-rows');
  if (!cont) return;
  var C = calData(), auj = calAujourdhui();
  var lignes = calTrier(C.rapide).filter(function (r) { return r.d >= auj; });
  if (!lignes.length) { cont.innerHTML = '<div style="font-size:13px;color:rgba(255,255,255,.75);padding:11px 0">Les dates de la prochaine saison arrivent bientôt.</div>'; return; }
  cont.innerHTML = lignes.map(function (r, i) {
    return '<div style="display:flex;align-items:center;gap:12px;padding:11px 0' + (i < lignes.length - 1 ? ';border-bottom:1px solid rgba(255,255,255,.1)' : '') + '">'
      + '<div style="background:var(--gold-tint);color:var(--gold-pale);font-family:\'Montserrat\',sans-serif;font-weight:700;text-align:center;min-width:44px;height:44px;border-radius:8px;display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0"><span style="font-size:15px;line-height:1">' + ('0' + r.d.getDate()).slice(-2) + '</span><span style="font-size:12px;opacity:.8;text-transform:uppercase">' + CAL_MOIS_CHIP[r.d.getMonth()] + '</span></div>'
      + '<div style="font-size:13px;color:rgba(255,255,255,.85)">' + calMaj(CAL_JOURS[r.d.getDay()]) + ' ' + r.d.getDate() + ' ' + CAL_MOIS[r.d.getMonth()] + (r.heure ? ' · <strong style="color:var(--gold)">' + calEsc(r.heure) + '</strong>' : '') + '</div></div>';
  }).join('');
}

// Agenda : cartes générées depuis le calendrier
function renderAgenda() {
  var cont = document.getElementById('agenda-events');
  if (!cont || cont.dataset.rendu === '1') return;
  var empty = document.getElementById('agenda-empty');
  var html = calTous().map(function (e, i) {
    var auj = calAujourdhui(), chip, quand = e.label + (e.heure ? ' · ' + calEsc(e.heure) : '');
    if (e.fin && e.fin > e.d) quand = 'Du ' + e.d.getDate() + (e.fin.getMonth() !== e.d.getMonth() ? ' ' + CAL_MOIS[e.d.getMonth()] : '') + ' au ' + e.fin.getDate() + ' ' + CAL_MOIS[e.fin.getMonth()] + (e.heure ? ' · ' + calEsc(e.heure) : '');
    chip = '<div style="background:' + (e.vedette ? 'var(--gold);color:var(--noir)' : 'var(--bleu);color:var(--gold)') + ';font-family:\'Montserrat\',sans-serif;font-weight:700;text-align:center;width:56px;height:56px;border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0"><span style="font-size:22px;line-height:1">' + ('0' + e.d.getDate()).slice(-2) + '</span><span style="font-size:12px;opacity:.7;text-transform:uppercase;letter-spacing:.08em">' + CAL_MOIS_CHIP[e.d.getMonth()] + '</span></div>';
    var corps = '<div style="flex:1"><div style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-text);margin-bottom:4px">' + quand + '</div>'
      + '<div style="font-family:\'Cormorant Garamond\',serif;font-size:20px;font-weight:700;color:var(--bleu);margin-bottom:4px">' + calEsc(e.titre) + '</div>'
      + (e.desc ? '<div style="font-size:13px;color:var(--muted)">' + calEsc(e.desc) + '</div>' : '') + '</div>';
    var btns = (calLienOk(e.inscription) ? '<button class="btn btn-gold btn-sm" data-inscription="' + calEsc(e.inscription) + '">S\'inscrire</button>' : '')
      + (e.lien ? '<button class="btn ' + (e.vedette && !calLienOk(e.inscription) ? 'btn-gold' : 'btn-outline-dark') + ' btn-sm" data-lien="' + calEsc(e.lien) + '">Détails</button>' : '');
    var fin = btns
      ? '<div class="ag-btns">' + btns + '</div>'
      : '<div class="badge ' + (e.cat === 'tournois' ? 'badge-gold' : 'badge-bleu') + '" style="font-size:12px;flex-shrink:0">' + { tournois: 'Tournois', formation: 'Formation', stages: 'Stages', soirees: 'Soirées', competitions: 'FFE' }[e.cat] + '</div>';
    return '<div class="' + (e.vedette ? '' : 'card-hover ') + 'agenda-event" data-cat="' + e.cat + '" data-date="' + e.d.getFullYear() + '-' + ('0' + (e.d.getMonth() + 1)).slice(-2) + '-' + ('0' + e.d.getDate()).slice(-2) + '"'
      + (e.fin ? ' data-fin="' + e.fin.getFullYear() + '-' + ('0' + (e.fin.getMonth() + 1)).slice(-2) + '-' + ('0' + e.fin.getDate()).slice(-2) + '"' : '')
      + (e.vedette ? ' style="background:#fff;border-radius:14px;padding:20px 24px;border:3px solid var(--gold);display:flex;align-items:flex-start;gap:18px;box-shadow:var(--sh-gold)"' : '') + '>'
      + chip + corps + fin + '</div>';
  }).join('');
  cont.insertAdjacentHTML('afterbegin', html);
  cont.querySelectorAll('[data-lien]').forEach(function (b) { b.addEventListener('click', function () { calOuvrir(b.getAttribute('data-lien')); }); });
  cont.querySelectorAll('[data-inscription]').forEach(function (b) { b.addEventListener('click', function () { haOpen(b.getAttribute('data-inscription'), '_blank', 'noopener,noreferrer'); }); });
  cont.dataset.rendu = '1';
}
function agendaEventDate(ev) { return calDate(ev.dataset.date); }

// Activités › Stages : les stages à venir du calendrier (cat « stages ») en tête de liste
function renderStages() {
  var cont = document.getElementById('stages-cards');
  if (!cont || cont.dataset.rendu === '1') return;
  var auj = calAujourdhui();
  var stages = calTous().filter(function (e) { return e.cat === 'stages' && !calFini(e, auj); });
  var ico = function (id, t) { return '<div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#' + id + '"/></svg></span><span>' + t + '</span></div>'; };
  var html = stages.map(function (e) {
    var quand = (e.fin && e.fin > e.d)
      ? 'Du ' + e.d.getDate() + (e.fin.getMonth() !== e.d.getMonth() ? ' ' + CAL_MOIS[e.d.getMonth()] : '') + ' au ' + e.fin.getDate() + ' ' + CAL_MOIS[e.fin.getMonth()] + ' ' + e.fin.getFullYear()
      : calLong(e.d);
    var bouton = calLienOk(e.inscription)
      ? '<button class="btn btn-gold btn-sm btn-full" data-inscription="' + calEsc(e.inscription) + '">S\'inscrire</button>'
      : '<button class="btn btn-outline-dark btn-sm btn-full" onclick="goToContactSujet(\'stage\')">Nous contacter</button>';
    return '<div style="background:#fff;border-radius:14px;border:2px solid var(--gold);overflow:hidden;box-shadow:var(--sh-sm)">'
      + '<div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between;gap:12px">'
      + '<div><div style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px">Inscriptions ouvertes</div>'
      + '<div style="font-family:\'Cormorant Garamond\',serif;font-size:22px;font-weight:700;color:#fff">' + calEsc(e.titre) + '</div></div>'
      + '<span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span></div>'
      + '<div style="padding:20px 22px"><div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">'
      + ico('ic-calendar', quand) + (e.desc ? ico('ic-users', calEsc(e.desc)) : '') + (e.lieu ? ico('ic-pin', calEsc(e.lieu)) : '')
      + '</div>' + bouton + '</div></div>';
  }).join('');
  cont.insertAdjacentHTML('afterbegin', html);
  cont.querySelectorAll('[data-inscription]').forEach(function (b) { b.addEventListener('click', function () { haOpen(b.getAttribute('data-inscription'), '_blank', 'noopener,noreferrer'); }); });
  cont.dataset.rendu = '1';
}

// ── AGENDA — TÉLÉCHARGEMENT ICS ─────────────────────
function calHeure(h) { var m = /(\d{1,2})\s*h\s*(\d{2})?/i.exec(h || ''); return m ? [('0' + m[1]).slice(-2), m[2] || '00'] : null; }
function calStamp(d, hm) { return d.getFullYear() + ('0' + (d.getMonth() + 1)).slice(-2) + ('0' + d.getDate()).slice(-2) + (hm ? 'T' + hm[0] + hm[1] + '00' : ''); }
// Début / fin d'un événement au format iCalendar (heure de Paris ; sans horaire = journée entière)
function calIcsDates(e) {
  var hm = calHeure(e.heure);
  if (!hm) { var lend = new Date(e.fin || e.d); lend.setDate(lend.getDate() + 1); return { allday: true, start: calStamp(e.d), end: calStamp(lend) }; }
  var duree = e.type === 'pico' ? 4 : 3, h = +hm[0] + duree;   // PICO 13h30 → 17h30 (récompenses), Rapide 19h → 22h
  return { allday: false, start: calStamp(e.d, hm), end: calStamp(e.fin || e.d, [('0' + Math.min(h, 23)).slice(-2), hm[1]]) };
}
function downloadICS() {
  const CRLF = '\r\n';
  const loc = '3 Avenue du Petit Juas\\, 06400 Cannes';
  const now = new Date().toISOString().replace(/[-:]/g, '').replace(/\.\d+/, '');
  const esc = function (t) { return String(t).replace(/\\/g, '\\\\').replace(/[,;]/g, '\\$&').replace(/\n/g, '\\n'); };
  let ics = 'BEGIN:VCALENDAR' + CRLF + 'VERSION:2.0' + CRLF + 'PRODID:-//Cannes Echecs//FR' + CRLF
    + 'CALSCALE:GREGORIAN' + CRLF + 'X-WR-CALNAME:Agenda Cannes Échecs' + CRLF + 'X-WR-TIMEZONE:Europe/Paris' + CRLF
    + ['BEGIN:VTIMEZONE', 'TZID:Europe/Paris', 'BEGIN:DAYLIGHT', 'TZOFFSETFROM:+0100', 'TZOFFSETTO:+0200', 'TZNAME:CEST', 'DTSTART:19700329T020000', 'RRULE:FREQ=YEARLY;BYMONTH=3;BYDAY=-1SU', 'END:DAYLIGHT', 'BEGIN:STANDARD', 'TZOFFSETFROM:+0200', 'TZOFFSETTO:+0100', 'TZNAME:CET', 'DTSTART:19701025T030000', 'RRULE:FREQ=YEARLY;BYMONTH=10;BYDAY=-1SU', 'END:STANDARD', 'END:VTIMEZONE'].join(CRLF) + CRLF;
  calTous().forEach(function (e, i) {
    var t = calIcsDates(e);
    ics += 'BEGIN:VEVENT' + CRLF
      + 'UID:' + t.start + '-' + e.type + '-' + i + '@cannes-echecs.fr' + CRLF
      + 'DTSTAMP:' + now + CRLF
      + (t.allday ? 'DTSTART;VALUE=DATE:' + t.start + CRLF + 'DTEND;VALUE=DATE:' + t.end + CRLF
                  : 'DTSTART;TZID=Europe/Paris:' + t.start + CRLF + 'DTEND;TZID=Europe/Paris:' + t.end + CRLF)
      + 'SUMMARY:' + esc(e.titre + ' — Cannes Échecs') + CRLF
      + (e.desc ? 'DESCRIPTION:' + esc(e.desc) + CRLF : '')
      + 'LOCATION:' + (e.lieu ? esc(e.lieu) : loc) + CRLF
      + 'END:VEVENT' + CRLF;
  });
  ics += 'END:VCALENDAR';
  const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = 'agenda-cannes-echecs-' + String(typeof SAISON !== 'undefined' ? SAISON : '').replace(/[^\d]+/g, '-').replace(/^-|-$/g, '') + '.ics';
  document.body.appendChild(a); a.click();
  document.body.removeChild(a); URL.revokeObjectURL(url);
}

// Google Agenda : ouvre le prochain événement à venir
function openGoogleCalendar() {
  var e = calTous().filter(function (x) { return !calFini(x); })[0];
  if (!e) return;
  var t = calIcsDates(e);
  var url = 'https://calendar.google.com/calendar/r/eventedit'
    + '?text=' + encodeURIComponent(e.titre + ' — Cannes Échecs')
    + '&dates=' + t.start + '/' + t.end
    + (t.allday ? '' : '&ctz=Europe/Paris')
    + '&location=' + encodeURIComponent(e.lieu || '3 Avenue du Petit Juas, 06400 Cannes')
    + '&details=' + encodeURIComponent(e.desc || '');
  window.open(url, '_blank', 'noopener');
}

// ── PARTAGE ARTICLE ─────────────────────────────────
function shareFb() {
  const url = 'https://www.facebook.com/sharer/sharer.php?u='
    + encodeURIComponent(window._shareUrl || 'https://cannes-echecs.fr/')
    + '&quote=' + encodeURIComponent(window._shareTitle || '');
  window.open(url, '_blank', 'noopener,noreferrer');
}
function shareTw() {
  const url = 'https://twitter.com/intent/tweet?url='
    + encodeURIComponent(window._shareUrl || 'https://cannes-echecs.fr/')
    + '&text=' + encodeURIComponent((window._shareTitle || '') + ' | Cannes Échecs');
  window.open(url, '_blank', 'noopener,noreferrer');
}
function shareLi() {
  const url = 'https://www.linkedin.com/sharing/share-offsite/?url='
    + encodeURIComponent(window._shareUrl || 'https://cannes-echecs.fr/');
  window.open(url, '_blank', 'noopener,noreferrer');
}
// Instagram n'a pas de lien de partage web : on copie l'adresse pour la coller (story, bio, message)
function toggleShare(btn) {
  const box = document.getElementById('share-icons');
  if (!box) return;
  const ouvrir = box.hidden;
  box.hidden = !ouvrir;
  btn.setAttribute('aria-expanded', ouvrir ? 'true' : 'false');
}
function copyShareLink(btn) {
  const lien = window._shareUrl || 'https://cannes-echecs.fr/';
  const ok = function() {
    const st = document.getElementById('share-status');
    if (!st) return;
    st.textContent = 'Lien copié ✓';
    setTimeout(function() { st.textContent = ''; }, 2500);
  };
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(lien).then(ok, function() { window.prompt('Copiez le lien :', lien); });
  } else {
    window.prompt('Copiez le lien :', lien);
  }
}
function shareNative() {
  if (!navigator.share) return;
  navigator.share({
    title: window._shareTitle || 'Cannes Échecs',
    text:  window._shareText  || '',
    url:   window._shareUrl   || 'https://cannes-echecs.fr/'
  }).catch(function() {}); // annulation utilisateur silencieuse
}

// ── FORMULAIRE CONTACT ──────────────────────────────
// Une fois corrigé, un champ ne reste pas marqué en erreur
['cf-nom','cf-email','cf-message','cf-rgpd'].forEach(function(id) {
  var el = document.getElementById(id);
  if (!el) return;
  ['input','change'].forEach(function(ev) {
    el.addEventListener(ev, function() { if (el.getAttribute('aria-invalid')) cfFieldError(el, ''); });
  });
});
var cfForm = document.getElementById('contact-form');
if (cfForm) cfForm.addEventListener('reset', function() {
  cfForm.querySelectorAll('[aria-invalid]').forEach(function(el) { el.removeAttribute('aria-invalid'); el.style.borderColor = ''; });
});
// Message d'erreur affiché sous le champ concerné (et lu avec lui par les lecteurs d'écran)
function cfFieldError(el, msg) {
  var id = el.id + '-err';
  var box = el.type === 'checkbox' ? el.parentElement : el;
  var p = document.getElementById(id);
  if (!msg) {
    el.removeAttribute('aria-invalid'); el.style.borderColor = '';
    if (p) p.remove();
    el.removeAttribute('aria-describedby');
    return;
  }
  el.setAttribute('aria-invalid', 'true'); el.style.borderColor = '#b91c1c';
  if (!p) {
    p = document.createElement('p'); p.id = id; p.className = 'cf-err';
    box.insertAdjacentElement('afterend', p);
  }
  p.textContent = msg;
  el.setAttribute('aria-describedby', id);
}
function sendContact(e) {
  e.preventDefault();
  const nom     = document.getElementById('cf-nom');
  const email   = document.getElementById('cf-email');
  const message = document.getElementById('cf-message');
  const rgpd    = document.getElementById('cf-rgpd');
  const fb      = document.getElementById('cf-feedback');
  const honey   = document.getElementById('cf-honey');
  if (honey && honey.value) { e.target.reset(); return; } // champ piège rempli → bot, on ignore
  // Validation
  const errors = [];
  if (!nom.value.trim())     errors.push('Indiquez votre nom.');
  if (!email.value.trim() || !/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(email.value))
    errors.push('Indiquez une adresse e-mail valide, par exemple nom@exemple.fr.');
  if (!message.value.trim()) errors.push('Écrivez votre message.');
  if (!rgpd.checked)         errors.push('Cochez la case pour nous autoriser à utiliser vos données afin de vous répondre.');
  // Champs en erreur : signalés aux lecteurs d'écran, focus sur le premier
  var invalides = [];
  [[nom, !nom.value.trim(), 'Indiquez votre nom.'],
   [email, !email.value.trim() || !/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(email.value), 'Indiquez une adresse e-mail valide, par exemple nom@exemple.fr.'],
   [message, !message.value.trim(), 'Écrivez votre message.'],
   [rgpd, !rgpd.checked, 'Cochez la case pour nous autoriser à utiliser vos données afin de vous répondre.']].forEach(function(c) {
    cfFieldError(c[0], c[1] ? c[2] : '');
    if (c[1]) invalides.push(c[0]);
  });
  if (errors.length) {
    fb.style.display = 'block';
    fb.style.background = '#fef2f2';
    fb.style.border = '1px solid #fca5a5';
    fb.style.color = '#b91c1c';
    fb.textContent = errors.length === 1 ? 'Un champ est à corriger, voir le message en rouge.' : errors.length + ' champs sont à corriger, voir les messages en rouge.';
    if (invalides[0]) invalides[0].focus();
    return;
  }
  const btn = e.target.querySelector('[type="submit"]');
  if (btn.disabled) return; // évite le double envoi
  const sujetSel = document.getElementById('cf-sujet');
  const sujet = sujetSel ? sujetSel.options[sujetSel.selectedIndex].text : '';
  fb.style.display = 'none';
  btn.dataset.txt = btn.dataset.txt || btn.textContent;   // libellé modifiable dans l'admin : on le restaure tel quel
  btn.textContent = 'Envoi en cours…';
  btn.disabled = true;
  fetch('https://formsubmit.co/ajax/' + CE_MAIL + '', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify({
      name: nom.value.trim(),
      email: email.value.trim(),
      objet: sujet,
      message: message.value.trim(),
      _subject: 'Message depuis cannes-echecs.fr' + (sujet ? ' : ' + sujet : '')
    })
  }).then(function(response) {
    if (response.ok) {
      fb.style.display = 'block';
      fb.style.background = '#f0fdf4';
      fb.style.border = '1px solid #86efac';
      fb.style.color = '#15803d';
      fb.textContent = 'Message envoyé. Nous vous répondrons sous 48 h à ' + email.value + '.';
      e.target.reset();
    } else {
      throw new Error('Erreur serveur');
    }
  }).catch(function() {
    fb.style.display = 'block';
    fb.style.background = '#fef2f2';
    fb.style.border = '1px solid #fca5a5';
    fb.style.color = '#b91c1c';
    fb.innerHTML = 'Votre message n\'est pas parti. Réessayez, ou écrivez-nous à <a href="mailto:' + CE_MAIL + '" style="color:var(--bleu)">' + CE_MAIL + '</a>';
  }).finally(function() {
    btn.textContent = btn.dataset.txt || 'Envoyer mon message';
    btn.disabled = false;
  });
}

// ── MENTIONS LÉGALES / CONFIDENTIALITÉ ──────────────
function showLegal(type) {
  const content = {
    mentions: '<h2 style="font-size:24px;color:var(--bleu);margin-bottom:16px">Mentions légales</h2>'
      + '<p><strong>Éditeur :</strong> Association Cannes Échecs<br>3 Avenue du Petit Juas, 06400 Cannes<br>Email : <a href="mailto:' + CE_MAIL + '" style="color:inherit">' + CE_MAIL + '</a> · Tél : <a href="tel:' + CE_TELL + '" style="color:inherit">' + CE_TEL + '</a></p>'
      + '<p style="margin-top:12px"><strong>Hébergeur :</strong> GitHub Pages (Microsoft)</p>'
      + '<p style="margin-top:12px"><strong>Directeur de publication :</strong> La Présidente de l\'association</p>'
      ,
    confidentialite: '<h2 style="font-size:24px;color:var(--bleu);margin-bottom:16px">Confidentialité</h2>'
      + '<p>Ce site ne collecte aucune donnée personnelle sans votre consentement. Les données saisies dans le formulaire de contact sont utilisées uniquement pour répondre à votre demande.</p>'
      + '<p style="margin-top:12px">Conformément au RGPD, vous disposez d\'un droit d\'accès, de rectification et de suppression de vos données en contactant : <a href="mailto:' + CE_MAIL + '" style="color:var(--bleu)">' + CE_MAIL + '</a></p>'
  };
  const retour = document.activeElement;
  const overlay = document.createElement('div');
  overlay.style.cssText = 'position:fixed;inset:0;background:rgba(15,14,23,.6);z-index:9998;display:flex;align-items:center;justify-content:center;padding:20px';
  overlay.innerHTML = '<div role="dialog" aria-modal="true" aria-label="' + (type === 'confidentialite' ? 'Confidentialité' : 'Mentions légales') + '" style="background:#fff;border-radius:16px;padding:40px;max-width:560px;width:100%;position:relative;max-height:80vh;overflow-y:auto">'
    + '<button type="button" class="legal-close" aria-label="Fermer" style="position:absolute;top:10px;right:10px;width:44px;height:44px;background:none;border:none;font-size:26px;cursor:pointer;color:var(--muted)">×</button>'
    + content[type]
    + '</div>';
  function fermer() {
    overlay.remove();
    document.removeEventListener('keydown', surTouche);
    if (retour && retour.focus) retour.focus();
  }
  function surTouche(e) { if (e.key === 'Escape') fermer(); }
  overlay.addEventListener('click', function(e){ if (e.target === overlay) fermer(); });
  overlay.querySelector('.legal-close').addEventListener('click', fermer);
  document.addEventListener('keydown', surTouche);
  document.body.appendChild(overlay);
  overlay.querySelector('.legal-close').focus();
}

// ── LIGHTBOX ────────────────────────────────────────
let currentGallery = [];
let lbIndex = 0;

let lbRetour = null;
function openLightbox(i) {
  lbRetour = document.activeElement;
  lbIndex = i;
  lbUpdate();
  document.getElementById('lightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
  // Empile un état pour que le bouton "retour" (mobile/navigateur) ferme la photo
  history.pushState({lightbox:true}, '');
  document.querySelector('#lightbox .lb-close').focus();
}
function lbClose() {
  // Si l'état lightbox est dans l'historique, revenir en arrière ferme via popstate
  if (history.state && history.state.lightbox) {
    history.back();
  } else {
    lbForceClose();
  }
}
function lbForceClose() {
  if (typeof lbSwipeReset === 'function') lbSwipeReset(false);
  document.getElementById('lightbox').classList.remove('open');
  document.body.style.overflow = '';
  if (lbRetour && lbRetour.focus) { lbRetour.focus(); lbRetour = null; }
}
// Bouton retour navigateur / téléphone → ferme la photo
window.addEventListener('popstate', function() {
  if (document.getElementById('lightbox').classList.contains('open')) { lbForceClose(); return; }
  var nav = document.querySelector('.navbar');
  if (nav && nav.classList.contains('nav-open')) { nav.classList.remove('nav-open'); document.body.style.overflow = ''; }
  if (typeof routeFromHash === 'function') {
    var y = (history.state && history.state.scroll) || 0;
    routeFromHash({fromHistory: true, noScroll: true});
    requestAnimationFrame(function() { window.scrollTo({top: y, behavior: 'instant'}); });
  }
});
function lbNav(dir) {
  lbIndex = (lbIndex + dir + currentGallery.length) % currentGallery.length;
  lbUpdate();
}
function lbUpdate() {
  document.getElementById('lb-img').src = currentGallery[lbIndex];
  document.getElementById('lb-counter').textContent = (lbIndex + 1) + ' / ' + currentGallery.length;
  const showNav = currentGallery.length > 1;
  document.querySelector('.lb-prev').style.display = showNav ? '' : 'none';
  document.querySelector('.lb-next').style.display = showNav ? '' : 'none';
}
// Fermer en cliquant sur le fond
document.getElementById('lightbox').addEventListener('click', function(e) {
  if (window.lbSwipeEnd && Date.now() - window.lbSwipeEnd < 400) return; // fin d'un glissement, pas un clic
  if (e.target === this) lbClose();
});
// Navigation clavier
document.addEventListener('keydown', function(e) {
  if (!document.getElementById('lightbox').classList.contains('open')) return;
  if (e.key === 'ArrowRight') lbNav(1);
  if (e.key === 'ArrowLeft')  lbNav(-1);
  if (e.key === 'Escape')     lbClose();
});

// Swipe tactile sur le lightbox (mobile)
// La photo suit le doigt (1:1) ; un geste franc ou rapide passe à la suivante, sinon elle revient en place
let lbTouchX = null, lbTouchT = 0, lbDx = 0;
const lbBox = document.getElementById('lightbox');
const lbImgEl = document.getElementById('lb-img');
function lbSwipeReset(anim) {
  lbImgEl.style.transition = anim ? 'translate .2s var(--ease-out),opacity .2s ease-out' : '';
  lbImgEl.style.translate = '';
  lbImgEl.style.opacity = '';
}
lbBox.addEventListener('touchstart', function(e) {
  if (e.touches.length > 1) { lbTouchX = null; lbSwipeReset(true); return; } // un seul doigt
  lbTouchX = e.touches[0].clientX; lbTouchT = performance.now(); lbDx = 0;
  lbImgEl.style.transition = 'none';
}, {passive: true});
lbBox.addEventListener('touchmove', function(e) {
  if (lbTouchX === null) return;
  lbDx = e.touches[0].clientX - lbTouchX;
  lbImgEl.style.translate = lbDx + 'px 0';
  lbImgEl.style.opacity = String(1 - Math.min(Math.abs(lbDx) / 600, .4));
}, {passive: true});
lbBox.addEventListener('touchend', function() {
  if (lbTouchX === null) return;
  lbTouchX = null;
  if (Math.abs(lbDx) > 10) window.lbSwipeEnd = Date.now();
  const v = Math.abs(lbDx) / Math.max(performance.now() - lbTouchT, 1);   // px/ms
  const suivante = currentGallery.length > 1 && (Math.abs(lbDx) > 50 || (v > 0.11 && Math.abs(lbDx) > 10));
  if (!suivante) { lbSwipeReset(true); return; }
  const dir = lbDx < 0 ? 1 : -1;                     // glisser vers la gauche = suivante
  lbImgEl.style.transition = 'translate .16s var(--ease-out),opacity .16s ease-out';
  lbImgEl.style.translate = (-dir * window.innerWidth * .5) + 'px 0';
  lbImgEl.style.opacity = '0';
  setTimeout(function() {
    lbNav(dir);
    lbImgEl.style.transition = 'none';
    lbImgEl.style.translate = (dir * window.innerWidth * .25) + 'px 0';  // la suivante arrive du côté opposé
    void lbImgEl.offsetWidth;
    lbImgEl.style.transition = 'translate .22s var(--ease-out),opacity .22s ease-out';
    lbImgEl.style.translate = '0 0';
    lbImgEl.style.opacity = '';
  }, 160);
}, {passive: true});
lbBox.addEventListener('touchcancel', function() { lbTouchX = null; lbSwipeReset(true); }, {passive: true});

// ── AGENDA — regroupement automatique par mois ──
// Insère un séparateur de mois avant chaque événement dont le mois change.
// Rien à maintenir : l'ordre des cartes dans le HTML suffit.
var MOIS_ABBR = {jan:0,fev:1,'fév':1,mar:2,avr:3,mai:4,jun:5,juin:5,juil:6,aou:7,'aoû':7,sep:8,oct:9,nov:10,dec:11,'déc':11};
var MOIS_FULL = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
function buildAgendaMonths() {
  var cont = document.getElementById('agenda-events');
  if (!cont || cont.dataset.grouped === '1') return;
  var last = null, first = true;
  Array.prototype.slice.call(cont.querySelectorAll('.agenda-event')).forEach(function(ev) {
    var d = agendaEventDate(ev);
    if (!d) return;
    var id = d.getFullYear() + '-' + d.getMonth();
    if (id !== last) {
      last = id;
      var h = document.createElement('div');
      h.className = 'agenda-month';
      h.dataset.month = id;
      h.style.cssText = 'display:flex;align-items:center;gap:14px;margin:' + (first ? '0' : '18px') + ' 0 2px';
      h.innerHTML = '<span style="font-family:\'Cormorant Garamond\',serif;font-size:19px;font-weight:700;color:var(--bleu)">' + MOIS_FULL[d.getMonth()] + '</span>'
        + '<span style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:600;color:var(--muted)">' + d.getFullYear() + '</span>'
        + '<span style="flex:1;height:1px;background:var(--border)"></span>';
      cont.insertBefore(h, ev);
      first = false;
    }
  });
  cont.dataset.grouped = '1';
}
// Masque un séparateur si aucun événement visible ne le suit
function refreshAgendaMonths() {
  var cont = document.getElementById('agenda-events');
  if (!cont) return;
  cont.querySelectorAll('.agenda-month').forEach(function(h) {
    var vis = false, n = h.nextElementSibling;
    while (n && !n.classList.contains('agenda-month')) {
      if (n.classList.contains('agenda-event') && n.style.display !== 'none') { vis = true; break; }
      n = n.nextElementSibling;
    }
    h.style.display = vis ? 'flex' : 'none';
  });
}

// ── AGENDA — masquage automatique des événements passés (date de fin incluse) ──
function hideOldAgendaEvents(now) {
  var auj = now ? new Date(now) : new Date(); auj.setHours(0, 0, 0, 0);
  var visibles = 0;
  document.querySelectorAll('.agenda-event').forEach(function(ev) {
    var fin = calDate(ev.dataset.fin) || agendaEventDate(ev);
    if (fin && fin < auj) { ev.dataset.past = '1'; ev.style.display = 'none'; }
    else visibles++;
  });
  var empty = document.getElementById('agenda-empty');
  if (empty) empty.style.display = visibles === 0 ? 'block' : 'none';
}
// Encadré « Prochain événement » : les 3 prochains événements du calendrier
function renderAgendaNext() {
  var titre = document.getElementById('ag-next-titre');
  if (!titre) return;
  var MCOURT = ['janv.','févr.','mars','avr.','mai','juin','juil.','août','sept.','oct.','nov.','déc.'];
  var infos = calTous().filter(function (e) { return !calFini(e); }).slice(0, 3);
  var bloc = titre.parentElement;
  if (!infos.length) { bloc.style.display = 'none'; return; }
  var a = infos[0];
  titre.textContent = a.titre;
  // Date courte : « Lun. 21 déc. », « Du 21 au 24 déc. », « Du 28 déc. au 2 janv. »
  function jm(d) { return d.getDate() + ' ' + MCOURT[d.getMonth()]; }
  function plage(e, long) {
    if (!e.fin || +e.fin <= +e.d) return long ? calMaj(CAL_JOURS[e.d.getDay()]).slice(0, 3) + '. ' + jm(e.d) : jm(e.d);
    var memeMois = e.d.getMonth() === e.fin.getMonth();
    if (!long) return e.d.getDate() + (memeMois ? '' : ' ' + MCOURT[e.d.getMonth()]) + '–' + jm(e.fin);
    return 'Du ' + e.d.getDate() + (memeMois ? '' : ' ' + MCOURT[e.d.getMonth()]) + ' au ' + jm(e.fin);
  }
  document.getElementById('ag-next-date').textContent = plage(a, true) + (a.heure ? ' · ' + a.heure : '');
  var bouton = document.getElementById('ag-next-desc');
  bouton.innerHTML = calLienOk(a.inscription)
    ? '<button class="btn btn-gold btn-sm btn-full" data-lien="' + calEsc(a.inscription) + '" onclick="calOuvrir(this.dataset.lien)">S\'inscrire sur HelloAsso</button>' : '';
  bouton.style.display = bouton.innerHTML ? '' : 'none';
  var puis = document.getElementById('ag-next-puis');
  if (infos.length < 2) { puis.style.display = 'none'; return; }
  var lignesPuis = infos.slice(1).map(function (x) {
    return '<div style="display:grid;grid-template-columns:74px 1fr;gap:10px;font-size:13px;line-height:1.4;color:rgba(255,255,255,.78);margin-bottom:6px"><span style="color:#fff;font-weight:600">' + plage(x, false) + '</span><span>' + calEsc(x.titre) + (x.heure ? ' · ' + calEsc(x.heure) : '') + '</span></div>';
  }).join('');
  puis.innerHTML = puis.firstElementChild.outerHTML + lignesPuis;
}
renderAgenda();

// Activités › Stages : les stages à venir du calendrier (Réglages CE › Calendrier sous WordPress),
// avec leur bouton d'inscription HelloAsso. Sans stage à venir, les cartes « à confirmer » restent.
function renderStages() {
  var box = document.getElementById('stages-cards'); if (!box) return;
  var auj = calAujourdhui();
  var st = calTous().filter(function (e) { return e.cat === 'stages' && !calFini(e, auj); });
  if (!st.length) return;
  function periode(e) {
    if (!e.fin || +e.fin === +e.d) return calLong(e.d);
    var memeMois = e.d.getMonth() === e.fin.getMonth();
    return 'Du ' + e.d.getDate() + (memeMois ? '' : ' ' + CAL_MOIS[e.d.getMonth()]) + ' au ' + e.fin.getDate() + ' ' + CAL_MOIS[e.fin.getMonth()] + ' ' + e.fin.getFullYear();
  }
  function icone(d) { var m = d.getMonth(); return m === 11 || m < 2 ? 'snow' : m < 5 ? 'sprout' : m < 8 ? 'sun' : 'calendar'; }
  function ligne(ic, t) { return '<div style="font-size:13px;color:var(--muted);display:flex;gap:8px"><span style="color:var(--gold);flex-shrink:0"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-' + ic + '"/></svg></span><span>' + calEsc(t) + '</span></div>'; }
  box.innerHTML = st.map(function (e) {
    var ok = calLienOk(e.inscription);
    return '<div style="background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;box-shadow:var(--sh-sm);display:flex;flex-direction:column">'
      + '<div style="background:var(--bleu);padding:18px 22px;display:flex;align-items:center;justify-content:space-between;gap:12px">'
      + '<div><div style="font-family:\'Montserrat\',sans-serif;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px">' + calEsc(periode(e)) + '</div>'
      + '<div style="font-family:\'Cormorant Garamond\',serif;font-size:22px;font-weight:700;color:#fff">' + calEsc(e.titre) + '</div></div>'
      + '<span style="font-size:32px;color:var(--gold)"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-' + icone(e.d) + '"/></svg></span></div>'
      + '<div style="padding:20px 22px;display:flex;flex-direction:column;flex:1">'
      + '<div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">'
      + (e.desc ? ligne('users', e.desc) : '')
      + (e.heure ? ligne('clock', 'À partir de ' + e.heure) : '')
      + ligne('calendar', e.lieu || 'Au club, 3 av. du Petit Juas')
      + '</div>'
      + (ok ? '<button class="btn btn-gold btn-sm btn-full" style="margin-top:auto" data-lien="' + calEsc(e.inscription) + '" onclick="calOuvrir(this.dataset.lien)">S\'inscrire sur HelloAsso</button>'
            : '<button class="btn btn-outline-dark btn-sm btn-full" disabled style="opacity:.45;cursor:not-allowed;margin-top:auto">Inscriptions à venir</button>')
      + '</div></div>';
  }).join('');
}
renderStages();
renderStages();
buildAgendaMonths();
hideOldAgendaEvents();
refreshAgendaMonths();
renderAgendaNext();

// ── FILTRES (Agenda + Archive Actualités) ────────────
document.querySelectorAll('.filtre-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const label = this.textContent.trim().toLowerCase();
    // Agenda
    if (this.closest('#page-agenda')) {
      document.querySelectorAll('#page-agenda .filtre-btn').forEach(b => b.classList.remove('active-gold'));
      this.classList.add('active-gold');
      const agendaMap = { 'tous':null, 'tournois':'tournois', 'cours & formation':'formation', 'stages':'stages', 'soirées':'soirees', 'compétitions ffe':'competitions' };
      const cat = agendaMap[label] !== undefined ? agendaMap[label] : null;
      let visible = 0;
      document.querySelectorAll('.agenda-event').forEach(ev => {
        const show = (!cat || ev.dataset.cat === cat) && ev.dataset.past !== '1';
        ev.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      const empty = document.getElementById('agenda-empty');
      if (empty) empty.style.display = visible === 0 ? 'block' : 'none';
      refreshAgendaMonths();
      return;
    }
    // Actualités : catégorie active → recalcul du filtre combiné (catégorie + recherche)
    const container = this.closest('[class*="filtres"]');
    if (container) container.querySelectorAll('.filtre-btn').forEach(b => b.classList.remove('active','active-gold'));
    this.classList.add('active-gold');
    if (this.closest('#page-actualites')) applyArchiveFilters();
  });
});

// Filtres sans aucun contenu : masqués (ils réapparaissent seuls dès qu'un article ou un événement de la catégorie existe)
function hideEmptyFilters() {
  var groups = [
    { btns: '#page-agenda .filtre-btn', items: '.agenda-event', map: { 'cours & formation':'formation', 'stages':'stages', 'soirées':'soirees', 'compétitions ffe':'competitions', 'tournois':'tournois' }, ok: function(el, c) { return el.dataset.cat === c && el.dataset.past !== '1'; } },
    { btns: '#page-actualites .filtre-btn', items: '#page-actualites .archive-grid .actu-card', map: { 'résultats':'resultats', 'formation':'formation', 'tournois':'tournois', 'scolaire':'scolaire', 'club':'club' }, ok: function(el, c) { return el.dataset.cat === c; } }
  ];
  groups.forEach(function(g) {
    var items = [].slice.call(document.querySelectorAll(g.items));
    if (!items.length) return;   // contenu pas encore rendu : on ne masque rien
    document.querySelectorAll(g.btns).forEach(function(b) {
      var c = g.map[b.textContent.trim().toLowerCase()];
      if (!c) return;              // « Tous » / « Toutes »
      b.hidden = !items.some(function(el) { return g.ok(el, c); });
    });
  });
}
hideEmptyFilters();

// ── FILTRE COMBINÉ ACTUALITÉS (catégorie + recherche plein texte) ──
// 12 actualités à la fois ; « Voir plus » en ajoute 12 (le compte repart à 12 à chaque filtre ou recherche)
var ACTU_PAR_PAGE = 12, actuMontrees = ACTU_PAR_PAGE;
function applyArchiveFilters(garder) {
  if (garder !== true) actuMontrees = ACTU_PAR_PAGE;
  const grid = document.querySelector('#page-actualites .archive-grid');
  if (!grid) return;
  const activeBtn = document.querySelector('#page-actualites .filtre-btn.active-gold');
  const label = activeBtn ? activeBtn.textContent.trim().toLowerCase() : 'toutes';
  const archiveMap = { 'résultats':'resultats', 'formation':'formation', 'tournois':'tournois', 'scolaire':'scolaire', 'club':'club' };
  const cat = archiveMap[label] || null;
  const input = document.getElementById('actu-search');
  const q = input ? ceNormalize(input.value.trim()) : '';
  const terms = q.split(/\s+/).filter(Boolean);   // recherche ET : tous les mots présents
  let visible = 0;
  grid.querySelectorAll('.actu-card').forEach(card => {
    const okCat = !cat || card.dataset.cat === cat;
    const haystack = card.dataset.search || '';
    const okSearch = terms.every(t => haystack.indexOf(t) > -1);
    const ok = okCat && okSearch;
    if (ok) visible++;
    card.style.display = ok && visible <= actuMontrees ? '' : 'none';
    card.classList.toggle('actu-une', ok && visible === 1);   // la plus récente affichée : en grand sur mobile
  });
  const plus = grid.parentElement.querySelector('.actu-plus');
  if (plus) plus.hidden = visible <= actuMontrees;
  const oldMsg = grid.parentElement.querySelector('.filtre-empty');
  if (oldMsg) oldMsg.remove();
  if (visible === 0) {
    const msg = document.createElement('p');
    msg.className = 'filtre-empty';
    msg.style.cssText = 'text-align:center;color:var(--muted);font-style:italic;padding:48px 0;font-size:15px';
    msg.textContent = q
      ? 'Aucun article trouvé. Essayez un autre mot ou choisissez « Toutes ».'
      : 'Aucun article dans cette catégorie pour le moment.';
    grid.parentElement.insertBefore(msg, grid.nextSibling);
  }
}

// Recherche en direct
(function() {
  const input = document.getElementById('actu-search');
  if (input) input.addEventListener('input', applyArchiveFilters);
  const plus = document.getElementById('actu-plus-btn');
  if (plus) plus.addEventListener('click', function() {
    var avant = actuMontrees;
    actuMontrees += ACTU_PAR_PAGE;
    applyArchiveFilters(true);
    // Le bouton peut disparaître (dernier lot) : le focus va à la première carte ajoutée
    var vues = [].filter.call(document.querySelectorAll('#page-actualites .archive-grid .actu-card'), function(c) { return c.style.display !== 'none'; });
    if (vues[avant]) vues[avant].focus();
  });
})();


// ── TABS (Activités + Tournois + toute page) ─────────
// Synchronise l'état ARIA (aria-selected + tabindex glissant) après un changement d'onglet
function syncTabAria(container) {
  container.querySelectorAll('.tab-btn').forEach(b => {
    const active = b.classList.contains('tab-active');
    b.setAttribute('aria-selected', active ? 'true' : 'false');
    b.tabIndex = active ? 0 : -1;
  });
}
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const container = this.closest('.page');
    if (!container) return;
    // Désactiver tous les boutons
    container.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('tab-active'));
    // Masquer tous les panels (retire style inline + classe)
    container.querySelectorAll('.tab-panel').forEach(p => {
      p.classList.remove('tab-panel-active');
      p.style.display = 'none';
    });
    // Activer le bouton cliqué
    this.classList.add('tab-active');
    // Afficher le panel correspondant
    const target = container.querySelector('#tab-' + this.dataset.tab);
    if (target) {
      target.style.display = '';
      target.classList.add('tab-panel-active');
    }
    syncTabAria(container);
    // Mettre à jour le hash pour permettre le partage de lien direct
    try {
      const pid = container.id.replace('page-', '');
      history.replaceState(history.state, '', location.pathname + location.search + '#' + pid + '-' + this.dataset.tab);
      updateNavActive(pid);
    } catch(e) {}
  });
  // Navigation clavier entre onglets (flèches gauche/droite, Début/Fin) — motif WAI-ARIA tabs
  btn.addEventListener('keydown', function(e) {
    const map = { ArrowLeft: -1, ArrowRight: 1, Home: 'home', End: 'end' };
    if (!(e.key in map)) return;
    e.preventDefault();
    const bar = this.closest('.tab-bar-inner') || this.parentElement;
    const tabs = Array.prototype.slice.call(bar.querySelectorAll('.tab-btn'));
    const i = tabs.indexOf(this), n = tabs.length;
    let j;
    if (map[e.key] === 'home') j = 0;
    else if (map[e.key] === 'end') j = n - 1;
    else j = (i + map[e.key] + n) % n;
    tabs[j].focus();
    tabs[j].click(); // activation automatique à l'arrivée
  });
});
// Rôles ARIA statiques des onglets (une passe au chargement) — tablist / tab / tabpanel
(function() {
  document.querySelectorAll('.tab-bar-inner').forEach(bar => {
    bar.setAttribute('role', 'tablist');
    const page = bar.closest('.page');
    const h1 = page && page.querySelector('h1');
    bar.setAttribute('aria-label', h1 ? h1.textContent.trim() : 'Onglets');
    bar.querySelectorAll('.tab-btn').forEach(b => {
      const id = b.dataset.tab;
      b.setAttribute('role', 'tab');
      b.id = 'tabbtn-' + id;
      b.setAttribute('aria-controls', 'tab-' + id);
      b.querySelectorAll('svg').forEach(s => s.setAttribute('aria-hidden', 'true'));
      const panel = page && page.querySelector('#tab-' + id);
      if (panel) {
        panel.setAttribute('role', 'tabpanel');
        panel.setAttribute('aria-labelledby', 'tabbtn-' + id);
        if (!panel.hasAttribute('tabindex')) panel.tabIndex = 0;
      }
    });
    if (page) syncTabAria(page);
  });
})();

// ── DROPDOWN — SUPPORT TACTILE / CLICK ──────────────
(function() {
  function closeAll() {
    document.querySelectorAll('.nav-item').forEach(function(i) {
      var d = i.querySelector('.dropdown');
      if (d) { d.style.opacity = ''; d.style.visibility = ''; d.style.transform = ''; }
      var b = i.querySelector('.nav-link[aria-expanded]');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
  }
  document.querySelectorAll('.nav-item').forEach(function(item) {
    var dd = item.querySelector('.dropdown');
    if (!dd) return;
    var btn = item.querySelector('.nav-link');
    if (!btn) return;
    btn.setAttribute('aria-haspopup', 'true');
    btn.setAttribute('aria-expanded', 'false');
    btn.addEventListener('click', function(e) {
      var isOpen = dd.style.visibility === 'visible';
      closeAll();
      if (!isOpen) {
        dd.style.opacity = '1';
        dd.style.visibility = 'visible';
        dd.style.transform = 'translateY(0)';
        btn.setAttribute('aria-expanded', 'true');
        e.stopPropagation();
      }
    });
    item.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && dd.style.visibility === 'visible') { closeAll(); btn.focus(); }
    });
    dd.querySelectorAll('a').forEach(function(a) {
      a.addEventListener('click', function() { closeAll(); });
    });
  });
  document.addEventListener('click', function(e) {
    if (!e.target || typeof e.target.closest !== 'function' || !e.target.closest('.nav-item')) closeAll();
  });
})();

// ── HERO WIDGET ─────────────────────────────────────
const HERO_WIDGETS = {
  fij: () => `
    <h2>Festival International des Jeux ${FIJ_ANNEE}</h2>
    <div class="cd-title">Ouverture des inscriptions dans</div>
    <div class="cd cd-sm" style="margin-bottom:20px">
      <div class="u"><span class="n" id="h-cd-j">--</span><span class="l">Jours</span></div>
      <span class="sep">:</span>
      <div class="u"><span class="n" id="h-cd-h">--</span><span class="l">Heures</span></div>
      <span class="sep">:</span>
      <div class="u"><span class="n" id="h-cd-m">--</span><span class="l">Min</span></div>
    </div>
    <button class="btn btn-gold btn-full btn-sm" onclick="goTo('fij')">Découvrir le FIJ ${FIJ_ANNEE}</button>
    <div class="fij-hero-stats">
      <div class="fij-hs"><div class="n">100&nbsp;000+</div><div class="l">visiteurs FIJ</div></div>
      <div class="fij-hs"><div class="n">A · B · C</div><div class="l">tournois par Elo</div></div>
    </div>`,
  rentree: () => `
    <div class="fij-hero-card-label"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-leaf"/></svg> Saison ${SAISON} : inscriptions ouvertes</div>
    <h2 style="font-size:22px">C'est la rentrée à Cannes Échecs !</h2>
    <div class="cd-title" style="margin-bottom:10px">Reprise des cours</div>
    <div style="font-size:17px;font-weight:700;color:var(--gold-pale);margin-bottom:6px">${REPRISE_TXT}</div>
    <div style="font-size:12px;color:rgba(255,255,255,.55);margin-bottom:18px;line-height:1.7">Pitchounets, jeunes, adultes débutants et confirmés<br>Cours le mardi soir et le mercredi</div>
    <button class="btn btn-gold btn-full btn-sm" onclick="goTo('adhesion')">S'inscrire maintenant</button>
    <div class="fij-hero-stats">
      <div class="fij-hs"><div class="n">200+</div><div class="l">membres</div></div>
      <div class="fij-hs"><div class="n">Dès ${PRIX_MIN}</div><div class="l">/saison</div></div>
    </div>`,
  pico: () => `
    <div class="fij-hero-card-label">PICO, tournoi mensuel</div>
    <h2 style="font-size:22px">Prochain PICO <br>Cannes Échecs</h2>
    <div class="cd-title" style="margin-bottom:10px">Prochaine date</div>
    <div style="font-size:17px;font-weight:700;color:var(--gold-pale);margin-bottom:6px;cursor:pointer" onclick="goTo('tournois')">${(function(){ var p = calTrier(calData().pico).filter(function(x){ return x.d >= calAujourdhui(); })[0]; return p ? calEsc(calLong(p.d) + (p.heure ? ' · ' + p.heure : '')) : 'Voir le calendrier'; })()}</div>
    <div style="font-size:12px;color:rgba(255,255,255,.55);margin-bottom:18px;line-height:1.7">Réservé aux jeunes, tous niveaux<br>Gratuit pour les membres, 5 € sinon (premier tournoi offert)</div>
    <button class="btn btn-gold btn-full btn-sm" onclick="goTo('tournois')">Voir les PICO</button>
    <div class="fij-hero-stats">
      <div class="fij-hs"><div class="n">${calTrier(calData().pico).length}</div><div class="l">dates / saison</div></div>
      <div class="fij-hs"><div class="n">5</div><div class="l">rondes</div></div>
    </div>`,
  paques: () => `
    <div class="fij-hero-card-label"><svg class="ic" viewBox="0 0 24 24"><use href="#ic-sprout"/></svg> Tournoi open de Pâques ${PAQUES_ANNEE}</div>
    <h2 style="font-size:22px">Open de Pâques <br>Cannes Échecs</h2>
    <div class="cd-title" style="margin-bottom:10px">Date du tournoi</div>
    <div style="font-size:17px;font-weight:700;color:var(--gold-pale);margin-bottom:6px">${PAQUES_TXT}</div>
    <div style="font-size:12px;color:rgba(255,255,255,.55);margin-bottom:18px;line-height:1.7">Tournoi open homologué FFE, tous niveaux<br>Prix garantis, inscription sur HelloAsso</div>
    ${PAQUES_OUVERT ? '<button class="btn btn-gold btn-full btn-sm" onclick="haOpen(HELLOASSO.paques,\'_blank\',\'noopener,noreferrer\')">S\'inscrire sur HelloAsso</button>' : '<button class="btn btn-gold btn-full btn-sm" disabled style="opacity:.6;cursor:default">Inscriptions à venir</button>'}
    <div class="fij-hero-stats">
      <div class="fij-hs"><div class="n">Open</div><div class="l">homologué FFE</div></div>
      <div class="fij-hs"><div class="n">Pâques</div><div class="l">${PAQUES_ANNEE}</div></div>
    </div>`,
  qualification: () => `
    <div class="fij-hero-card-label">Championnats et qualifications</div>
    <h2 style="font-size:22px">Qualifications <br>en cours !</h2>
    <div class="cd-title" style="margin-bottom:10px">Prochaine échéance</div>
    <div style="font-size:17px;font-weight:700;color:var(--gold-pale);margin-bottom:6px;cursor:pointer" onclick="goTo('agenda')">Voir l'agenda</div>
    <div style="font-size:12px;color:rgba(255,255,255,.55);margin-bottom:18px;line-height:1.7">Championnats départementaux & régionaux<br>Sélection des équipes : Top 16 et Top 12 Féminin</div>
    <button class="btn btn-gold btn-full btn-sm" onclick="goTo('tournois')">Voir les tournois</button>
    <div class="fij-hero-stats">
      <div class="fij-hs"><div class="n">FFE</div><div class="l">homologué</div></div>
      <div class="fij-hs"><div class="n">Top 16</div><div class="l">Top 12 Féminin</div></div>
    </div>`,
  evenement: (d = {}) => {
    // Événement du calendrier (PICO, Rapide, scolaire, stage…)
    var auj = calAujourdhui(), cle = d.cle || '';
    var liste = calTous().filter(function (e) { return !calFini(e, auj); });
    var ev = null;
    if (cle) ev = liste.filter(function (e) {
      var iso = e.d.getFullYear() + '-' + ('0' + (e.d.getMonth() + 1)).slice(-2) + '-' + ('0' + e.d.getDate()).slice(-2);
      return cle.indexOf('p|') === 0 ? (e.type === 'pico' && 'p|' + iso === cle) : cle.indexOf('r|') === 0 ? (e.type === 'rapide' && 'r|' + iso === cle) : (e.type === 'evenement' && 'e|' + iso + '|' + e.titre === cle);
    })[0] || null;
    if (!ev) ev = liste.filter(function (e) { return calLienOk(e.inscription); })[0] || liste[0];
    if (!ev) return HERO_WIDGETS.pico();
    var jours = ['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'];
    var date = jours[ev.d.getDay()] + ' ' + ev.d.getDate() + ' ' + CAL_MOIS[ev.d.getMonth()] + ' ' + ev.d.getFullYear();
    if (ev.fin && ev.fin > ev.d) date = 'Du ' + ev.d.getDate() + ' au ' + ev.fin.getDate() + ' ' + CAL_MOIS[ev.fin.getMonth()] + ' ' + ev.fin.getFullYear();
    date = date.charAt(0).toUpperCase() + date.slice(1);
    var ok = calLienOk(ev.inscription);
    window.__heroLien = ev.inscription;
    return `
    <div class="fij-hero-card-label">${calEsc(ev.label)}</div>
    <h2 style="font-size:24px;margin-bottom:6px">${calEsc(ev.titre)}</h2>
    <div style="font-size:15px;font-weight:600;color:var(--gold-pale);margin-bottom:14px">${calEsc(date)}${ev.heure ? ' · ' + calEsc(ev.heure) : ''}</div>
    ${heroInscritsPico(ev)}
    <p style="font-size:14px;color:rgba(255,255,255,.75);margin:0 0 20px;line-height:1.6;text-wrap:pretty">${calEsc(ev.desc || '')}${ev.lieu ? '<br>' + calEsc(ev.lieu) : ''}</p>
    ${ev.type === 'rapide' ? '' : ok ? '<button class="btn btn-gold btn-full btn-sm" onclick="calOuvrir(window.__heroLien)">S\'inscrire</button>' : '<button class="btn btn-gold btn-full btn-sm" disabled style="opacity:.6;cursor:default">Inscriptions à venir</button>'}
    <button class="btn btn-full btn-sm" style="margin-top:8px;background:none;color:rgba(255,255,255,.75);border:1px solid rgba(255,255,255,.2)" onclick="goTo('agenda')">Voir l'agenda</button>`;
  },
  actu: (d = {}) => `
    <div class="fij-hero-card-label">${d.label || 'À la une'}</div>
    <h2 style="font-size:20px;line-height:1.35">${d.titre || 'Titre de l\'actualité à mettre en avant'}</h2>
    <div style="font-size:13px;color:rgba(255,255,255,.6);margin:12px 0 8px;line-height:1.65">${d.desc || 'Courte description de l\'actualité sur deux ou trois lignes.'}</div>
    <div style="font-size:12px;font-family:\'Montserrat\',sans-serif;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--gold);margin-bottom:16px">${d.date || 'Janvier 2026'}</div>
    <button class="btn btn-gold btn-full btn-sm" onclick="goTo('${d.lien || 'actualites'}')">${d.cta || 'Lire l\'article'}</button>`
};

// Pastille « N jeunes déjà inscrits » de l'encart PICO : CE_PICO_INSCRITS est fourni par WordPress
// (nombre lu sur HelloAsso, dès 12 jours avant le PICO et à partir de 30 inscrits) ; absent sur le site statique.
function heroInscritsPico(ev) {
  var pi = window.CE_PICO_INSCRITS;
  if (!pi || !pi.n || ev.type !== 'pico') return '';
  var iso = ev.d.getFullYear() + '-' + ('0' + (ev.d.getMonth() + 1)).slice(-2) + '-' + ('0' + ev.d.getDate()).slice(-2);
  if (pi.date !== iso) return '';
  var pion = '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="6" r="3.3"/><path d="M8.6 11h6.8l-.9 2.1c1.8 1.5 2.9 3.6 3.1 5.9H6.4c.2-2.3 1.3-4.4 3.1-5.9z"/><rect x="5" y="19.6" width="14" height="2.6" rx="1.3"/></svg>';
  return '<div class="hero-inscrits"><span class="pions" aria-hidden="true"><span>' + pion + '</span><span>' + pion + '</span><span>' + pion + '</span></span>'
    + '<span><strong>' + (+pi.n) + '</strong> jeunes déjà inscrits</span></div>';
}

function setHeroWidget(mode, data) {
  const w = document.getElementById('hero-widget');
  if (!w || !HERO_WIDGETS[mode]) return;
  w.innerHTML = HERO_WIDGETS[mode](data);
  updateCountdowns();
  try { localStorage.setItem('ace_widget', mode); } catch(e) {}
}

// ── PANNEAU ADMIN WIDGET (visible seulement avec ?admin dans l'URL) ──

// ── HORAIRES ──────────────────────────────────────────────────────────────────
function renderHoraires() {
  var tbody = document.getElementById('horaires-tbody');
  if (!tbody) return;
  tbody.innerHTML = HORAIRES.map(function(h, i) {
    var bg = i % 2 === 1 ? ';background:var(--ivoire)' : '';
    if (h.ferme) return '<tr style="border-bottom:1px solid var(--border)' + bg + '">'
      + '<th scope="row" style="padding:12px 16px;font-weight:600;color:var(--muted);font-style:italic;text-align:left">' + h.jour + '</th>'
      + '<td colspan="2" style="padding:12px 16px;color:var(--muted);font-style:italic">' + h.detail + '</td></tr>';
    var det = h.highlight
      ? '<strong style="color:var(--bleu)">' + h.detail + '</strong>'
      : h.detail;
    return '<tr style="border-bottom:1px solid var(--border)' + bg + '">'
      + '<th scope="row" style="padding:12px 16px;font-weight:600;color:var(--bleu);text-align:left">' + h.jour + '</th>'
      + '<td style="padding:12px 16px;white-space:nowrap">' + h.h + '</td>'
      + '<td style="padding:12px 16px;color:var(--muted)">' + det + '</td></tr>';
  }).join('');
}

// ── ÉQUIPE ────────────────────────────────────────────────────────────────────
// Initiales pour les fiches sans photo : « Marie-Charlotte Bensdorp de Labaca » → « ML », « Jo » → « J »
function initiales(nom) {
  var mots = (nom || '').trim().split(/\s+/).filter(Boolean);
  if (!mots.length) return '';
  var p = Array.from(mots[0])[0] || '', d = mots.length > 1 ? (Array.from(mots[mots.length - 1])[0] || '') : '';
  return (p + d).toUpperCase().replace(/[<>&"']/g, '');
}
// Photo d'équipe introuvable : on la remplace par les initiales
function photoAbsente(img) {
  var d = document.createElement('div');
  d.className = 'team-avatar'; d.setAttribute('aria-hidden', 'true');
  d.textContent = img.getAttribute('data-ini') || '';
  img.replaceWith(d);
}
function renderEquipe() {
  var grid = document.getElementById('equipe-grid');
  if (!grid) return;
  var sec = grid.closest('section');
  if (sec) sec.style.display = EQUIPE.length ? '' : 'none';   // aucune fiche : on masque la section
  grid.innerHTML = EQUIPE.map(function(m) {
    var ini = initiales(m.nom);
    var av = (m.avatar && /^(photos\/|https?:\/\/|\/)/.test(m.avatar))
      ? '<img src="' + m.avatar + '" class="team-photo" loading="lazy" decoding="async" alt="' + m.nom + '" data-ini="' + ini + '" onerror="photoAbsente(this)">'
      : '<div class="team-avatar" aria-hidden="true">' + ini + '</div>';
    return '<div class="team-card">' + av
      + '<div class="team-name">' + m.nom + '</div>'
      + '<div class="team-role">' + m.role + '</div></div>';
  }).join('');
}

// ── SAISON — injection automatique dans tous les nœuds texte HTML ─────────────
function renderSaison() {
  var re = /2026[–—-]2027/g;
  var walker = document.createTreeWalker(
    document.body,
    NodeFilter.SHOW_TEXT,
    { acceptNode: function(n) {
        var tag = n.parentElement && n.parentElement.tagName;
        return (tag === 'SCRIPT' || tag === 'STYLE') ? NodeFilter.FILTER_SKIP : NodeFilter.FILTER_ACCEPT;
      }
    },
    false
  );
  var node, nodes = [];
  while ((node = walker.nextNode())) nodes.push(node);
  nodes.forEach(function(n) {
    if (re.test(n.textContent)) { re.lastIndex = 0; n.textContent = n.textContent.replace(/2026[–—-]2027/g, SAISON); }
    re.lastIndex = 0;
  });
}

// ── TOURNOIS : surligne le prochain PICO selon la date du jour (aucune action manuelle) ──
function initPicoNext() {
  renderPicoCal();
  renderRapide();
  var rows = document.querySelectorAll('#tab-t-pico .pico-row[data-pico]');
  if (!rows.length) return;
  var today = new Date(); today.setHours(0,0,0,0);
  var next = null;
  rows.forEach(function(r){
    r.classList.remove('is-next', 'is-past');
    var old = r.querySelector('.pico-tag'); if (old) old.remove();
    var d = new Date(r.getAttribute('data-pico') + 'T00:00:00');
    if (d < today) r.classList.add('is-past');   // PICO passé : plus de bouton « S'inscrire »
    if (!next && d >= today) next = r;
  });
  if (!next) { next = rows[rows.length - 1]; next.classList.remove('is-past'); }   // saison terminée : dernier PICO
  next.classList.add('is-next');
  var tag = document.createElement('span');
  tag.className = 'pico-tag';
  tag.textContent = 'Prochain';
  var btn = next.querySelector('.pico-ins');
  if (btn) next.insertBefore(tag, btn); else next.appendChild(tag);
  var focal = document.getElementById('pico-focal');
  if (focal) {
    var d = new Date(next.getAttribute('data-pico') + 'T00:00:00');
    var mo = next.querySelector('.pico-chip .mo');
    var jours = ['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'];
    var mois = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    var dEl = focal.querySelector('.pn-cal .d'); if (dEl) dEl.textContent = d.getDate();
    var mEl = focal.querySelector('.pn-cal .m'); if (mEl && mo) mEl.textContent = mo.textContent;
    var dateEl = focal.querySelector('.pn-date');
    if (dateEl) { var j = jours[d.getDay()]; dateEl.textContent = j.charAt(0).toUpperCase() + j.slice(1) + ' ' + d.getDate() + ' ' + mois[d.getMonth()] + ' ' + d.getFullYear() + (next.getAttribute('data-heure') ? ' · ' + next.getAttribute('data-heure') : ''); }
  }
}

// Film de présentation : on ne charge la vidéo qu'au clic, puis lecture avec commandes
function filmIndisponible(v){
  var cadre = v.parentElement; if (!cadre || cadre.querySelector('.film-erreur')) return;
  var b = cadre.querySelector('.film-play'); if (b) b.remove();
  v.controls = false;
  var m = document.createElement('p');
  m.className = 'film-erreur';
  m.setAttribute('role', 'status');
  m.style.cssText = 'position:absolute;left:0;right:0;bottom:0;margin:0;padding:14px 18px;background:rgba(10,31,56,.88);color:#fff;font-size:14px;line-height:1.5';
  m.textContent = 'La vidéo n’a pas pu se charger. Rechargez la page ou réessayez plus tard.';
  cadre.appendChild(m);
}
(function filmInit(){
  var v = document.getElementById('film-club'); if (!v) return;
  var src = v.querySelector('source');
  if (src) src.addEventListener('error', function(){ filmIndisponible(v); });
  v.addEventListener('error', function(){ filmIndisponible(v); });
})();
function lancerFilm() {
  var v = document.getElementById('film-club');
  if (!v) return;
  var b = v.parentElement.querySelector('.film-play');
  if (b) b.remove();
  v.controls = true;
  var p = v.play();
  if (p && p.catch) p.catch(function () {});
  v.focus();
}

// ── INIT ────────────────────────────────────────────
applyArchiveFilters();
hideEmptyFilters();
renderFijInscrits();
renderHoraires();
renderEquipe();
renderSaison();
initPicoNext();
updateCountdowns();
setInterval(updateCountdowns, 1000);
// ── ADRESSES DE PAGE — ouverture par lien direct et bouton Retour ──

// ── ACCESSIBILITÉ — blocs cliquables (cartes, logo) au clavier ──
document.addEventListener('keydown', function(e) {
  var el = e.target;
  if (!el || !el.matches || !el.matches('[role="link"][tabindex="0"]:not(a)')) return;
  if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); el.click(); }
});
// ── ACCESSIBILITÉ — liens onclick sans href ──────────
document.querySelectorAll('a[onclick]:not([href])').forEach(function(a) {
  a.setAttribute('tabindex', '0');
  a.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); a.click(); }
  });
});

// ── Typographie française, appliquée à tout le texte affiché (y compris actualités WordPress) ──
//    espaces insécables devant : ; ? ! et dans « », avant € et %, et pas de mot seul en fin de paragraphe.
(function () {
  var NB = ' ', FINE = ' ';
  var SAUTER = /^(SCRIPT|STYLE|TEXTAREA|INPUT|CODE|PRE|SELECT|OPTION|SVG|IFRAME)$/;
  var BLOCS = 'p,li,label,figcaption,blockquote,.hero-desc,.section-header p,.cta-inner p,.actu-extrait';
  function corrige(t) {
    return t
      .replace(/([^\s  \d])[  ]?([;?!])(?=\s|$)/g, function (m, a, b) { return a + FINE + b; })
      .replace(/(\S) (:)(?=\s|$)/g, '$1' + NB + '$2')
      .replace(/« ?/g, '«' + NB).replace(/ ?»/g, NB + '»')
      .replace(/(\d) ?(€|%)/g, '$1' + NB + '$2')
      .replace(/\b(Dès|dès|à partir de|jusqu’au|jusqu'au|Jusqu’au|Jusqu'au|du|au|le|Le) (\d)/g, '$1' + NB + '$2')
      .replace(/([A-Za-zÀ-ÿœŒ])'(?=[A-Za-zÀ-ÿœŒ])/g, '$1’');
  }
  function textes(racine, f) {
    var w = document.createTreeWalker(racine, NodeFilter.SHOW_TEXT, { acceptNode: function (n) {
      for (var e = n.parentNode; e && e !== racine.parentNode; e = e.parentNode) { if (e.nodeType === 1 && (SAUTER.test(e.tagName) || e.isContentEditable || e.classList.contains('sans-typo'))) return NodeFilter.FILTER_REJECT; }
      return NodeFilter.FILTER_ACCEPT; } });
    var n, l = []; while ((n = w.nextNode())) l.push(n); l.forEach(f);
  }
  function veuve(bloc) {
    if ((bloc.textContent || '').trim().length < 40) return;
    var l = []; textes(bloc, function (n) { if (n.data.trim()) l.push(n); });
    var n = l[l.length - 1]; if (!n) return;
    var m = n.data.match(/^([\s\S]*\S) (\S{1,14}\s*)$/);
    if (m) n.data = m[1] + NB + m[2];
    else if (/^ \S{1,14}\s*$/.test(n.data)) n.data = NB + n.data.slice(1);
  }
  function passe(racine) {
    if (!racine || racine.nodeType !== 1) return;
    textes(racine, function (n) { var t = corrige(n.data); if (t !== n.data) n.data = t; });
    if (racine.matches && racine.matches(BLOCS)) veuve(racine);
    racine.querySelectorAll(BLOCS).forEach(veuve);
    racine.querySelectorAll('div,dd,dt,td,h3,h4').forEach(function (d) {   // blocs de texte sans classe (agenda, cartes…)
      for (var c = d.firstElementChild; c; c = c.nextElementSibling) if (/^(DIV|P|UL|OL|LI|TABLE|SECTION|H[1-6]|BUTTON)$/.test(c.tagName)) return;
      if (!d.closest('button,.btn,nav,select')) veuve(d);
    });
  }
  var file = new Set(), prevu = false;
  function vider() { prevu = false; file.forEach(passe); file.clear(); }
  function demarrer() {
    passe(document.body);
    new MutationObserver(function (ms) {
      ms.forEach(function (m) { m.addedNodes.forEach(function (n) { if (n.nodeType === 1) file.add(n); else if (n.parentNode) file.add(n.parentNode); }); });
      if (file.size && !prevu) { prevu = true; requestAnimationFrame(vider); }
    }).observe(document.body, { childList: true, subtree: true });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', demarrer); else demarrer();
})();


// ═══════════════════════════════════════════════════════════
// WORDPRESS — NAVIGATION MULTI-PAGES (remplace le routeur SPA)
// CE_URLS, CE_HERO_MODE et les données ACF sont injectés par
// functions.php (wp_add_inline_script, avant ce fichier).
// ═══════════════════════════════════════════════════════════
function goTo(id) {
  if (window.CE_URLS && CE_URLS[id]) window.location.href = CE_URLS[id];
}
function goToTab(page, tab) {
  if (window.CE_URLS && CE_URLS[page]) window.location.href = CE_URLS[page] + (tab ? '#' + page + '-' + tab : '');
}
function goToArticle(slug) {
  if (window.CE_URLS && CE_URLS.actualites) window.location.href = CE_URLS.actualites + slug + '/';
}
function goToContactSujet(sujet) {
  if (window.CE_URLS && CE_URLS.contact) window.location.href = CE_URLS.contact + '#sujet-' + sujet;
}
function renderHomeActus() {}   // rendu côté PHP — front-page.php
function renderArchiveGrid() {} // rendu côté PHP — archive-actualite.php

// Lien de nav actif selon l'URL courante
(function() {
  if (!window.CE_URLS) return;
  var path = location.pathname;
  var map = { club:'nav-club', actualites:'nav-club', horaires:'nav-club',
              adhesion:'nav-club', contact:'nav-club', activites:'nav-activites', tournois:'nav-tournois',
              fij:'nav-fij', partenaires:'nav-club', agenda:'nav-agenda', direct:'nav-direct' };
  Object.keys(map).forEach(function(slug) {
    if (path.indexOf('/' + slug) === 0) {
      var el = document.getElementById(map[slug]);
      if (el) el.classList.add('active');
    }
  });
})();

// Hash à l'arrivée (et quand il change sur la même page, ex. menu Tournois › Rapide) : #page-onglet ou #sujet-xxx
function ceOngletDuHash() {
  var hash = location.hash.replace('#', '');
  if (!hash) return;
  if (hash.indexOf('sujet-') === 0) {
    var s = document.getElementById('cf-sujet');
    if (s) s.value = hash.slice(6);
    return;
  }
  var i = hash.indexOf('-');
  if (i > 0) {
    var btn = document.querySelector('[data-tab="' + hash.slice(i + 1) + '"]');
    if (btn) btn.click();
  }
}
ceOngletDuHash();
window.addEventListener('hashchange', ceOngletDuHash);

// Widget héro — mode choisi dans WP admin (Réglages CE → Infos Club)
(function() {
  if (!document.getElementById('hero-widget')) return;
  var mode = window.CE_HERO_MODE;
  // Événement choisi à la main : une fois passé, l'encart repasse en Auto
  var aVenir = calTous().filter(function (e) { return !calFini(e, calAujourdhui()); });
  var isoDe = function (d) { return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); };
  var trouve = function (cle) { return aVenir.some(function (e) { var iso = isoDe(e.d); return cle === (e.type === 'pico' ? 'p|' + iso : e.type === 'rapide' ? 'r|' + iso : 'e|' + iso + '|' + e.titre); }); };
  if (mode === 'evenement' && window.CE_HERO_DATA && CE_HERO_DATA.cle && !trouve(CE_HERO_DATA.cle)) mode = null;
  if (mode && typeof HERO_WIDGETS !== 'undefined' && HERO_WIDGETS[mode]) { setHeroWidget(mode, window.CE_HERO_DATA); return; }
  // Auto (choix de Mathilde, 2026-12-10) :
  //   15 juin → reprise des cours : Rentrée
  //   reprise → ouverture des inscriptions FIJ : prochain événement
  //   ouverture → fin du FIJ : FIJ
  //   dès 12 jours avant un PICO : ce PICO (Mathilde, 2026-12-13), quelle que soit la période
  //   fin du FIJ → reprise : le prochain stage (Mathilde, 2026-12-13), sinon Open de Pâques
  //   jusqu'à fin avril s'il a son lien d'inscription, sinon prochain événement
  //   mai → 14 juin : prochain événement
  var now = new Date(), y = now.getFullYear(), m = now.getMonth() + 1;
  var debEte = new Date(y, 5, 15);
  var rep = window.CE_REPRISE ? new Date(CE_REPRISE + 'T00:00:00') : null;
  var finEte = (rep && rep > debEte) ? rep : new Date(y, 8, 15);
  var ouvFij = typeof FIJ_OPEN !== 'undefined' ? FIJ_OPEN : null, finFij = typeof FIJ_FIN !== 'undefined' ? FIJ_FIN : null;
  var cle = 'evenement', data;
  var limitePico = calAujourdhui(); limitePico.setDate(limitePico.getDate() + 12);
  var pico = aVenir.filter(function (e) { return e.type === 'pico' && e.d <= limitePico; })[0];
  if (pico) { cle = 'evenement'; data = { cle: 'p|' + isoDe(pico.d) }; }
  else if (now >= debEte && now < finEte) cle = 'rentree';
  else if (ouvFij && finFij && now >= ouvFij && now <= finFij) cle = 'fij';
  else if (finFij && now > finFij && (function () {
    var stages = aVenir.filter(function (e) { return e.cat === 'stages'; });
    var st = stages.filter(function (e) { return calLienOk(e.inscription); })[0] || stages[0];
    if (st) data = { cle: 'e|' + isoDe(st.d) + '|' + st.titre };
    return !!st;
  })()) cle = 'evenement';
  else if (finFij && now > finFij && m <= 4 && window.PAQUES_OUVERT) cle = 'paques';
  setHeroWidget(HERO_WIDGETS[cle] ? cle : 'fij', data);
})();

// Galerie d'article (single-actualite.php) + bouton de partage natif
(function() {
  if (window.CE_GALLERY && window.CE_GALLERY.length) currentGallery = window.CE_GALLERY;
  var bn = document.getElementById('share-native');
  if (bn && navigator.share) bn.style.display = 'inline-flex';
})();
