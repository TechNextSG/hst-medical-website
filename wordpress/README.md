# HST Medical on WordPress

Everything for running the HST Medical site on WordPress + WP EasyCart. This folder is in the repo but is
**not** published to GitHub Pages (the Pages workflow removes it before upload).

| Path | What it is |
|---|---|
| `theme/hst/` | The classic WordPress theme, built from the prototype. This is exactly what WordPress runs. Do not edit by hand. |
| `build_theme.py` | Rebuilds `theme/hst/` from the prototype. Runs automatically at the end of `python _src/build.py`; on its own: `python wordpress/build_theme.py` |
| `theme-php/` | The theme's own PHP (page routing, EasyCart bridge, link mapping) and `easycart.css`. Edit these, then rebuild. |
| `setup/hst-setup.php` | Activates the theme, sets permalinks, creates the 76 pages and the front page. |
| `setup/hst-import.php` | Loads the 80 products into EasyCart (one per pack size), brands, shelves, S$, Singapore-only delivery (S$1.99 up to S$30, free above) and, for testing, manual bank-transfer payment. Safe to re-run. |
| `local/` | Local test site: `start-site.cmd`, Playground `blueprint.json` (installs WP EasyCart), `package.json`, and `mu-plugins/hst-sqlite-shim.php`. |
| `october-build/` | The earlier WordPress build from October 2026 (theme `hst-medical`, plugin `hst-medical-core`, import and patch scripts, reports). Kept for reference; not used by the current site. |

## Run the local test site

Double-click `wordpress/local/start-site.cmd`, then open http://127.0.0.1:9400 (dashboard: `/wp-admin`, logged in automatically).

The theme and mu-plugin are loaded straight from this repo. The WordPress install, its database and the node packages
stay on the PC in `%USERPROFILE%\ClaudeWork\hst-wp` (not in git). On a new PC the script installs the packages, and
WordPress installs itself; then open `setup/hst-setup.php` and `setup/hst-import.php` once (copy them into the site
folder first) to create the pages and products.

`hst-sqlite-shim.php` is for the local test site only: Playground runs on SQLite, and EasyCart uses three MySQL-only
queries. Never copy it to a real host.

## Move to a real host

1. Install WordPress + WP EasyCart on the host.
2. Zip `theme/hst/` (or download the zip from the repo's Releases), upload it in Appearance > Themes > Add new, activate.
3. Upload `setup/hst-setup.php` and `setup/hst-import.php` to the WordPress folder, open each once while logged in as admin, then delete both.
4. Connect HST's own payment account (Stripe, PayPal or HitPay) in EasyCart > Settings > Payment.
5. Follow the Launch checklist in `../WP-MAPPING.md` (noindex off, redirects, sitemap).

## Client package (upload to the client's own WordPress)

- `setup-plugin/hst-medical-setup/`: one-click setup plugin (Tools > HST Medical setup): pages, 80 EasyCart products, S$, SG delivery, S$1.99 / free above S$30. Same logic as `setup/hst-setup.php` + `setup/hst-import.php`, for a real host (no command line).
- `client-package/guide.html` + `setup-screen.png`: source of the install guide PDF.
- `client-package/make_package.py <out_dir>`: builds `HST Medical - WordPress Website Package/` (guide PDF, `hst-medical-theme.zip`, `hst-medical-setup.zip`) and its zip. Run `python _src/build.py` first.
- Tested 16 Dec 2026 on two empty WordPress 7.2 sites: install EasyCart, upload theme, upload plugin, Run setup; full desktop + phone audit matched the local site.
- The built package is attached to the GitHub release `wp-theme-2026-12-16`.
