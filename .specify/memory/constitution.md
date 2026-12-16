<!--
Sync Impact Report:
- Version change: unversioned template -> 1.0.0
- Modified principles: none (initial constitution created from placeholder scaffold)
- Added sections: Core Principles (5), Additional Constraints, Development Workflow, Governance
- Removed sections: placeholder example principles and sections
- Follow-up TODOs: TODO(RATIFICATION_DATE): determine the original project adoption date.
-->

# com_jschedule Constitution

## Core Principles

### I. Joomla Service Architecture

The component MUST preserve Joomla's native MVC shell and keep Controllers limited to
request orchestration, authorization, CSRF checks, redirects, and view selection.
Models MUST remain thin adapters; business orchestration MUST live in the Service
layer, and reusable workers MUST own focused responsibilities such as parsing,
validation, mapping, and persistence.

The Domain layer MUST remain framework-free and MUST NOT depend on Joomla classes,
`JFactory`, database tables, or HTTP lifecycle objects. Dependencies MUST flow toward
the Service, worker, Repository, and Domain layers, not into the Joomla-independent
domain model. This separation is required to keep core business behavior reusable,
testable, and independent of web request lifecycle.

The thin adaptation threshold MUST guide complexity: for small, single-caller logic
under approximately 100 lines, business rules MAY remain in the Model; for multiple
entry points or logic spanning more than one business step, a Service and focused
workers MUST be extracted. Controllers MUST remain thin in every scope.

### II. Joomla 6 and Modern PHP Standards

All new PHP files MUST use `declare(strict_types=1);`, PHP 8.4-compatible syntax,
typed properties, constructor property promotion where appropriate, and no dynamic
properties. Code MUST follow PSR-12 combined with Joomla Coding Standards and MUST
pass PHP_CodeSniffer before merge.

Production code MUST target Joomla 6.x and MUST use Joomla MVC and Service
Architecture conventions, namespaces, and PSR-4. Dependencies MUST be registered and
resolved through Joomla's DI container and `services/provider.php`. Joomla-native APIs
and framework conventions MUST be preferred over framework-neutral replacements.

### III. Security and Data Access

All user input MUST be validated and filtered through Joomla's JInput APIs.
Templates MUST escape output with `$this->escape(...)`, and state-changing controller
actions MUST use `Session::checkToken()` for CSRF protection.

Database access MUST use Joomla's database query builder, `DatabaseInterface`,
`DatabaseAwareTrait`, and prepared statements created with `$db->createQuery()` and
`bind()`. `JFactory` and `Factory::getDbo()` MUST NOT be used. Secrets and API keys
MUST NOT be committed to source control or documentation.

Direct database access is prohibited outside the persistence and Repository adapters.
Controllers and Views MUST NOT perform database queries.

### IV. Integrations and Frontend Implementation

UNTIS import and integration logic MUST be isolated behind Services and dedicated
workers or adapters so parsing, validation, mapping, and persistence can evolve
independently. Integration failures MUST preserve existing Joomla workflows and MUST
provide actionable validation or error results rather than partial silent success.

Frontend assets MUST use the Joomla `WebAssetManager` for scripts and styles.
Interfaces MUST use Bootstrap 5.3 or newer and native Web Components. jQuery and
`chosen` MUST NOT be introduced for new functionality.

### V. Testing and Quality

PHPUnit MUST be used to test business logic written in the project's own Services and
Domain classes. Unit tests MUST cover meaningful business behavior and edge cases,
while tests MUST NOT couple the suite to Joomla core implementation details.

Changes MUST add or update the smallest focused test set that proves the changed
behavior. Verification MUST include the relevant PHPUnit test suite and applicable
PHP_CodeSniffer and lint checks before merge.

## Additional Constraints

- The component MUST remain compatible with Joomla 6.x and PHP 8.4 or newer runtime
  APIs declared by the project.
- Joomla plugins MUST use `CMSPlugin` with `SubscriberInterface`, concrete event
  classes, and `getSubscribedEvents()` rather than magic listener methods.
- Repositories MUST encapsulate Joomla `Table` access and persistence transactions.
  Interfaces MAY be added between Services and Repositories only when substitution or
  testability requirements justify that boundary.
- Configuration and operational guidance MUST remain consistent with
  [ARCHITECTURE.md](../../ARCHITECTURE.md).

## Development Workflow

- Implementation MUST begin with the applicable Spec Kit artifact when a feature or
  architectural change is requested: specification, plan, tasks, and implementation
  evidence.
- Reviews MUST verify the Constitution's architecture, security, PHP/Joomla standards,
  frontend, and testing requirements before approval.
- Reuse MUST be preferred for existing Services, workers, Repositories, tables, assets,
  and conventions. A new abstraction requires a documented, current need.
- Any proposal that changes a principle or adds a cross-cutting mandatory rule MUST
  use the Constitution amendment process and update the Sync Impact Report.

## Governance

This Constitution supersedes conflicting local practices for implementation governed
by the com_jschedule repository. Maintainers MUST enforce it in code review and
resolve genuine conflicts by amending the Constitution, not by silently bypassing it.

Amendments MUST document the rationale, affected principles or sections, migration
impact, and the result of the required validation. Compliance reviews MUST use the
Core Principles, Additional Constraints, and Development Workflow as the review
checklist.

Semantic versioning MUST apply to Constitution versions:

- A MAJOR increment is required for backward-incompatible governance changes,
  principle removals, or redefinitions of existing non-negotiable rules.
- A MINOR increment is required for new principles or sections, or for materially
  expanded guidance.
- A PATCH increment is required for clarifications, wording corrections, typo fixes,
  and non-semantic refinements.

**Version**: 1.0.0 | **Ratified**: 2026-12-16: determine the original project adoption date. | **Last Amended**: 2026-12-16
