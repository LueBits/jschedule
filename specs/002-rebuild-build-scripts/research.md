# Research: Rebuild Build Scripts

## 1. Script Consolidation

- **Decision**: One PowerShell script `build.ps1` replaces both `build.ps1` and `build_all.ps1`. The former `build_all.ps1` entry point is removed; its behavior is provided by `-package pkg_jschedule`.
- **Rationale**: Both scripts share staging, license handling, version resolution, archive creation, and validation logic. A single script removes duplicated helper functions (e.g., `Assert-CentralLicense`, staging/copying, ZIP creation) and one CLI surface.
- **Alternatives considered**:
  - Keep two separate build scripts (duplicated maintenance, rejected).
  - Keep `build_all.ps1` as a thin wrapper calling `build.ps1 -package pkg_jschedule` (rejected — user explicitly asked for "one is enough").

## 2. CLI Surface (`-package`, `-version`, `-force`)

- **Decision**: `-package <com_jschedule|lib_untisimport|pkg_jschedule>` (ValidateSet), `-version <string>`, `-force` switch.
- **Rationale**: Matches FR-001/FR-005/FR-006 requirements; preserves existing positional usage patterns while making the parameter set explicit. ValidateSet rejects invalid names (FR-005); an omitted or empty value triggers a terminating error listing the three valid names (FR-006). `-force` overwrites target files only when set (FR-004).
- **Alternatives considered**:
  - Positional parameters only (rejected — no longer discoverable via help).
  - Interactive confirmation prompt before building (rejected — non-interactive builds required).

## 3. Required `-package` Parameter

- **Decision**: `-package` is mandatory. When omitted or empty, the build fails with a clear message:
  ```
  The -package parameter is required. Please select one of: com_jschedule, lib_untisimport, or pkg_jschedule.
  ```
- **Rationale**: FR-006 requires the `/package` parameter; the project's requirements checklist resolved this clarification ("default behavior when /package parameter is omitted — decided to require the parameter, consistent with existing build.ps1 which marks -name as mandatory").
- **Alternatives considered**:
  - Default to `pkg_jschedule` when omitted (spec edge case line in spec.md conflicts with the resolved checklist decision). Rejected.

## 4. Version Resolution

- **Decision**: Explicit `-version <value>` wins; otherwise (empty or keyword `git`) GitVersion Semantic Version is used; if GitVersion unavailable → terminating error.
- **Rationale**: Preserves old scripts' behavior (`.\build.ps1 com_jschedule git`, `.\build_all.ps1 -Version <version>`); never invent a hard-coded package version (Phase 5 acceptance T031).
- **Alternatives considered**:
  - Hard-coded default version (rejected — violates "never invent a hard-coded package version" and breaks per-version releases).
  - Empty string means "use current repo version" without resolving (rejected — would produce broken filenames like `com_jschedule_.zip`).

## 5. Dependency Handling for `pkg_jschedule`

- **Decision**: Requesting `-package pkg_jschedule` builds (or rebuilds with `-force`) the required child archives first:
  - Missing children are built.
  - Existing children are rebuilt when `-force` is set.
  - Otherwise they are reused (research.md decision, consistent with prior `build_all.ps1` reuse behavior and FR-003).
  - Children are stored at `build/com_jschedule_<version>.zip` and `build/lib_untisimport_<version>.zip` and copied into the package as `com_jschedule.zip` and `lib_untisimport.zip` per the package manifest `<files>` ids.
- **Rationale**: FR-003 requires dependent packages to be built when `pkg_jschedule` is requested; keeps "will not be replaced" collision policy intact; matches previous standalone build conventions.
- **Alternatives considered**:
  - Always rebuild children unconditionally (fails on second run unless `-force`).
  - Never rebuild children (stale archives remain, violating FR-003).

## 6. Force Semantics (`-force`)

- **Decision**: `-force` overwrites existing target files in `build/` for the requested package and any dependent children being assembled.
- **Rationale**: FR-004: "System MUST overwrite existing target files in the build folder when /force is used".
- **Alternatives considered**:
  - Interactive confirmation before overwriting (rejected — non-interactive builds).
  - Silent skip of existing targets (violates FR-004).

## 7. License Inclusion

- **Decision**: Central root `LICENSE` is always staged into every generated archive (standalone and package) and copied into staging roots; source copies are preserved untouched.
- **Rationale**: FR-002: "Every built package contains the LICENSE file from root directory"; ReleaseValidation.ps1 expects central LICENSE + library license match.
- **Alternatives considered**:
  - Copy each child's own `LICENSE.txt` into the parent archive (rejected — centralizes license, prevents drift, and matches 001 decision "Retain root LICENSE as the only project license source").

## 8. Archive Naming Conventions

- **Standalone builds**:
  - `build/com_jschedule_<version>.zip`
  - `build/lib_untisimport_<version>.zip`
- **Package build**:
  - `build/pkg_jschedule-<version>.zip`
- **Child entries inside package** (per `pkg_jschedule.xml` `<files>`):
  - `com_jschedule.zip`, `lib_untisimport.zip` (unversioned names).
- **Rationale**: Backward compatibility with 001 contracts/build-cli.md and ReleaseValidation.ps1 (which filters `pkg_jschedule-*.zip`), plus existing release naming.

## 9. Validation Approach

- Keep ZIP entry validation after creation (names, manifests, licenses, exclusion rules).
- Use existing `tests/ReleaseValidation.ps1` assertions unchanged.
- No new PHPUnit/Pester framework needed; quickstart scenarios cover functional validation.

## 10. PowerShell Compatibility

- Windows PowerShell 5.1-compatible syntax: `Set-StrictMode -Version Latest`, `Add-Type System.IO.Compression.FileSystem`, forward-slash ZIP entry switch `[IO.Compression.ZipFile]::CreateFromDirectory(..., UseBackslash=$false)`.
- No jQuery/chosen; no dynamic properties; typed properties where appropriate.

## Resolved Clarifications

- **FR-006 vs. spec edge case**: Spec edge case states that running `build.ps1 -force` without `-package` proceeds with the default package build; the requirements checklist resolved this in favor of requiring `-package` (consistent with existing `build.ps1`). Implemented FR-006.
- **Dependency build/reuse policy**: As described in §5 above.
- **Single-script consolidation**: User input "One is enough" — implemented `build.ps1`; `build_all.ps1` deleted.
- **`-force` semantics**: Overwrite only when set (FR-004).
- **Version precedence**: Explicit > GitVersion ('git') > unresolvable → error.
- **No new frameworks**: Confirmed Joomla MVC/Service Architecture stays out of the build tooling.
