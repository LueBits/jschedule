# Tasks: LueBit Labs Publishing and Joomla Package Distribution

**Input**: Design documents from `/specs/001-luebit-packaging-compliance/`

**Prerequisites**: [plan.md](./plan.md), [spec.md](./spec.md), [research.md](./research.md), [data-model.md](./data-model.md), [contracts/](./contracts/)

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (for example US1, US2, US3)
- Include exact file paths in descriptions

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Confirm repository boundaries and establish the release baseline

- [ ] T001 Record the project-owned, third-party, Joomla Core, and build/test file boundaries in [specs/001-luebit-packaging-compliance/research.md](./research.md)
- [ ] T002 Verify that [LICENSE](../../../LICENSE) is valid GPL v2 text with later-version permission and record the result in [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md)
- [ ] T003 [P] Compare [src/lib_untisimport/LICENSE.txt](../../../src/lib_untisimport/LICENSE.txt) with [LICENSE](../../../LICENSE) byte-for-byte and record the exact outcome
- [ ] T004 [P] Inventory direct [src/com_jschedule/](../../../src/com_jschedule/) references to `Lenne\UntisImport` and confirm the mandatory library dependency
- [ ] T005 [P] Record existing standalone and package artifact conventions for [data-model.md Central License.Source path, Central License.Status, and Central License.Validation](./data-model.md)
- [ ] T006 [P] Record existing component metadata and constraints for [data-model.md Component.Technical name, Component.Source, Component.Manifest, Component.Namespace, and Component.Relationship](./data-model.md)
- [ ] T007 [P] Record existing library metadata and constraints for [data-model.md Library.Technical name, Library.Source, Library.Manifest, Library.Namespace, and Library.Relationship](./data-model.md)
- [ ] T008 [P] Record package and build conventions for [data-model.md Combined Package.Technical name, Combined Package.Source, Combined Package.Manifest, Combined Package.Children, Combined Package.Archive name, Combined Package.Update behavior, Build Artifact.Output directory, Build Artifact.Standalone names, Build Artifact.Package name, Build Artifact.Required contents, and Build Artifact.Excluded contents](./data-model.md)

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Add shared license/build behavior that every release story depends on

**CRITICAL**: No user story work can begin until this phase is complete

- [ ] T009 Implement repository-root and license existence/readability resolution in [build.ps1](../../../build.ps1), including [data-model.md Central License.Source path](./data-model.md)
- [ ] T010 Implement reusable staged-license copying and archive validation functions in [build.ps1](../../../build.ps1), preserving [data-model.md Central License.Distribution](./data-model.md)
- [ ] T011 Add pre-build destination collision handling to [build.ps1](../../../build.ps1) and [build_all.ps1](../../../build_all.ps1), preserving [data-model.md Build Artifact.Standalone names and Build Artifact.Package name](./data-model.md)
- [ ] T012 Refactor standalone staging in [build.ps1](../../../build.ps1) so ZIP creation is final-only and exclude tests, fixtures, caches, reports, vendor, and Joomla Core snapshots per [data-model.md Build Artifact.Excluded contents](./data-model.md)

**Checkpoint**: Shared release helpers and safe archive staging are ready

---

## Phase 3: User Story 1 - Distributor publishes a branded, compliant release (Priority: P1) 🎯 MVP

**Goal**: Produce branded, consistently licensed release metadata and archives without changing third-party or application behavior

**Independent Test**: Build a standalone release and inspect its manifests, LICENSE, project-owned headers, documentation, and ZIP exclusions

### Implementation for User Story 1

