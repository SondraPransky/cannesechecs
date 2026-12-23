# Assemble la vidéo finale (56 s) à partir de la vidéo 60 s + scènes refaites.
#   python assembler.py dossier_edf dossier_elite dossier_fij sortie.mp4 [début fin]   (début/fin : images, pour un extrait muet)
# - titres dorés redessinés (l'ombre les ternissait), compteur « / 72 » effacé,
#   titre « Un club au cœur de Cannes » réduit, son ramené à un niveau normal.
import cv2, numpy as np, json, os, subprocess, sys
from PIL import Image, ImageDraw, ImageFont
from fontTools.ttLib import TTFont

H = os.path.dirname(os.path.abspath(__file__))
SRC = f'{H}/../assets/uploads/cannes-echecs-motion-60s-v2.mp4'
EDF, ELITE, FIJ, OUT = sys.argv[1:5]
A, Z = (int(sys.argv[5]), int(sys.argv[6])) if len(sys.argv) > 6 else (0, 1688)
f = TTFont(f'{H}/fonts/f3.woff2'); f.flavor = None
TTF = os.path.join(EDF, f'montserrat-{os.getpid()}.ttf'); f.save(TTF)


def glyphe(txt, taille=300):
    ft = ImageFont.truetype(TTF, taille); ft.set_variation_by_axes([900])
    x = ft.getbbox(txt); im = Image.new('L', (x[2] - x[0], x[3] - x[1]))
    ImageDraw.Draw(im).text((-x[0], -x[1]), txt, font=ft, fill=255)
    return np.array(im)


def degrade(y0, y1):
    """Dégradé doré (BGR) vertical sur toute la hauteur de l'image."""
    y = np.clip((np.arange(1080) - y0) / (y1 - y0), 0, 1)
    pts = np.array([[178, 228, 243], [129, 195, 220], [92, 165, 194]], np.float32)
    return np.stack([np.interp(y, [0, .5, 1], pts[:, c]) for c in range(3)], 1)[:, None, :].astype(np.float32)


def calque(txt, box):
    x, y, w, h = box; g = glyphe(txt)
    M = np.float32([[w / g.shape[1], 0, x], [0, h / g.shape[0], y]])
    small = cv2.resize(g, (int(round(w)), int(round(h))), interpolation=cv2.INTER_AREA)
    M = np.float32([[w / small.shape[1], 0, x], [0, h / small.shape[0], y]])
    m = cv2.warpAffine(small, M, (1920, 1080), flags=cv2.INTER_LINEAR).astype(np.float32) / 255
    omb = cv2.GaussianBlur(m, (0, 0), 9) * .75
    return m[..., None], np.clip(omb, 0, 1)[..., None], degrade(y, y + h)


BOX = json.load(open(f'{H}/scenes/titres_dores.json'))
# titre : (texte, image où il est posé, première image de la scène suivante)
DORES = {'ambitieux': ('AMBITIEUX.', 294, 338), 'recordman': ('RECORDMAN', 503, 675),
         'jeunes': ('CHEZ LES JEUNES', 599, 675), 'defrance': ('DE FRANCE', 981, 1070),
         'tous': ('POUR TOUS', 1312, 1407), 'champion': ('CHAMPION,', 1451, 1520)}
CAL = {k: calque(v[0], BOX[k]) for k, v in DORES.items()}
NAVY = np.array([72, 32, 21], np.float32)   # #152048

# --- scène « Un club au cœur de Cannes » : bandeau bas + titre plus petit
C0, C1 = 1182, 1295
by = np.arange(1080, dtype=np.float32)
bande = np.interp(by, [690, 850, 1080], [0, 1, 1])[:, None, None]
g1, g2 = glyphe('UN CLUB AU'), glyphe('CŒUR DE CANNES')
k = 72 / glyphe('N').shape[0]
w1, w2, esp = g1.shape[1] * k, g2.shape[1] * k, 26
x0 = (1920 - w1 - w2 - esp) / 2
b1 = (x0, 893, w1, g1.shape[0] * k); b2 = (x0 + w1 + esp, 893, w2, g2.shape[0] * k)
t1, t2 = calque('UN CLUB AU', b1), calque('CŒUR DE CANNES', b2)
cadre = np.zeros((1080, 1920, 1), np.float32); cv2.rectangle(cadre, (29, 29), (1890, 1050), 1, 2)


