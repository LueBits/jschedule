# Feature Specification: LueBit Labs Publishing and Joomla Package Distribution

**Feature Branch**: `001-luebit-packaging-compliance`

**Created**: 2026-12-16

**Status**: Draft

**Input**: User description: "Prepare JSchedule for professional publication under LueBit Labs, establish consistent GPL-2.0-or-later licensing and branding, and provide a single Joomla package containing the component and required library."

## Clarifications

### Session 2026-12-21

- Q: When a UNTIS import operation fails, should the combined package installation proceed with warnings or abort entirely? → A: Proceed with warnings
- Q: What performance targets should the UNTIS import operations meet? → A: No hard targets; rely on post-deploy monitoring only
- Q: How should UNTIS import operations handle external rate limiting from the UNTIS server? → D (short): Not applicable; UNTIS is a standard Joomla extension, no per-import rate limiting required.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Distributor publishes a branded, compliant release (Priority: P1)

A release publisher wants to create one installable package whose product identity, copyright information, and license are consistent across the package, documentation, manifests, and build output.

**Why this priority**: A recognizable and legally consistent release is the foundation for professional distribution and avoids misleading or incomplete license information.

**Independent Test**: Build a release and inspect the archive contents, package metadata, documentation, and license file. The release demonstrates the complete branded package without changing application behavior.

**Acceptance Scenarios**:

1. **Given** the repository has a root license file, **When** a standalone or combined installation archive is created, **Then** the archive contains the project license and does not contain a second, conflicting project license copy.
2. **Given** relevant project manifests and documentation, **When** they are reviewed, **Then** LueBit Labs is identified consistently and existing technical extension names remain unchanged.
3. **Given** project-owned source files, **When** they are reviewed, **Then** applicable project license and copyright notices are consistent without changing third-party or Joomla Core notices.

---

### User Story 2 - Administrator installs JSchedule on a fresh Joomla site (Priority: P1)

A Joomla administrator wants to install one package and receive JSchedule together with every mandatory library needed for operation.

**Why this priority**: The combined package must reduce installation ambiguity and ensure a fresh installation is complete.

**Independent Test**: Install the combined archive on a clean supported Joomla environment and verify that the component and its required library are registered and usable.

**Acceptance Scenarios**:

1. **Given** a clean Joomla installation, **When** the administrator installs the combined `pkg_jschedule` archive, **Then** the JSchedule component and required UNTIS import library are both installed.
2. **Given** an installed combined package, **When** the administrator updates or uninstalls it, **Then** package-managed component and library state is removed or updated without orphaning unchanged project data unexpectedly.
3. **Given** the standalone component and standalone library remain independently buildable, **When** their respective archives are produced, **Then** each archive retains valid metadata and the centralized license source.

---

### User Story 3 - Maintainer produces reproducible archives locally (Priority: P2)

A maintainer wants to use the existing local build process to produce consistently named artifacts while retaining the component and library as separately maintainable extensions.

**Why this priority**: Reproducible local builds preserve existing workflows and make releases auditable.

**Independent Test**: Run the documented local build commands and verify archive names, contents, version metadata, license presence, exclusions, and absence of accidental source changes.

**Acceptance Scenarios**:

1. **Given** the central license file exists, **When** any supported local build runs, **Then** the resulting installation archive includes that license where required.
2. **Given** the central license file is missing, **When** a build is attempted, **Then** the build stops before producing or replacing a release artifact.
3. **Given** existing build artifacts, **When** a build uses an existing version name or artifact path, **Then** the maintainer is warned or controlled behavior prevents accidental unintended overwrite.

---

### User Story 4 - User understands publication and licensing (Priority: P3)

A maintainer or evaluator wants clear, non-misleading README and documentation describing the product, publisher, license, package contents, installation, build, and version concept.

**Why this priority**: Accurate documentation prevents support mistakes and makes the licensing and distribution model understandable.

**Independent Test**: Read the repository documentation and compare it against manifests and build outputs for consistency.

**Acceptance Scenarios**:

1. **Given** the README or project documentation, **When** a reader looks for licensing and publisher information, **Then** GPL-2.0-or-later and LueBit Labs are stated accurately.
2. **Given** installation documentation, **When** a maintainer follows it, **Then** the combined package and mandatory library contents are described without inventing URLs or support channels.

---

### Edge Cases