- [ ] T013 [P] [US1] Update [src/com_jschedule/jschedule.xml](../../../src/com_jschedule/jschedule.xml) with LueBit Labs author/copyright and the exact GPL-2.0-or-later Joomla license text while preserving `com_jschedule`, `Lenne\Component\JSchedule`, SQL, and namespace declarations from [data-model.md Component.Technical name, Component.Namespace, and Component.Relationship](./data-model.md)
- [ ] T014 [P] [US1] Update [src/lib_untisimport/untisimport.xml](../../../src/lib_untisimport/untisimport.xml) with LueBit Labs publisher metadata where ownership is clear while preserving `lib_untisimport`, `Lenne\UntisImport`, `libraryname`, and independent version declarations from [data-model.md Library.Technical name, Library.Namespace, and Library.Relationship](./data-model.md)
- [ ] T015 [P] [US1] Add or correct LueBit Labs and GPL project headers only in clearly owned PHP files under [src/com_jschedule/](../../../src/com_jschedule/) and [src/lib_untisimport/src/](../../../src/lib_untisimport/src/) while excluding third-party, Joomla Core, vendor, tests, and fixture code
- [ ] T016 [US1] Add central LICENSE staging to both standalone archive flows in [build.ps1](../../../build.ps1) and verify [data-model.md Central License.Validation and Central License.Distribution](./data-model.md)
- [ ] T017 [US1] Preserve dependency licenses and third-party files in staged standalone archives in [build.ps1](../../../build.ps1), especially [src/lib_untisimport/LICENSE.txt](../../../src/lib_untisimport/LICENSE.txt)
- [ ] T018 [P] [US1] Create [tests/ReleaseValidation.ps1](../../../tests/ReleaseValidation.ps1) to parse manifests, assert LueBit Labs branding, assert license presence, and report unexpected vendor/Core changes
- [ ] T019 [US1] Run standalone builds and release validation for `com_jschedule` and `lib_untisimport`, then document the observed archive entries and checks in [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md)

**Checkpoint**: The branded standalone component and library are license-complete and independently validated

---

## Phase 4: User Story 2 - Administrator installs JSchedule on a fresh Joomla site (Priority: P1)

**Goal**: Deliver one `pkg_jschedule` archive that installs and removes both required extensions cleanly

**Independent Test**: Install the combined package on a clean supported Joomla environment and verify both child registrations, upgrade behavior, and uninstall cleanup

### Implementation for User Story 2

- [ ] T020 [P] [US2] Create [src/pkg_jschedule/pkg_jschedule.xml](../../../src/pkg_jschedule/pkg_jschedule.xml) as an upgrade package for `pkg_jschedule`, with LueBit Labs metadata and no update server, based on [data-model.md Combined Package.Technical name and Combined Package.Manifest](./data-model.md)
- [ ] T021 [P] [US2] Add Joomla package child file entries for `com_jschedule` and `lib_untisimport` in [src/pkg_jschedule/pkg_jschedule.xml](../../../src/pkg_jschedule/pkg_jschedule.xml), preserving [data-model.md Combined Package.Children](./data-model.md)
- [ ] T022 [P] [US2] Stage [LICENSE](../../../LICENSE) at the package root in [src/pkg_jschedule/](../../../src/pkg_jschedule/) for [data-model.md Central License.Distribution](./data-model.md)
- [ ] T023 [US2] Extend [build_all.ps1](../../../build_all.ps1) to build or reuse standalone child archives and assemble [data-model.md Combined Package.Archive name](./data-model.md)
- [ ] T024 [US2] Add package ZIP entry validation to [build_all.ps1](../../../build_all.ps1) for the package manifest, central license, component archive, and library archive in [data-model.md Build Artifact.Required contents](./data-model.md)
- [ ] T025 [US2] Make package assembly terminate without replacing an existing destination on missing children or license per [data-model.md Build Artifact.Package name and Central License.Status](./data-model.md)
- [ ] T026 [US2] Add package install, upgrade, and uninstall smoke steps to [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md), including registration checks for `com_jschedule` and `lib_untisimport` and preservation of existing data per [data-model.md Combined Package.Update behavior](./data-model.md)
- [ ] T027 [P] [US2] Extend [tests/ReleaseValidation.ps1](../../../tests/ReleaseValidation.ps1) to validate package XML, child IDs, license, nested archives, and required ZIP entries
- [ ] T028 [US2] Execute a clean Joomla package install, upgrade, and uninstall smoke test and record actual compatibility and cleanup findings in [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md)

