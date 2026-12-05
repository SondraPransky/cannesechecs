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
  function prenomNom(n) {
    var s = String(n || '').trim();
    if (!s) return '';
    if (s.indexOf(',') > 0) {
      var p = s.split(',');
      return esc(p.slice(1).join(',').trim() + ' ' + p[0].trim());
    }
    var mots = s.split(/\s+/), nom = [];
    while (mots.length && !/[a-zà-ÿ]/.test(mots[0])) nom.push(mots.shift());
    if (!mots.length || !nom.length) return esc(s);
    return esc(mots.join(' ')) + ' <span class="sd-nom-f">' + esc(nom.join(' ')) + '</span>';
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
    if (!tout && m.replace(/[^A-ZÀ-Ý]/g, '').length < 5) return m;
    return m.toLowerCase().replace(/(^|[-'’.(])([a-zà-ÿ])/g, function (x, a, b) { return a + b.toUpperCase(); });
  }
  var MOIS_FR = 'janvier|février|fevrier|mars|avril|mai|juin|juillet|août|aout|septembre|octobre|novembre|décembre|decembre';
  function joliNom(n) {
    if (!n) return '';
    var s = String(n).trim();
    s = s.replace(/\s+\S*_\S*.*$/, '');
    s = s.replace(new RegExp('\\s+\\d{1,2}\\s+(' + MOIS_FR + ')\\s+\\d{2,4}\\b', 'i'), '');
    s = s.replace(/\s+([A-F])$/, ' – Tournoi $1');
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
  // Une case par ronde : 1 / ½ / 0, la ronde en cours en pointillé, les suivantes vides.
  function cases(e) {
    var rondes = (e.rondes || []).slice().sort(function (a, b) { return a.numero - b.numero; });
    var nb = Math.max(e.nbRondes || 0, rondes.length, e.partie ? e.partie.ronde : 0);
    if (!nb) return '';
    var par = {};
    rondes.forEach(function (r) { par[r.numero] = r; });
    var h = '<ol class="sd-cases" aria-label="Rondes">';
    for (var i = 1; i <= nb; i++) {
      var r = par[i];
      if (r) {
        var bye = !r.adversaire || !r.adversaire.nom;
        var titre = 'Ronde ' + i + ' : ' + (RES_LONG[r.resultat] || 'résultat inconnu') + (bye ? ' (exempt)' : ' contre ' + prenomNomTexte(r.adversaire.nom));
        h += '<li class="sd-case sd-r-' + esc(r.resultat || 'x') + '" title="' + esc(titre) + '"><span class="sd-vh">' + esc(titre) + '</span><span aria-hidden="true">' + (RES[r.resultat] || '?') + '</span></li>';
      } else if (e.partie && e.partie.ronde === i && !e.partie.resultat) {
        h += '<li class="sd-case sd-r-encours" title="Ronde ' + i + ' : en cours"><span class="sd-vh">Ronde ' + i + ' : ' + (e.partie.enCours ? 'en cours' : 'à jouer') + '</span></li>';
      } else {
        h += '<li class="sd-case sd-r-avenir" aria-hidden="true"></li>';
      }
    }
    return h + '</ol>';
  }

  function scoreBloc(e) {
    var joue = e.rondeJouee || (e.rondes || []).length;
    if (e.points == null) return '';
    return '<p class="sd-score" aria-label="' + esc(ptsMot(e.points) + ' sur ' + joue) + '"><b>' + pts(e.points) + '</b><span> / ' + joue + '</span></p>';
  }
  function placeTexte(e) {
    if (e.place == null) return '';
    return rang(e.place) + (e.nbJoueurs ? ' sur ' + e.nbJoueurs : '');
  }

  function partieEnCours(e) {
    var p = e.partie;
    if (!p || p.resultat) return '';
    var etat = p.enCours && !p.pasEncoreCommencee
      ? '<span class="sd-etat sd-etat-live">En cours</span>'
      : '<span class="sd-etat">À jouer</span>';
    if (!p.adversaire || !p.adversaire.nom) return '<p class="sd-partie">' + etat + ' <span>Ronde ' + esc(p.ronde) + ' : exempt</span></p>';
    return '<p class="sd-partie">' + etat + ' <span>Ronde ' + esc(p.ronde) + (p.echiquier ? ', table ' + esc(p.echiquier) : '')
      + ' : ' + couleurMot(p.couleur) + ' contre ' + adversaire(p.adversaire) + '</span></p>';
  }

  var RES_PASSE = { gagne: 'a gagné', nulle: 'a fait nulle', perdu: 'a perdu' };
  function dernierePartie(e) {
    if (e.statut !== 'en_cours' || (e.partie && !e.partie.resultat)) return '';
    var r = (e.rondes || []).slice().sort(function (a, b) { return b.numero - a.numero; })[0];
    if (!r) return '';
    var bye = !r.adversaire || !r.adversaire.nom;
    return '<p class="sd-partie"><span class="sd-etat">Ronde ' + esc(r.numero) + '</span> <span>'
      + (bye ? 'Exempt' : cap(RES_PASSE[r.resultat] || 'a joué') + ' ' + couleurMot(r.couleur) + ' contre ' + adversaire(r.adversaire))
      + '. Prochaine ronde pas encore appariée.</span></p>';
  }

  function ligneJoueur(e) {
    var det = [placeTexte(e), e.perf ? 'perf. ' + Math.round(e.perf) : ''].filter(Boolean).join(' · ');
    return '<li class="sd-joueur">'
      + '<div class="sd-j-id"><p class="sd-j-nom">' + prenomNom(e.joueur) + '</p>' + (det ? '<p class="sd-j-det">' + esc(det) + '</p>' : '') + '</div>'
      + scoreBloc(e)
      + '<div class="sd-j-cases">' + cases(e) + '</div>'
      + partieEnCours(e) + dernierePartie(e)
      + '</li>';
  }

  function liens(eng, court) {
    var l = (eng[0].liens || []).filter(function (x) { return x.cle === 'classement'; })[0]
      || (eng[0].liens || []).filter(function (x) { return x.cle === 'fiche' || x.cle === 'participants'; })[0];
    if (!l) return '';
    var site = eng[0].source === 'ffe' ? 'FFE' : 'chess-results';
    var txt = (court ? 'Résultats ' : 'Classement ') + site;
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
    var meta = [joliVille(t.ville), periode(t), rondeTxt].filter(Boolean);
    return '<' + niveau + ' class="sd-t-nom"' + (t.nomOriginal ? ' title="' + esc(t.nomOriginal) + '"' : '') + '>' + esc(joliNom(t.nom)) + '</' + niveau + '>'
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
    // « A, B et C » ; au-delà de 4 joueurs : « A, B, C et 5 autres »
    var noms = function (eng) {
      var n = eng.map(function (e) { return prenomNom(e.joueur); }), txt;
      if (n.length > 4) txt = n.slice(0, 3).join(', ') + ' et ' + (n.length - 3) + ' autres';
      else txt = n.length > 1 ? n.slice(0, -1).join(', ') + ' et ' + n[n.length - 1] : n[0];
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

    // 2. Prochainement
    if (aVenir.length) {
      aVenir.sort(function (a, b) { return (par[a][0].tournoi.dateDebut || par[a][0].tournoi.dateFin || '') < (par[b][0].tournoi.dateDebut || par[b][0].tournoi.dateFin || '') ? -1 : 1; });
      h += '<section class="sd-bloc"><h3 class="sd-titre">Prochainement</h3><ul class="sd-liste">';
      aVenir.forEach(function (r) {
        var eng = par[r], t = eng[0].tournoi;
        var plusieursJours = t.dateDebut && t.dateFin && t.dateDebut !== t.dateFin;
        var meta = [joliVille(t.ville), plusieursJours || !t.dateDebut ? periode(t) : ''].filter(Boolean).join(' · ');
        h += '<li class="sd-ligne"><div class="sd-ligne-fixe">' + (t.dateDebut ? dateCase(t.dateDebut) : '<span class="sd-date sd-date-vide" aria-hidden="true"></span>')
          + '<span class="sd-l-txt"><span class="sd-t-nom">' + esc(joliNom(t.nom)) + '</span>' + (meta ? '<span class="sd-t-meta">' + esc(meta) + '</span>' : '') + '</span>'
          + noms(eng) + '<span></span></div></li>';
      });
      h += '</ul></section>';
    }

    // 3. Terminés : on ne déplie que ceux qui ont des résultats
    if (termines.length) {
      termines.sort(function (a, b) { return (par[a][0].tournoi.dateFin || '') < (par[b][0].tournoi.dateFin || '') ? 1 : -1; });
      var vus = this.tousTermines || this.q.trim() ? termines : termines.slice(0, TERMINES_MAX);
      h += '<section class="sd-bloc"><h3 class="sd-titre">Tournois terminés</h3><ul class="sd-liste">';
      vus.forEach(function (r) {
        var eng = trierJoueurs(par[r]), t = eng[0].tournoi, ouvert = !!self.ouverts[r];
        var avecRes = eng.some(function (e) { return e.points != null; });
        var txt = '<span class="sd-l-txt"><span class="sd-t-nom">' + esc(joliNom(t.nom)) + '</span>' + (t.ville ? '<span class="sd-t-meta">' + esc(joliVille(t.ville)) + '</span>' : '') + '</span>';
        var dc = dateCase(t.dateFin || t.dateDebut || '2000-01-01');
        if (!avecRes) {
          h += '<li class="sd-ligne"><div class="sd-ligne-fixe">' + dc + txt + '<span class="sd-l-res">' + noms(eng) + liens(eng, true) + '</span><span></span></div></li>';
          return;
        }
        var m = eng[0];
        var meilleur = prenomNom(m.joueur) + ', <span class="sd-l-chiffres">' + esc([m.place != null ? rang(m.place) : '', ptsMot(m.points)].filter(Boolean).join(', ')) + '</span>';
        var autres = eng.length - 1;
        var resume = '<span>' + meilleur + (autres ? ' <span class="sd-l-sur">et ' + autres + ' autre' + (autres > 1 ? 's' : '') + ' joueur' + (autres > 1 ? 's' : '') + ' du club</span>' : '') + '</span>';
        var id = 'sd-t-' + String(r).replace(/[^a-z0-9]/gi, '');
        h += '<li class="sd-ligne' + (ouvert ? ' sd-ouvert' : '') + '"><button type="button" class="sd-ligne-b" data-ouvrir="' + esc(r) + '" aria-expanded="' + ouvert + '" aria-controls="' + id + '">'
          + dc + txt + '<span class="sd-l-res">' + resume + '</span><span class="sd-chev" aria-hidden="true"></span></button>';
        if (ouvert) h += '<div class="sd-detail" id="' + id + '"><ul class="sd-joueurs">' + eng.map(ligneJoueur).join('') + '</ul>' + liens(eng) + '</div>';
        h += '</li>';
      });
      h += '</ul>';
      if (vus.length < termines.length) h += '<button type="button" class="sd-plus" data-plus="1">Voir les ' + (termines.length - vus.length) + ' autres tournois terminés</button>';
      h += '</section>';
    }

    if (!ordre.length) h += '<div class="sd-vide"><p>Aucun joueur du club n’est en tournoi pour le moment.</p><p>Les tournois apparaissent ici dès qu’un Cannois s’y inscrit.</p></div>';
    this.corps.innerHTML = h;
  };

  function demarrer() {
    var els = document.querySelectorAll('[data-suivi]');
    for (var i = 0; i < els.length; i++) if (!els[i].suivi) els[i].suivi = new Suivi(els[i]);
  }
  window.SuiviTournoiDemarrer = demarrer;
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', demarrer); else demarrer();
})();
