# Implementation Plan: Rebuild Build Scripts

**Branch**: `002-rebuild-build-scripts` | **Date**: 2026-12-27 | **Spec**: [spec.md](./spec.md)

## Summary

Consolidate `build.ps1` and `build_all.ps1` into a single PowerShell build script (`build.ps1`) that creates installable Joomla archives for `com_jschedule`, `lib_untisimport`, and `pkg_jschedule`.

The script exposes `-package <name>`, `-version <version>`, and `-force`. Requesting `pkg_jschedule` builds the required child archives first and assembles the combined package. Every archive includes the central root `LICENSE`. `-package` is required; an omitted or invalid value fails with a clear message. `-force` overwrites existing target files in `build/`. The former `build_all.ps1` entry point is removed; its behavior is provided by `-package pkg_jschedule`.

## Technical Context

**Language/Version**: Windows PowerShell 5.1-compatible script (existing repo convention: `Set-StrictMode -Version Latest`, `Add-Type System.IO.Compression.FileSystem`, .NET `ZipFile` APIs).

**Primary Dependencies**: .NET Framework `System.IO.Compression` (`ZipFile`), GitVersion (`/showvariable SemVer`; optional unless a version must be resolved), Joomla extension manifests (`jschedule.xml`, `untisimport.xml`, `pkg_jschedule.xml`).

**Storage**: None. Temporary staging under `%TEMP%`; final archives in `build/`.

**Testing**: Scenario runs documented in [quickstart.md](./quickstart.md); existing `tests/ReleaseValidation.ps1` archive/manifest assertions; no PHPUnit impact (no PHP changes).

**Target Platform**: Windows maintainers using Windows PowerShell 5.1 or newer.

**Project Type**: Build tooling (single CLI script) for Joomla extension distribution.

**Performance Goals**: Bounded local operation; no runtime performance target.

**Constraints**: One build entry point only (user decision: "One is enough"); preserve archive naming established in specs/001 (`build/com_jschedule_<version>.zip`, `build/lib_untisimport_<version>.zip`, `build/pkg_jschedule-<version>.zip`); keep `tests/ReleaseValidation.ps1` passing unchanged; no new frameworks; no PHP/Joomla source changes.

**Scale/Scope**: Rewrite of one script, removal of one script, README usage update, no application code.

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Gate | Result | Notes |
|---|---|---|
| I. Joomla Service Architecture | Pass | Build tooling only; no Controller/Model/Service/Domain code is touched. |
| II. Joomla 6 / Modern PHP standards | Pass | No PHP files are modified. |
| III. Security and data access | Pass | No database, user input, or template changes; no secrets handled. |
| IV. Integrations and frontend | Pass | UNTIS integration and frontend assets are untouched. |
| V. Testing and quality | Pass | Build behavior is verified by quickstart scenarios and `tests/ReleaseValidation.ps1`; PHPUnit suites are unaffected. |
| Development workflow (Spec Kit artifacts) | Pass | This plan, research, data model, contracts, and quickstart follow the Spec Kit workflow. |
| Minimal change / third-party preservation | Pass | `src/Joomla/` and `vendor/` remain untouched; only build scripts and README change. |

Post-design re-check: no constitution violation is identified.

## Project Structure

### Documentation (this feature)

```text
specs/002-rebuild-build-scripts/
├── spec.md              # feature specification (input)
├── plan.md              # this file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
└── contracts/
    └── build-cli.md     # Phase 1 output
```

### Source Code (repository root)

```text
build.ps1               # single consolidated build entry point (rewritten)
build_all.ps1           # removed (superseded by build.ps1 -package pkg_jschedule)
build/                  # generated archives (output only)
src/com_jschedule/      # component source (unchanged)
src/lib_untisimport/    # library source (unchanged)
src/pkg_jschedule/      # package manifest (unchanged)
tests/ReleaseValidation.ps1  # existing release validation (must keep passing)
README.md               # build usage documentation (updated)
```

**Structure Decision**: Consolidate both scripts into one `build.ps1` implementing the `-package`/`-version`/`-force` CLI; remove `build_all.ps1`; its functionality is provided by `-package pkg_jschedule`.

## Implementation Phases

### Phase 1: Consolidated CLI Surface

**Affected files**: `build.ps1`