def pose(im, c, a, blanc=False):
    m, o, d = c
    im = im * (1 - o * a * (1 - m)) + NAVY * .7 * (o * a * (1 - m))
    return im * (1 - m * a) + (np.float32([255, 255, 255]) if blanc else d) * (m * a)


def sortie(n, fin):
    return {2: .55, 1: .12}.get(fin - n, 1 if n < fin else 0)


def compteur(im, sombre):
    y0, y1, x0, x1 = 945, 1006, 1618, 1840
    z = im[y0:y1, x0:x1].copy(); b, g, r = [z[..., i].astype(int) for i in range(3)]
    m = ((r > (75 if sombre else 120)) & (g > (70 if sombre else 105)) & (r - b > (0 if sombre else 22))).astype(np.uint8)
    m[:8] = 0; m[-8:] = 0
    m = cv2.dilate(m, np.ones((9, 9), np.uint8))
    im[y0:y1, x0:x1] = cv2.inpaint(z, m, 5, cv2.INPAINT_TELEA)
    return im


def image(n, base):
    if 675 <= n < 844: return cv2.imread(f'{EDF}/{n-675:04d}.jpg')
    if 844 <= n < 957: return cv2.imread(f'{ELITE}/{n-844:04d}.jpg')
    if 1070 <= n < 1182: return cv2.imread(f'{FIJ}/{n-1069:04d}.jpg')
    im = base
    if 450 <= n < 675: im = compteur(im, n == 674)
    im = im.astype(np.float32)
    for key, (_, a0, a1) in DORES.items():
        a = np.clip((n - a0) / 5, 0, 1) * sortie(n, a1)
        if a > 0: im = pose(im, CAL[key], a)
    if C0 <= n < C1:
        t = (n - C0) / 30
        ecl = .62 * max(0, 1 - t / .42); fin = 1 - sortie(n, C1)
        fond = NAVY * .8 * (1 - ecl) + 255 * ecl
        fond = fond * (1 - .45 * cadre) + np.float32([106, 176, 201]) * (.45 * cadre)
        im = im * (1 - bande) + fond * bande
        for c, dt, bl in ((t1, .3, True), (t2, .42, False)):
            a = np.clip((t - dt) / .22, 0, 1) * (1 - fin)
            if a > 0: im = pose(im, c, a, bl)
    return np.clip(im, 0, 255).astype(np.uint8)


v = cv2.VideoCapture(SRC)
cmd = ['ffmpeg', '-y', '-loglevel', 'error', '-f', 'rawvideo', '-pix_fmt', 'bgr24', '-s', '1920x1080', '-r', '30', '-i', '-']
if (A, Z) == (0, 1688):
    cmd += ['-i', SRC, '-filter_complex',
            '[1:a]atrim=0:28.125,asetpts=PTS-STARTPTS[x];[1:a]atrim=start=31.875,asetpts=PTS-STARTPTS[y];'
            '[x][y]concat=n=2:v=0:a=1,volume=-2.2dB,aresample=176400,'
            'alimiter=limit=0.80:attack=2:release=60:level=false:latency=1,aresample=44100[a]', '-map', '0:v', '-map', '[a]',
            '-c:a', 'aac', '-b:a', '256k']
cmd += ['-vf', 'scale=out_color_matrix=bt709:out_range=tv,format=yuv420p', '-colorspace', 'bt709', '-color_primaries', 'bt709',
        '-color_trc', 'bt709', '-color_range', 'tv', '-c:v', 'libx264', '-crf', '20', '-preset', 'medium', '-movflags', '+faststart', OUT]
p = subprocess.Popen(cmd, stdin=subprocess.PIPE)
pos = -1
for n in range(A, Z):
    s = n if n < 844 else n + 112
    base = None
    if not (675 <= n < 957 or 1070 <= n < 1182):
        if s != pos + 1: v.set(cv2.CAP_PROP_POS_FRAMES, s)
        ok, base = v.read(); pos = s
        if not ok: raise SystemExit(f'image {s} illisible')
    p.stdin.write(image(n, base).tobytes())
p.stdin.close(); sys.exit(p.wait())
