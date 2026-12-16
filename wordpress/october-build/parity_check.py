"""Structural parity: compare the class names used inside <main> on each WP page with the prototype page."""
import collections, os, re, urllib.request

PROTO = r"G:\Shared drives\Marketing\00. Client Folder\28. HST Medical Website (prototype)"
PAGES = {"": "", "shop/": "shop", "shop/pain-relief/": "shop/pain-relief", "shop/cough-cold-flu/": "shop/cough-cold-flu", "shop/kids/": "shop/kids",
         "about/": "about", "brands/": "brands", "where-to-buy/": "where-to-buy", "resellers/": "resellers", "contact/": "contact",
         "privacy/": "privacy", "blog/": "blog", "balm-creme-liniment-or-patch/": "blog/balm-creme-liniment-or-patch"}


def classes(htmltext):
    m = re.search(r"<main.*?</main>", htmltext, re.S)
    c = collections.Counter()
    for attr in re.findall(r'class=["\']([^"\']+)["\']', m.group(0) if m else ""):
        for k in attr.split():
            c[k] += 1
    return c


bad = 0
for wp, proto in PAGES.items():
    a = classes(open(os.path.join(PROTO, proto, "index.html"), encoding="utf-8").read())
    b = classes(urllib.request.urlopen("http://localhost:3974/" + wp).read().decode("utf-8"))
    missing = {k: a[k] - b[k] for k in a if a[k] > b[k]}
    extra = {k: b[k] - a[k] for k in b if b[k] > a[k]}
    ok = not missing
    bad += not ok
    print(f"{'OK ' if ok else 'DIFF'} /{wp:40} missing={missing or '-'} extra={extra or '-'}")
print("pages with missing classes:", bad)
