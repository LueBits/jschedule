# Quickstart: Release Validation

## Prerequisites

- Windows with PowerShell
- GitVersion for `git` version builds
- PHP 8.2 or newer
- Composer dependencies restored
- A Joomla test installation

## Repository and License Checks

1. Confirm root `LICENSE` exists and contains GPL v2 and later-version permission.
2. Compare `src/lib_untisimport/LICENSE.txt` with the root license.
3. Run PHP syntax/lint checks.
4. Run existing PHPUnit suites.

## Build Validation

1. Run standalone component and library builds.
2. Inspect both ZIP files.
3. Run `build_all.ps1`.
4. Inspect `build/pkg_jschedule-<version>.zip`.

Expected package entries include:

- Package manifest
- Central `LICENSE`
- Component child archive
- Library child archive

## Failure Test

1. Temporarily rename root `LICENSE`.
2. Start a standalone or combined build.
3. Confirm failure occurs before output replacement.
4. Restore `LICENSE`.

## Explicit and GitVersion Builds

- Run `.\build.ps1 com_jschedule <version>` and `.\build.ps1 lib_untisimport <version>`
  for explicit standalone filenames.
- Run `.\build_all.ps1 -Version <version>` for an explicit package filename.
- Run `.\build.ps1 com_jschedule git`, `.\build.ps1 lib_untisimport git`, or
  `.\build_all.ps1` to use GitVersion-derived Semantic Versions.
- After each build, confirm the `build/` filename and inspect the archive entries.

## Joomla Test

1. Install the combined package on a clean Joomla installation.
2. Confirm `com_jschedule` and `lib_untisimport` are registered.
3. Exercise one UNTIS import.
4. Upgrade and confirm existing data remains.
5. Uninstall and confirm child extension cleanup.

## Package Contents and Versioning

- The package technical ID is `pkg_jschedule`.
- `com_jschedule` and `lib_untisimport` remain independently versioned child extensions.
- Package ZIP names use `build/pkg_jschedule-<version>.zip`.
- Standalone component and library ZIP names remain versioned by their own build commands.
- The root `LICENSE` is copied into standalone and package staging; source licenses are preserved.

## License Removal Failure

Temporarily rename the root `LICENSE`, run a standalone or combined build, and
confirm it terminates with a clear license error before it modifies or replaces
an existing destination archive. Restore `LICENSE` before subsequent builds.
