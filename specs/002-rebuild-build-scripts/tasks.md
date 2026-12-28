# Tasks: Rebuild Build Scripts

**Input**: Design documents from `/specs/002-rebuild-build-scripts/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/build-cli.md, quickstart.md

**Tests**: Tests are OPTIONAL - only include them if explicitly requested in the feature specification. This feature does not request automated tests; quickstart.md scenario validation belongs to the Polish phase (T015).

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (US1, US2, US3)
- Include exact file paths in descriptions
- Citations: `[cites data-model.md Entity.field]` for constrained data-model fields

## Path Conventions

- Build scripts at repository root: `build.ps1`, `build_all.ps1`
- Archives output to `build/` at repository root
- Sources under `src/com_jschedule/`, `src/lib_untisimport/`, `src/pkg_jschedule/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Establish the baseline before rewriting the build scripts

- [X] T001 [P] Record the existing `build.ps1` positional `-name`/`-version` CLI and `build_all.ps1` combined-flow behavior as the rewrite baseline [cites data-model.md Build Artifact.Output directory]

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Consolidated CLI surface that MUST be complete before ANY user story can be implemented

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [X] T002 Rewrite `build.ps1` parameter block: replace positional `-name`/`-version` with `-package` (ValidateSet com_jschedule|lib_untisimport|pkg_jschedule, required) [cites data-model.md Build Request.Package]
- [X] T003 Implement `-version` parameter in `build.ps1`: explicit value used verbatim; empty or keyword `git` resolves via GitVersion `/showvariable SemVer`; GitVersion unavailable → terminating error [cites data-model.md Build Request.Version]
- [X] T004 Implement `-force` switch in `build.ps1`: default `$false`, `$true` replaces existing target ZIP(s) in `build/` [cites data-model.md Build Request.Force]
- [X] T005 Implement central LICENSE validation in `build.ps1`: root `LICENSE` must exist, be readable, contain GPL v2 text and later-version permission, abort before any output change when missing [cites data-model.md Central License.Validation]

**Checkpoint**: Foundation ready - user story implementation can now begin in parallel

---

## Phase 3: User Story 1 - Build a specific Joomla package (Priority: P1) 🎯 MVP

**Goal**: Developers can build a specific Joomla package (com_jschedule, lib_untisimport, pkg_jschedule) by specifying its name, creating installable packages for distribution

**Independent Test**: Run `build.ps1 -package com_jschedule` and verify the resulting ZIP contains expected files and LICENSE

### Implementation for User Story 1

- [X] T006 [P] [US1] Build standalone `com_jschedule` archive from `src/com_jschedule/`: staging with exclusions, root LICENSE staged, staged `jschedule.xml` `<version>` and `joomla.asset.json` `version` patched, output `build/com_jschedule_<version>.zip` [cites data-model.md com_jschedule.Standalone archive]
- [X] T007 [P] [US1] Build standalone `lib_untisimport` archive from `src/lib_untisimport/`: staging with exclusions, root LICENSE staged, staged `untisimport.xml` `<version>` patched, output `build/lib_untisimport_<version>.zip` [cites data-model.md lib_untisimport.Standalone archive]
- [X] T008 [US1] Build combined `pkg_jschedule` archive: stage `pkg_jschedule.xml` version patched, root LICENSE, child archives copied as `com_jschedule.zip`/`lib_untisimport.zip`, output `build/pkg_jschedule-<version>.zip` [cites data-model.md pkg_jschedule.Package archive]
- [X] T009 [US1] Validate generated ZIP entries in `build.ps1` (manifests, `LICENSE`, child archives; reject excluded content) before reporting success [cites data-model.md Build Artifact.Required standalone contents]

**Checkpoint**: User Story 1 fully functional and testable independently - standalone and package archives build with LICENSE

---

## Phase 4: User Story 2 - Force overwrite existing build artifacts (Priority: P2)

**Goal**: Developers can force overwrite existing build artifacts in `build/` without manually deleting previous outputs

**Independent Test**: Run `build.ps1 -package com_jschedule -force` and verify the existing ZIP is replaced

### Implementation for User Story 2

- [X] T010 [US2] Implement destination collision handling in `build.ps1`: existing target ZIP without `-force` → terminating error `Destination ZIP already exists and will not be replaced`; with `-force` → replace target (including dependent child archives) [cites data-model.md Build Request.Force]

**Checkpoint**: User Story 2 works independently - repeated builds overwrite without manual cleanup

---

## Phase 5: User Story 3 - Build all packages via pkg_jschedule (Priority: P3)

**Goal**: `pkg_jschedule` automatically builds all dependent packages, creating a complete installable package with one command

