# Joomla Service Architecture (JSA) – Directory and Layer Rules

This rule defines, in a binding way, **which directory a given piece of code
belongs in** and which dependencies are allowed or forbidden. Kilo Code MUST
apply these rules for every code generation, refactor, and review within this
project.

## 1. Core principle: dependency direction

```
Controller → Model → Service → (Parser | Validator | Mapper | Repository) → Domain
```

- Arrows mean "may call / may know about".
- The reverse direction is **always forbidden** (e.g. Domain must never know
  about Service).
- Skipping layers is forbidden (Controller must **not** call the Service
  directly; Model must **not** manipulate the Table object directly, except
  through a Repository).

## 2. Directory → Layer → Rules

### `Controller/`
- **Contains:** Accepting the request, auth/CSRF checks, calling the Model,
  redirect/message handling, view selection.
- **Forbidden:** Business logic, direct DB access, calling a Service or
  Repository directly.
- **Rule for Kilo Code:** Never write new business logic into a Controller,
  not even "temporarily". A Controller method always stays under ~50 lines.

### `Model/`
- **Contains:** A thin adapter that calls the Service and maps the result onto
  Joomla state (`setError()`, `getState()`, `getItem()`, etc.).
- **Forbidden:** Own business rules, multi-step use-case orchestration.
- **Exception (see section 4):** For a very small scope (a single caller,
  < 100 lines of logic), logic may stay in the Model instead of creating a
  Service.

### `View/`
- **Contains:** Presentation/formatting only.
- **Forbidden:** Decisions, DB access, calling a Service or Repository.

### `Table/`
- **Contains:** Classic Joomla `Table` DB access (unchanged Joomla standard).
- **Not used directly** by Service/Model from a Domain context — access goes
  through `Repository/`.

### `Service/<UseCase>/`
- **Contains:** One orchestrating Service class per use case
  (e.g. `UntisImportService`), plus its worker classes:
  - **Parser** – raw data → structured DTOs
  - **Validator** – plausibility checks
  - **Mapper** – DTO → domain entity
- **Rule:** The Service itself holds as little domain knowledge as possible —
  it only orchestrates the order ("first parse, then validate, then map, then
  persist") and defines the transaction boundary.
- **Knows about:** Parser, Validator, Mapper, Repository.
- **Does NOT know about:** Joomla's HTTP layer, Controller, View.
- **One responsibility = one class.** Kilo Code must not create a method that
  parses, validates, AND maps at the same time — split this into three
  classes instead.

### `Repository/`
- **Contains:** Encapsulates Joomla `Table` access and transactions.
- **Rule:** The only bridge between Domain/Service and `Table/`. Domain
  classes must never reference `Table` classes directly.

### `Domain/`
- **Contains:** Entities and value objects, **completely Joomla-free**.
- **Hard rule:** The moment a class in `Domain/` contains a `JFactory` call, a
  `Table` object, a Joomla `Language` class, or any framework import, the rule
  is violated — Kilo Code MUST reject this or move the code into `Service/` or
  `Repository/`.
- These classes must be copyable, unchanged, into a different PHP project.

### `Extension/`
- **Contains:** DI registration (service provider) for the component.
- **Forbidden:** Business logic.

## 3. Checklist for Kilo Code before every commit/suggestion

1. Is there business logic in the Controller? → move it to `Service/` (or
   `Model/` for a very small scope, see section 4).
2. Does a class in `Domain/` import anything from the `Joomla\` namespace or
   use `JFactory`? → forbidden, refactor the code.
3. Does a Model call a `Table` object or a `Repository` directly instead of
   the `Service`? → only allowed if section 4 applies.
4. Does a worker class (Parser/Validator/Mapper) do more than one step? →
   split it up.
5. Is a layer being skipped (e.g. Controller → Repository directly)? →
   forbidden, fix it.

## 4. Rule of thumb: when is a Service actually needed?

- **Small scope, a single caller, < 100 lines of logic:** A Service would be
  overengineering — logic may stay in `Model/`.
- **Multiple entry points foreseeable** (web + CLI + API) **or** the logic has
  more than one business step: extract a Service layer (`Service/`).
- **The Controller always stays thin** — no exception, regardless of scope.
- **The Domain layer is always Joomla-free** — no exception.

## 5. Naming convention (reference)

```
Service/<UseCase>/<UseCase>Service.php        e.g. UntisImportService.php
Service/<UseCase>/<UseCase>Parser.php         e.g. UntisFileParser.php
Service/<UseCase>/<UseCase>Validator.php      e.g. UntisDataValidator.php
Service/<UseCase>/<UseCase>Mapper.php         e.g. UntisEntityMapper.php
Repository/<Entity>Repository.php             e.g. LessonRepository.php
Domain/<Entity>.php                           e.g. Lesson.php
Domain/<ValueObject>.php                      e.g. ImportResult.php
```

## 6. Non-goals / deliberate boundaries

JSA is **not** Clean Architecture, **not** Hexagonal Architecture, and **not**
full DDD. Kilo Code should therefore **not, on its own initiative**:

- Introduce interfaces between Service and Repository (e.g.
  `LessonRepositoryInterface`) unless explicitly requested. This is the
  deliberate next expansion step toward Hexagonal Architecture, but it is not
  part of the JSA baseline.
- Introduce Aggregates, Bounded Contexts, or Domain Events.
- Enforce ports/adapter abstractions between every layer.

If a requirement suggests one of these concepts, Kilo Code should flag it
explicitly as a proposal ("This would go beyond the current JSA baseline…")
instead of implementing it silently.
