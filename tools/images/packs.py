import sys
import numpy as np
from PIL import Image, ImageEnhance
sys.path.insert(0, '.')
from compose import compose

def place(units, rows, lift_k=0.30, step_k=0.86):
    """rows: back to front, item count per row. Back rows are a bit smaller,
    higher and darker, and sit in the gaps of the row in front (staggered),
    so every item in the pack can be counted."""
    u = units[0]
    w, h = u.size
    scene_w = int(w * 5); scene_h = int(h * 2.4)
    canvas = Image.new('RGBA', (scene_w, scene_h), (0, 0, 0, 0))
    nrows = len(rows)
    front_step = int(w * step_k)
    for ri, n in enumerate(rows):
        depth = nrows - 1 - ri
        sc = 0.92 ** depth
        lift = int(h * lift_k * depth)
        step = int(front_step * (0.97 ** depth))
        rw = int(w * sc) + step * (n - 1)
        x0 = (scene_w - rw) // 2
        if depth and n == rows[-1]:
            x0 += step // 2 * (1 if depth % 2 else 0)
        for i in range(n):
            im = units[(ri + i) % len(units)].resize((int(w * sc), int(h * sc)), Image.LANCZOS)
            if depth:
                rgb = ImageEnhance.Brightness(im.convert('RGB')).enhance(0.93 ** depth)
                rgb.putalpha(im.split()[3]); im = rgb
            canvas.alpha_composite(im, (x0 + i * step, scene_h - int(h * sc) - lift))
    return canvas

def jar_pack(unit, n):
    rows = {2: [1, 1], 4: [2, 2], 6: [3, 3]}[n]
    if n == 2:
        # one back-left, one front-right, like the 3-pack's diagonal
        u = unit; w, h = u.size
        c = Image.new('RGBA', (int(w * 2.6), int(h * 1.6)), (0, 0, 0, 0))
        b = u.resize((int(w * .9), int(h * .9)), Image.LANCZOS)
        rgb = ImageEnhance.Brightness(b.convert('RGB')).enhance(0.9); rgb.putalpha(b.split()[3]); b = rgb
        c.alpha_composite(b, (int(w * 0.30), c.size[1] - b.size[1] - int(h * 0.16)))
        c.alpha_composite(u, (int(w * 1.05), c.size[1] - h))
        return c
    return place([unit], rows)

def boxed_pack(box, jar, n):
    rows = {2: [2], 4: [2, 2], 6: [3, 3]}[n]
    scene = place([box], rows, lift_k=0.34, step_k=0.92)
    # one jar in front so the shopper sees what is inside each box
    a = np.asarray(scene)[..., 3] > 30
    ys, xs = np.where(a)
    bw = box.size[0]
    j = jar.resize((int(jar.size[0] * 0.95), int(jar.size[1] * 0.95)), Image.LANCZOS)
    pad = int(j.size[1] * 0.25)
    big = Image.new('RGBA', (scene.size[0], scene.size[1] + pad), (0, 0, 0, 0))
    big.alpha_composite(scene, (0, 0))
    big.alpha_composite(j, (xs.min() - int(j.size[0] * 0.25), big.size[1] - j.size[1]))
    return big

if __name__ == '__main__':
    L = lambda f: Image.open('units/%s.png' % f).convert('RGBA')
    jobs = []
    for fam in ('max', 'plus', 'mor', 'red', 'mysem', 'mysemplus'):
        for n in (2, 4, 6):
            jobs.append((fam, n, jar_pack(L(fam), n)))
    for fam in ('max43', 'mor43', 'mysem43'):
        for n in (2, 4, 6):
            jobs.append((fam, n, boxed_pack(L(fam + '_box'), L(fam + '_jar'), n)))
    for fam, n, sc in jobs:
        raw = 'packs/%s-%d.png' % (fam, n)
        sc.save(raw)
        compose(raw, 'packs/%s-%d.jpg' % (fam, n))
        print(raw)