- The root license is present but malformed or not the GPL v2 or later text: the build and specification must treat this as a blocking compliance decision, not silently publish.
- A source file is third-party or part of the Joomla Core: it must retain existing notices and must not receive LueBit Labs copyright ownership.
- A standalone library or component has a different existing version: combined package assembly must not force a new technical extension name or database structure.
- Development dependencies, test files, fixtures, caches, and build reports are present: release archives must exclude them while preserving dependency licenses.
- Existing archive names and versions collide with generated output: generation must remain traceable and avoid unintended overwrites.
- No external update server or support URL is supplied: documentation and manifests must not invent one.
- UNTIS import failures during installation proceed with warnings rather than aborting; import errors are logged and displayed to the administrator.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The project MUST identify LueBit Labs as the publisher and brand in relevant project manifests, package metadata, documentation, release descriptions, and applicable project-owned notices.
- **FR-002**: The project MUST retain existing technical extension names and namespace identifiers, including `com_jschedule`, unless a separate technical decision explicitly requires change.
- **FR-003**: The project MUST use SPDX identifier `GPL-2.0-or-later` wherever SPDX metadata is supported and use the consistent license text “GNU General Public License version 2 or later” in Joomla metadata.
- **FR-004**: The root `LICENSE` file MUST remain the single central source for the project's license text.
- **FR-005**: The build process MUST verify that the central license file exists before creating or replacing an installation archive.
- **FR-006**: Every standalone installation archive and the combined Joomla package archive MUST contain the central license in an appropriate distributable location.
- **FR-007**: The build process MUST preserve third-party and dependency license files and MUST NOT replace or reclassify their licenses.
- **FR-008**: The project MUST provide a Joomla package named `pkg_jschedule` that bundles the JSchedule component and the UNTIS import library.
- **FR-009**: The package metadata MUST define the component and library dependencies, installation and update relationship, and technical extension identifiers correctly.
- **FR-010**: The package MUST be produced as one release archive named with the package name and a semantic release version.
- **FR-011**: Existing standalone build behavior for the component and library MUST continue to operate.
- **FR-012**: Existing standalone component and library versioning MUST remain independent and maintainable.
- **FR-013**: Release archives MUST exclude development files, tests, fixtures, caches, and unrelated build reports unless they are required runtime files.
- **FR-014**: Project-owned PHP files MUST receive or retain project license notices only where the ownership is clear; existing third-party copyright and license notices MUST remain unchanged.
- **FR-015**: Documentation MUST describe JSchedule, LueBit Labs, GPL-2.0-or-later, combined package installation, included library, build usage, and release/version concepts.
- **FR-016**: Documentation MUST avoid fabricated legal entities, addresses, domains, email addresses, support channels, and update servers.
- **FR-017**: The implementation MUST preserve existing database structures and application behavior.
- **FR-018**: Joomla manifests MUST remain valid and MUST describe existing compatibility and minimum runtime requirements accurately.

### Key Entities *(include if feature involves data)*

- **Root License**: The repository's authoritative GPL license text and the sole project license source copied into release artifacts.
- **JSchedule Component**: The existing `com_jschedule` Joomla component, retaining its technical name and namespace.
- **UNTIS Import Library**: The existing library packaged as `lib_untisimport` and required by the component.
- **Combined Joomla Package**: A `pkg_jschedule` distribution containing the component and library with package-level metadata.
- **Standalone Archives**: Existing component and library archives that remain independently buildable and versionable.
- **Release Artifact**: A named ZIP archive containing runtime extensions and required legal information.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100 percent of generated standalone and combined installation archives contain the central root license and no conflicting project license copy.
- **SC-002**: A clean supported Joomla installation completes combined-package installation with both `com_jschedule` and `lib_untisimport` available, and no application database schema or behavior changes are introduced.
- **SC-003**: Existing standalone build commands continue to produce valid component and library archives in a local verification run.
- **SC-004**: Review of all project manifests and project-owned source headers identifies LueBit Labs consistently where ownership is clear and finds no LueBit Labs notice added to third-party or Joomla Core files.
- **SC-005**: The README and relevant documentation contain all required publisher, license, package, library, build, and version concepts and contain no fabricated contact or support information.
- **SC-006**: A test build with the central license removed fails before archive creation or replacement, with a clear error identifying the missing file.
- **SC-007**: A release review confirms that tests and development-only files are absent from installation archives and that dependency licenses remain present.
- **SC-008**: Package update and uninstall verification leaves no unintended component or library registration after package removal and preserves existing data according to its prior behavior.

## Assumptions

- The central root license is valid GPL v2 text, and it may be used for a GPL-2.0-or-later project declaration; if final legal review determines otherwise, the license decision becomes a blocker.
- Copyright year 2026 is consistent for new or corrected project-owned notices unless repository evidence supports a different year.
- “Fresh Joomla installation” means a supported Joomla version and PHP version already compatible with the existing project; exact compatibility limits must be confirmed against manifests during implementation.
- The existing standalone archive format and version inputs remain the defaults for maintainers; package assembly should reuse them rather than introduce a parallel build system.
- Third-party code remains in its existing directories and vendor boundaries, and dependency licenses remain owned by their respective authors.
- The exact component release version and the final package version are planning decisions that must be derived from existing manifest/build conventions; no arbitrary version is assumed.
- UNTIS import performance will be monitored post-deploy; no hard latency or concurrency targets are specified for v1.
- Open decisions to confirm during planning: whether any additional runtime library beyond `lib_untisimport` is mandatory, whether standalone manifests have compatibility constraints not visible in the reviewed files, and whether existing build artifacts require overwrite protection or version collision handling.