**Checkpoint**: The combined package installs both children and supports upgrade/uninstall without orphaning application data

---

## Phase 5: User Story 3 - Maintainer produces reproducible archives locally (Priority: P2)

**Goal**: Preserve existing standalone commands while adding deterministic combined-package build behavior

**Independent Test**: Run standalone and combined commands with explicit and GitVersion-derived versions, verify names/content/exclusions, and test license/collision failures

### Implementation for User Story 3

- [ ] T029 [P] [US3] Preserve the existing `.\build.ps1 com_jschedule <version>` and `.\build.ps1 lib_untisimport <version>` syntax in [build.ps1](../../../build.ps1) and document it in [README.md](../../../README.md)
- [ ] T030 [P] [US3] Preserve independent component/library version patching and existing standalone filenames in [build.ps1](../../../build.ps1) for [data-model.md Build Artifact.Standalone names](./data-model.md)
- [ ] T031 [US3] Add explicit package-version precedence and GitVersion fallback to [build_all.ps1](../../../build_all.ps1) without inventing a hard-coded package version
- [ ] T032 [US3] Define the package output as `build/pkg_jschedule-<version>.zip` in [build_all.ps1](../../../build_all.ps1) and include [data-model.md Build Artifact.Output directory and Build Artifact.Package name](./data-model.md)
- [ ] T033 [US3] Ensure missing root LICENSE and missing child archives produce clear terminating errors before destination replacement in [build.ps1](../../../build.ps1) and [build_all.ps1](../../../build_all.ps1)
- [ ] T034 [P] [US3] Add a license-removal failure scenario to [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md) and verify no existing ZIP is replaced
- [ ] T035 [P] [US3] Add explicit and GitVersion build scenarios to [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md) and verify standalone and package filenames
- [ ] T036 [US3] Extend [tests/ReleaseValidation.ps1](../../../tests/ReleaseValidation.ps1) to detect tests, fixtures, caches, reports, vendor files, and Joomla Core snapshots in generated archives

**Checkpoint**: Maintainers can reproduce standalone and combined releases with controlled failures and traceable filenames

---

## Phase 6: User Story 4 - User understands publication and licensing (Priority: P3)

**Goal**: Make README and project documentation accurately describe the publisher, license, package contents, builds, and versions

**Independent Test**: Compare README and manifest/build output for consistent branding, licensing, installation, build, and version information

### Implementation for User Story 4

- [ ] T037 [P] [US4] Rewrite [README.md](../../../README.md) to identify JSchedule and LueBit Labs, state GPL-2.0-or-later and the root LICENSE, and remove fabricated URLs, email addresses, support channels, and update-server claims
- [ ] T038 [US4] Document standalone component/library builds and combined `pkg_jschedule` installation and independent version concepts in [README.md](../../../README.md) and [build_all.ps1](../../../build_all.ps1) usage comments
- [ ] T039 [P] [US4] Add package contents, child extension identifiers, central license, installation steps, and release/version semantics to [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md)

**Checkpoint**: Publication documentation matches manifests and build behavior without invented contact or support information

---

## Phase 7: Automated Quality Assurance and Final Review

**Purpose**: Add focused verification and complete release review across all stories

- [ ] T040 [P] Add XML and license assertions to [tests/ReleaseValidation.ps1](../../../tests/ReleaseValidation.ps1) for [src/com_jschedule/jschedule.xml](../../../src/com_jschedule/jschedule.xml), [src/lib_untisimport/untisimport.xml](../../../src/lib_untisimport/untisimport.xml), and [src/pkg_jschedule/pkg_jschedule.xml](../../../src/pkg_jschedule/pkg_jschedule.xml)
- [ ] T041 [P] Add archive-content assertions to [tests/ReleaseValidation.ps1](../../../tests/ReleaseValidation.ps1) for license copies, nested child ZIPs, required filenames, and excluded development content
- [ ] T042 [P] Add a project-header inventory check to [tests/ReleaseValidation.ps1](../../../tests/ReleaseValidation.ps1) that excludes [src/Joomla/](../../../src/Joomla/) and vendor/test/fixture paths
- [ ] T043 Run existing PHPUnit suites and PHP syntax/lint checks for the component and library according to [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md)
- [ ] T044 Run final standalone and combined builds, validate all ZIP entries, and inspect archive checksums and file lists
- [ ] T045 Run a final Git diff review confirming no vendor, Joomla Core, database structure, or unrelated application behavior changes are present
- [ ] T046 [P] Add a final documentation consistency review covering [README.md](../../../README.md), package manifests, build scripts, and [specs/001-luebit-packaging-compliance/quickstart.md](./quickstart.md)

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies - can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion - BLOCKS all user stories
- **User Stories (Phase 3+)**: All depend on Foundational phase completion
  - User stories can proceed in parallel once staffed
  - Recommended priority order: US1 -> US2 -> US3 -> US4
