"""Documenter drift fixes: phone active chip, magenta prices, mid-page navy fills, 17px body floor. Keeps DESIGN.md in step."""
import re, sys

CSS = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical\style.css"
s = open(CSS, encoding="utf-8").read()
E = [
    ("\tfont-size: 16px;\n\tline-height: 1.6;\n\tcolor: var(--ink);", "\tfont-size: 17px;\n\tline-height: 1.6;\n\tcolor: var(--ink);"),
    ('.side-list a[aria-pressed="true"] { background: var(--navy); border-color: var(--navy); color: #fff; }\n.side-list a[aria-pressed="true"] span { color: var(--navy-ink); }',
     '.side-list a[aria-pressed="true"] { background: var(--brand-tint); border-color: var(--brand); color: var(--brand-2); font-weight: 600; }\n.side-list a[aria-pressed="true"] span { color: var(--brand-2); }'),
    (".pcard-price b { font-size: 1.12rem; color: var(--ink); }", ".pcard-price b { font-size: 1.12rem; color: var(--brand-2); }"),
    (".c-price { font-weight: 700; font-variant-numeric: tabular-nums; margin-top: .25rem; }",
     ".c-price { font-weight: 700; color: var(--brand-2); font-variant-numeric: tabular-nums; margin-top: .25rem; }"),
    (".nav-links .current { background: var(--navy); border-color: var(--navy); color: #fff; }",
     ".nav-links .current { background: var(--brand-tint); border-color: var(--brand); color: var(--brand-2); font-weight: 600; }"),
    ("\tbackground: var(--navy); color: #fff; border-radius: var(--r-s); padding: .4rem .7rem; font-size: .8rem; line-height: 1.35;",
     "\tbackground: #fff; color: var(--brand-2); border: 1px solid var(--line); border-radius: var(--r-s); padding: .4rem .7rem; font-size: .9rem; font-weight: 700; line-height: 1.35;"),
    (".banner-pack .tag b { font-size: .72rem; font-weight: 600; color: var(--navy-ink); }",
     ".banner-pack .tag b { font-size: .78rem; font-weight: 600; color: var(--ink); }"),
]
for old, new in E:
    if new in s:
        continue
    if s.count(old) != 1:
        sys.exit("css no match: " + old[:80])
    s = s.replace(old, new)
open(CSS, "w", encoding="utf-8", newline="\n").write(s)

D = r"G:\Shared drives\Marketing\00. Client Folder\28. HST Medical Website (prototype)\DESIGN.md"
d = open(D, encoding="utf-8").read()
d = d.replace('    fontSize: "16px"', '    fontSize: "17px"', 1)
d = d.replace("- **Body** (400, 16px, 1.6):", "- **Body** (400, 17px, 1.6; the 45+ audience floor from PRODUCT.md, UI labels may step down to 0.875rem):")
d += ("\n\n## Changelog\n- 2026-10-02 (post-documentation drift pass): body raised to 17px; prices (cards, compare table) set in Magenta Ink #a8114a;"
      " selected category chip on phones and the current pagination page use the Magenta Tint active state instead of navy;"
      " the banner price tag is a white chip with Magenta Ink price. Navy now appears only in the utility bar, footer, dark buttons and the transient toast.\n")
open(D, "w", encoding="utf-8", newline="\n").write(d)
print("css + DESIGN.md updated")