**Independent Test**: Run `build.ps1 -package pkg_jschedule` and verify `pkg_jschedule.zip` contains `com_jschedule.zip`, `lib_untisimport.zip`, and LICENSE

### Implementation for User Story 3

- [X] T011 [P] [US3] Implement `pkg_jschedule` dependency orchestration in `build.ps1`: ensure child archives exist - build missing children, rebuild existing children when `-force`, otherwise reuse; children built with same resolved version [cites data-model.md Build Flow step 4]
- [X] T012 [US3] Implement package assembly and entry validation for `build/pkg_jschedule-<version>.zip`: required entries `pkg_jschedule.xml`, `LICENSE`, `com_jschedule.zip`, `lib_untisimport.zip`; failure leaves no partial output [cites data-model.md Build Artifact.Required package contents]

**Checkpoint**: All user stories independently functional - pkg_jschedule builds all dependencies with one command

---

## Phase 6: Polish & Cross-Cutting Concerns

**Purpose**: Removal of superseded entry point, documentation, and final verification across all stories

- [X] T013 [P] Delete `build_all.ps1` from repository root - superseded by `build.ps1 -package pkg_jschedule`; grep repo for stale references outside historical specs [cites data-model.md Build Artifact.Package name]
- [X] T014 [P] Update `README.md` build usage: replace `build_all.ps1` examples with new CLI; document `-package`/`-version`/`-force` and version behavior [cites data-model.md Build Artifact.Output directory]
- [X] T015 Validate quickstart.md scenarios end-to-end with consolidated `build.ps1`: parameter validation, standalone builds, combined package, force overwrite, license failure, explicit version, GitVersion version [cites quickstart.md validation scenarios]
- [X] T016 Run `tests/ReleaseValidation.ps1` unchanged and confirm all archive/manifest assertions pass with consolidated `build.ps1` [cites tests/ReleaseValidation.ps1]

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies - can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion - BLOCKS all user stories
- **User Stories (Phase 3-5)**: All depend on Foundational phase completion
  - User stories can then proceed in parallel (if staffed)
  - Or sequentially in priority order (P1 → P2 → P3)
- **Polish (Phase 6)**: Depends on all desired user stories being complete

### User Story Dependencies

- **User Story 1 (P1)**: Can start after Foundational (Phase 2) - No dependencies on other stories; MVP scope
- **User Story 2 (P2)**: Can start after Foundational (Phase 2) - Reuses US1 standalone build output; independently testable via `-force` on `com_jschedule`
- **User Story 3 (P3)**: Can start after Foundational (Phase 2) - Depends on US1 standalone child archives and US2 force semantics; independently testable via fresh `build/` directory

### Within Each User Story

- Core implementation before integration
- Story complete before moving to next priority
- Verify quickstart scenarios and ReleaseValidation before declaring Polish complete

### Parallel Opportunities

- Setup task T001 is read-only baseline recording
- Foundational T002-T005 are sequential sections of one script rewrite
- US1 T006-T007 standalone builds share one script but different package flows; T008 package assembly depends on both child flows
- US3 T011 child orchestration precedes T012 package assembly
- Polish T013-T014 touch different files (deletion vs README) and can run in parallel
- T015-T016 verification runs sequentially after implementation completes

### Parallel Example: User Story 1

```bash
# Standalone child flows are separable once the shared staging helpers exist:
Task: "T006 Build standalone com_jschedule archive from src/com_jschedule/"
Task: "T007 Build standalone lib_untisimport archive from src/lib_untisimport/"
```

### Parallel Example: Polish

```bash
# Deletion and documentation are independent of verification:
Task: "T013 Delete build_all.ps1 from repository root"
Task: "T014 Update README.md build usage"
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL - blocks all stories)
3. Complete Phase 3: User Story 1
4. **STOP and VALIDATE**: Test User Story 1 independently via quickstart standalone scenarios
5. Deploy/demo if ready

### Incremental Delivery

1. Complete Setup + Foundational → Foundation ready
2. Add User Story 1 → Test independently → Deploy/Demo (MVP!)
3. Add User Story 2 → Test independently → Deploy/Demo
4. Add User Story 3 → Test independently → Deploy/Demo
5. Each story adds value without breaking previous stories

### Parallel Team Strategy

With multiple developers:

1. Team completes Setup + Foundational together
2. Once Foundational is done:
   - Developer A: User Story 1
   - Developer B: User Story 2
   - Developer C: User Story 3
3. Stories complete and integrate independently

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
- Avoid: vague tasks, same file conflicts, cross-story dependencies that break independence
- MVP scope = User Story 1 (P1); US2 (P2) and US3 (P3) are incremental deliveries