"""Finish-review fix batch 1 (2026-10-02): ground, banner/company recolour, trade list, hints + subtotal, compact phone banner, sort."""
import sys

F = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical\style.css"
s = open(F, encoding="utf-8").read()
E = [
    # 4 ground under the footer on short pages
    ("html { -webkit-text-size-adjust: 100%; scroll-padding-top: 140px; }",
     "html { -webkit-text-size-adjust: 100%; scroll-padding-top: 140px; background: var(--navy); }"),
    # 2 banner panels on cool grey; no magenta tint field
    ("\tbackground: var(--blue-tint); border-radius: var(--r); padding: 1.5rem 1.25rem 1.25rem;",
     "\tbackground: var(--well); border-radius: var(--r); padding: 1.5rem 1.25rem 1.25rem;"),
    (".side-cough { background: var(--brand-tint); }\n.side-kids { background: var(--well); }",
     ".side-cough, .side-kids { background: var(--well); }"),
    # 2 company section on the white field
    (".company { margin-top: 3.5rem; background: var(--navy); color: var(--navy-ink); }",
     ".company { margin-top: 3.5rem; color: var(--ink-2); }"),
    (".company-in { display: grid; gap: 2rem; padding-block: 2.5rem; }",
     ".company-in { display: grid; gap: 2rem; padding-block: 2.25rem; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }"),
    (".company h2 { color: #fff; }", ".company h2 { color: var(--navy); }"),
    (".company-facts b { color: #fff; font-size: 1.2rem; }", ".company-facts b { color: var(--navy); font-size: 1.2rem; }"),
    ("\tpadding: 1.1rem 1.25rem; background: #fff; border-radius: var(--r); text-decoration: none; color: var(--ink-2); font-size: .9rem;",
     "\tpadding: 1.1rem 1.25rem; background: #fff; border: 1px solid var(--line); border-radius: var(--r); text-decoration: none; color: var(--ink-2); font-size: .9rem; transition: border-color var(--t), box-shadow var(--t);"),
    (".company-card:hover { color: var(--ink-2); }",
     ".company-card:hover { color: var(--ink-2); border-color: var(--line-2); box-shadow: var(--shadow-hover); }"),
    ("\t.company-in { grid-template-columns: 1.1fr 1fr; gap: 3rem; padding-block: 3.5rem; }",
     "\t.company-in { grid-template-columns: 1.1fr 1fr; gap: 3rem; padding-block: 3rem; }"),
    # 3 trade list: rule-separated, no sequence numbers
    (".steps { list-style: none; counter-reset: s; display: grid; }", ".steps { list-style: none; display: grid; }"),
    (".steps li { counter-increment: s; position: relative; padding: .75rem 0 .75rem 2.75rem; border-top: 1px solid var(--line); color: var(--ink-2); }",
     ".steps li { padding: .75rem 0; border-top: 1px solid var(--line); color: var(--ink-2); }"),
    (".steps li::before { content: counter(s); position: absolute; left: 0; top: .7rem; width: 1.9rem; height: 1.9rem; display: grid; place-items: center; border-radius: 50%; background: var(--blue-tint); color: var(--navy); font-weight: 700; font-size: .85rem; }\n", ""),
    (".steps b { color: var(--ink); }", ".steps b { display: block; color: var(--ink); }"),
    # 5 popular terms + cart subtotal slot
    (".hsearch-lg { max-width: 560px; margin: 1.5rem auto; }",
     ".hsearch-lg { max-width: 560px; margin: 1.5rem auto; }\n.hints { display: none; }\n"
     ".action .sub { font-size: .7rem; font-weight: 500; color: var(--muted); font-variant-numeric: tabular-nums; }"),
    ("\t.hsearch { max-width: 680px; width: 100%; justify-self: center; }",
     "\t.hsearch { max-width: 680px; width: 100%; justify-self: center; flex-wrap: wrap; }\n"
     "\t.hints { display: flex; flex-wrap: wrap; gap: .2rem .9rem; width: 100%; margin-top: .4rem; font-size: .8rem; color: var(--muted); }\n"
     "\t.hints span { font-weight: 500; }\n\t.hints a { color: var(--ink-2); text-decoration: none; }\n"
     "\t.hints a:hover { color: var(--brand-2); text-decoration: underline; }"),
    # 6 compact phone banner: equal full-width CTAs, no packshot card, side panels as a two-up tile row
    (".banner { display: grid; gap: 12px; margin-top: 1rem; }",
     ".banner { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: 1rem; }\n.banner-main { grid-column: 1 / -1; }"),
    (".banner-ctas { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.25rem; }",
     ".banner-ctas { display: grid; gap: 8px; margin-top: 1.1rem; }\n.banner-ctas .btn { width: 100%; }"),
    (".banner-pack { position: relative; display: block; justify-self: center; width: min(100%, 230px);",
     ".banner-pack { position: relative; display: none; justify-self: center; width: min(100%, 230px);"),
    ("\tdisplay: grid; grid-template-columns: 1fr 96px; align-items: center; gap: 1rem;\n\tborder-radius: var(--r); padding: 1rem 1rem 1rem 1.25rem;",
     "\tdisplay: grid; grid-template-columns: 1fr 56px; align-items: center; gap: .5rem;\n\tborder-radius: var(--r); padding: .75rem;"),
    (".side-copy b { font-size: 1.1rem; color: var(--navy); }", ".side-copy b { font-size: .95rem; line-height: 1.3; color: var(--navy); }"),
    (".side-copy > span:not(.more) { font-size: .9rem; color: var(--ink-2); }",
     ".side-copy > span:not(.more) { display: none; font-size: .9rem; color: var(--ink-2); }"),
    (".banner-side img { width: 96px; aspect-ratio: 1; object-fit: contain; mix-blend-mode: multiply; }",
     ".banner-side img { width: 56px; aspect-ratio: 1; object-fit: contain; mix-blend-mode: multiply; }\n"
     ".banner-copy h1 { font-size: 1.55rem; }\n.banner-copy p { font-size: .95rem; }"),
    ("\t.banner-main { grid-template-columns: 1.15fr 1fr; padding: 2rem; }\n\t.banner-pack { justify-self: end; width: min(100%, 300px); }",
     "\t.banner-main { grid-template-columns: 1.15fr 1fr; padding: 2rem; }\n\t.banner-pack { display: block; justify-self: end; width: min(100%, 300px); }\n"
     "\t.banner-ctas { display: flex; flex-wrap: wrap; gap: .6rem; }\n\t.banner-ctas .btn { width: auto; }\n"
     "\t.banner-copy h1 { font-size: clamp(1.6rem, 1.2rem + 1.6vw, 2.25rem); }\n\t.banner-copy p { font-size: 1.02rem; }\n"
     "\t.side-copy > span:not(.more) { display: block; }\n\t.banner-side { grid-template-columns: 1fr 96px; gap: 1rem; padding: 1rem 1rem 1rem 1.25rem; }\n"
     "\t.side-copy b { font-size: 1.1rem; }\n\t.banner-side img { width: 96px; }"),
    ("\t.banner-main { grid-row: span 2; padding: 2.5rem 2.75rem; min-height: 400px; }",
     "\t.banner-main { grid-column: auto; grid-row: span 2; padding: 2.5rem 2.75rem; min-height: 400px; }"),
    # 7 sort control
    (".guide { margin-bottom: 2rem; }",
     ".toolbar-tools { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }\n"
     ".sort { display: flex; align-items: center; gap: .5rem; font-size: .875rem; color: var(--ink-2); }\n"
     ".sort select { height: 42px; padding: 0 .6rem; border: 1.5px solid var(--line-2); border-radius: var(--r-s); background: var(--bg); font-size: .875rem; color: var(--ink); }\n"
     ".sort select:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px var(--blue-tint); }\n\n"
     ".guide { margin-bottom: 2rem; }"),
]
for old, new in E:
    if new and new in s:
        continue
    if s.count(old) != 1:
        sys.exit(f"expected one match, found {s.count(old)}: {old[:90]!r}")
    s = s.replace(old, new)
open(F, "w", encoding="utf-8", newline="\n").write(s)
print("applied", len(E), "edits")
