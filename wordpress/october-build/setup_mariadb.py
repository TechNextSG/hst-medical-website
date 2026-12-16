"""Portable MariaDB 11.4 for the local HST WordPress: extract, initialise a data dir on 127.0.0.1:3307, store creds.
Credentials go to ~/.wp/hst-local-db.env and are never printed."""
import os, secrets, shutil, string, subprocess, zipfile

ROOT = r"C:\Users\leuss\ClaudeWork\hst-wp"
MDB, DATA = os.path.join(ROOT, "mariadb"), os.path.join(ROOT, "mariadb-data")
ENV = os.path.expanduser(r"~\.wp\hst-local-db.env")

if not os.path.exists(os.path.join(MDB, "bin", "mariadbd.exe")):
    tmp = os.path.join(ROOT, "_mdb_tmp")
    zipfile.ZipFile(os.path.join(ROOT, "_dl", "mariadb.zip")).extractall(tmp)
    inner = os.path.join(tmp, os.listdir(tmp)[0])
    shutil.move(inner, MDB)
    os.rmdir(tmp)
    print("extracted")

pw = lambda: "".join(secrets.choice(string.ascii_letters + string.digits) for _ in range(24))
if not os.path.exists(DATA):
    rootpw, apppw = pw(), pw()
    r = subprocess.run([os.path.join(MDB, "bin", "mariadb-install-db.exe"), f"--datadir={DATA}", "--port=3307", f"--password={rootpw}"],
                       capture_output=True, text=True)
    print("install-db exit", r.returncode, (r.stdout + r.stderr).strip().splitlines()[-1:] if (r.stdout + r.stderr).strip() else "")
    with open(os.path.join(DATA, "my.ini"), "w") as f:
        f.write("[mysqld]\ndatadir=%s\nport=3307\nbind-address=127.0.0.1\ncharacter-set-server=utf8mb4\n"
                "collation-server=utf8mb4_unicode_ci\ninnodb_buffer_pool_size=128M\n" % DATA.replace("\\", "/"))
    os.makedirs(os.path.dirname(ENV), exist_ok=True)
    with open(ENV, "w") as f:
        f.write(f"DB_HOST=127.0.0.1:3307\nDB_NAME=hst_wp\nDB_USER=hst_wp\nDB_PASSWORD={apppw}\nDB_ROOT_PASSWORD={rootpw}\n")
print("bin:", os.path.exists(os.path.join(MDB, "bin", "mariadbd.exe")), "data:", os.path.exists(DATA),
      "env keys:", [l.split("=")[0] for l in open(ENV).read().splitlines()])
