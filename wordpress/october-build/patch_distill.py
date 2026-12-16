"""Distill pass (2026-10-03, user: "too cluttered, remove some line borders, make it more clean; all images on white").
Removes decorative borders/wells, puts every product image on white, softens card buttons. Fails loudly on any miss."""
import sys

THEME = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical"


def patch(path, edits):
    s = open(path, encoding="utf-8").read()
    for old, new in edits:
        if new and new in s and old not in s:
            continue
        if s.count(old) != 1:
            sys.exit(f"{path.split(chr(92))[-1]}: expected 1 match, got {s.count(old)}: {old[:100]!r}")
        s = s.replace(old, new)
    open(path, "w", encoding="utf-8", newline="\n").write(s)
    print("patched", path.split("\\")[-1], len(edits), "edits")


patch(THEME + r"\style.css", [
    # header: one hairline (under the category bar), not three
    (".masthead { position: sticky; top: 0; z-index: 50; background: var(--bg); border-bottom: 1px solid var(--line); }",
     ".masthead { position: sticky; top: 0; z-index: 50; background: var(--bg); }"),
    ("\t.catbar, .catbar.open { display: block; max-height: none; overflow: visible; }",
     "\t.catbar, .catbar.open { display: block; max-height: none; overflow: visible; border-top: 0; border-bottom: 1px solid var(--line); }"),
    # banner: images on white
    (".banner-side img { order: -1; width: 64px; aspect-ratio: 1; object-fit: contain; mix-blend-mode: multiply; }",
     ".banner-side img { order: -1; width: 64px; aspect-ratio: 1; object-fit: contain; background: #fff; border-radius: var(--r-s); padding: 6px; }"),
    # category strip: packshots on white, no grey discs
    (".catstrip-img { display: grid; place-items: center; width: 84px; height: 84px; border-radius: 50%; background: var(--well); padding: 14px; transition: background var(--t); }",
     ".catstrip-img { display: grid; place-items: center; width: 84px; height: 84px; background: #fff; padding: 4px; transition: transform var(--t) var(--ease); }"),
    (".catstrip-img img { width: 100%; height: 100%; object-fit: contain; mix-blend-mode: multiply; }",
     ".catstrip-img img { width: 100%; height: 100%; object-fit: contain; }"),
    (".catstrip a:hover .catstrip-img { background: var(--blue-tint); }", ".catstrip a:hover .catstrip-img { transform: translateY(-2px); }"),
    # brands: no card borders, image on white
    ("\tpadding: 1rem; border: 1px solid var(--line); border-radius: var(--r); text-decoration: none; color: var(--ink);\n\ttransition: border-color var(--t), box-shadow var(--t);\n}\n.brands a:hover { border-color: var(--line-2); box-shadow: var(--shadow-hover); color: var(--ink); }",
     "\tpadding: .25rem 0; text-decoration: none; color: var(--ink);\n}\n.brands a:hover { color: var(--ink); }\n.brands a:hover b { color: var(--brand-2); }"),
    (".brands-img { display: grid; place-items: center; width: 72px; height: 72px; background: var(--well); border-radius: var(--r-s); padding: 8px; }",
     ".brands-img { display: grid; place-items: center; width: 72px; height: 72px; background: #fff; padding: 4px; }"),
    (".brands-img img { width: 100%; height: 100%; object-fit: contain; mix-blend-mode: multiply; }", ".brands-img img { width: 100%; height: 100%; object-fit: contain; }"),
    # company section: no rules, soft-tint link panels without borders
    (".company-in { display: grid; gap: 2rem; padding-block: 2.25rem; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }",
     ".company-in { display: grid; gap: 2rem; padding-block: 1rem; }"),
    ("\tpadding: 1.1rem 1.25rem; background: #fff; border: 1px solid var(--line); border-radius: var(--r); text-decoration: none; color: var(--ink-2); font-size: .9rem; transition: border-color var(--t), box-shadow var(--t);",
     "\tpadding: 1.1rem 1.25rem; background: var(--well); border-radius: var(--r); text-decoration: none; color: var(--ink-2); font-size: .9rem; transition: background var(--t);"),
    (".company-card:hover { color: var(--ink-2); border-color: var(--line-2); box-shadow: var(--shadow-hover); }",
     ".company-card:hover { color: var(--ink-2); background: var(--blue-tint); }"),
    # health notes: plain entries, no boxes
    (".ncard { position: relative; display: flex; flex-direction: column; gap: .4rem; padding: 1.25rem; border: 1px solid var(--line); border-radius: var(--r); transition: border-color var(--t), box-shadow var(--t); }\n.ncard:hover { border-color: var(--line-2); box-shadow: var(--shadow-hover); }",
     ".ncard { position: relative; display: flex; flex-direction: column; gap: .4rem; padding: .25rem 0; }\n.ncard:hover :is(h2, h3) a { color: var(--brand-2); }"),
    # product card: no border, image on white, soft button
    ("\tdisplay: flex; flex-direction: column; gap: .6rem; padding: 10px;\n\tbackground: var(--bg); border: 1px solid var(--line); border-radius: var(--r);\n\ttransition: border-color var(--t), box-shadow var(--t);\n}\n.pcard:hover { border-color: var(--line-2); box-shadow: var(--shadow-hover); }",
     "\tdisplay: flex; flex-direction: column; gap: .6rem; padding: 0;\n\tbackground: var(--bg);\n}"),
    (".pcard-img { display: block; aspect-ratio: 1; background: var(--well); border-radius: var(--r-s); padding: 10%; overflow: hidden; }",
     ".pcard-img { display: block; aspect-ratio: 1; background: #fff; padding: 6%; overflow: hidden; }"),
    (".pcard-img img { width: 100%; height: 100%; object-fit: contain; mix-blend-mode: multiply; transition: transform .3s var(--ease); }",
     ".pcard-img img { width: 100%; height: 100%; object-fit: contain; transition: transform .3s var(--ease); }"),
    (".pcard .btn { min-height: 44px; padding-inline: .5rem; font-size: .86rem; }",
     ".pcard .btn { min-height: 44px; padding-inline: .5rem; font-size: .86rem; }\n"
     ".pcard .btn-primary { background: var(--brand-tint); border-color: var(--brand-tint); color: var(--brand-2); }\n"
     ".pcard .btn-primary:hover { background: var(--brand); border-color: var(--brand); color: #fff; }\n"
     ".pcard .btn-outline { border-color: var(--well); background: var(--well); }"),
    ("\t.pcard { padding: 12px; }\n", ""),
    # compare table: no outer frame, no grey header band, thumbs on white
    (".compare-wrap { border: 1px solid var(--line); border-radius: var(--r); background: var(--bg); overflow: hidden; }",
     ".compare-wrap { background: var(--bg); border-bottom: 1px solid var(--line); }"),
    (".compare .c-img img { width: 64px; height: 64px; object-fit: contain; background: var(--well); border-radius: var(--r-s); padding: 6px; mix-blend-mode: multiply; }",
     ".compare .c-img img { width: 64px; height: 64px; object-fit: contain; background: #fff; }"),
    ("\t.compare thead th { background: var(--well); border-top: 0; font-size: .8rem; font-weight: 600; color: var(--muted); }",
     "\t.compare thead th { background: none; border-top: 0; padding-top: 0; font-size: .8rem; font-weight: 600; color: var(--muted); }"),
    ("\t.compare .c-img { width: 88px; padding-right: 0; }", "\t.compare .c-img { width: 80px; padding-left: 0; padding-right: 0; }"),
    # store: no toolbar rule, help text without a box, chips without outlines
    (".toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding-bottom: .9rem; margin-bottom: 1rem; border-bottom: 1px solid var(--line); }",
     ".toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: 1.25rem; }"),
    ("\tborder: 1.5px solid var(--line-2); border-radius: 999px; color: var(--ink); text-decoration: none; font-size: .875rem; font-weight: 500; white-space: nowrap;\n}\n.side-list a span { font-size: .75rem; color: var(--muted); font-variant-numeric: tabular-nums; }\n.side-list a:hover { border-color: var(--navy); }",
     "\tbackground: var(--well); border-radius: 999px; color: var(--ink); text-decoration: none; font-size: .875rem; font-weight: 500; white-space: nowrap;\n}\n.side-list a span { font-size: .75rem; color: var(--muted); font-variant-numeric: tabular-nums; }\n.side-list a:hover { background: var(--blue-tint); }"),
    ("\t.side-help { display: grid; gap: .5rem; justify-items: start; margin-top: 1.5rem; padding: 1rem; background: var(--well); border-radius: var(--r); font-size: .875rem; color: var(--ink-2); }",
     "\t.side-help { display: grid; gap: .5rem; justify-items: start; margin-top: 2rem; padding: 0 .75rem; font-size: .875rem; color: var(--ink-2); }"),
    # content pages: panels without frames; forms on a soft tint
    (".label { background: var(--bg); border: 1px solid var(--line); border-radius: var(--r); }",
     ".label { background: var(--bg); border-radius: var(--r); }\n.form.label { background: var(--well); }"),
    (".label-body { padding: 1.25rem; }\n@media (min-width: 640px) { .label-body { padding: 1.5rem; } }",
     ".label-body { padding: 0; }"),
    (".facts > div { padding: 1.1rem 1.25rem; border-top: 1px solid var(--line); }\n.facts > div:first-child { border-top: 0; }",
     ".facts { gap: 1.25rem; }\n.facts > div { padding: 0; }"),
    (".steps li { padding: .75rem 0; border-top: 1px solid var(--line); color: var(--ink-2); }\n.steps li:first-child { border-top: 0; }",
     ".steps { gap: 1rem; }\n.steps li { color: var(--ink-2); }"),
    # chips (brands page, 404): soft fills instead of outlines
    ("\tborder: 1.5px solid var(--line-2); border-radius: 999px; color: var(--ink); text-decoration: none; font-size: .875rem; font-weight: 500;\n}\n.tab:hover, .chips a:hover { border-color: var(--navy); color: var(--navy); }",
     "\tbackground: var(--well); border-radius: 999px; color: var(--ink); text-decoration: none; font-size: .875rem; font-weight: 500;\n}\n.tab:hover, .chips a:hover { background: var(--blue-tint); color: var(--navy); }"),
    # assurance row: on white, no rule
    (".assure { background: var(--well); border-top: 1px solid var(--line); }", ".assure { background: var(--bg); margin-top: 1rem; }"),
])

