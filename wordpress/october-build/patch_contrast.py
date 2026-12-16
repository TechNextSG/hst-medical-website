"""Contrast fixes (audit 2026-10-02), applied identically to the WP theme and the prototype stylesheet.
1. White cards inside the magenta brand band inherited band text colours (pale pink p 1.31:1, white h3 on white).
2. Shelf tile counts used --muted on the grey wells (4.46:1, 4.1:1 on hover) -> --ink-2."""
import sys

FILES = [r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical\style.css",
         r"G:\Shared drives\Marketing\00. Client Folder\28. HST Medical Website (prototype)\assets\css\style.css"]
EDITS = [
    (".band.brand .label p{color:var(--ink-2)}",
     ".band.brand .label p,.band.brand .facts p,.band.brand .label .small{color:var(--ink-2)}\n"
     ".band.brand .label h2,.band.brand .label h3{color:var(--ink)}"),
    (".shelf a small{margin-top:auto;color:var(--muted);font-size:.85rem}",
     ".shelf a small{margin-top:auto;color:var(--ink-2);font-size:.85rem}"),
]
for f in FILES:
    s = open(f, encoding="utf-8", newline="").read()
    for old, new in EDITS:
        if new in s:
            continue
        if s.count(old) != 1:
            sys.exit(f"{f}: expected exactly one match for {old!r}, found {s.count(old)}")
        s = s.replace(old, new)
    open(f, "w", encoding="utf-8", newline="").write(s)
    print("patched", f)
