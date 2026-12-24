"""Local demo recovery drill. Stop writes while copying database and files."""
import hashlib
import shutil
import sqlite3
import tempfile
from contextlib import closing
from pathlib import Path


def manifest(root):
    result = {}
    if root.is_symlink():
        raise ValueError("Unexpected linked storage root")
    for path in sorted(root.rglob("*")):
        if path.is_symlink():
            raise ValueError("Unexpected linked attachment")
        if path.is_file():
            with path.open("rb") as stream:
                result[path.relative_to(root).as_posix()] = hashlib.file_digest(stream, "sha256").hexdigest()
    return result


def copy(source, destination):
    files = source / "demo-files"
    expected = manifest(files)
    destination.mkdir()
    uri = (source / "service-demo.sqlite").as_uri() + "?mode=ro"
    with closing(sqlite3.connect(uri, uri=True)) as db, closing(
        sqlite3.connect(destination / "service-demo.sqlite")
    ) as target:
        db.backup(target)
        if target.execute("pragma integrity_check").fetchone()[0] != "ok":
            raise RuntimeError("Integrity check failed")
        if target.execute("pragma foreign_key_check").fetchall():
            raise RuntimeError("Foreign key check failed")
        if list(db.iterdump()) != list(target.iterdump()):
            raise RuntimeError("Database copies differ")
        for org, path in target.execute("select organization_id,photo from rapports where photo is not null"):
            if not path.startswith(f"organizations/{org}/reports/") or path not in expected:
                raise RuntimeError("Missing or misplaced report attachment")
        count = target.execute("select count(*) from work_orders").fetchone()[0]
    if files.exists():
        shutil.copytree(files, destination / "demo-files", symlinks=True)
    if manifest(destination / "demo-files") != expected:
        raise RuntimeError("Attachment copies differ")
    return count, len(expected)


def drill(source):
    with tempfile.TemporaryDirectory() as folder:
        backup = Path(folder) / "backup"
        copy(source, backup)
        jobs, files = copy(backup, Path(folder) / "restore")
        print(f"Restored work orders: {jobs}, verified files: {files}")


if __name__ == "__main__":
    drill(Path(__file__).resolve().parents[1] / "database")
