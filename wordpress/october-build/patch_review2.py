import sys
F = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical\style.css"
s = open(F, encoding="utf-8").read()
E = [
    ("\tdisplay: grid; grid-template-columns: 1fr 56px; align-items: center; gap: .5rem;\n\tborder-radius: var(--r); padding: .75rem;",
     "\tdisplay: grid; grid-template-columns: 1fr; justify-items: center; text-align: center; gap: .4rem;\n\tborder-radius: var(--r); padding: .75rem .6rem;"),
    (".banner-side img { width: 56px; aspect-ratio: 1; object-fit: contain; mix-blend-mode: multiply; }",
     ".banner-side img { order: -1; width: 64px; aspect-ratio: 1; object-fit: contain; mix-blend-mode: multiply; }\n.side-copy .more { display: none; }"),
    ("\t.banner-side { grid-template-columns: 1fr 96px; gap: 1rem; padding: 1rem 1rem 1rem 1.25rem; }",
     "\t.banner-side { grid-template-columns: 1fr 96px; justify-items: stretch; text-align: left; gap: 1rem; padding: 1rem 1rem 1rem 1.25rem; }\n\t.banner-side img { order: 0; }\n\t.side-copy .more { display: inline-flex; white-space: nowrap; }"),
]
for old, new in E:
    if new in s: continue
    if s.count(old) != 1: sys.exit("no match: " + old[:80])
    s = s.replace(old, new)
open(F, "w", encoding="utf-8", newline="\n").write(s); print("css ok")
