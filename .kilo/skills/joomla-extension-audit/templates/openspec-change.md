# OpenSpec Change Proposal

## `proposal.md`

# [Change title]

## Why
[Problem and reference to audit findings JEA-xxx.]

## What Changes
- [Change with observable behavior]

## Capabilities
- [New/modified capability]

## Non-goals
- [Changes explicitly not included]

## Risks
- [Compatibility, migration, permissions, rollback]

## `tasks.md`

- [ ] [JEA-xxx] Change behavior/implementation
- [ ] Add input validation and permission check
- [ ] Handle error paths and logging securely
- [ ] Add regression tests for success and error cases
- [ ] Test Joomla 5/6 and supported PHP versions
- [ ] Repeat security check and update finding status

## `specs/<capability>/spec.md`

# [Capability]

## ADDED Requirements

### Requirement: [Unambiguous observable system contract]
The system MUST [expected behavior].

#### Scenario: [Success case]
- **WHEN** [trigger]
- **THEN** [expected result]

#### Scenario: [Error/attack case]
- **WHEN** [invalid input / missing permission / dependency unavailable]
- **THEN** [safe and defined behavior]

Use a separate `## MODIFIED Requirements` section for changes to existing requirements.
