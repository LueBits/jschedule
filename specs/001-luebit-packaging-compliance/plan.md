# Implementation Plan: LueBit Labs Publishing and Joomla Package Distribution

**Branch**: `001-luebit-packaging-compliance` | **Date**: 2026-12-16 | **Spec**: [spec.md](./spec.md)

## Summary

Prepare JSchedule for release by adding a consistent LueBit Labs publisher identity and GPL-2.0-or-later metadata, preserving third-party and Joomla Core files, and adding a Joomla `pkg_jschedule` package that bundles the existing `com_jschedule` component and `lib_untisimport` library.

The implementation will extend the existing PowerShell build rather than add a second build system. Standalone ZIP creation remains supported. A reusable staging/license function will copy the root `LICENSE` into release staging. A package staging directory will contain the package manifest and nested standalone extension archives. Final package and standalone archive contents will be validated before release output is considered complete.

## Technical Context

**Language/Version**: PowerShell 5.1-compatible scripts; existing PHP source; PHP/Joomla compatibility limits confirmed during implementation.

**Primary Dependencies**: Joomla 6 package/component/library manifests, `.NET` ZipFile APIs, Composer test dependencies, PHPUnit, phplint/PHPStan, XML parser.

**Storage**: No new database schema or persistent storage. Existing Joomla SQL install/uninstall behavior remains unchanged.

**Testing**: PHPUnit suites for `com_jschedule` and `lib_untisimport`; XML parsing; ZIP structure inspection; PHP syntax/lint; repository vendor-change checks.

**Target Platform**: Local Windows maintainers and a supported Joomla installation.

**Project Type**: Joomla component/library/package distribution with PowerShell build tooling.

**Performance Goals**: No application runtime performance target; package creation must finish successfully as a bounded local operation with clear failure output.

**Constraints**: Preserve technical IDs and namespaces, no Core/vendor changes, no external update server, no database changes, no duplicate license maintenance source.

**Scale/Scope**: Existing `com_jschedule`, existing `lib_untisimport`, one new package metadata directory, build scripts, documentation, and focused quality checks.

## Constitution Check

| Gate | Result | Notes |
|---|---|---|
| Preserve Joomla MVC and architecture | Pass | No application logic refactoring is planned. |
| PHP/Joomla modernization | Pass | No runtime application implementation is required. New build helpers follow existing PowerShell conventions. |
| Security/data access | Pass | No database, input, or controller behavior changes. |
| UNTIS integration isolation | Pass | Existing library remains standalone and is not rewritten. |
| Testing quality | Pass | Add focused archive, manifest, license, and header checks. |
| Minimal repository change | Pass | Extend existing build scripts and add package/build-test artifacts only. |
| Third-party/Core preservation | Pass | Vendor, Core, and dependency licenses are excluded from source-change scope. |

Post-design re-check: no constitution violation is identified.

## Project Structure

### Documentation

```text
specs/001-luebit-packaging-compliance/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
└── contracts/
    ├── build-cli.md
    └── package-manifest.md
```

### Source and Build Areas

```text
src/
├── com_jschedule/                 # existing component
├── lib_untisimport/               # existing standalone Joomla library
└── pkg_jschedule/                 # new package manifest and package metadata

build/                             # existing generated ZIP/report output
build.ps1                          # existing standalone build entry point
build_all.ps1                      # existing local build orchestration
LICENSE                            # central project license source
README.md
```

**Structure Decision**: Keep the existing source layout. Add only `src/pkg_jschedule/` for package metadata. Package child entries reference nested component/library archives, each built from its existing source directory. Reuse `build.ps1`/`build_all.ps1`; do not introduce another build framework.

## Implementation Phases

### Phase 1: Repository and License Analysis

**Affected files**
- `LICENSE`
- `src/com_jschedule/jschedule.xml`
- `src/lib_untisimport/untisimport.xml`
- `src/lib_untisimport/LICENSE.txt`
- `build.ps1`
- `build_all.ps1`
- `composer.json`
- `composer.lock`
- `src/com_jschedule/composer.json`

