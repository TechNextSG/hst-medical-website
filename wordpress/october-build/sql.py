"""Run SQL against the local MariaDB as the WP user (creds from ~/.wp/hst-local-db.env, never printed).
usage: python sql.py "<sql>"   (tab-separated output)"""
import os, subprocess, sys

env = dict(l.split("=", 1) for l in open(os.path.expanduser(r"~\.wp\hst-local-db.env")).read().splitlines() if "=" in l)
r = subprocess.run([r"C:\Users\leuss\ClaudeWork\hst-wp\mariadb\bin\mariadb.exe", "-h", "127.0.0.1", "-P", "3307", "-u", env["DB_USER"],
                    env["DB_NAME"], "-e", sys.argv[1]], capture_output=True, text=True, encoding="utf-8",
                   env={**os.environ, "MYSQL_PWD": env["DB_PASSWORD"]})
sys.stdout.write(r.stdout)
if r.returncode:
    sys.stderr.write(r.stderr)
    sys.exit(r.returncode)
