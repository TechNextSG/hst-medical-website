"""Buttons: smaller, solid magenta again, hover lift + glow + arrow nudge + press. Hero: pure white, no panels/borders."""
import sys

T = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical"


def patch(path, edits):
    s = open(path, encoding="utf-8").read()
    for old, new in edits:
        if s.count(old) != 1:
            sys.exit(f"{path.split(chr(92))[-1]}: expected 1 match, got {s.count(old)}: {old[:90]!r}")
        s = s.replace(old, new)
    open(path, "w", encoding="utf-8", newline="\n").write(s)
    print("patched", path.split("\\")[-1], len(edits))


patch(T + r"\style.css", [
    # ---- buttons: compact + motion ----
    ("\tmin-height: 44px; padding: .5rem 1.15rem;\n\tborder: 1.5px solid transparent; border-radius: var(--r-s);\n\tfont-weight: 600; font-size: .95rem; line-height: 1.3; text-decoration: none; text-align: center;\n\tcursor: pointer; transition: background var(--t), border-color var(--t), color var(--t);\n}\n.btn .ic { width: 18px; height: 18px; }\n.btn:active { transform: translateY(1px); }",
     "\tmin-height: 40px; padding: .4rem 1rem;\n\tborder: 1.5px solid transparent; border-radius: var(--r-s);\n\tfont-weight: 600; font-size: .9rem; line-height: 1.3; text-decoration: none; text-align: center;\n\tcursor: pointer;\n\ttransition: background .2s, border-color .2s, color .2s, transform .2s var(--ease), box-shadow .2s var(--ease);\n}\n"
     ".btn .ic { width: 16px; height: 16px; transition: transform .2s var(--ease); }\n"
     ".btn:hover { transform: translateY(-1px); }\n"
     ".btn:hover .ic-arrow { transform: translateX(3px); }\n"
     ".btn:active { transform: translateY(0) scale(.97); transition-duration: .08s; }"),
    (".btn-primary:hover, .btn-stamp:hover { background: var(--brand-2); border-color: var(--brand-2); color: #fff; }",
     ".btn-primary:hover, .btn-stamp:hover { background: var(--brand-2); border-color: var(--brand-2); color: #fff; box-shadow: 0 8px 18px -10px rgba(200, 23, 93, .7); }"),
    (".btn-sm { font-size: .875rem; padding-inline: .9rem; }\n.btn-lg { min-height: 50px; padding-inline: 1.5rem; font-size: 1rem; }",
     ".btn-sm { min-height: 36px; font-size: .84rem; padding: .3rem .85rem; }\n.btn-lg { min-height: 46px; padding-inline: 1.35rem; font-size: .95rem; }"),
    # product cards: back to solid magenta, compact, left-aligned
    (".pcard .btn { min-height: 44px; padding-inline: .5rem; font-size: .86rem; }\n"
     ".pcard .btn-primary { background: var(--brand-tint); border-color: var(--brand-tint); color: var(--brand-2); }\n"
     ".pcard .btn-primary:hover { background: var(--brand); border-color: var(--brand); color: #fff; }\n"
     ".pcard .btn-outline { border-color: var(--well); background: var(--well); }",
     ".pcard > .btn { align-self: flex-start; }"),
    # ---- hero: pure white ----
    ("\tbackground: var(--well); border-radius: var(--r); padding: 1.5rem 1.25rem 1.25rem;\n}",
     "\tbackground: #fff; padding: .5rem 0 0;\n}"),
    ("\tbackground: #fff; color: var(--brand-2); border: 1px solid var(--line); border-radius: var(--r-s); padding: .4rem .7rem; font-size: .9rem; font-weight: 700; line-height: 1.35;",
     "\tbackground: #fff; color: var(--brand-2); border-radius: var(--r-s); padding: .4rem .7rem; font-size: .9rem; font-weight: 700; line-height: 1.35;"),
    (".side-cough, .side-kids { background: var(--well); }", ".side-cough, .side-kids { background: #fff; }"),
    ("\tdisplay: grid; grid-template-columns: 1fr; justify-items: center; text-align: center; gap: .4rem;\n\tborder-radius: var(--r); padding: .75rem .6rem;",
     "\tdisplay: grid; grid-template-columns: 1fr; justify-items: center; text-align: center; gap: .4rem;\n\tpadding: .5rem 0;"),
    (".banner-side:hover { box-shadow: var(--shadow-hover); color: var(--ink); }", ".banner-side:hover { color: var(--ink); }\n.banner-side:hover b { color: var(--brand-2); }"),
    ("\t.banner-main { grid-template-columns: 1.15fr 1fr; padding: 2rem; }", "\t.banner-main { grid-template-columns: 1.15fr 1fr; padding: 1rem 0; }"),
    ("\t.banner-side { grid-template-columns: 1fr 96px; justify-items: stretch; text-align: left; gap: 1rem; padding: 1rem 1rem 1rem 1.25rem; }",
     "\t.banner-side { grid-template-columns: 1fr 96px; justify-items: stretch; text-align: left; gap: 1rem; padding: 1rem 0; }"),
    ("\t.banner-main { grid-column: auto; grid-row: span 2; padding: 2.5rem 2.75rem; min-height: 400px; }",
     "\t.banner-main { grid-column: auto; grid-row: span 2; padding: 1.5rem 0; min-height: 380px; }"),
    ("\t.banner-side { grid-template-columns: 1fr 120px; padding: 1.25rem 1.25rem 1.25rem 1.75rem; }",
     "\t.banner-side { grid-template-columns: 1fr 120px; padding: 1rem 0 1rem 2rem; }"),
])

# card action: compact button with an arrow
patch(T + r"\inc\product-parts.php", [
    ("function hst_card_action( $p, $cls = 'btn btn-primary btn-block' ) {", "function hst_card_action( $p, $cls = 'btn btn-primary btn-sm' ) {"),
    ("return '<a class=\"btn btn-outline btn-block\" href=\"'", "return '<a class=\"btn btn-outline btn-sm\" href=\"'"),
    ("'\">' . esc_html( $label ) . '<span class=\"screen-reader-text\"> ' . esc_html( $p['name'] ) . '</span></a>';",
     "'\">' . esc_html( $label ) . '<span class=\"screen-reader-text\"> ' . esc_html( $p['name'] ) . '</span>' . hst_icon( 'arrow' ) . '</a>';"),
])
# hero CTA gets the arrow too
patch(T + r"\front-page.php", [
    ("<?php esc_html_e( 'Shop pain relief', 'hst-medical' ); ?></a>", "<?php esc_html_e( 'Shop pain relief', 'hst-medical' ); ?> <?php echo hst_icon( 'arrow' ); // phpcs:ignore ?></a>"),
])
print("buttons + hero done")