- **Quality/Polish (Final Phase)**: Depends on all desired user stories being complete

### User Story Dependencies

- **US1 (P1)**: Can start after Foundational - no dependency on other stories
- **US2 (P1)**: Requires US1 standalone archive behavior and license staging; package child manifests remain independently testable
- **US3 (P2)**: Requires US1/US2 build behavior but can be developed in parallel once the shared build foundation exists
- **US4 (P3)**: Can proceed alongside implementation but should be finalized after manifests and build behavior are stable

### Within Each User Story

- Manifest and metadata tasks should precede archive validation
- Shared build behavior precedes package assembly
- Package content implementation precedes Joomla install smoke tests
- Documentation should follow verified build behavior
- User story completes only after its independent test criteria pass

---

## Parallel Opportunities

- Setup tasks T003-T008 cover separate analysis and metadata areas
- US1 branding tasks T013-T015 can run in parallel across manifests and PHP source inventory
- US2 package metadata tasks T020-T022 can run independently; ZIP orchestration follows T023-T025
- US3 standalone filename/version tasks T029-T030 can run in parallel with documentation and validation scenarios
- US4 README and quickstart updates T037-T039 can run in parallel once metadata is stable
- Final validation scripts T040-T042 and documentation review T046 can run in parallel

---

## Parallel Example: User Story 1

```text
Task: "T013 Update src/com_jschedule/jschedule.xml..."
Task: "T014 Update src/lib_untisimport/untisimport.xml..."
Task: "T015 Add project headers to owned PHP sources..."
Task: "T018 Create tests/ReleaseValidation.ps1..."
```

## Parallel Example: User Story 2

```text
Task: "T020 Create src/pkg_jschedule/pkg_jschedule.xml..."
Task: "T021 Add child extension file entries..."
Task: "T022 Stage LICENSE at the package root..."
Task: "T027 Extend tests/ReleaseValidation.ps1..."
```

## Parallel Example: User Story 3

```text
Task: "T029 Preserve standalone build syntax..."
Task: "T030 Preserve standalone filenames..."
Task: "T034 Add license-removal failure scenario..."
Task: "T035 Add explicit and GitVersion build scenarios..."
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational
3. Complete Phase 3: User Story 1
4. STOP and VALIDATE: Build and inspect standalone archives independently
5. Deploy/demo only after license, branding, and exclusion checks pass

### Incremental Delivery

1. Complete Setup + Foundational
2. Add US1 -> validate standalone compliant releases
3. Add US2 -> validate clean Joomla combined-package installation
4. Add US3 -> validate reproducible local builds and failure behavior
5. Add US4 -> validate publication documentation
6. Finish automated and final release review

### Parallel Team Strategy

1. Team completes Setup + Foundational
2. After foundation completion:
   - Developer A: User Story 1 manifests/license/content
   - Developer B: User Story 2 package assembly and Joomla smoke tests
   - Developer C: User Story 3 build scenarios and release validation
3. Finalize User Story 4 and cross-cutting quality review together

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] labels map tasks to their user stories
- Each user story should be independently completable and testable
- Verify tests and validation commands before relying on a release artifact
- Commit after each task or logical group
- Stop at each checkpoint to validate the story independently
- Avoid cross-story dependencies that break independent delivery
