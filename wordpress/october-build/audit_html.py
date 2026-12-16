"""RFP audit, server-rendered HTML: headings (H1-H4 order), images (dims/lazy/alt), landmarks, JS-free content, head bloat."""
import re, urllib.request

BASE = "http://localhost:3974"
PAGES = ["/", "/shop/", "/shop/pain-relief/", "/shop/cough-cold-flu/", "/shop/kids/", "/about/", "/brands/", "/where-to-buy/",
         "/resellers/", "/contact/", "/privacy/", "/blog/", "/balm-creme-liniment-or-patch/", "/nope/"]
tot = {"skip": 0, "h1": 0, "nodim": 0, "noalt": 0}
for u in PAGES:
    try:
        h = urllib.request.urlopen(BASE + u).read().decode("utf-8")
    except urllib.error.HTTPError as e:
        h = e.read().decode("utf-8")
    body = re.sub(r"<script.*?</script>", "", h, flags=re.S)
    levels = [int(x) for x in re.findall(r"<h([1-6])[\s>]", body)]
    skips = [f"h{a}->h{b}" for a, b in zip(levels, levels[1:]) if b > a + 1]
    h1 = levels.count(1)
    imgs = re.findall(r"<img\b[^>]*>", body)
    nodim = [i for i in imgs if not (re.search(r"\swidth=", i) and re.search(r"\sheight=", i))]
    noalt = [i for i in imgs if not re.search(r"\salt=", i)]
    eager = [i for i in imgs if "loading=" not in i and "fetchpriority" not in i]
    marks = [m for m in ("<header", "<nav", "<main", "<footer", "<article", "<section") if m in body]
    text = re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", re.search(r"<main.*?</main>", body, re.S).group(0))).strip()
    ld = re.findall(r'"@type":"(\w+)"', h)
    print(f"{u:34} h1={h1} skips={skips or '-'} imgs={len(imgs)} nodim={len(nodim)} noalt={len(noalt)} not-lazy={len(eager)} "
          f"words={len(text.split())} ld={sorted(set(ld)) or '-'}")
    tot["skip"] += len(skips); tot["h1"] += h1 != 1; tot["nodim"] += len(nodim); tot["noalt"] += len(noalt)
    if u == "/":
        print("   landmarks:", marks)
        print("   head: scripts=%d styles=%d bytes=%d" % (len(re.findall(r"<script", re.search(r"<head>.*?</head>", h, re.S).group(0))),
                                                         len(re.findall(r"rel=['\"]stylesheet", h)), len(h.encode())))
        print("   leftovers:", [k for k in ("wp-block-library", "global-styles", "generate-style", "emoji", "jquery", "ec_", "wpeasycart") if k in h])
print("TOTAL", tot)
