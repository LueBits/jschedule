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

## Observed Build Validation Results

Standalone builds with an explicit version (e.g. `.\build.ps1 com_jschedule 0`,
`.\build.ps1 lib_untisimport 0`) and a combined build (e.g.
`.\build_all.ps1 -Version 0`) complete successfully and produce:

- `build/com_jschedule_<version>.zip`
- `build/lib_untisimport_<version>.zip`
- `build/pkg_jschedule-<version>.zip`

Observed standalone archive entries include the central `LICENSE` at the archive
root and the patched extension manifest. Combined package archive entries are:

- `pkg_jschedule.xml` (package manifest)
- `LICENSE` (central license copy)
- `com_jschedule.zip` (nested component archive)
- `lib_untisimport.zip` (nested library archive)

`tests\ReleaseValidation.ps1` verifies for each generated archive:

- XML manifest parseability for `com_jschedule`, `lib_untisimport`, and `pkg_jschedule`
- `LueBit Labs` branding in all three manifests
- Central license presence and GPL v2 content
- Byte-identity between `src/lib_untisimport/LICENSE.txt` and root `LICENSE`
- License entry inside every ZIP
- Exclusion of tests, fixtures, caches, reports, vendor, and Joomla Core paths
- Required package entries (manifest, license, both child archives)
- Project-owned PHP header inventory (excludes `src/Joomla/`, vendor, tests,
  fixtures, and `script.php`)

PHPUnit suites cover both `com_jschedule` and `lib_untisimport` and pass with
108 tests and 343 assertions.

The clean Joomla install, upgrade, and uninstall smoke test requires a Joomla
test instance and has not been executed locally; the package manifest and child
references follow Joomla package conventions and remain ready for that
environment validation.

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