patch(THEME + r"\assets\css\easycart.css", [
    ("body .ec-wrap.ec-wrap .ec_details_main_image { background: var(--well) !important; border: 0 !important; border-radius: var(--r) !important; padding: 8% !important; }",
     "body .ec-wrap.ec-wrap .ec_details_main_image { background: #fff !important; border: 0 !important; border-radius: 0 !important; padding: 4% !important; }"),
    ("body .ec-wrap.ec-wrap .ec_details_main_image img { mix-blend-mode: multiply; max-height: 520px; width: auto; margin: 0 auto; }",
     "body .ec-wrap.ec-wrap .ec_details_main_image img { max-height: 520px; width: auto; margin: 0 auto; }"),
    ("body .ec-wrap.ec-wrap .ec_cartitem_image img { width: 72px; height: 72px; object-fit: contain; background: var(--well); border-radius: var(--r-s); padding: 6px; mix-blend-mode: multiply; }",
     "body .ec-wrap.ec-wrap .ec_cartitem_image img { width: 72px; height: 72px; object-fit: contain; background: #fff; }"),
    ("body .ec-wrap.ec-wrap .ec_cart th { padding: .7rem .5rem !important; background: var(--well) !important; border: 0 !important;",
     "body .ec-wrap.ec-wrap .ec_cart th { padding: 0 .5rem .6rem !important; background: none !important; border: 0 !important;"),
    ("body .ec-wrap.ec-wrap .ec_cart_right { background: #fff; border: 1px solid var(--line); border-radius: var(--r); padding: 1.25rem !important; }",
     "body .ec-wrap.ec-wrap .ec_cart_right { background: var(--well); border: 0; border-radius: var(--r); padding: 1.25rem !important; }"),
    ("body .ec-wrap.ec-wrap .ec_cart_price_row { display: flex; justify-content: space-between; gap: 1rem; padding: .45rem 0 !important; border-top: 1px solid var(--line) !important;",
     "body .ec-wrap.ec-wrap .ec_cart_price_row { display: flex; justify-content: space-between; gap: 1rem; padding: .35rem 0 !important; border-top: 0 !important;"),
])
print("distill pass applied")
