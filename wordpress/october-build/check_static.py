"""Checks a static export: no localhost URLs left, and every local link / asset it references exists."""
import os
import re
import sys
import urllib.parse

ROOT = os.path.abspath(sys.argv[1])        # repo root (contains site/)
BASE = sys.argv[2].rstrip("/")             # /tn-preview-oct26
leftover, missing_assets, missing_pages, checked = [], {}, {}, 0
for dirpath, _, files in os.walk(ROOT):
    if ".git" in dirpath:
        continue
    for f in files:
        if not f.endswith((".html", ".css", ".js", ".json")):
            continue
        p = os.path.join(dirpath, f)
        t = open(p, encoding="utf-8", errors="replace").read()
        if "localhost:3974" in t:
            leftover.append(os.path.relpath(p, ROOT))
        if not f.endswith(".html"):
            continue
        refs = re.findall(r'(?:href|src|data-img)=["\'](%s/[^"\'#?]*)' % re.escape(BASE), t)
        refs += [u.split(" ")[0] for s in re.findall(r'srcset=["\']([^"\']+)', t) for u in [x.strip() for x in s.split(",")] if u.startswith(BASE)]
        for r in refs:
            checked += 1
            rel = urllib.parse.unquote(r[len(BASE):]).lstrip("/")
            target = os.path.join(ROOT, rel)
            if rel == "" or rel.endswith("/"):
                ok = os.path.exists(os.path.join(target, "index.html"))
                if not ok:
                    missing_pages.setdefault(r, os.path.relpath(p, ROOT))
            else:
                ok = os.path.exists(target) or os.path.exists(os.path.join(target, "index.html"))
                if not ok:
                    missing_assets.setdefault(r, os.path.relpath(p, ROOT))
print("references checked:", checked)
print("files still mentioning localhost:", len(leftover), leftover[:5])
print("missing pages:", len(missing_pages))
for k, v in list(missing_pages.items())[:15]:
    print("   ", k, "<-", v)
print("missing assets:", len(missing_assets))
for k, v in list(missing_assets.items())[:15]:
    print("   ", k, "<-", v)
