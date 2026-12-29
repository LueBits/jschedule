# Spec Delta

## Purpose

The README.md file shall serve as the primary entry point for a public open-source project, providing badges, version support, contributing guidelines, and license consistency so that users and contributors can quickly evaluate, install, and participate in the project.

## ADDED Requirements

### Requirement: README badges
The README SHALL include badges showing license, CI/build status, PHP version, and Joomla version support.

#### Scenario: Badge display
- **WHEN** a visitor views the README on the public repository page
- **THEN** badges for license, CI/build status, PHP version, and Joomla version are visible at the top of the page

### Requirement: Supported version declaration
The README SHALL explicitly state supported Joomla versions (5.x/6.x) and PHP version requirements.

#### Scenario: Version support lookup
- **WHEN** a user reads the README to determine compatibility
- **THEN** the supported Joomla versions (5.x/6.x) and PHP version are clearly stated

### Requirement: Table of contents
The README SHALL include a table of contents with anchor links to all major sections.

#### Scenario: Navigation via table of contents
- **WHEN** a visitor views the README
- **THEN** a table of contents links to Installation, Build, License, Contributing, and other sections

### Requirement: Contributing guidelines reference
The README SHALL link to CONTRIBUTING.md, and that file SHALL exist at the project root.

#### Scenario: Contributor follows link
- **WHEN** a contributor clicks the "Contributing" link in the README
- **THEN** CONTRIBUTING.md exists and provides guidance on how to contribute

### Requirement: Code of conduct reference
The README SHALL link to CODE_OF_CONDUCT.md, and that file SHALL exist at the project root.

#### Scenario: Contributor reads code of conduct
- **WHEN** a contributor clicks the "Code of Conduct" link in the README
- **THEN** CODE_OF_CONDUCT.md exists and sets expectations for behavior

### Requirement: Security policy reference
The README SHALL link to SECURITY.md, and that file SHALL exist at the project root.

#### Scenario: Security issue reporting
- **WHEN** a user discovers a security vulnerability
- **THEN** SECURITY.md exists and explains how to report it responsibly

### Requirement: Changelog link
The README SHALL link to a CHANGELOG.md file or changelog generation instructions.

#### Scenario: Version history lookup
- **WHEN** a user wants to see what changed between versions
- **THEN** a changelog is linked or generated and accessible from the README

### Requirement: License consistency
The README SHALL state the same license version as the LICENSE file at the project root.

#### Scenario: License verification
- **WHEN** a user compares the license statement in the README with the LICENSE file
- **THEN** both reference the same license version with no ambiguity

### Requirement: Screenshots or demo
The README SHALL include a screenshots or demo section showing the component in use.

#### Scenario: Visual evaluation
- **WHEN** a visitor wants to see what JSchedule looks like
- **THEN** a screenshot or demo link is present in the README
