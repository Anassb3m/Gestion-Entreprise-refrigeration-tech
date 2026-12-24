"""Check recovery with an attachment, then simulate a missing file in a disposable demo."""
import os
import base64
import secrets
import runpy
import sqlite3
import subprocess
import tempfile
from pathlib import Path

project = Path(__file__).resolve().parents[1]
verify = runpy.run_path(str(project / "scripts/verify-demo-backup.py"))["drill"]
with tempfile.TemporaryDirectory() as folder:
    root = Path(folder)
    database = root / "service-demo.sqlite"
    database.touch()
    env = dict(os.environ, APP_ENV="testing", APP_KEY="base64:" + base64.b64encode(secrets.token_bytes(32)).decode(),
               CACHE_DRIVER="array", SESSION_DRIVER="array", QUEUE_CONNECTION="sync", HOSTED_DEMO="false", APP_CONFIG_CACHE=str(root / "config.php"),
               DB_CONNECTION="sqlite", DATABASE_URL="", DB_DATABASE=str(database),
               DEMO_FILES=str(root / "demo-files"), MAIL_MAILER="array")
    for args in (["migrate"], ["db:seed", "--class=ServiceDemoSeeder"]):
        subprocess.run(["php", "artisan", *args, "--no-interaction", "--quiet"],
                       cwd=project, env=env, check=True)
    db = sqlite3.connect(database)
    report, org = db.execute("select id, organization_id from rapports limit 1").fetchone()
    name = f"organizations/{org}/reports/example.png"
    photo = root / "demo-files" / name
    photo.parent.mkdir(parents=True)
    photo.write_bytes(base64.b64decode("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII="))
    db.execute("update rapports set photo=? where id=?", (name, report))
    db.commit()
    db.close()
    verify(root)
    photo.rename(photo.with_suffix(".missing"))
    try:
        verify(root)
    except RuntimeError as error:
        if "Missing or misplaced" not in str(error):
            raise
        print("Missing photo detected")
    else:
        raise AssertionError("Missing report photo went undetected")
