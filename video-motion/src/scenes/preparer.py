# Extrait les images de la scène FIJ : la salle pleine (réel Instagram) et la petite vignette
# (reprise dans la vidéo 60 s, son fichier d'origine étant perdu).
import cv2, numpy as np, os
H = os.path.dirname(os.path.abspath(__file__)); R = os.path.join(H, '../../assets')
for d in ('fij', 'inset'):
    os.makedirs(f'{H}/pages/{d}', exist_ok=True)
v = cv2.VideoCapture(f'{R}/reels/DVG6FU5CANn.mp4')
for i, n in enumerate(list(range(448, 503)) + list(range(588, 646))):
    v.set(cv2.CAP_PROP_POS_FRAMES, n)
    cv2.imwrite(f'{H}/pages/fij/{i:04d}.jpg', v.read()[1], [1, 94])
v = cv2.VideoCapture(f'{R}/uploads/cannes-echecs-motion-60s-v2.mp4')
q = np.float32([[956, 660], [1241, 640], [1265, 1040], [980, 1060]])
M = cv2.getPerspectiveTransform(q, np.float32([[0, 0], [570, 0], [570, 804], [0, 804]]))
for i in range(113):
    v.set(cv2.CAP_PROP_POS_FRAMES, 1181 + min(max(i, 26), 102))
    cv2.imwrite(f'{H}/pages/inset/{i:04d}.jpg', cv2.warpPerspective(v.read()[1], M, (570, 804), flags=cv2.INTER_CUBIC), [1, 94])
print('ok')