**Concrete changes**
- Record which PHP files are project-owned, Joomla Core-derived, vendor, or test/build code.
- Compare root `LICENSE` with `src/lib_untisimport/LICENSE.txt`.
- Verify GPL v2 or later wording and the absence of conflicting project license declarations.
- Inventory direct component-to-library references and other mandatory runtime dependencies.
- Record standalone manifest versions, PHP/Joomla constraints, archive names, and existing build behavior.

**Dependencies**: None.

**Acceptance criteria**
- Repository ownership boundaries are documented.
- The central license source and copy strategy are confirmed.
- Mandatory runtime libraries are identified by source evidence.
- Existing manifest and build behavior is captured without assumptions.

**Tests**
- License text check.
- Source-reference scan for `Lenne\UntisImport`.
- XML parser pass for existing manifests.
- Baseline standalone build and PHPUnit run.

### Phase 2: Branding and License Metadata

**Affected files**
- `src/com_jschedule/jschedule.xml`
- `src/lib_untisimport/untisimport.xml`
- Applicable project-owned PHP files under `src/com_jschedule/` and `src/lib_untisimport/src/`
- `README.md`
- Existing project documentation
- New `src/pkg_jschedule/pkg_jschedule.xml`

**Concrete changes**
- Set `<author>`, `<copyright>`, and `<license>` consistently for project-owned manifests.
- Preserve `<name>`, `<packagename>`, technical element names, namespaces, and database declarations.
- Add the standard project header only to clearly owned PHP files.
- Correct the one known template-derived GPL v3 header in project code if ownership is clear.
- Do not alter existing copyright/license headers in vendor, Core, tests with external provenance, or third-party code.
- Add `GPL-2.0-or-later` where a machine-readable SPDX field is supported.
- Use 2026 for newly assigned project copyright unless repository or release evidence indicates another year.
- Remove fabricated README contact, domain, and support placeholders.

**Automatable rule**
- Detect project source roots and require a block containing `@copyright` and `@license` for newly added PHP files.
- Exclude vendor, `src/Joomla/`, tests, fixtures, and files with an existing third-party header from automatic replacement.

**Dependencies**: Phase 1 must identify owned vs. third-party files.

**Acceptance criteria**
- Manifests show LueBit Labs consistently.
- Technical IDs and namespaces remain unchanged.
- Project-owned headers use one license statement.
- Third-party and Core files remain unchanged.

**Tests**
- XML parsing and metadata assertions.
- Header inventory script that reports missing or conflicting project headers.
- Git diff excludes vendor and `src/Joomla/`.

### Phase 3: Central License and Build Integration

**Affected files**
- `build.ps1`
- `build_all.ps1`
- `src/com_jschedule/`
- `src/lib_untisimport/`
- `build/` artifacts

**Concrete changes**
- Add reusable PowerShell functions for license existence, temporary staging, license copying, archive validation, and non-destructive output handling.
- Resolve the repository root explicitly so builds do not depend on the caller's current directory.
- Before modifying source manifests or creating/replacing an archive, verify `LICENSE` exists and is readable.
- Stage standalone source copies rather than copying licenses directly into source directories where possible.
- Add `LICENSE` to every standalone archive root.
- Preserve existing third-party license files within their source staging areas.
- Add final ZIP entry validation and clear error messages.
- Avoid accidentally overwriting existing ZIPs; retain existing filename behavior but reject or clearly warn on replacement during package assembly.

**Dependencies**: Phase 1 license analysis; Phase 2 manifest consistency.

**Acceptance criteria**
- Missing root license stops build before output is replaced.
- Standalone component and library ZIPs include central license content.
- Third-party license files remain present and unmodified.
- Final archive entries can be read and validated.

**Tests**
- Build both standalone archives.
- Inspect ZIP entries.
- Temporarily rename `LICENSE` and verify a terminating pre-build failure.
- Verify dependency license files remain byte-identical.

### Phase 4: Joomla `pkg_jschedule`

**Affected files**
- `src/pkg_jschedule/pkg_jschedule.xml`
- `src/pkg_jschedule/LICENSE`
- `build_all.ps1`
- `build.ps1`
- Standalone `com_jschedule` and `lib_untisimport` manifest ZIP names

