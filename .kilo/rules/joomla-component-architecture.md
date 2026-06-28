# Joomla 6 Component Architecture Rules

These rules define how business logic is organized in this Joomla 6 component.
They apply to every component under `administrator/components/com_*` and
`components/com_*` in this repository. Follow them for all new code and when
refactoring existing code.

## Core Principles

1. **No abstraction of Joomla's own classes.** Controllers, Models, Tables and
   Views extend Joomla's base classes directly (`BaseController`,
   `FormController`, `AdminController`, `AdminModel`, `ListModel`, `Table`,
   `HtmlView`, etc.). Never introduce an intermediate base class whose only
   purpose is to sit between our code and a Joomla base class.
2. **All business logic lives in `Application/`.** Every class that contains
   domain rules, calculations, validation, or orchestration belongs in the
   component's `Application/` namespace — not in Controller, Model, or Table
   classes.
3. **Embrace the Joomla API, do not wrap it.** Where Joomla already exposes
   an interface (`DatabaseInterface`, `DispatcherInterface`,
   `MVCFactoryInterface`, `CacheControllerFactoryInterface`, etc.), use that
   interface directly via constructor injection. Do not create a custom
   interface whose only job is to proxy a Joomla interface.
4. **No `Infrastructure/` layer.** We only ever run inside the Joomla
   runtime, so there is no need to abstract "the environment." A
   `Repository` is acceptable, but only as a *domain abstraction* (see
   below), never as an environment-swapping mechanism.
5. **No performance regressions.** Architecture must not introduce avoidable
   indirection: no DI container resolution inside loops or hot paths, no
   extra interface hops for trivial calls, no abstraction "for the future"
   without a current concrete reason.
6. **Business logic must be unit-testable without booting Joomla.**
7. **Migrating to a newer Joomla version must remain a standard Joomla
   migration** — i.e. it must not require migrating a parallel, hand-rolled
   architecture layer.

## Directory Structure

```
src/Administrator/
├── Controller/              # extends Joomla base controllers — thin, HTTP only
├── Model/                   # extends AdminModel / ListModel / ItemModel
├── Table/                   # extends Table
├── View/                    # extends HtmlView
├── Application/             # ALL business logic lives here, framework-agnostic
│   ├── Service/             # orchestrators / use cases (e.g. ItemPricingService)
│   ├── Model/               # plain value objects / domain data classes
│   └── Repository/          # ONLY where a domain concept needs isolated testing
└── Extension/
services/provider.php        # DI wiring (Service Provider)
tests/
├── Unit/Application/        # no Joomla bootstrap required
└── Integration/              # DB-backed tests (Table / Repository)
```

There is no `Service/` folder outside `Application/Service/` — Joomla itself
uses `Service/` for its own extension mechanics (HTML helpers, providers),
and reusing that name for business code creates confusion.

## Layer Responsibilities

### Controller
- HTTP concerns only: read the request, pick the Model/View, redirect.
- Must **not** call `Application/` classes directly.
- Must **not** contain validation or calculation logic.

### Model
- The single entry point into `Application/`.
- Resolves `Application/Service` classes from the DI container (constructor
  injection, see below) and delegates to them from `save()`,
  `prepareTable()`, or dedicated methods.
- Keeps Joomla-specific glue (e.g. `Table` population) thin — one or two
  lines, immediately handing off to an `Application/Service`.

### Table
- Pure Joomla persistence object. No business rules here beyond what Joomla
  itself expects (e.g. `check()` for structural validity).

### Application/Service
- Plain PHP classes. No `extends` of any Joomla base class.
- May depend on Joomla interfaces directly (see "Embrace, don't wrap" below).
- Contain the actual business rules, calculations, validation, and
  orchestration.
- Are the unit of unit testing.

### Application/Repository (only when needed)
- Introduce **only** when a fachlich (domain) concept — e.g. "find an Item",
  "save an Item" — is shared across multiple `Application/Service` classes
  **and** needs to be mocked in isolation for tests.
- Do not create one Repository per Table by default. A `Service` that needs
  data may depend on `Joomla\Database\DatabaseInterface` directly if no
  other `Service` shares that persistence logic.
- Use Joomla's Query Builder (`getQuery(true)`, `quoteName()`, `bind()`)
  inside the Repository implementation — this is what gives MySQL/PostgreSQL
  portability, not the interface itself.

