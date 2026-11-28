import numpy as np
from PIL import Image
from scipy import ndimage

def bbox_crop(im, thr=24):
    a = np.asarray(im)[..., 3] > thr
    return im.crop(Image.fromarray(a.astype('uint8') * 255).getbbox())

def components(im, thr=60):
    a = np.asarray(im)[..., 3] > thr
    lab, n = ndimage.label(a)
    out = []
    for i, sl in enumerate(ndimage.find_objects(lab), 1):
        if sl is None: continue
        ys, xs = sl
        if (ys.stop - ys.start) * (xs.stop - xs.start) < a.size * 0.01: continue
        arr = np.asarray(im).copy(); arr[..., 3] = np.where(lab == i, arr[..., 3], 0)
        out.append((xs.start, bbox_crop(Image.fromarray(arr, 'RGBA'))))
    return [c for _, c in sorted(out, key=lambda t: t[0])]

def largest(im):
    return max(components(im), key=lambda c: c.size[0] * c.size[1])

def front_jar(pack, template):
    """Front-centre jar of a pack photo, cleaned with the jar silhouette of a single jar."""
    a = np.asarray(pack)[..., 3] > 60
    h, w = a.shape
    ys = np.where(a.any(axis=1))[0]; bottom = ys.max()
    # the jar's width from its base rows (only the front jar reaches the bottom)
    base = a[bottom - int(h * 0.06):bottom - int(h * 0.02)]
    cols = np.where(base.any(axis=0))[0]
    x0, x1 = cols.min(), cols.max()
    tw, th = template.size
    jw = x1 - x0; jh = int(round(jw * th / tw))
    y0 = bottom - jh
    crop = pack.crop((x0, y0, x1, bottom))
    mask = template.split()[3].resize(crop.size, Image.LANCZOS)
    arr = np.asarray(crop).copy()
    arr[..., 3] = np.minimum(arr[..., 3], np.asarray(mask))
    return bbox_crop(Image.fromarray(arr, 'RGBA'))

if __name__ == '__main__':
    load = lambda f: Image.open(f).convert('RGBA')
    tmpl = largest(load('cut/jar_max.png'))
    tmpl.save('units/max.png')
    largest(load('cut/jar_red.png')).save('units/red.png')
    front_jar(load('cut/1517.png'), tmpl).save('units/mor.png')
    front_jar(load('cut/1547.png'), tmpl).save('units/mysem.png')
    largest(load('cut/1174.png')).save('units/plus.png')
    largest(load('cut/2088.png')).save('units/mysemplus.png')
    for f, k in (('790', 'max43'), ('1354', 'mor43'), ('788', 'mysem43')):
        parts = components(load('cut/%s.png' % f))
        jar = min(parts, key=lambda c: c.size[0] * c.size[1]); box = max(parts, key=lambda c: c.size[0] * c.size[1])
        jar.save('units/%s_jar.png' % k); box.save('units/%s_box.png' % k)
        print(k, 'parts', len(parts), jar.size, box.size)
