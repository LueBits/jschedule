#!/usr/bin/env python3

import fnmatch
import os
import re
import shutil
import sys
import tempfile
import xml.etree.ElementTree as ET
import zipfile

from pathlib import Path


SCRIPT_DIR = Path(__file__).resolve().parent
REPO_ROOT = SCRIPT_DIR.parent

LICENSE_SOURCE = REPO_ROOT / "LICENSE"
BUILD_ROOT = REPO_ROOT / "build"

EXCLUDED_DIRECTORIES = {
    ".git", ".svn", "vendor", "tests", "fixtures",
    "__pycache__", ".phpunit.cache", ".pytest_cache",
    "build", "build_reports", "reports", "cache", "tmp",
    "node_modules", "Joomla",
}

EXCLUDED_FILES = [
    "*.log", "*.tmp", "*.cache", ".DS_Store", "Thumbs.db",
]

PACKAGES = {
    "com_jschedule": {
        "source": REPO_ROOT / "src/com_jschedule",
        "manifest": "jschedule.xml",
        "archive": "com_jschedule_{version}.zip",
    },
    "lib_untisimport": {
        "source": REPO_ROOT / "src/lib_untisimport",
        "manifest": "untisimport.xml",
        "archive": "lib_untisimport_{version}.zip",
    },
    "pkg_jschedule": {
        "source": REPO_ROOT / "src/pkg_jschedule",
        "manifest": "pkg_jschedule.xml",
        "archive": "pkg_jschedule-{version}.zip",
    },
}


def fail(message):
    raise RuntimeError(message)


def assert_license():
    if not LICENSE_SOURCE.is_file():
        fail(f"Required central license not found: {LICENSE_SOURCE}")

    content = LICENSE_SOURCE.read_text(encoding="utf-8")

    required = [
        "GNU GENERAL PUBLIC LICENSE",
        "Version 2, June 1991",
        "either version 2 of the License, or",
        "at your option",
    ]

    if not all(item in content for item in required):
        fail("Central license does not contain GPL v2 or later permission.")


def copy_release_source(source, destination):
    destination.mkdir(parents=True, exist_ok=True)

    for item in source.iterdir():
        if item.is_dir():
            if item.name not in EXCLUDED_DIRECTORIES:
                shutil.copytree(
                    item,
                    destination / item.name,
                    ignore=shutil.ignore_patterns(
                        *EXCLUDED_FILES,
                        *EXCLUDED_DIRECTORIES,
                    ),
                    dirs_exist_ok=True,
                )
        elif not any(fnmatch.fnmatch(item.name, p) for p in EXCLUDED_FILES):
            shutil.copy2(item, destination / item.name)


def update_manifest(path, version):
    tree = ET.parse(path)
    root = tree.getroot()

    version_node = root.find("version")

    if version_node is None:
        fail(f"Version node not found in manifest: {path}")

    version_node.text = version
    tree.write(path, encoding="utf-8", xml_declaration=True)


def validate_archive(path, manifest, combined=False):
    with zipfile.ZipFile(path, "r") as archive:
        entries = archive.namelist()

    required = {"LICENSE", manifest}

    if combined:
        required.update({
            "com_jschedule.zip",
            "lib_untisimport.zip",
        })

    missing = required - set(entries)

    if missing:
        path.unlink(missing_ok=True)
        fail(f"Archive is missing required entries: {missing}")

    excluded = [
        entry for entry in entries
        if re.search(
            r"(^|/)(tests?|fixtures?|caches?|tmp|reports?|vendor)(/|$)"
            r"|(^|/)Joomla/",
            entry,
        )
    ]

    if excluded:
        path.unlink(missing_ok=True)
        fail(f"Archive contains excluded content: {excluded}")


def build_package(package_name, version, force=False):
    config = PACKAGES[package_name]

    source = config["source"]
    manifest_name = config["manifest"]
    destination = BUILD_ROOT / config["archive"].format(
        version=version
    )

    combined = package_name == "pkg_jschedule"

    if not source.is_dir():
        fail(f"Extension source directory not found: {source}")

    manifest_path = source / manifest_name

    if not manifest_path.is_file():
        fail(f"Extension manifest not found: {manifest_path}")

    BUILD_ROOT.mkdir(parents=True, exist_ok=True)

    if destination.exists() and not force:
        fail(f"Destination ZIP already exists: {destination}")

    if combined:
        for child in ("com_jschedule", "lib_untisimport"):
            child_archive = BUILD_ROOT / f"{child}_{version}.zip"

            if not child_archive.exists() or force:
                build_package(child, version, force)
            else:
                print(f"Reusing existing child archive: {child_archive}")

    with tempfile.TemporaryDirectory(
        prefix="jschedule-build-"
    ) as temp:
        staging = Path(temp) / "source"
        staging.mkdir(parents=True)

        if combined:
            shutil.copy2(manifest_path, staging / manifest_name)
            update_manifest(staging / manifest_name, version)

            for child in ("com_jschedule", "lib_untisimport"):
                shutil.copy2(
                    BUILD_ROOT / f"{child}_{version}.zip",
                    staging / f"{child}.zip",
                )
        else:
            copy_release_source(source, staging)

            staged_manifest = staging / manifest_name

            if staged_manifest.is_file():
                update_manifest(staged_manifest, version)

            if package_name == "com_jschedule":
                asset_file = source / "joomla.asset.json"

                if asset_file.is_file():
                    asset_destination = staging / "media/joomla.asset.json"

                    if not asset_destination.parent.is_dir():
                        fail(f"Asset destination directory missing: {asset_destination.parent}")

                    content = asset_file.read_text(encoding="utf-8")
                    content = re.sub(
                        r'"version"\s*:\s*"[^"]*"',
                        f'"version": "{version}"',
                        content,
                    )
                    asset_destination.write_text(content, encoding="utf-8")

        shutil.copy2(LICENSE_SOURCE, staging / "LICENSE")

        if force:
            destination.unlink(missing_ok=True)

        try:
            with zipfile.ZipFile(
                destination,
                "w",
                compression=zipfile.ZIP_DEFLATED,
            ) as archive:
                for file in sorted(staging.rglob("*")):
                    if file.is_file():
                        archive.write(
                            file,
                            file.relative_to(staging).as_posix(),
                        )

            validate_archive(destination, manifest_name, combined)

        except Exception:
            destination.unlink(missing_ok=True)
            raise

    kind = "package" if combined else "standalone archive"
    print(f"Created {kind}: {destination}")


def main():
    if len(sys.argv) < 3:
        fail(
            "Usage: build.py "
            "<com_jschedule|lib_untisimport|pkg_jschedule> "
            "<version> [--force]"
        )

    package = sys.argv[1]
    version = sys.argv[2]
    force = "--force" in sys.argv[3:]

    if package not in PACKAGES:
        fail(f"Invalid package: {package}")

    if not version.strip():
        fail("Version must not be empty.")

    assert_license()
    build_package(package, version, force)


if __name__ == "__main__":
    try:
        main()
    except Exception as error:
        print(f"ERROR: {error}", file=sys.stderr)
        sys.exit(1)