```php
// Acceptable: a Service depending on a Joomla interface directly,
// no Repository needed.
final class ItemAvailabilityService
{
    public function __construct(private DatabaseInterface $db) {}
}

// Acceptable: a Repository, introduced because the persistence logic
// for "Item" is shared by multiple Services and needs isolated mocking.
interface ItemRepositoryInterface
{
    public function findById(int $id): ?ItemData;
    public function save(ItemData $item): void;
}
```

## "Embrace, Don't Wrap" Rule (concrete test)

Before creating any interface, ask:

- **Does Joomla already provide an interface for this concern?**
  → Use Joomla's interface directly. Do not wrap it.
  (`DatabaseInterface`, `DispatcherInterface`, `MVCFactoryInterface`, …)
- **Is this a fachlich (domain) concept Joomla has no concept of at all?**
  → A custom interface is justified. This is domain modeling, not wrapping.
  (`ItemRepositoryInterface`, `DiscountPolicyInterface`, …)

If in doubt, default to **not** creating the interface. Add it later when a
second concrete need (a second implementation, or a concrete testing need)
actually appears.

## Dependency Injection Rules

- Use Joomla's own DI container (`Joomla\DI`) and the component's
  `services/provider.php` for wiring. No custom service locator.
- **Constructor injection only** inside `Application/`. Never call
  `Factory::getApplication()`, `Factory::getDbo()`, or other static Joomla
  facades from within `Application/` classes.
- Static Joomla factory calls (`Factory::getContainer()->get(...)`) are
  allowed **only** at the boundary — inside Controller/Model constructors,
  to pull the one `Application/Service` they need from the container.
- Container resolution happens once per Model/Controller instantiation, not
  inside loops or per-call — this keeps the architecture cost-neutral
  compared to Joomla's own object creation via `MVCFactory`.

```php
// services/provider.php
$container->set(ItemRepositoryInterface::class, function (Container $c) {
    return new ItemRepository($c->get(DatabaseInterface::class));
});
```

```php
// Model — boundary, static container call allowed here
public function __construct($config = [], MVCFactoryInterface $factory = null)
{
    parent::__construct($config, $factory);
    $this->pricingService = Factory::getContainer()->get(ItemPricingService::class);
}
```

## Extensibility

- Fire Joomla's own events (`$this->getDispatcher()->dispatch(...)`) at
  meaningful extension points in `Application/Service` orchestration steps,
  so third-party plugins can hook in using the standard Joomla mechanism.
  Do not invent a custom event/hook system.
- Keep each `Application/Service` class single-purpose (SRP). Swapping one
  rule (e.g. a different `DiscountPolicy`) must be a one-line change in the
  Model or Service constructor, not a refactor.

## Testing Rules

- `tests/Unit/Application/**`: test `Application/Service` and
  `Application/Model` classes directly, no Joomla bootstrap, no database.
  Mock Joomla interfaces directly (`DatabaseInterface`,
  `ItemRepositoryInterface`) using PHPUnit mocks — never mock a custom
  wrapper around them, because none should exist.
- `tests/Integration/**`: test `Table` and `Repository` implementations
  against a real/test database. These are not unit tests and are not
  expected to be fast.
- Controllers, Models, Tables, and Views themselves are not expected to
  carry business logic, and therefore do not require dedicated unit test
  coverage beyond what Joomla's own conventions already imply.

## Naming & Namespace Conventions

- Namespace root follows the Joomla component PSR-4 convention:
  `Vendor\Component\<ComponentName>\Administrator\...`
- `Application/Service` class names describe a use case or capability, not a
  technical pattern (`ItemPricingService`, not `ItemManager` or
  `ItemHelper`).
- `Application/Model` classes are plain data holders (value objects /
  domain data), never named the same as a Joomla `Model` class to avoid
  confusion.

## Definition of Done Checklist

Before marking a change complete, verify:

- [ ] No new class wraps a Joomla class or interface that already exists.
- [ ] All business logic added lives under `Application/`.
- [ ] No `Factory::*` static calls inside `Application/`.
- [ ] Any new interface passes the "Embrace, Don't Wrap" test above.
- [ ] DB access uses Joomla's Query Builder, not raw SQL.
- [ ] New `Application/Service` logic has unit tests in
      `tests/Unit/Application/` with no Joomla bootstrap.
- [ ] Controller changes are limited to HTTP concerns.
- [ ] Extension points use Joomla's `Dispatcher`/events, not a custom hook
      mechanism.
