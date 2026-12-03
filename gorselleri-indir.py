#!/usr/bin/env python3
"""Anı Apart Otel – fotoğrafları assets/images/ klasörüne indirir.
Kullanım:  python3 gorselleri-indir.py      (Windows: py gorselleri-indir.py)
Önceden indirilenler atlanır; tekrar çalıştırmak güvenlidir."""
import os, sys, urllib.request, urllib.parse

here = os.path.dirname(os.path.abspath(__file__))
dest = os.path.join(here, "assets", "images")
os.makedirs(dest, exist_ok=True)
rows = [l.rstrip("\n").split("\t") for l in open(os.path.join(here, "images.txt"), encoding="utf-8") if l.strip()]
ok = skipped = 0
failed = []
for i, (name, url) in enumerate(rows, 1):
    target = os.path.join(dest, name)
    if os.path.exists(target) and os.path.getsize(target) > 0:
        skipped += 1
        continue
    try:
        u = urllib.parse.quote(url, safe=":/%?=&")
        req = urllib.request.Request(u, headers={"User-Agent": "Mozilla/5.0"})
        with urllib.request.urlopen(req, timeout=30) as r, open(target, "wb") as f:
            f.write(r.read())
        ok += 1
        print("[%d/%d] %s" % (i, len(rows), name))
    except Exception as e:
        failed.append((name, url, str(e)))
        print("[%d/%d] HATA %s (%s)" % (i, len(rows), name, e))
print("\nİndirilen: %d, zaten vardı: %d, indirilemeyen: %d" % (ok, skipped, len(failed)))
for n, u, e in failed:
    print("  -", u)
sys.exit(1 if failed else 0)
