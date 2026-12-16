"""Checks the live-site carry-over against the local site (serve.bat must be running):
  1. pages answer 200 and none still states superseded facts (S$60 delivery, Kowa since 2024, placeholders)
  2. old hstmedical.com URLs 301 to the right place
  3. every migrated blog post answers at its live slug
  4. every internal link inside the migrated posts resolves (200, or 301 -> 200)
"""
import http.client
import json
import os
import re
import urllib.parse

HOST = "localhost:3974"
HERE = os.path.dirname(os.path.abspath(__file__))
fails = 0


def get(path):
    c = http.client.HTTPConnection(HOST, timeout=120)
    c.request("GET", urllib.parse.quote(path, safe="/?=&%#"), headers={"User-Agent": "Mozilla/5.0 Chrome/130"})
    r = c.getresponse()
    return r.status, r.getheader("Location") or "", r.read().decode("utf-8", "replace")


def check(ok, msg, quiet=False):
    global fails
    fails += 0 if ok else 1
    if not ok or not quiet:
        print(("PASS " if ok else "FAIL ") + msg)


STALE = ["S$60", "S$4.50", "since 2024", "Kowa Company, Ltd. since", "Made in Singapore under GMP", "To be confirmed",
         "Placeholder", "placeholder address", "to be supplied by the client"]
for path in ["/", "/where-to-buy/", "/about/", "/shipping/", "/blog/", "/shop/", "/store/rheuma-salve-balm/", "/contact/",
             "/privacy/", "/medical-disclaimer/", "/promos/", "/jobs/", "/resources/", "/resellers/", "/shop/pain-relief/",
             "/shop/kids/", "/shop/beauty-wellness/"]:
    st, _, body = get(path)
    check(st == 200, f"{path} -> {st}")
    text = re.sub(r"<script.*?</script>", "", body, flags=re.S)
    for bad in STALE:
        if bad in text:
            check(False, f"{path} still says {bad!r}")

REDIRECTS = {
    "/availability/": "/where-to-buy/", "/blog-results/": "/blog/", "/look-good-feel-young/": "/shop/beauty-wellness/",
    "/zoo-vite-vitamins-kids/": "/shop/kids/", "/privacy-policy/": "/privacy/", "/reseller/": "/resellers/", "/joinhst/": "/jobs/",
    "/store/rheuma-salve-pain-relief-balm-50g/": "/store/rheuma-salve-balm/",
    "/store/rheuma-salve-pain-relief-balm-50g-six-value-pack/": "/store/rheuma-salve-balm/",
    "/store/pure-medicinal-pearl-powder-twin-pack/": "/store/pearl-powder/",
    "/store/hst-medical-arthro-gard-single-pack-joint-health-supplement-%e9%aa%a8%e8%8a%82%e5%ba%b7%e5%85%88%e8%bf%9b%e9%85%8d%e6%96%b9/": "/store/arthro-gard/",
    "/store/2-in-1-sinus-clear/": "/store/sinus-clear-2-in-1/", "/store/shark-cartilage/": "/shop/bones-joints/",
    "/store/beauty-supplements/": "/shop/beauty-wellness/", "/store/pcny2025/": "/shop/", "/store-2/fish-oil-minigels/": "/store/fish-oil-minigels/",
    "/product/shou-wu-hair-plus/": "/store/shou-wu-hair-plus/", "/store/cardio-q-plus-e/": "/shop/heart-liver-vitality/",
}
for src, want in REDIRECTS.items():
    st, loc, _ = get(src)
    check(st == 301 and loc.rstrip("/").endswith(want.rstrip("/")), f"{src[:60]} -> {st} {loc.replace('http://' + HOST, '')}")

posts_file = os.path.join(HERE, "_import", "live", "blog", "posts.json")
if os.path.exists(posts_file):
    posts = json.load(open(posts_file, encoding="utf-8"))
    ok = 0
    for p in posts:
        st, _, _ = get("/" + urllib.parse.unquote(p["slug"]) + "/")
        check(st == 200, f"post /{p['slug']}/ -> {st}", quiet=True)
        ok += st == 200
    print(f"{'PASS' if ok == len(posts) else 'FAIL'} migrated posts answering: {ok}/{len(posts)}")
    links = set()
    for p in posts:
        for h in re.findall(r'href="https?://(?:www\.)?hstmedical\.com(/[^"#?]*)', p["content"]["rendered"]):
            if "/wp-content/" not in h:
                links.add(urllib.parse.unquote(h))
    bad = []
    for h in sorted(links):
        st, loc, _ = get(h)
        if st in (301, 302):
            st, _, _ = get(urllib.parse.urlparse(loc).path or "/")
        if st != 200:
            bad.append(f"{h} -> {st}")
    check(not bad, f"internal links in posts resolving: {len(links) - len(bad)}/{len(links)}" + ("".join("\n     " + b for b in bad)))
print("FAILURES:", fails)
