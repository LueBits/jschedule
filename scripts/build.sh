#!/usr/bin/env bash
set -Eeuo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd -- "$SCRIPT_DIR/.." && pwd)"

usage() {
    echo "Usage: $0 <package> [version|git] [--force]"
    echo "Packages: com_jschedule, lib_untisimport, pkg_jschedule"
    exit 1
}

PACKAGE="${1:-}"
VERSION="${2:-git}"
FORCE="${3:-}"

[[ -n "$PACKAGE" ]] || usage

case "$PACKAGE" in
    com_jschedule|lib_untisimport|pkg_jschedule) ;;
    *) echo "Invalid package: $PACKAGE" >&2; exit 1 ;;
esac

if [[ "$FORCE" != "" && "$FORCE" != "--force" ]]; then
    usage
fi

if [[ "$VERSION" == "git" || -z "$VERSION" ]]; then
    if ! command -v GitVersion >/dev/null 2>&1; then
        echo "GitVersion is required when version 'git' is requested." >&2
        exit 1
    fi

    VERSION="$(GitVersion /showvariable SemVer | tr -d '\r\n')"

    [[ -n "$VERSION" ]] || {
        echo "GitVersion did not return a semantic version." >&2
        exit 1
    }

    echo "Version from GitVersion: $VERSION"
fi

ARGS=("$PACKAGE" "$VERSION")

if [[ "$FORCE" == "--force" ]]; then
    ARGS+=("--force")
fi

exec python3 "$SCRIPT_DIR/build.py" "${ARGS[@]}"
