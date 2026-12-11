/**
 * Suivi tournoi — affichage public (shortcode [suivi_tournoi]).
 * Une seule page, dans l'ordre où on la lit : qui joue en ce moment, les derniers
 * résultats, les prochains tournois, puis les tournois terminés (repliés).
 * Recherche par nom de joueur. Rafraîchi toutes les 2 minutes sans perdre la saisie.
 * Aucune dépendance ; tout le texte venant des données est échappé.
 */
(function () {
  'use strict';

  var FLECHE = '↗︎'; // forcée en texte (sous Windows, ↗ seul s'affiche en emoji)
  var RES = { gagne: '1', nulle: '½', perdu: '0' };
  var RES_LONG = { gagne: 'victoire', nulle: 'nulle', perdu: 'défaite' };
  var TERMINES_MAX = 6;

  // ---------- Outils ----------
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function sansAccent(s) {
    return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
  }
  function pts(p) {
    if (p == null) return '–';
    var e = Math.floor(p), d = Math.round((p - e) * 2) === 1;
    return (e === 0 && d ? '' : String(e)) + (d ? '½' : '');
  }
  function ptsMot(p) { return pts(p) + (p != null && p > 1 ? ' points' : ' point'); }
  function rang(p) { p = Math.round(p); return p + (p === 1 ? 'er' : 'e'); }
  // Pas d'adversaire réel : exempt (bye) ou « not paired » / « spielfrei » de chess-results.
  function sansAdversaire(a) { return !a || !a.nom || /^(not paired|bye|spielfrei|exempt|nicht gepaart|-+)$/i.test(String(a.nom).trim()); }
  function motSansAdv(r) { return r && r.resultat === 'perdu' ? 'non apparié (absent)' : 'exempt'; }
  function cap(m) { return m.charAt(0).toUpperCase() + m.slice(1); }

  // ---------- Dates ----------
  var maintenant = function () { return Date.now(); };
  function dateDe(iso) { return new Date(iso.length === 10 ? iso + 'T12:00:00' : iso); }
  function jour(iso, long) {
    if (!iso) return '';
    return dateDe(iso).toLocaleDateString('fr-FR', long ? { weekday: 'long', day: 'numeric', month: 'long' } : { day: 'numeric', month: 'short' });
  }
  function periode(t) {
    if (t.dateDebut && t.dateFin && t.dateDebut !== t.dateFin) {
      var a = dateDe(t.dateDebut), b = dateDe(t.dateFin);
      if (a.getMonth() === b.getMonth()) return 'du ' + a.getDate() + ' au ' + jour(t.dateFin);
      return 'du ' + jour(t.dateDebut) + ' au ' + jour(t.dateFin);
    }
    if (t.dateFin && !t.dateDebut) return 'jusqu’au ' + jour(t.dateFin);
    return t.dateDebut ? 'le ' + jour(t.dateDebut) : '';
  }
  function ilya(iso) {
    if (!iso) return '';
    var m = Math.round((maintenant() - new Date(iso).getTime()) / 60000);
    if (m < 1) return 'à l’instant';
    if (m < 60) return 'il y a ' + m + ' min';
    var h = Math.round(m / 60);
    return h < 24 ? 'il y a ' + h + ' h' : 'le ' + jour(iso);
  }


  function dansJours(iso) {
    if (!iso) return null;
    var a = dateDe(iso); a.setHours(0, 0, 0, 0);
    var b = new Date(maintenant()); b.setHours(0, 0, 0, 0);
    return Math.round((a - b) / 864e5);
  }

  // ---------- Noms ----------
  // « NEGRE Emilie » → « Emilie NEGRE » ; « Nikolaidis, Konstantinos » → « Konstantinos Nikolaidis ».
  // « SHUKHMAN Anna », « ADHIBAN B. », « Sarana, Alexey » → « Anna Shukhman », « Adhiban B. », « Alexey Sarana »
  var PARTICULES = /^(de|du|des|d'|van|von|der|den|da|di|del|della|le|la)$/;
  function casse(m, i) {
    if (!/[A-ZÀ-Ý]{2}/.test(m) || /[a-zà-ÿ]/.test(m)) return m;            // déjà en minuscules, ou initiale « B. »
    var b = m.toLowerCase();
    if (i > 0 && PARTICULES.test(b)) return b;
    return b.replace(/(^|[-'’])([a-zà-ÿ])/g, function (x, a, c) { return a + c.toUpperCase(); });
  }
  function joli(t) { return t.split(/\s+/).map(casse).join(' '); }
  function prenomNom(n) {
    var s = String(n || '').trim();
    if (!s) return '';
    if (s.indexOf(',') > 0) {
      var p = s.split(',');
      return esc(joli(p.slice(1).join(',').trim()) + ' ' + joli(p[0].trim()));
    }
    var mots = s.split(/\s+/), nom = [];
    while (mots.length && !/[a-zà-ÿ]/.test(mots[0])) nom.push(mots.shift());
    if (!mots.length || !nom.length) return esc(joli(s));
    return esc(mots.join(' ')) + ' <span class="sd-nom-f">' + esc(joli(nom.join(' '))) + '</span>';
  }
  function prenomNomTexte(n) { return prenomNom(n).replace(/<[^>]+>/g, ''); }

  var PETITS = /^(de|du|des|la|le|les|sur|sous|en|et|aux|au|lès|lez)$/;
  function joliVille(v) {
    if (!v) return '';
    var mots = String(v).toLowerCase().trim().split(/[\s-]+/), tete = '';
    if (mots.length > 1 && /^(le|la|les)$/.test(mots[0])) tete = cap(mots.shift()) + ' ';
    return tete + mots.map(function (m, i) {
      if (i > 0 && PETITS.test(m)) return m;
      return m.replace(/^(l|d)'(.)/, function (x, a, b) { return (i > 0 ? a : a.toUpperCase()) + "'" + b.toUpperCase(); })
        .replace(/^./, function (c) { return c.toUpperCase(); });
    }).join('-');
  }
  function adoucir(m, tout) {
    if (!/[A-ZÀ-Ý]{2}/.test(m) || /[a-zà-ÿ]/.test(m)) return m;
    if (/^[IVXLC]+\.?$/.test(m)) return m;
    if (/^(?:W?[GIFC]M|U\d{1,2}|FIDE|FFE|ELO|UAE|USA|XTX)$/.test(m)) return m;   // sigles connus : GM, IM, U12…
    if (!tout && m.replace(/[^A-ZÀ-Ý]/g, '').length < 5) return m;
    return m.toLowerCase().replace(/(^|[-'’.(])([a-zà-ÿ])/g, function (x, a, b) { return a + b.toUpperCase(); });
  }
  var MOIS_FR = 'janvier|février|fevrier|mars|avril|mai|juin|juillet|août|aout|septembre|octobre|novembre|décembre|decembre';
  function joliNom(n) {
    if (!n) return '';
    var s = String(n).trim();
    // Codes d'homologation (« AICF code 485283/UP/2026 ») et dates en anglais
    // (« – 29th Nov to 9th Dec 2026 », « 3-10 May 2026 ») ajoutés par les organisateurs.
    s = s.replace(/\s+(?:[A-Z]{2,6}\s+)?code\s*:?\s*(?=[\w\/.-]*\d)[\w\/.-]+/i, '');
    s = s.replace(/\s*[-–,(]?\s*\d{1,2}(?:st|nd|rd|th)?\s*(?:[A-Za-z]{3,9}\.?\s*)?(?:to|-|–)\s*\d{1,2}(?:st|nd|rd|th)?\s+[A-Za-z]{3,9}\.?,?\s+\d{4}\)?\s*$/, '');
    s = s.replace(/\s*[-–]\s*$/, '');
    s = s.replace(/\s+\S*_\S*.*$/, '');
    s = s.replace(new RegExp('\\s+\\d{1,2}\\s+(' + MOIS_FR + ')\\s+\\d{2,4}\\b', 'i'), '');
    // Raccourcir : année / saison, dates, numéro d'édition, « International », parenthèses, « Group(e) »
    s = s.replace(/\s*\([^)]*\)/g, '');
    s = s.replace(/\s+\d{1,2}[./]\d{1,2}[./]\d{2,4}\b/g, '');
    s = s.replace(/(^|\s)20[1-3]\d(?:\s*[-/]\s*(?:20)?[1-3]\d)?(?!\s*(?:et plus|\+|[-–]\s*\d))(?=\s|$|[,–|-])/gi, '$1');   // années 2010-2039 (pas les Elo : 2000, 2100…)
    s = s.replace(/^[IVXLC]{1,6}\s+(?=\S)/, '').replace(/^\d{1,3}(?:st|nd|rd|th|e|è|ème|eme|er|ère|°|º)\.?\s+(?=\S)/i, '');   // n° d'édition (« XIII », « 41ème »), jamais un nombre seul
    s = s.replace(/\b(?:International(?:e|es)?|Internacional|Internazionale|Internationale[sn]?)\b\s*/gi, '');
    s = s.replace(/\bGroup(?:e|o)?\b\s*/gi, '');
    s = s.replace(/\bChess\b(?!\s+(?:club|academy|school|center|centre)\b)\s*/gi, '');   // « Chess » est implicite (sauf nom de club)
    s = s.replace(/\s*\|\s*/g, ' – ').replace(/,\s+/g, ' – ');
    s = s.replace(/(\s*[-–]\s*)+(?=[-–]|$)/g, '').replace(/\s+[-–]\s+[-–]\s+/g, ' – ');
    s = s.replace(/\s{2,}/g, ' ').replace(/^\s*[-–]\s*/, '').trim();
    s = s.replace(/^([a-zà-ÿ])/, function (c) { return c.toUpperCase(); });
    if (!/Tournoi\s+[A-F]$/i.test(s)) s = s.replace(/\s*[-–]?\s+([A-F])$/, ' – Tournoi $1');
    var seg = s.split(/\s+[-–]\s+/);
    if (seg.length > 2 && seg[0].toLowerCase() === seg[seg.length - 1].toLowerCase()) s = seg.slice(0, -1).join(' - ');
    var tout = !/[a-zà-ÿ]/.test(s);
    return s.split(' ').map(function (m, i) {
      var r = adoucir(m, tout);
      return tout && i > 0 && PETITS.test(r.toLowerCase()) ? r.toLowerCase() : r;
    }).join(' ').replace(/\s+-\s+/g, ' – ');
  }
  function adversaire(a) {
    if (!a || !a.nom) return 'exempt';
    return prenomNom(a.nom) + (a.elo ? ' <span class="sd-elo">(' + Math.round(a.elo) + ')</span>' : '');
  }
  function couleurMot(c) { return c === 'blancs' ? 'avec les Blancs' : c === 'noirs' ? 'avec les Noirs' : ''; }

  // ---------- Morceaux d'affichage ----------
  // Une ligne par joueur : nom | score | la ronde du moment en « mini-tableau »
  // (ronde, couleur, adversaire, Elo, résultat). Le détail ronde par ronde
  // s'ouvre dans une carte au survol (ordinateur) ou à la touche (téléphone).
  var COULEUR = { blancs: 'Blancs', noirs: 'Noirs' };
  function pion(c) {
    return COULEUR[c] ? '<span class="sd-pion sd-pion-' + c + '" title="' + COULEUR[c] + '"><span class="sd-vh">' + COULEUR[c] + '</span></span>' : '<span></span>';
  }
  function caseRes(res) {
    if (res === 'encours') return '<span class="sd-etiq sd-etiq-live">en cours</span>';
    if (res === 'avenir') return '<span class="sd-etiq">à jouer</span>';
    if (res === 'absent') return '<span class="sd-case sd-r-absent" aria-hidden="true">–</span>';
    return '<span class="sd-case sd-r-' + esc(res || 'x') + '"><span class="sd-vh">' + (RES_LONG[res] || '') + '</span><span aria-hidden="true">' + (RES[res] || '?') + '</span></span>';
  }
  function eloTxt(a) { return a && a.elo ? String(Math.round(a.elo)) : ''; }
  // Une ligne « R10 · pion · adversaire · Elo · case », pour la ligne joueur comme pour la carte.
  function cellules(num, couleur, adv, res) {
    var bye = sansAdversaire(adv);
    var absent = bye && (res === 'perdu' || res === 'absent');
    return '<span class="sd-m-r">R' + esc(num) + '</span>'
      + (bye ? '<span></span>' : pion(couleur))
      + '<span class="sd-m-adv">' + (absent ? 'non apparié' : bye ? 'exempt' : prenomNom(adv.nom)) + '</span>'
      + '<span class="sd-m-elo">' + (bye ? '' : esc(eloTxt(adv))) + '</span>'
      + caseRes(absent ? 'absent' : res);
  }
  function rondesTriees(e) { return (e.rondes || []).slice().sort(function (a, b) { return a.numero - b.numero; }); }

  function rondeDuMoment(e) {
    var p = e.partie, rondes = rondesTriees(e);
    if (e.statut !== 'en_cours') return '';
    if (p && !p.resultat && p.ronde) {
      var live = p.enCours && !p.pasEncoreCommencee;
      return '<span class="sd-mini' + (live ? ' sd-mini-live' : '') + '" title="Ronde ' + esc(p.ronde) + (live ? ' en cours' : ' : à jouer') + '">'
        + cellules(p.ronde, p.couleur, p.adversaire, live ? 'encours' : 'avenir') + '</span>';
    }
    var r = rondes[rondes.length - 1];
    if (!r) return '<span class="sd-mini"><span class="sd-m-r">R1</span><span></span><span class="sd-m-adv sd-m-muet">appariement à venir</span><span></span>' + caseRes('avenir') + '</span>';
    // Absent sur les dernières rondes : une seule ligne « R5+ non apparié »
    if (sansAdversaire(r.adversaire) && r.resultat === 'perdu') {
      var i = rondes.length - 1;
      while (i > 0 && sansAdversaire(rondes[i - 1].adversaire) && rondes[i - 1].resultat === 'perdu') i--;
      return '<span class="sd-mini" title="Non apparié depuis la ronde ' + rondes[i].numero + '">'
        + cellules(rondes[i].numero + (i < rondes.length - 1 ? '+' : ''), null, null, 'absent') + '</span>';
    }
    var suite = e.nbRondes && r.numero < e.nbRondes ? '<span class="sd-m-suite">R' + (r.numero + 1) + ' à venir</span>' : '';
    return '<span class="sd-mini">' + cellules(r.numero, r.couleur, r.adversaire, r.resultat) + '</span>' + suite;
  }

  function scoreBloc(e) {
    var joue = e.rondeJouee || (e.rondes || []).length;
    if (e.points == null || !joue) return '<span></span>';   // rien de joué : pas de « 0 / 0 »
    return '<p class="sd-score" aria-label="' + esc(ptsMot(e.points) + ' sur ' + joue) + '"><b>' + pts(e.points) + '</b><span> / ' + joue + '</span></p>';
  }
  function placeTexte(e) {
    if (!e.place) return '';   // pas encore de classement (« 0e » sinon)
    return rang(e.place) + (e.nbJoueurs ? ' sur ' + e.nbJoueurs : '');
  }

  function carteResultats(e, id) {
    var rondes = rondesTriees(e), p = e.partie, h = '';
    rondes.forEach(function (r) { h += '<li class="sd-c-l">' + cellules(r.numero, r.couleur, r.adversaire, r.resultat) + '</li>'; });
    if (p && !p.resultat && p.ronde && !rondes.some(function (r) { return r.numero === p.ronde; })) {
      var live = p.enCours && !p.pasEncoreCommencee;
      h += '<li class="sd-c-l' + (live ? ' sd-c-live' : '') + '">' + cellules(p.ronde, p.couleur, p.adversaire, live ? 'encours' : 'avenir') + '</li>';
    }
    if (!h) h = '<li class="sd-c-vide">Aucune ronde jouée pour l’instant.</li>';
    var pied = [placeTexte(e) ? '<span><b>' + esc(placeTexte(e)) + '</b></span>' : '', e.perf ? '<span>Performance <b>' + Math.round(e.perf) + '</b></span>' : ''].join('');
    return '<div class="sd-carte-r" id="' + id + '"><p class="sd-c-titre">Ronde par ronde</p><ol class="sd-c-liste">' + h + '</ol>'
      + (pied ? '<p class="sd-c-pied">' + pied + '</p>' : '') + '</div>';
  }

  function ligneJoueur(e) {
    var cle = String(e.tournoi && e.tournoi.ref || '') + '|' + e.joueur;
    var id = 'sd-c-' + cle.replace(/[^a-z0-9]/gi, '');
    var ronde = e.statut === 'en_cours' ? rondeDuMoment(e) : '<span class="sd-m-muet">' + (e.statut === 'termine' ? 'Tournoi terminé' : '') + '</span>';
    return '<li class="sd-jl" tabindex="0" role="button" aria-expanded="false" aria-controls="' + id + '" data-cle="' + esc(cle) + '">'
      + '<div class="sd-j-id"><p class="sd-j-nom">' + prenomNom(e.joueur) + '</p>' + (placeTexte(e) ? '<p class="sd-j-det">' + esc(placeTexte(e)) + '</p>' : '') + '</div>'
      + scoreBloc(e)
      + '<div class="sd-jl-ronde">' + ronde + '</div>'
      + '<svg class="sd-jl-chev" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>'
      + carteResultats(e, id)
      + '</li>';
  }

  // Lien vers la grille (américaine, ou Berger pour un toutes-rondes) plutôt que le simple classement.
  function liens(eng, court) {
    var tous = eng[0].liens || [];
    function de(cle) { return tous.filter(function (x) { return x.cle === cle; })[0]; }
    var site = eng[0].source === 'ffe' ? 'FFE' : 'chess-results';
    var l = de('grille'), txt;
    if (l) {
      txt = 'Grille ' + (l.type === 'Berger' ? 'Berger' : 'américaine') + ' ' + site;
    } else if (site === 'chess-results' && (l = de('fiche')) && /tnr\d+\.aspx/.test(l.href)) {
      l = { href: l.href.replace(/[?&]art=\d+/, '') + (l.href.indexOf('?') < 0 ? '?' : '&') + 'art=4' };
      txt = 'Grille américaine ' + site;
    } else {
      l = de('classement') || de('fiche') || de('participants');
      if (!l) return '';
      txt = (court ? 'Résultats ' : 'Classement ') + site;
    }
    return '<a class="sd-lien" href="' + esc(l.href) + '" target="_blank" rel="noopener">' + txt + ' <span aria-hidden="true">' + FLECHE + '</span><span class="sd-vh"> (site externe, nouvel onglet)</span></a>';
  }

  function enteteTournoi(t, eng, niveau, lien) {
    var nb = eng[0].nbRondes, rondeTxt = '';
    if (nb && eng[0].statut === 'en_cours') {
      // La ronde qui se joue vraiment (pas un appariement publié la veille), sinon les rondes déjà jouées.
      var active = Math.max.apply(null, eng.map(function (e) { return e.partie && e.partie.enCours && !e.partie.pasEncoreCommencee ? e.partie.ronde || 0 : 0; }));
      var jouees = Math.max.apply(null, eng.map(function (e) { return e.rondeJouee || 0; }));
      rondeTxt = active ? 'ronde ' + active + ' sur ' + nb : jouees ? jouees + (jouees > 1 ? ' rondes jouées' : ' ronde jouée') + ' sur ' + nb : '';
    }
    var meta = [joliVille(t.ville), periode(t)].filter(Boolean);   // la ronde se lit déjà sur chaque ligne joueur
    return '<' + niveau + ' class="sd-t-nom"' + ' title="' + esc(t.nomOriginal || t.nom) + '"' + '>' + esc(joliNom(t.nom)) + '</' + niveau + '>'
      + '<p class="sd-t-meta">' + esc(meta.join(' · ')) + (lien ? '<span class="sd-t-lien">' + lien + '</span>' : '') + '</p>';
  }

  function trierJoueurs(eng) {
    return eng.slice().sort(function (a, b) {
      if (a.place != null && b.place != null) return a.place - b.place;
      if (a.points != null && b.points != null) return b.points - a.points;
      return a.joueur < b.joueur ? -1 : 1;
    });
  }

  // ---------- Composant ----------
  function Suivi(racine) {
    var cfg = JSON.parse(racine.querySelector('.suivi-config').textContent);
    if (cfg.maintenant) { var decal = new Date(cfg.maintenant).getTime() - Date.now(); maintenant = function () { return Date.now() + decal; }; }
    this.racine = racine;
    this.api = cfg.api;
    this.d = cfg.donnees;
    this.q = '';
    this.ouverts = {};
    this.tousTermines = false;
    var self = this;

    racine.innerHTML = '<div class="sd-barre">'
      + '<div class="sd-cherche"><label for="sd-q-' + (Suivi.n = (Suivi.n || 0) + 1) + '">Trouver un joueur</label>'
      + '<div class="sd-cherche-champ"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>'
      + '<input id="sd-q-' + Suivi.n + '" type="search" placeholder="Chercher un joueur" autocomplete="off" spellcheck="false">'
      + '<button type="button" class="sd-effacer" hidden aria-label="Effacer la recherche">×</button></div></div>'
      + '<p class="sd-maj" role="status"></p></div><div class="sd-corps"></div>';
    this.champ = racine.querySelector('input');
    this.effacer = racine.querySelector('.sd-effacer');
    this.corps = racine.querySelector('.sd-corps');
    this.maj = racine.querySelector('.sd-maj');
    // La page peut prévoir un emplacement en haut (à côté du titre) pour la recherche
    // et l'heure de mise à jour : on y déplace la barre pour gagner de la place.
    var haut = document.querySelector('[data-suivi-barre]');
    if (haut && !haut.querySelector('.sd-barre') && document.querySelectorAll('[data-suivi]').length === 1) { haut.appendChild(racine.querySelector('.sd-barre')); haut.classList.add('sd-barre-deplacee'); racine.classList.add('sd-barre-ailleurs'); }

    this.champ.addEventListener('input', function () { self.q = self.champ.value; self.effacer.hidden = !self.q; self.rendre(); });
    this.effacer.addEventListener('click', function () { self.champ.value = ''; self.q = ''; self.effacer.hidden = true; self.champ.focus(); self.rendre(); });
    racine.addEventListener('click', function (ev) {
      var b = ev.target.closest('[data-ouvrir],[data-plus]');
      if (!b) return;
      if (b.dataset.ouvrir) self.ouverts[b.dataset.ouvrir] = !self.ouverts[b.dataset.ouvrir];
      if (b.dataset.plus) self.tousTermines = true;
      self.rendre();
      if (b.dataset.ouvrir) { var n = self.corps.querySelector('[data-ouvrir="' + b.dataset.ouvrir + '"]'); if (n) n.focus(); }
    });
    // Détail « ronde par ronde » : se déplie sous la ligne au clic (ou Entrée / Espace), Échap pour refermer.
    this.figee = null;
    function poser(li, on) { if (!li) return; li.classList.toggle('sd-ouvert', on); li.setAttribute('aria-expanded', on); }
    function basculer(li) {
      var on = !(li.classList.contains('sd-ouvert') && self.figee === li.dataset.cle);
      self.corps.querySelectorAll('.sd-jl.sd-ouvert').forEach(function (x) { if (x !== li) poser(x, false); });
      self.figee = on ? li.dataset.cle : null;
      poser(li, on);
    }
    racine.addEventListener('click', function (ev) {
      var li = ev.target.closest('.sd-jl');
      if (li && !ev.target.closest('a, .sd-carte-r')) basculer(li);
    });
    racine.addEventListener('keydown', function (ev) {
      var li = ev.target.closest('.sd-jl');
      if (!li || ev.target !== li) return;
      if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); basculer(li); }
      if (ev.key === 'Escape' && li.classList.contains('sd-ouvert')) { self.figee = null; poser(li, false); }
    });
    this.rendre();
    setInterval(function () { self.recharger(); }, 120000);
  }

  Suivi.prototype.recharger = function () {
    var self = this;
    if (!this.api) return;
    fetch(this.api, { credentials: 'omit' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) { if (!d) throw new Error(); self.erreur = false; self.d = d; self.rendre(); })
      .catch(function () { self.erreur = true; self.rendre(); });
  };

  Suivi.prototype.filtre = function (nom) {
    var q = sansAccent(this.q).trim();
    if (!q) return true;
    var n = sansAccent(nom);
    return q.split(/\s+/).every(function (m) { return n.indexOf(m) > -1; });
  };

  Suivi.prototype.rendre = function () {
    var self = this, d = this.d;
    var suivi = d.suivi.filter(function (e) { return self.filtre(e.joueur); });
    var par = {}, ordre = [];
    suivi.forEach(function (e) {
      var r = e.tournoi.ref;
      if (!par[r]) { par[r] = []; ordre.push(r); }
      par[r].push(e);
    });
    var de = function (s) { return ordre.filter(function (r) { return par[r][0].statut === s; }); };
    var enCours = de('en_cours'), aVenir = de('a_venir'), termines = de('termine');

    this.maj.innerHTML = (d.misAJour ? esc('Mis à jour ' + ilya(d.misAJour)) : '')
      + (this.erreur ? '<br><span class="sd-maj-err">Connexion perdue : nouvel essai dans 2 minutes.</span>' : '');

    var h = '';
    if (this.q.trim()) {
      if (!ordre.length) {
        this.corps.innerHTML = '<div class="sd-vide"><p><b>Aucun joueur suivi ne correspond à « ' + esc(this.q.trim()) + ' ».</b></p>'
          + '<p>Vérifiez l’orthographe, ou tapez seulement le nom de famille.</p></div>';
        return;
      }
      h += '<p class="sd-resume">' + ordre.length + ' tournoi' + (ordre.length > 1 ? 's' : '') + ' pour « ' + esc(this.q.trim()) + ' »</p>';
    }
    var dateCase = function (iso) {
      var dd = dateDe(iso);
      return '<span class="sd-date"><b>' + dd.getDate() + '</b>' + esc(dd.toLocaleDateString('fr-FR', { month: 'short' }).replace('.', '')) + '</span>';
    };
    // Tous les joueurs du club inscrits : « A, B et C » (jamais « et 3 autres »)
    var noms = function (eng) {
      var n = eng.map(function (e) { return prenomNom(e.joueur); }), txt;
      txt = n.length > 1 ? n.slice(0, -1).join(', ') + ' et ' + n[n.length - 1] : n[0];
      return '<span class="sd-l-qui">' + txt + '</span>';
    };

    // 1. En ce moment : un seul tableau, un groupe par tournoi
    if (enCours.length) {
      h += '<section class="sd-bloc"><h3 class="sd-titre"><span class="sd-pastille" aria-hidden="true"></span>En ce moment</h3><div class="sd-tableau sd-direct">';
      enCours.forEach(function (r) {
        var eng = trierJoueurs(par[r]);
        h += '<article class="sd-t-groupe"><header class="sd-carte-h">' + enteteTournoi(eng[0].tournoi, eng, 'h4', liens(eng)) + '</header>'
          + '<ul class="sd-joueurs">' + eng.map(ligneJoueur).join('') + '</ul></article>';
      });
      h += '</div></section>';
    }

    // 1 bis. Derniers résultats (parties terminées des 3 derniers jours)
    var fil = (d.fil || []).filter(function (f) { return RES[f.resultat] && !sansAdversaire(f.adversaire) && self.filtre(f.joueur) && f.a && maintenant() - new Date(f.a).getTime() < 3 * 864e5; });
    if (fil.length) {
      h += '<section class="sd-bloc sd-bloc-fil"><h3 class="sd-titre">Derniers résultats</h3><ol class="sd-fil">';
      fil.slice(0, 8).forEach(function (f) {
        h += '<li class="sd-f-l">' + caseRes(f.resultat)
          + '<span class="sd-f-txt"><span class="sd-f-qui">' + prenomNom(f.joueur) + '</span> '
          + '<span class="sd-f-contre">' + ({ gagne: 'bat', perdu: 'perd contre', nulle: 'nulle contre' })[f.resultat] + ' ' + adversaire(f.adversaire) + '</span>'
          + '<span class="sd-f-ou">Ronde ' + esc(f.ronde) + ' · ' + esc(joliNom(f.tournoi)) + '</span></span>'
          + '<span class="sd-f-quand">' + esc(ilya(f.a)) + '</span>'
          + (f.lien ? '<a class="sd-f-lien" href="' + esc(f.lien) + '" target="_blank" rel="noopener" aria-label="Voir la partie sur le site du tournoi (nouvel onglet)">' + FLECHE + '</a>' : '')
          + '</li>';
      });
      h += '</ol></section>';
    }

    // 2. Prochainement
    if (aVenir.length) {
      aVenir.sort(function (a, b) { return (par[a][0].tournoi.dateDebut || par[a][0].tournoi.dateFin || '') < (par[b][0].tournoi.dateDebut || par[b][0].tournoi.dateFin || '') ? -1 : 1; });
      h += '<section class="sd-bloc"><h3 class="sd-titre">Prochainement</h3><ul class="sd-liste">';
      aVenir.forEach(function (r) {
        var eng = par[r], t = eng[0].tournoi;
        var plusieursJours = t.dateDebut && t.dateFin && t.dateDebut !== t.dateFin;
        var meta = [joliVille(t.ville), plusieursJours || !t.dateDebut ? periode(t) : ''].filter(Boolean).join(' · ');
        var dj = dansJours(t.dateDebut), quand = dj == null ? '' : dj <= 0 ? 'aujourd’hui' : dj === 1 ? 'demain' : 'dans ' + dj + ' jours';
        h += '<li class="sd-ligne"><div class="sd-ligne-fixe sd-ligne-avenir">' + (t.dateDebut ? dateCase(t.dateDebut) : '<span class="sd-date sd-date-vide" aria-hidden="true"></span>')
          + '<span class="sd-l-txt"><span class="sd-t-nom" title="' + esc(t.nomOriginal || t.nom) + '">' + esc(joliNom(t.nom)) + '</span>' + (meta ? '<span class="sd-t-meta">' + esc(meta) + '</span>' : '') + noms(eng) + '</span>'
          + '<span class="sd-quand' + (dj != null && dj <= 1 ? ' sd-quand-proche' : '') + '">' + esc(quand) + '</span></div></li>';
      });
      h += '</ul></section>';
    }

    // 3. Terminés : on ne déplie que ceux qui ont des résultats
    if (termines.length) {
      termines.sort(function (a, b) { return (par[a][0].tournoi.dateFin || '') < (par[b][0].tournoi.dateFin || '') ? 1 : -1; });
      var vus = this.tousTermines || this.q.trim() ? termines : termines.slice(0, TERMINES_MAX);
      h += '<section class="sd-bloc"><h3 class="sd-titre">Tournois terminés</h3><ul class="sd-liste">';
      var moisCourant = '';
      vus.forEach(function (r) {
        var dm = dateDe(par[r][0].tournoi.dateFin || par[r][0].tournoi.dateDebut || '2000-01-01');
        var mois = dm.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
        if (mois !== moisCourant) { moisCourant = mois; h += '<li class="sd-mois" aria-hidden="true">' + esc(cap(mois)) + '</li>'; }
        var eng = trierJoueurs(par[r]), t = eng[0].tournoi, ouvert = !!self.ouverts[r];
        var avecRes = eng.some(function (e) { return e.points != null; });
        var txt = '<span class="sd-l-txt"><span class="sd-t-nom" title="' + esc(t.nomOriginal || t.nom) + '">' + esc(joliNom(t.nom)) + '</span>' + (t.ville ? '<span class="sd-t-meta">' + esc(joliVille(t.ville)) + '</span>' : '') + '</span>';
        var dc = dateCase(t.dateFin || t.dateDebut || '2000-01-01');
        if (!avecRes) {
          h += '<li class="sd-ligne"><div class="sd-ligne-fixe">' + dc + txt + '<span class="sd-l-res">' + noms(eng) + liens(eng, true) + '</span><span></span></div></li>';
          return;
        }
        var m = eng[0];
        var autres = eng.length - 1;
        var resume = '<span class="sd-l-meil"><span class="sd-l-qui">' + prenomNom(m.joueur) + '</span>'
          + '<span class="sd-l-chiffres">' + esc(ptsMot(m.points) + (m.place && m.nbJoueurs ? ' · sur ' + m.nbJoueurs + ' joueurs' : '')) + '</span>'
          + (autres ? '<span class="sd-l-sur">et ' + autres + ' autre' + (autres > 1 ? 's' : '') + ' joueur' + (autres > 1 ? 's' : '') + ' du club</span>' : '') + '</span>';
        var place = (m.place ? '<span class="sd-place' + (m.place <= 3 ? ' sd-podium' : '') + '"><b>' + Math.round(m.place) + '</b><sup>' + (m.place === 1 ? 'er' : 'e') + '</sup></span>' : '<span class="sd-place sd-place-vide"></span>');
        var id = 'sd-t-' + String(r).replace(/[^a-z0-9]/gi, '');
        h += '<li class="sd-ligne' + (ouvert ? ' sd-ouvert' : '') + '"><button type="button" class="sd-ligne-b" data-ouvrir="' + esc(r) + '" aria-expanded="' + ouvert + '" aria-controls="' + id + '">'
          + dc + txt + '<span class="sd-l-res">' + resume + '</span>' + place + '<span class="sd-chev" aria-hidden="true"></span></button>';
        if (ouvert) h += '<div class="sd-detail" id="' + id + '"><ul class="sd-joueurs">' + eng.map(ligneJoueur).join('') + '</ul>' + liens(eng) + '</div>';
        h += '</li>';
      });
      h += '</ul>';
      if (vus.length < termines.length) h += '<button type="button" class="sd-plus" data-plus="1">Voir les ' + (termines.length - vus.length) + ' autres tournois terminés</button>';
      h += '</section>';
    }

    if (!ordre.length) h += '<div class="sd-vide"><p>Aucun joueur du club n’est en tournoi pour le moment.</p><p>Les tournois apparaissent ici dès qu’un Cannois s’y inscrit.</p></div>';
    this.corps.innerHTML = h;
    if (this.figee) { var fl = [].filter.call(this.corps.querySelectorAll(".sd-jl"), function (x) { return x.dataset.cle === self.figee; })[0]; if (fl) { fl.classList.add("sd-ouvert"); fl.setAttribute("aria-expanded", "true"); } else this.figee = null; }
  };

  function demarrer() {
    var els = document.querySelectorAll('[data-suivi]');
    for (var i = 0; i < els.length; i++) if (!els[i].suivi) els[i].suivi = new Suivi(els[i]);
  }
  window.SuiviTournoiDemarrer = demarrer;
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', demarrer); else demarrer();
})();
