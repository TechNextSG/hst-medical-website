"""Replace the mobile section of easycart.css: horizontal quantity stepper, two-column cart lines on phones."""
F = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical\assets\css\easycart.css"
s = open(F, encoding="utf-8").read()
start = s.index("/* ---------- mobile ---------- */")
NEW = r"""/* ---------- quantity table (EasyCart builds the cart stepper as a nested table) ---------- */
body .ec-wrap.ec-wrap .ec_cartitem_quantity_table :is(tbody, tr) { display: flex !important; align-items: stretch; }
body .ec-wrap.ec-wrap .ec_cartitem_quantity_table td { display: block !important; width: auto !important; padding: 0 !important; border: 0 !important; }
body .ec-wrap.ec-wrap .ec_cartitem_update_button { margin-top: .4rem !important; min-height: 38px !important; font-size: .85rem !important; }
body .ec-wrap.ec-wrap .ec_cartitem_delete { text-transform: none !important; font-size: .85rem !important; text-decoration: underline; }

/* ---------- mobile ---------- */
@media (max-width: 759px) {
	body .ec-wrap.ec-wrap .ec_cart thead { display: none; }
	body .ec-wrap.ec-wrap .ec_cart, body .ec-wrap.ec-wrap .ec_cart > tbody { display: block; width: 100%; }
	body .ec-wrap.ec-wrap .ec_cart tr.ec_cartitem_row {
		display: grid !important; grid-template-columns: 72px minmax(0, 1fr); gap: .35rem .9rem; align-items: start;
		padding: 1rem 0; border-top: 1px solid var(--line); text-align: left !important;
	}
	body .ec-wrap.ec-wrap .ec_cart tr.ec_cartitem_row > td { display: block !important; width: auto !important; padding: 0 !important; border: 0 !important; text-align: left !important; }
	body .ec-wrap.ec-wrap .ec_cart .ec_cartitem_image { grid-column: 1; grid-row: 1 / span 4; }
	body .ec-wrap.ec-wrap .ec_cart :is(.ec_cartitem_details, .ec_cartitem_price, .ec_cartitem_quantity, .ec_cartitem_total) { grid-column: 2; }
	body .ec-wrap.ec-wrap .ec_cart .ec_cartitem_remove_column { grid-column: 2; grid-row: 5; }
	body .ec-wrap.ec-wrap .ec_cart :is(.ec_cartitem_title, .ec_cartitem_details) { text-align: left !important; font-size: 1rem !important; }
	body .ec-wrap.ec-wrap .ec_cart .ec_cartitem_total::before { content: "Total: "; font-weight: 500; color: var(--muted); }
}
"""
open(F, "w", encoding="utf-8", newline="\n").write(s[:start] + NEW)
print("mobile cart css replaced")
