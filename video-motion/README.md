# Vidéo motion Cannes Échecs

Projet de la vidéo de présentation du club. Hors site : rien ici n'est publié par GitHub Pages
(le site est déployé depuis `main`, et ce dossier vit sur une branche de travail).

- `assets/reels/` : reels Instagram du club (Albi, visite du club, entraînement).
- `assets/web/` : photos récupérées sur les sites du club, de la FFE et de la presse (`scripts/fetch_web.sh` les retélécharge).
- `assets/edf/` : portraits des joueurs en équipe de France, validés par Mathilde.
- `assets/uploads/` : vidéos et PDF envoyés par Mathilde (à renvoyer s'ils manquent).
- `src/` : animation HTML, script de rendu (Playwright + ffmpeg) et génération de la musique.

## Refaire la vidéo finale (56 s)
1. `python src/build_edf.py` puis `python src/scenes/preparer.py`
2. `node src/render_scene.js src/edf.html DOSSIER_EDF 169`, idem `src/scenes/elite.html` et `src/scenes/fij.html` (113 images chacune)
3. `python src/assembler.py DOSSIER_EDF DOSSIER_ELITE DOSSIER_FIJ cannes-echecs-motion-56s.mp4`

`pour-le-site/cannes-echecs-1-minute.mp4` = version légère pour le site. (`src/compose.sh` = ancien montage, remplacé.)
