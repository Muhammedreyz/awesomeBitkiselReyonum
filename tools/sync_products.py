#!/usr/bin/env python3
"""Sync the Bitkisel Reyonum catalogue with data/catalog.json (prices, names and
photos taken from sidrabitkisel.net) through the WooCommerce REST API.

Auth: a logged-in wp-admin cookie jar plus a REST nonce (see tools/README.md).

  python3 tools/sync_products.py --cookies cj.txt --nonce NONCE [--apply] [--images]

Without --apply it only prints what would change.
"""
import argparse
import json
import os
import subprocess
import sys

SITE = 'https://bitkiselreyonum.com'
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))


def api(args, method, path, body=None, timeout=300):
    cmd = ['curl', '-sS', '-m', str(timeout), '-b', args.cookies, '-H', 'X-WP-Nonce: ' + args.nonce,
           '-X', method, SITE + '/wp-json/' + path]
    if body is not None:
        cmd += ['-H', 'Content-Type: application/json', '--data-binary', '@-']
    out = subprocess.run(cmd, input=json.dumps(body).encode() if body is not None else None,
                         capture_output=True, check=True).stdout
    try:
        return json.loads(out)
    except ValueError:
        sys.exit('Bad response for %s %s: %s' % (method, path, out[:400]))


def meta(row):
    return [
        {'key': '_sm_family', 'value': row['family']},
        {'key': '_sm_pack', 'value': str(row['pack'])},
        {'key': '_sm_addon_only', 'value': 'yes' if row['addon_only'] else 'no'},
    ]


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--cookies', required=True)
    ap.add_argument('--nonce', required=True)
    ap.add_argument('--apply', action='store_true')
    ap.add_argument('--images', action='store_true', help='replace product photos with the Sidra ones')
    ap.add_argument('--only', help='comma-separated families:packs, e.g. maxstick:10,redstick:10')
    ap.add_argument('--no-retire', action='store_true')
    args = ap.parse_args()

    cat = json.load(open(os.path.join(ROOT, 'data', 'catalog.json')))
    only = set(args.only.split(',')) if args.only else None
    for row in cat['products']:
        if only and '%s:%d' % (row['family'], row['pack']) not in only:
            continue
        body = {
            'name': row['name'],
            'regular_price': '%g' % row['regular_price'],
            'sale_price': '%g' % row['sale_price'] if row['sale_price'] else '',
            'meta_data': meta(row),
            'catalog_visibility': 'hidden' if row['addon_only'] else 'visible',
            'stock_status': 'instock',
            'status': 'publish',
        }
        if row['slug']:
            body['slug'] = row['slug']
        if args.images or not row['br_id']:
            # The server cannot read WebP (GD without WebP), so those photos are skipped.
            body['images'] = [{'src': u} for u in row['images'] if not u.lower().endswith('.webp')]
        if row['br_id']:
            cur = api(args, 'GET', 'wc/v3/products/%d' % row['br_id'])
            diff = {k: (cur.get(k), v) for k, v in body.items() if k not in ('meta_data', 'images') and str(cur.get(k)) != str(v)}
            print('#%d %s\n   %s' % (row['br_id'], row['name'], diff or 'no field change'))
            if args.apply:
                res = api(args, 'PUT', 'wc/v3/products/%d' % row['br_id'], body)
                print('   -> saved' if res.get('id') else '   -> ERROR %s' % res)
        else:
            body.update({'type': 'simple', 'short_description': row.get('short', ''), 'description': row.get('description', '')})
            print('NEW %s (%s)' % (row['name'], row['slug']))
            if args.apply:
                res = api(args, 'POST', 'wc/v3/products', body)
                print('   -> #%s %s' % (res.get('id'), res.get('permalink')) if res.get('id') else '   -> ERROR %s' % res)
                if res.get('id'):
                    row['br_id'] = res['id']
    for old_id in ({} if args.no_retire or only else cat.get('retire', {})):
        print('RETIRE #%s (draft; its URL redirects to #%s)' % (old_id, cat['retire'][old_id]))
        if args.apply:
            api(args, 'PUT', 'wc/v3/products/%s' % old_id, {'status': 'draft'})
    if args.apply:
        json.dump(cat, open(os.path.join(ROOT, 'data', 'catalog.json'), 'w'), ensure_ascii=False, indent=1)


if __name__ == '__main__':
    main()
