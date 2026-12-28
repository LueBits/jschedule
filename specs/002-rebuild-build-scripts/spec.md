# Feature Specification: Rebuild build scripts

**Feature Branch**: `[002-rebuild-build-scripts]`

**Created**: 2026-12-27

**Status**: Draft

**Input**: User description: "Rebuild build.ps1 and build_all.ps1. Aufgabe und Parameter von build.ps1: Erstellt ein installierbares Joomla-Package. Dabei wird immer die LICENCE aus dem root-Verzeichnis berücksichtigt. build /pkg_jschedule baut die anderen Pakete mit, da sie ja Bestandteil sind. /package: com_jschedule|lib_untisimport|pkg_jschedule /force überschreibt Zieldateien in build-folder"

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Build a specific Joomla package (Priority: P1)
As a developer, I want to build a specific Joomla package by specifying its name, so that I can create installable packages for distribution.

**Why this priority**: This is the primary use case - developers need to build individual packages (com_jschedule, lib_untisimport, or pkg_jschedule) to test changes or prepare releases.

**Independent Test**: Can be fully tested by running `build.ps1 -package com_jschedule` and verifying the resulting ZIP archive contains the expected files and LICENSE.

**Acceptance Scenarios**:
1. **Given** the user specifies `/package com_jschedule`, **When** build.ps1 completes, **Then** the output ZIP contains the com_jschedule source files and the LICENSE from root
2. **Given** the user specifies `/package lib_untisimport`, **When** build.ps1 completes, **Then** the output ZIP contains the lib_untisimport source files and the LICENSE from root
3. **Given** the user specifies `/package pkg_jschedule`, **When** build.ps1 completes, **Then** the output ZIP contains both com_jschedule and lib_untisimport archives plus the LICENSE from root

### User Story 2 - Force overwrite existing build artifacts (Priority: P2)
As a developer, I want to force overwrite existing build artifacts in the build folder, so that I can rebuild packages without manually deleting previous outputs.

**Why this priority**: Without this capability, repeated builds fail because target ZIP files already exist and will not be replaced.

**Independent Test**: Can be tested by running `build.ps1 -package com_jschedule -force` and verifying the existing ZIP is replaced.

**Acceptance Scenarios**:
1. **Given** a ZIP already exists at `build/com_jschedule_1.0.0.zip`, **When** `build.ps1 -package com_jschedule -force` runs, **Then** the existing ZIP is overwritten and the new ZIP contains the updated files

### User Story 3 - Build all packages via pkg_jschedule (Priority: P3)
As a developer, I want pkg_jschedule to automatically build all dependent packages, so that I can create a complete installable package with one command.

**Why this priority**: The pkg_jschedule package is the master package that includes both the component and library, so building it should trigger building all constituent packages first.

**Independent Test**: Can be tested by running `build_all.ps1` and verifying that pkg_jschedule.zip contains com_jschedule.zip, lib_untisimport.zip, and LICENSE.

**Acceptance Scenarios**:
1. **Given** pkg_jschedule does not exist, **When** `build_all.ps1` runs, **Then** pkg_jschedule.zip is created containing all required components

### Edge Cases

- What happens when the source directory for the specified package does not exist? → System throws an error: "Extension source directory not found"
- What happens when the LICENSE file is missing from root? → System throws an error: "Required central license not found"
- What happens when an invalid package name is provided? → System throws an error: the ValidateSet attribute rejects the value
- What happens when /force is used without /package? → System proceeds with the default package build and overwrites existing artifacts
- What happens when GitVersion is unavailable and version='git' is specified? → System throws an error: "GitVersion is required when version 'git' is requested"

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: System MUST allow building a specific Joomla package by specifying its package name (/package parameter)
- **FR-002**: System MUST include the LICENSE file from root directory in every generated package
- **FR-003**: System MUST build dependent packages (com_jschedule and lib_untisimport) when pkg_jschedule is requested
- **FR-004**: System MUST overwrite existing target files in the build folder when /force is used
- **FR-005**: System MUST reject invalid package names with a clear error message
- **FR-006**: System MUST require the /package parameter; when omitted, the build fails with a clear error message prompting the user to select one of com_jschedule, lib_untisimport, or pkg_jschedule

### Key Entities *(include if feature involves data)*

- **Package**: The installable Joomla package archive (e.g., com_jschedule.zip, lib_untisimport.zip, pkg_jschedule.zip)
- **LICENSE**: The license file included from the root directory of the repository
- **Build Folder**: The output directory (`build/`) where generated archives are placed

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Users can build a specific Joomla package by specifying its name (within 3 minutes)
- **SC-002**: Every built package contains the LICENSE file from root directory
- **SC-003**: Build with /force overwrites existing artifacts without user intervention
- **SC-004**: Build of pkg_jschedule automatically includes dependent packages (com_jschedule and lib_untisimport)
- **SC-005**: Invalid package names are rejected with a clear error message

## Assumptions

- Build output goes to the `build/` directory under the repository root
- Package names follow Joomla conventions (com_jschedule, lib_untisimport, pkg_jschedule)
- The LICENSE file from root is always available and is a valid GPL v2+ license
- Existing source structure (src/com_jschedule, src/lib_untisimport, src/pkg_jschedule) remains unchanged
- GitVersion is available when version='git' is specified, or a version string is provided explicitly