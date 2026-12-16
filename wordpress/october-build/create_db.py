"""Create the hst_wp database + user on the local MariaDB (creds from ~/.wp/hst-local-db.env, never printed)."""
import os, subprocess, time

env = dict(l.split("=", 1) for l in open(os.path.expanduser(r"~\.wp\hst-local-db.env")).read().splitlines() if "=" in l)
cli = r"C:\Users\leuss\ClaudeWork\hst-wp\mariadb\bin\mariadb.exe"
sql = (f"CREATE DATABASE IF NOT EXISTS {env['DB_NAME']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
       f"CREATE USER IF NOT EXISTS '{env['DB_USER']}'@'127.0.0.1' IDENTIFIED BY '{env['DB_PASSWORD']}';"
       f"CREATE USER IF NOT EXISTS '{env['DB_USER']}'@'localhost' IDENTIFIED BY '{env['DB_PASSWORD']}';"
       f"GRANT ALL PRIVILEGES ON {env['DB_NAME']}.* TO '{env['DB_USER']}'@'127.0.0.1';"
       f"GRANT ALL PRIVILEGES ON {env['DB_NAME']}.* TO '{env['DB_USER']}'@'localhost'; FLUSH PRIVILEGES; SELECT VERSION();")
for attempt in range(20):
    r = subprocess.run([cli, "-h", "127.0.0.1", "-P", "3307", "-u", "root", "-N", "-e", sql],
                       capture_output=True, text=True, env={**os.environ, "MYSQL_PWD": env["DB_ROOT_PASSWORD"]})
    if r.returncode == 0:
        print("db ready, server", r.stdout.strip()); break
    time.sleep(1)
else:
    print("failed:", r.stderr.strip()[:300])
