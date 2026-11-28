#!/usr/bin/env python3
"""Move every 240 g and 43 g line to 1 / 2 / 4 / 6 packs (prices from pack_prices.py).

- 3-packs become 4-packs (same product, so reviews, sales and the URL history stay;
  WordPress redirects the old slug).
- Existing 6-packs get the new price.
- Missing 2 / 4 / 6 packs are created.
Pack photos come from /home/user/imgwork/packs (studio composites).

  python3 tools/pack_restructure.py --cookies cj.txt --nonce N [--apply]
"""
import argparse, json, os, re, subprocess, sys, unicodedata

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from pack_prices import ladder, SINGLE  # noqa: E402

SITE = 'https://bitkiselreyonum.com/wp-json'
IMG = '/home/user/imgwork/packs'
SFX = {2: 'li', 4: 'lü', 6: 'lı'}
SFX_ASCII = {2: 'li', 4: 'lu', 6: 'li'}
LINES = {  # family: (single id, base name)
    'max': (789, 'Sidra Maximum Power Bitkisel Karışımlı Macun 240 g'),
    'plus': (1174, 'Sidra Maximum Power Plus Bitkisel Karışımlı Macun 240 g'),
    'mor': (784, 'Sidra Bitkisel Karışımlı Macun (Mor) 240 g'),
    'red': (2114, 'Sidra Bitkisel Karışımlı Macun (Red) 240 g'),
    'mysem': (1355, 'Mysem Life Bitkisel Karışımlı Macun 240 g'),
    'mysemplus': (2088, 'Mysem Life Plus+ Bitkisel Karışımlı Macun 240 g'),
    'max43': (790, 'Sidra Maximum Power Bitkisel Karışımlı Macun 43 g'),
    'mor43': (1354, 'Sidra Bitkisel Karışımlı Macun 43 g'),
    'mysem43': (788, 'Mysem Life Bitkisel Karışımlı Macun 43 g'),
}
EXISTING = {  # (family, pack) -> product id; 3-packs are turned into 4-packs
    ('max', 4): 1554, ('max', 6): 1560,
    ('plus', 4): 1532, ('plus', 6): 1538,
    ('mor', 4): 1517, ('mor', 6): 1524,
    ('red', 4): 1526,
    ('mysem', 4): 1547,
}
KEEP_PHOTO = {('max', 6), ('plus', 6), ('mor', 6)}  # the shop's own 6-pack designs stay


def slugify(t):
    t = t.replace('ı', 'i').replace('İ', 'I').replace('’', '').replace("'", '')
    t = unicodedata.normalize('NFKD', t).encode('ascii', 'ignore').decode()
    return re.sub(r'[^a-z0-9]+', '-', t.lower()).strip('-')


class Api:
    def __init__(self, cookies, nonce):
        self.c, self.n = cookies, nonce

    def call(self, method, path, body=None, extra=None):
        cmd = ['curl', '-sS', '-m', '300', '-b', self.c, '-H', 'X-WP-Nonce: ' + self.n, '-X', method, SITE + path]
        if extra:
            cmd += extra
        if body is not None:
            cmd += ['-H', 'Content-Type: application/json', '--data-binary', json.dumps(body)]
        out = subprocess.run(cmd, capture_output=True).stdout
        try:
            return json.loads(out)
        except ValueError:
            sys.exit('Bad response %s %s: %s' % (method, path, out[:300]))


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--cookies', required=True)
    ap.add_argument('--nonce', required=True)
    ap.add_argument('--apply', action='store_true')
    a = ap.parse_args()
    api = Api(a.cookies, a.nonce)
    state_f = os.path.join(IMG, 'state.json')
    state = json.load(open(state_f)) if os.path.exists(state_f) else {}

    for fam, (single_id, base) in LINES.items():
        prices = ladder(fam)
        single = api.call('GET', '/wc/v3/products/%d' % single_id)
        info_imgs = [{'id': i['id']} for i in single.get('images', [])[1:]]  # labels / lifestyle shots
        for n in (2, 4, 6):
            key = '%s-%d' % (fam, n)
            name = '%s – %d\'%s Paket' % (base, n, SFX[n])
            body = {
                'name': name,
                'regular_price': str(SINGLE[fam] * n),
                'sale_price': str(prices[n]),
                'status': 'publish',
                'catalog_visibility': 'visible',
                'stock_status': 'instock',
                'meta_data': [{'key': '_sm_family', 'value': fam}, {'key': '_sm_pack', 'value': str(n)}, {'key': '_sm_addon_only', 'value': 'no'}],
            }
            pid = EXISTING.get((fam, n)) or state.get(key, {}).get('id')
            if (fam, n) not in KEEP_PHOTO:
                if a.apply and not state.get(key, {}).get('media'):
                    fn = 'bitkisel-reyonum-%s.jpg' % slugify(name)
                    m = api.call('POST', '/wp/v2/media', extra=['-H', 'Content-Disposition: attachment; filename="%s"' % fn, '-H', 'Content-Type: image/jpeg', '--data-binary', '@%s/%s.jpg' % (IMG, key)])
                    api.call('POST', '/wp/v2/media/%d' % m['id'], {'alt_text': name, 'title': name})
                    state.setdefault(key, {})['media'] = m['id']
                if state.get(key, {}).get('media'):
                    body['images'] = [{'id': state[key]['media']}] + info_imgs
            if pid:
                cur = api.call('GET', '/wc/v3/products/%d' % pid)
                if cur.get('meta_data') is not None and n == 4 and fam in ('max', 'plus', 'mor', 'red', 'mysem'):
                    body['slug'] = slugify(name)  # 3-pack address → 4-pack address
                print('UPDATE #%d %s  %s → %s' % (pid, key, cur.get('price'), prices[n]))
                if a.apply:
                    r = api.call('PUT', '/wc/v3/products/%d' % pid, body)
                    print('   ', 'ok' if r.get('id') else r)
            else:
                body.update({'type': 'simple', 'slug': slugify(name)})
                print('NEW  %s  %s  (%s)' % (key, prices[n], name))
                if a.apply:
                    r = api.call('POST', '/wc/v3/products', body)
                    if r.get('id'):
                        state.setdefault(key, {})['id'] = r['id']
                        print('    #%d %s' % (r['id'], r.get('permalink')))
                    else:
                        print('    ERROR', r)
            if a.apply:
                json.dump(state, open(state_f, 'w'), indent=1)


if __name__ == '__main__':
    main()
