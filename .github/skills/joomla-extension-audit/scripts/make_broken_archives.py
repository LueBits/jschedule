#!/usr/bin/env python3
"""Create harmless defective ZIP files for testing error handling."""
import io
import sys
import zipfile
from pathlib import Path

CONTENT = b"test content " * 200


def build(name="file.txt"):
    buf = io.BytesIO()
    with zipfile.ZipFile(buf, "w", zipfile.ZIP_STORED) as z:
        z.writestr(name, CONTENT)
    return buf.getvalue()


def main():
    if len(sys.argv) != 2:
        sys.exit("usage: make_broken_archives.py <output-dir>")
    out = Path(sys.argv[1])
    out.mkdir(parents=True, exist_ok=True)
    good = build()
    damaged = good.replace(b"test content", b"TEST content", 1)
    files = {
        "valid.zip": good,
        "empty.zip": b"",
        "not-a-zip.zip": b"plain text, not an archive\n",
        "truncated.zip": good[: len(good) // 2],
        "bad-crc.zip": damaged,
        "no-entries.zip": b"PK\x05\x06" + bytes(18),
        "traversal.zip": build("../outside-test.txt"),
    }
    for filename, data in files.items():
        (out / filename).write_bytes(data)
        print(out / filename)


if __name__ == "__main__":
    main()