**Concrete changes**:
- Replace positional `-name`/`-version` parameters with `-package` (`ValidateSet` com_jschedule|lib_untisimport|pkg_jschedule), `-version`, `-force`.
- `-package` omitted or empty → terminating error listing the three valid names (FR-006).
- Invalid name → rejected by `ValidateSet` (FR-005).
- Version precedence: explicit `-version` value; otherwise (empty or `git`) GitVersion SemVer; GitVersion unavailable → terminating error.
- Keep `StrictMode`, repo-root resolution, .NET ZipFile usage, ZIP entry backslash switch.

**Dependencies**: none

**Acceptance criteria**:
- Omitted/empty `-package` produces a clear terminating message listing valid names.
- Invalid names are rejected before any build action.
- Version resolution follows documented precedence and never invents a version.

**Tests**: quickstart "Parameter validation" scenarios.

### Phase 2: Standalone Archive Builds with `-force`

**Affected files**: `build.ps1`

**Concrete changes**:
- Keep staging copy with existing exclusions, central LICENSE check + staging, manifest version patch, `joomla.asset.json` version patch for `com_jschedule`, ZIP creation and entry validation.
- Destination collision: existing target ZIP without `-force` → terminating error; with `-force` → replace target (FR-004).

**Dependencies**: Phase 1.

**Acceptance criteria**:
- `build/com_jschedule_<version>.zip` and `build/lib_untisimport_<version>.zip` contain sources + `LICENSE` + manifest.
- Existing archives are not replaced without `-force` and are replaced with `-force`.
- Missing root LICENSE aborts before any output change.

**Tests**: quickstart standalone and force scenarios; license failure test.

### Phase 3: `pkg_jschedule` Orchestration

**Affected files**: `build.ps1`

**Concrete changes**:
- `-package pkg_jschedule` first ensures both child archives exist: build missing children, rebuild existing children when `-force` is set, otherwise reuse them (research.md decision).
- Children are built with the same resolved version and stored as `build/com_jschedule_<version>.zip` / `build/lib_untisimport_<version>.zip`.
- Package staging: `pkg_jschedule.xml` (version patched), root `LICENSE`, child archives copied as `com_jschedule.zip` and `lib_untisimport.zip` (names from the package manifest `<files>` ids).
- Output `build/pkg_jschedule-<version>.zip`; validate entries `pkg_jschedule.xml`, `LICENSE`, `com_jschedule.zip`, `lib_untisimport.zip`.
- Package destination collision follows the same `-force` rule.

**Dependencies**: Phase 2.

**Acceptance criteria**: FR-002/FR-003/FR-004 satisfied for the package; package entries validated; failure leaves no partial output.

**Tests**: quickstart package scenario; ReleaseValidation package assertions.

### Phase 4: Remove `build_all.ps1` and Update Documentation

**Affected files**: `build_all.ps1` (deleted), `README.md`

**Concrete changes**:
- Delete `build_all.ps1`.
- Update README "Standalone Builds" and "Combined Package Build" sections to the new CLI; remove `build_all.ps1` examples; document `-force` and version behavior.

**Dependencies**: Phase 3.

**Acceptance criteria**: exactly one build entry point remains; documentation matches the implemented CLI; no stale `build_all.ps1` references outside historical specs.

**Tests**: repo grep for `build_all`; README review.

### Phase 5: Verification

**Affected files**: none (verification only)

**Dependencies**: Phases 1-4

**Acceptance criteria**: all quickstart scenarios pass; `tests/ReleaseValidation.ps1` passes unchanged.

**Tests**: full quickstart run.

## Complexity Tracking

No constitution violations require justification.

## Open Decisions

All clarifications resolved in [research.md](./research.md):

- Required `-package` parameter (FR-006) vs. spec edge case "/force without /package → default package build": resolved via requirements checklist — `-package` mandatory when omitted → clear error.
- `pkg_jschedule` dependency build/reuse policy: build missing children; rebuild when `-force`; otherwise reuse (consistent with prior `build_all.ps1` behavior and FR-003).
- Version precedence: explicit value; otherwise GitVersion ('git' keyword); GitVersion unavailable → error.
- Single-script consolidation vs. two scripts: user decision "One is enough" (consolidated `build.ps1`, removed `build_all.ps1`).
- `-force` semantics: overwrite existing target ZIPs only when explicitly set; FR-004.
- `build_all.ps1` removal: superseded by `-package pkg_jschedule`; docs updated in Phase 4.

---