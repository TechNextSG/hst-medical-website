"""Saves the live hstmedical.com pages not yet carried over (legal, contact, reseller, jobs, resources, promos,
range landing pages) to _import/live/pages/<slug>.json for import_live_pages.py."""
import json
import os
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130 Safari/537.36"}
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "live", "pages")
os.makedirs(OUT, exist_ok=True)
SLUGS = ["privacy-policy", "medical-disclaimer", "contact", "reseller", "joinhst", "resources", "promos",
         "pain-relief", "look-good-feel-young", "zoo-vite-vitamins-kids"]
for slug in SLUGS:
    url = "https://hstmedical.com/wp-json/wp/v2/pages?slug=%s&_fields=id,slug,title,content,excerpt,modified" % slug
    with urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=120) as r:
        p = json.load(r)[0]
    json.dump(p, open(os.path.join(OUT, slug + ".json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
    c = p["content"]["rendered"]
    text = re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", c)).strip()
    print("%-24s words=%-5d imgs=%-3d iframes=%d elementor=%s modified=%s" % (slug, len(text.split()), c.count("<img"), c.count("<iframe"), "elementor" in c, p["modified"][:10]))
