"""Chat: larger panel (more viewing space), text back to compact sizes (user, 2026-10-03)."""
import sys

F = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\plugins\hst-medical-core\assets\finder.css"
s = open(F, encoding="utf-8").read()
E = [
    # base text back to 14px
    ("position: fixed; right: 20px; bottom: 20px; z-index: 80; font-family: inherit; font-size: 16px; line-height: 1.55;",
     "position: fixed; right: 20px; bottom: 20px; z-index: 80; font-family: inherit; font-size: 14px; line-height: 1.5;"),
    # panel: bigger box
    ("\twidth: min(460px, calc(100vw - 40px)); height: min(720px, calc(100vh - 40px));",
     "\twidth: min(560px, calc(100vw - 40px)); height: min(880px, calc(100vh - 40px));"),
    # compact header
    (".hstf-head { display: flex; align-items: flex-start; justify-content: space-between; gap: .75rem; padding: 1.1rem 1.1rem 1rem 1.3rem; background: var(--f-navy); color: #fff; }",
     ".hstf-head { display: flex; align-items: flex-start; justify-content: space-between; gap: .75rem; padding: .8rem .9rem .75rem 1.1rem; background: var(--f-navy); color: #fff; }"),
    (".hstf-head h2 { margin: 0; font-size: 1.15rem; color: #fff; }", ".hstf-head h2 { margin: 0; font-size: 1rem; color: #fff; }"),
    (".hstf-head p { margin: .2rem 0 0; font-size: .82rem; line-height: 1.45; color: #c9d3e6; max-width: 34ch; }",
     ".hstf-head p { margin: .15rem 0 0; font-size: .76rem; line-height: 1.4; color: #c9d3e6; max-width: 52ch; }"),
    (".hstf-close { display: grid; place-items: center; width: 40px; height: 40px;", ".hstf-close { display: grid; place-items: center; width: 34px; height: 34px;"),
    # messages: compact text, use the extra width
    (".hstf-log { flex: 1; overflow-y: auto; padding: 1.2rem; display: flex; flex-direction: column; gap: .75rem; scroll-behavior: smooth; }",
     ".hstf-log { flex: 1; overflow-y: auto; padding: 1rem 1.1rem; display: flex; flex-direction: column; gap: .6rem; scroll-behavior: smooth; }"),
    (".hstf-msg { max-width: 92%; padding: .75rem .95rem; border-radius: 14px;", ".hstf-msg { max-width: 86%; padding: .6rem .8rem; border-radius: 12px;"),
    (".hstf-msg > * + * { margin-top: .55rem; }", ".hstf-msg > * + * { margin-top: .45rem; }"),
    (".hstf-note { font-size: .84rem; color: var(--f-muted); }", ".hstf-note { font-size: .8rem; color: var(--f-muted); }"),
    # product cards: compact, two per row when there is room
    (".hstf-cards { display: grid; gap: .5rem; }", ".hstf-cards { display: grid; gap: .45rem; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); }"),
    (".hstf-card { display: grid; gap: .45rem; padding: .6rem; border-radius: 12px; background: #fff; }",
     ".hstf-card { display: grid; gap: .4rem; align-content: start; padding: .5rem; border-radius: 10px; background: #fff; }"),
    (".hstf-card-main { display: grid; grid-template-columns: 64px 1fr; gap: .75rem;", ".hstf-card-main { display: grid; grid-template-columns: 52px 1fr; gap: .6rem;"),
    (".hstf-card img { width: 64px; height: 64px;", ".hstf-card img { width: 52px; height: 52px;"),
    (".hstf-card b { display: block; font-size: .92rem;", ".hstf-card b { display: block; font-size: .84rem;"),
    (".hstf-card small { display: block; font-size: .8rem;", ".hstf-card small { display: block; font-size: .74rem;"),
    (".hstf-card em { display: block; margin-top: .15rem; font-style: normal; font-weight: 700; font-size: .86rem;",
     ".hstf-card em { display: block; margin-top: .1rem; font-style: normal; font-weight: 700; font-size: .8rem;"),
    ("\tjustify-self: start; display: inline-flex; align-items: center; gap: .4rem; min-height: 34px; padding: 0 .85rem; margin-left: calc(64px + .75rem);\n\tborder: 0; border-radius: 6px; background: var(--f-brand); color: #fff; font: 600 .82rem/1 inherit;",
     "\tjustify-self: start; display: inline-flex; align-items: center; gap: .35rem; min-height: 30px; padding: 0 .7rem; margin-left: calc(52px + .6rem);\n\tborder: 0; border-radius: 6px; background: var(--f-brand); color: #fff; font: 600 .76rem/1 inherit;"),
    (".hstf-add svg { width: 16px; height: 16px; }", ".hstf-add svg { width: 14px; height: 14px; }"),
    (".hstf-lines li { display: flex; justify-content: space-between; gap: .75rem; font-size: .9rem; }", ".hstf-lines li { display: flex; justify-content: space-between; gap: .75rem; font-size: .84rem; }"),
    (".hstf-lines small { display: block; color: var(--f-muted); font-size: .78rem; }", ".hstf-lines small { display: block; color: var(--f-muted); font-size: .74rem; }"),
    ("\tdisplay: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 1.1rem; border-radius: 6px;",
     "\tdisplay: inline-flex; align-items: center; justify-content: center; min-height: 36px; padding: 0 .95rem; border-radius: 6px; font-size: .86rem;"),
    # chips + input: compact
    (".hstf-chips { display: flex; flex-wrap: wrap; gap: .45rem; padding: .25rem 1.2rem .75rem; max-height: 128px; overflow-y: auto; }",
     ".hstf-chips { display: flex; flex-wrap: wrap; gap: .4rem; padding: .2rem 1.1rem .6rem; max-height: 96px; overflow-y: auto; }"),
    ("\tmin-height: 36px; padding: 0 .9rem; border: 0; border-radius: 999px; background: var(--f-tint); color: var(--f-brand-2);\n\tfont: 600 .84rem/1 inherit;",
     "\tmin-height: 30px; padding: 0 .75rem; border: 0; border-radius: 999px; background: var(--f-tint); color: var(--f-brand-2);\n\tfont: 600 .76rem/1 inherit;"),
    (".hstf-form { display: flex; gap: .55rem; padding: .8rem 1rem 1rem; border-top: 1px solid var(--f-line); }",
     ".hstf-form { display: flex; gap: .5rem; padding: .6rem .8rem .7rem; border-top: 1px solid var(--f-line); }"),
    (".hstf-form input { flex: 1; min-width: 0; height: 46px; padding: 0 .9rem;", ".hstf-form input { flex: 1; min-width: 0; height: 40px; padding: 0 .8rem;"),
    (".hstf-form button { display: grid; place-items: center; width: 46px; height: 46px;", ".hstf-form button { display: grid; place-items: center; width: 40px; height: 40px;"),
    # phone: full-height sheet
    ("\t.hstf-panel { position: fixed; inset: auto 0 0 0; width: 100%; height: 92vh; height: 92dvh; border-radius: 18px 18px 0 0; }",
     "\t.hstf-panel { position: fixed; inset: auto 0 0 0; width: 100%; height: 100vh; height: 100dvh; border-radius: 0; }\n\t.hstf-cards { grid-template-columns: 1fr; }"),
]
for old, new in E:
    if s.count(old) != 1:
        sys.exit("no match: " + old[:90])
    s = s.replace(old, new)
open(F, "w", encoding="utf-8", newline="\n").write(s)
print("chat resized:", len(E), "edits")
