"""Switch the local WordPress from the SQLite drop-in to MariaDB.
- php.ini: enable mysqli
- wp-config.php: DB constants read from ~/.wp/hst-local-db.env at runtime (no password in the file)
- wp-content/db.php (SQLite drop-in) renamed to db.php.sqlite-off; SQLite DB copied to _backup/
Reversible: rename db.php back and restore the old DB_* block (kept in wp-config.php.sqlite-bak)."""
import os, re, shutil, time

ROOT = r"C:\Users\leuss\ClaudeWork\hst-wp"
WP = os.path.join(ROOT, "wordpress")

ini = os.path.join(ROOT, "php", "php.ini")
s = open(ini, encoding="utf-8").read()
s2 = re.sub(r"^;extension=mysqli\b", "extension=mysqli", s, flags=re.M)
open(ini, "w", encoding="utf-8").write(s2)
print("mysqli enabled:", bool(re.search(r"^extension=mysqli\b", s2, re.M)))

bak = os.path.join(ROOT, "_backup", time.strftime("sqlite-%Y%m%d-%H%M%S"))
os.makedirs(bak, exist_ok=True)
shutil.copytree(os.path.join(WP, "wp-content", "database"), os.path.join(bak, "database"))
cfg = os.path.join(WP, "wp-config.php")
shutil.copy2(cfg, cfg + ".sqlite-bak")

c = open(cfg, encoding="utf-8").read()
start = c.index("define( 'DB_NAME'")
end = c.index("define( 'DB_FILE', '.ht.sqlite' );") + len("define( 'DB_FILE', '.ht.sqlite' );")
block = r"""// Database: local MariaDB 11.4 on 127.0.0.1:3307; credentials live outside the web root.
$hst_db = array();
foreach ( (array) @file( getenv( 'USERPROFILE' ) . '/.wp/hst-local-db.env', FILE_IGNORE_NEW_LINES ) as $hst_line ) {
	if ( strpos( $hst_line, '=' ) ) {
		list( $hst_k, $hst_v ) = explode( '=', $hst_line, 2 );
		$hst_db[ $hst_k ] = $hst_v;
	}
}
define( 'DB_NAME', $hst_db['DB_NAME'] ?? 'hst_wp' );
define( 'DB_USER', $hst_db['DB_USER'] ?? '' );
define( 'DB_PASSWORD', $hst_db['DB_PASSWORD'] ?? '' );
define( 'DB_HOST', $hst_db['DB_HOST'] ?? '127.0.0.1:3307' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
unset( $hst_db, $hst_line, $hst_k, $hst_v );"""
c = c[:start] + block + c[end:]
open(cfg, "w", encoding="utf-8", newline="\n").write(c)

dropin = os.path.join(WP, "wp-content", "db.php")
if os.path.exists(dropin):
    os.replace(dropin, dropin + ".sqlite-off")
print("wp-config switched; SQLite backup at", bak, "; drop-in disabled:", not os.path.exists(dropin))
