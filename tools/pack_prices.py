#!/usr/bin/env python3
"""Pack price ladder for Bitkisel Reyonum (1 / 2 / 4 / 6).

Rule: per-unit discount vs the single price - 2-pack ~5%, 4-pack ~12%, 6-pack
~16.5% - rounded to a shop price (…49 / …99 above 500 TL, …9 below). The
crossed-out price is always the real cost of the same number of singles, so the
saving shown is true. 4-packs are checked against the free-shipping threshold.
"""
import json, math, sys

FREE = 1000
DISC = {2: 0.05, 4: 0.12, 6: 0.165}
SINGLE = {  # family: single price (TL)
    'max': 599, 'plus': 899, 'mysemplus': 899, 'mor': 349, 'red': 349, 'mysem': 349,
    'max43': 239, 'mor43': 99, 'mysem43': 99,
}

def nice(v):
    if v >= 500:
        # nearest …49 or …99
        c = [math.floor(v / 50) * 50 - 1, math.floor(v / 50) * 50 + 49]
    else:
        c = [math.floor(v / 10) * 10 - 1, math.floor(v / 10) * 10 + 9]
    return min(c, key=lambda x: abs(x - v))

def ladder(fam):
    u = SINGLE[fam]
    out = {1: u}
    for n, d in DISC.items():
        out[n] = nice(u * n * (1 - d))
    return out

if __name__ == '__main__':
    res = {f: ladder(f) for f in SINGLE}
    if '--json' in sys.argv:
        print(json.dumps(res)); sys.exit()
    for f, l in res.items():
        u = SINGLE[f]
        row = []
        for n, p in l.items():
            row.append(f"{n}'li {p:>5} (adet {p/n:6.1f}, %{(1-p/(u*n))*100:4.1f}{', KB' if p >= FREE else ''})")
        print(f"{f:10} " + ' | '.join(row))
