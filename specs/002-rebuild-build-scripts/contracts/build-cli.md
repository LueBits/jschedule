# Contract: Consolidated Build Script

## Command

```
.\build.ps1 -package <com_jschedule|lib_untisimport|pkg_jschedule> [-version <version>] [-force]
```

## Parameters

### `-package` (required)

Accepted values: `com_jschedule`, `lib_untisimport`, `pkg_jschedule`.
- Omitted or empty → terminating error: "The -package parameter is required. Please select one of: com_jschedule, lib_untisimport, or pkg_jschedule."
- Invalid → rejected by `ValidateSet` attribute (FR-005/FR-006).

### `-version` (optional)

- Explicit `<version>` → used verbatim.
- Empty or keyword `git` → resolved via GitVersion `/showvariable SemVer`.
- GitVersion unavailable when a resolution is required → terminating error: "GitVersion is required when version 'git' is requested."
- Resolved concrete version always patches manifest (and `joomla.asset.json` for `com_jschedule`) in staging; never invents a hard-coded version.

### `-force` (optional switch)

- Default `$false`: existing target ZIPs in `build/` are not replaced.
- `$true`: existing target files in `build/` are overwritten (FR-004), including dependent child archives when `-package pkg_jschedule` is requested.

## Package Behaviors

### Standalone `com_jschedule`

Builds `build/com_jschedule_<version>.zip` from `src/com_jschedule/`.
- Includes the central root `LICENSE`.
- Patches staged `jschedule.xml` `<version>` and `joomla.asset.json` `version`.
- Destination collision follows `-force`.
- Fails before archive creation/replacement if root `LICENSE` is missing.

### Standalone `lib_untisimport`

Builds `build/lib_untisimport_<version>.zip` from `src/lib_untisimport/`.
- Includes the central root `LICENSE`.
- Destination collision follows `-force`.
- Fails before archive creation/replacement if root `LICENSE` is missing.

### Combined `pkg_jschedule`

Builds `build/pkg_jschedule-<version>.zip` from `src/pkg_jschedule/`.
- First ensures dependent packages `com_jschedule` and `lib_untisimport` are built (FR-003): missing children are built; existing children are rebuilt with `-force`; otherwise reused.
- Stages `pkg_jschedule.xml` (version patched), the central root `LICENSE`, and child archives copied as `com_jschedule.zip` and `lib_untisimport.zip` per the package manifest `<files>` ids.
- Output contains: `pkg_jschedule.xml`, `LICENSE`, `com_jschedule.zip`, `lib_untisimport.zip`.
- Destination collision follows `-force`.
- Fails if a required child archive or license is unavailable.
- Validates final ZIP entries before reporting success.

## Failure Contract

- All failures are terminating and leave existing destinations untouched (unless `-force` replacement is committed).
- Temporary staging is removed on failure.
- Success messages:
  - `Created standalone archive: <path>`
  - `Created package archive: <path>`

## Superseded Entry Point

`build_all.ps1` is removed. Its combined-build behavior is provided by `-package pkg_jschedule` and is documented in [quickstart.md](./quickstart.md).