**Concrete changes**
- Create `src/pkg_jschedule/` with a Joomla package manifest and no application database or runtime code.
- Set package identity to `pkg_jschedule`, publisher LueBit Labs, GPL-2.0-or-later metadata, package version, and no invented update server.
- Include child extension archive entries for `com_jschedule` and `lib_untisimport`.
- Use package upgrade installation semantics while retaining standalone child upgrade manifests.
- Stage central license at the package root and in child archives only when license scope requires it.
- Keep child extensions independently installable and versionable.
- Do not add package scripts unless Joomla update/uninstall testing proves they are required.

**Dependencies**: Phases 1-3; stable standalone archive names.

**Acceptance criteria**
- Package manifest is valid XML and uses `pkg_jschedule`.
- Package ZIP contains package manifest, central license, component archive, and library archive.
- Child technical IDs and namespaces remain unchanged.
- A clean Joomla test installation registers both child extensions.

**Tests**
- XML validation.
- ZIP structure assertion.
- Clean Joomla install in the maintained test environment.
- Upgrade and uninstall smoke test.

### Phase 5: Build Script Refinement

**Affected files**
- `build.ps1`
- `build_all.ps1`
- `README.md`

**Concrete changes**
- Preserve standalone invocation syntax.
- Add `pkg_jschedule` orchestration to `build_all.ps1`.
- Define version precedence: explicit package version argument; otherwise existing GitVersion behavior; never invent a hard-coded package version.
- Keep component/library versions independent unless one explicit release version is useful for package metadata.
- Use staged directories and a final ZIP so partial builds are not mistaken for successful releases.
- Keep PowerShell-only implementation.

**Dependencies**: Phase 3 license helpers; Phase 4 package layout.

**Acceptance criteria**
- Standalone builds still run as before.
- Combined build produces `build/pkg_jschedule-<version>.zip`.
- ZIP names are traceable and existing artifacts are not replaced silently.
- Build output includes clear success/failure status.

**Tests**
- Test standalone commands.
- Test combined command.
- Test explicit version and GitVersion paths.
- Test destination collision behavior.

### Phase 6: Automated Quality Assurance

**Affected files**
- Focused test/check scripts in an existing or new repository-maintained location
- Existing PHPUnit configurations
- Build scripts

**Concrete changes**
- Add ZIP/package assertions for license, manifest, child IDs, and exclusion of tests/fixtures/caches/build reports.
- Add XML parse checks for project manifests.
- Add PHP syntax/lint and existing PHPUnit execution.
- Add Git diff checks that no vendor or Joomla Core file is modified.
- Add license/header inventory with explicit third-party exclusions.

**Dependencies**: Phases 2-5.

**Acceptance criteria**
- One focused verification command reports all archive and metadata failures clearly.
- PHP syntax, PHPUnit, XML, and package structure checks pass.
- No unintended vendor/Core changes appear.

**Tests**
- Existing PHPUnit suites.
- PHP syntax/lint.
- Package archive content test.
- Manifest and license header test.

### Phase 7: Documentation and Final Release Review

**Affected files**
- `README.md`
- Relevant existing project documentation
- `build_all.ps1` usage comments
- Package metadata

**Concrete changes**
- Document JSchedule product name and LueBit Labs publisher.
- State GPL-2.0-or-later and root `LICENSE`.
- Document standalone component/library builds and combined package build.
- Document package contents and installation steps.
- Document independent component/library versioning and package version concept.
- Remove or replace fake URLs, email addresses, support channels, and update-server claims.

**Dependencies**: All implementation phases.

**Acceptance criteria**
- Documentation matches manifests and generated archive behavior.
- Installation, build, library, license, and version concepts are complete.
- No invented contact/support/update information remains.

**Tests**
- Documentation consistency review.
- Final package build and clean Joomla install.
- Git diff review and archive checksum/list inspection.

## Complexity Tracking

No constitution or architecture violations require an exception.

## Open Decisions

1. Confirm that `LICENSE` and `src/lib_untisimport/LICENSE.txt` are identical before centralizing the library copy.
2. Confirm exact Joomla/PHP minimum versions from a supported runtime rather than copying existing README or manifest assumptions.
3. Confirm there are no mandatory runtime libraries besides `lib_untisimport` by testing the clean Joomla install.
4. Confirm package version precedence and final archive collision policy with the maintainer; no external release version is assumed.
5. Confirm through an actual Joomla test instance whether package scripts are required for update/uninstall cleanup.
