import json, re, unicodedata
import numpy as np
from PIL import Image, ImageFilter, ImageDraw
from scipy import ndimage

S = 1200
BASE = 1010            # floor line (product bottom)
MAXW, MAXH = 840, 780  # product fits inside this box

def background():
    y, x = np.mgrid[0:S, 0:S]
    d = np.sqrt(((x - 600) / 760.0) ** 2 + ((y - 470) / 760.0) ** 2).clip(0, 1)
    c0 = np.array([248, 249, 244]); c1 = np.array([228, 231, 221])
    img = c0 * (1 - d[..., None] ** 1.6) + c1 * (d[..., None] ** 1.6)
    # slightly darker floor below the line, soft blend
    t = ((y - (BASE - 60)) / 260.0).clip(0, 1)[..., None]
    img = img * (1 - 0.05 * t)
    return Image.fromarray(img.astype('uint8'), 'RGB')

def clean(im):
    a = np.asarray(im)[..., 3]
    lab, n = ndimage.label(a > 24)
    if n > 1:
        sizes = ndimage.sum(np.ones_like(a), lab, range(1, n + 1))
        big = sizes.max()
        keep = [i + 1 for i, s in enumerate(sizes) if s >= big * 0.06]
        mask = np.isin(lab, keep)
        arr = np.asarray(im).copy(); arr[..., 3] = np.where(mask, arr[..., 3], 0)
        im = Image.fromarray(arr, 'RGBA')
    bb = Image.fromarray((np.asarray(im)[..., 3] > 24).astype('uint8') * 255).getbbox()
    return im.crop(bb)

def compose(src, out):
    im = clean(Image.open(src).convert('RGBA'))
    w, h = im.size
    k = min(MAXW / w, MAXH / h)
    im = im.resize((round(w * k), round(h * k)), Image.LANCZOS)
    w, h = im.size
    x, y = (S - w) // 2, BASE - h
    bg = background().convert('RGBA')
    # floor shadow: wide soft ellipse + tight contact shadow
    sh = Image.new('L', (S, S), 0); dr = ImageDraw.Draw(sh)
    dr.ellipse((S / 2 - w * 0.46, BASE - 18, S / 2 + w * 0.46, BASE + 26), fill=90)
    sh = sh.filter(ImageFilter.GaussianBlur(26))
    c = Image.new('L', (S, S), 0); dc = ImageDraw.Draw(c)
    # a contact shadow under every separate piece (jar and box each rest on the floor)
    al = np.asarray(im)[..., 3] > 60
    lab, n = ndimage.label(al)
    for sl in ndimage.find_objects(lab):
        if sl is None:
            continue
        ys, xs = sl
        cw = xs.stop - xs.start
        if cw < w * 0.08:
            continue
        cx, by = x + (xs.start + xs.stop) / 2, y + ys.stop
        dc.ellipse((cx - cw * 0.44, by - 6, cx + cw * 0.44, by + 8), fill=125)
    c = c.filter(ImageFilter.GaussianBlur(7))
    shadow = Image.fromarray(np.maximum(np.asarray(sh), np.asarray(c)), 'L')
    dark = Image.new('RGBA', (S, S), (20, 32, 24, 255)); dark.putalpha(shadow)
    bg.alpha_composite(dark)
    bg.alpha_composite(im, (x, y))
    bg.convert('RGB').save(out, quality=90, optimize=True, progressive=True)

def slug(t):
    t = t.replace('ı', 'i').replace('İ', 'I')
    t = unicodedata.normalize('NFKD', t).encode('ascii', 'ignore').decode()
    return re.sub(r'[^a-z0-9]+', '-', t.lower()).strip('-')[:80]

if __name__ == '__main__':
    items = json.load(open('items.json'))
    for p in items:
        name = 'bitkisel-reyonum-' + slug(p['name'].replace('’', ''))
        compose(f"cut/{p['id']}.png", f"final/{name}.jpg")
        p['file'] = f"final/{name}.jpg"
        print(p['id'], p['file'])
    json.dump(items, open('items.json', 'w'), ensure_ascii=False)
