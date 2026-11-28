#!/usr/bin/env python3
"""Upload (or replace) a plugin or theme zip on bitkiselreyonum.com through wp-admin.

  python3 tools/wp_upload.py --cookies cj.txt plugin dist/reyon-modern.zip
  python3 tools/wp_upload.py --cookies cj.txt theme dist/reyon-theme.zip

Uses a logged-in cookie jar. When the plugin/theme is already installed,
WordPress asks whether to replace it; the script follows the "replace" link.
"""
import argparse
import html
import re
import subprocess
import sys

SITE = 'https://bitkiselreyonum.com'


def curl(cookies, url, form=None):
    cmd = ['curl', '-sS', '-m', '300', '-b', cookies, '-c', cookies, url]
    for k, v in (form or []):
        cmd += ['-F', '%s=%s' % (k, v)]
    return subprocess.run(cmd, capture_output=True, check=True).stdout.decode('utf-8', 'replace')


def text(page):
    m = re.search(r'<div class="wrap">(.*?)<div class="clear">', page, re.S)
    t = re.sub(r'<script.*?</script>|<[^>]+>', ' ', m.group(1) if m else page[-4000:], flags=re.S)
    return re.sub(r'\s+', ' ', html.unescape(t)).strip()[:700]


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--cookies', required=True)
    ap.add_argument('kind', choices=['plugin', 'theme'])
    ap.add_argument('zip')
    a = ap.parse_args()
    form_url = SITE + ('/wp-admin/plugin-install.php?tab=upload' if a.kind == 'plugin' else '/wp-admin/theme-install.php?upload')
    page = curl(a.cookies, form_url)
    m = re.search(r'update\.php\?action=upload-%s.*?name="_wpnonce" value="([^"]+)"' % a.kind, page, re.S)
    if not m:
        sys.exit('No upload nonce (logged out?)')
    field = 'pluginzip' if a.kind == 'plugin' else 'themezip'
    res = curl(a.cookies, SITE + '/wp-admin/update.php?action=upload-' + a.kind,
               [('_wpnonce', m.group(1)), (field, '@' + a.zip), ('install-%s-submit' % a.kind, 'Şimdi kur')])
    over = re.search(r'href="([^"]*overwrite=update-%s[^"]*)"' % a.kind, res)
    if over:
        print('Already installed, replacing with the uploaded version...')
        url = html.unescape(over.group(1))
        res = curl(a.cookies, url if url.startswith('http') else SITE + '/wp-admin/' + url)
    print(text(res))
    act = re.findall(r'href="([^"]*action=activate[^"]*)"', res)
    if act:
        print('ACTIVATE:', html.unescape(act[0]))


if __name__ == '__main__':
    main()
