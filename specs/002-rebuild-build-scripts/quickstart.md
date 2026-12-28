# Quickstart: Consolidated Build Script

## Prerequisites

- Windows PowerShell 5.1 or newer
- GitVersion (required only when version must be resolved via `git`/empty default)
- Repository root `LICENSE` present

The build is invoked from the repository root. All paths below are project-relative.

## Parameter Validation

1. Run `.\build.ps1` without `-package`.
   - Expected: terminating error listing `com_jschedule`, `lib_untisimport`, `pkg_jschedule`.
2. Run `.\build.ps1 -package nonexistent`.
   - Expected: rejected by `ValidateSet` before any build action.
3. Run `.\build.ps1 -version git` without GitVersion installed.
   - Expected: terminating error `GitVersion is required when version 'git' is requested.`

## Standalone Component Build

1. Run `.\build.ps1 -package com_jschedule`.
   - Expected: `build/com_jschedule_<version>.zip` exists and contains `jschedule.xml`, `LICENSE`, and component sources; excludes tests/fixtures/vendor/Core.
2. Run `.\build.ps1 -package lib_untisimport`.
   - Expected: `build/lib_untisimport_<version>.zip` exists and contains `untisimport.xml`, `LICENSE`, and library sources.

## Combined Package Build

1. Run `.\build.ps1 -package pkg_jschedule`.
   - Expected: child archives `com_jschedule.zip` and `lib_untisimport.zip` exist inside `build/pkg_jschedule-<version>.zip`, together with `pkg_jschedule.xml` and `LICENSE`.
2. Inspect with `tests/ReleaseValidation.ps1`:
   - Package archive contains `pkg_jschedule.xml`, `LICENSE`, `com_jschedule.zip`, `lib_untisimport.zip`.
   - Every ZIP contains `LICENSE`.
   - ZIPs exclude tests/fixtures/cache/reports/vendor/Joomla content.

## Force Overwrite

1. Run `.\build.ps1 -package com_jschedule` once.
2. Run `.\build.ps1 -package com_jschedule` again without `-force`.
   - Expected: terminating error `Destination ZIP already exists and will not be replaced`.
3. Run `.\build.ps1 -package com_jschedule -force` again.
   - Expected: existing ZIP replaced successfully.
4. Run `.\build.ps1 -package pkg_jschedule -force` once.
   - Expected: children rebuilt and package archive replaced successfully.

## License Failure Test

1. Temporarily rename root `LICENSE`.
2. Run any build command (`-package com_jschedule` or `-package pkg_jschedule`).
   - Expected: terminating error `Required central license not found` before any output archive is created or replaced.
3. Restore `LICENSE`.

## Explicit Version Build

1. Run `.\build.ps1 -package com_jschedule -version 1.2.3`.
   - Expected: `build/com_jschedule_1.2.3.zip` contains a patched manifest version `1.2.3`.
2. Run `.\build.ps1 -package pkg_jschedule -version 1.2.3`.
   - Expected: `build/pkg_jschedule-1.2.3.zip` contains `pkg_jschedule.xml` with version `1.2.3` plus child archives built with the same version.

## GitVersion Version Build

1. Run `.\build.ps1 -package com_jschedule -version git` (or omit `-version`).
   - Expected: archive filename carries the Semantic Version reported by GitVersion.

## References

- CLI parameter contract: [contracts/build-cli.md](contracts/build-cli.md)
- Build artifact names and excluded contents: [data-model.md](data-model.md)
- Existing release assertions: `tests/ReleaseValidation.ps1`
