# Joomla Service Architecture (JSA)

## Summary

**Joomla Service Architecture (JSA)** is a pragmatic extension of the classic Joomla
MVC pattern. It fully preserves the native Joomla MVC shell (`Controller` / `Model` /
`View` / `Table`) — core updates, backend toolbar integration, ACL, and ordinary
Joomla conventions keep working unchanged — and adds two additional, clearly
separated layers on top:

1. **Service layer** — orchestrates the business flow of a use case
2. **Domain layer** — framework-free business logic and entities

This explicitly resolves the classic ambiguity of plain MVC ("Where does the
business logic live — in the Model or in the Controller?") without leaving Joomla's
conventions behind.

---

## Why JSA?

In classic web MVC (Joomla included), the Model frequently degenerates into a plain
**Active Record / Table Gateway** — CRUD only, no business rules left (*Anemic Domain
Model*, Fowler). The missing business logic then ends up unstructured either in the
Controller (which becomes bloated) or in the Model (which then gets chained to
Joomla's framework lifecycle and becomes hard to test).

JSA solves this by moving the business logic out into two dedicated layers:

| Problem | JSA's solution |
|---|---|
| Controller turns into a "God Object" with business logic | Controller stays a pure request orchestrator (auth, redirect, view selection) |
| Model coupled to the Joomla lifecycle, hard to test | Model stays a thin adapter; business logic lives in Service + Domain |
| Business logic only usable via web request (not CLI/API) | Service and Domain classes are callable independent of the framework |
| Large methods with multiple responsibilities | Service only orchestrates the flow; dedicated worker classes (Parser, Validator, Mapper) each own one step |

---

## Layer model

```
┌─────────────────────────────────────────────────────────┐
│  Joomla MVC shell (framework level, request orchestration)│
│                                                           │
│   Controller ──▶ Model (thin adapter) ──▶ View            │
│                        │                                  │
└────────────────────────┼──────────────────────────────────┘
                         │ calls
                         ▼
┌─────────────────────────────────────────────────────────┐
│  Service layer (use-case orchestration, framework-light)  │
│                                                           │
│   UntisImportService                                      │
│     orchestrates: parse → validate → map → persist        │
└──────┬──────────┬───────────┬───────────┬─────────────────┘
       │          │           │           │
       ▼          ▼           ▼           ▼
   Parser     Validator     Mapper    Repository
  (worker)    (worker)     (worker)  (persistence bridge)
                                          │
                                          ▼
┌─────────────────────────────────────────────────────────┐
│  Domain layer (framework-free, no Joomla dependency)      │
│                                                           │
│   Entities (Lesson, Teacher, Room)                        │
│   Value Objects (ImportResult, ValidationErrors)           │
└─────────────────────────────────────────────────────────┘
                                          │
                                          ▼
┌─────────────────────────────────────────────────────────┐
│  Joomla Table classes (DB access)                          │
└─────────────────────────────────────────────────────────┘
```

**Dependency direction:** Controller → Model → Service → (Parser/Validator/Mapper/
Repository) → Domain. The domain layer knows no one — it has no Joomla dependency
and no knowledge of the service that uses it.

---

## The four layers in detail

### 1. Joomla MVC shell (unchanged Joomla standard)

| Class | Responsibility | Forbidden |
|---|---|---|
| `Controller` | Accept the request, check auth/CSRF, call the service, set redirect/message | Business logic, direct DB access |
| `Model` | Thin adapter: calls the service, maps the result onto Joomla state (`setError()`, `getState()`) | Own business logic, use-case orchestration |
| `View` | Presentation, formatting | Decisions, DB access |

### 2. Service layer (use-case orchestration)

The **Service** class (e.g. `UntisImportService`) knows the order of the business
steps and the transaction boundary — but it contains as little domain knowledge as
possible itself. It reads like a recipe: "first parse, then validate, then map, then
persist."

It knows: the worker classes (Parser, Validator, Mapper, Repository).
It does not know: Joomla's HTTP layer, the Controller, the View.

### 3. Worker classes (single business responsibility)

Each class handles exactly one step and is independently testable:

- **Parser** — raw data → structured DTOs
- **Validator** — plausibility checks (time overlaps, missing required fields)
- **Mapper** — DTO → domain entity
- **Repository** — encapsulates Joomla `Table` access and transactions

### 4. Domain layer (framework-free)

Entities and value objects with no Joomla dependency whatsoever. These classes could
be copied unchanged into a different PHP project. This is the layer that most
closely corresponds, in content, to the original Smalltalk Model (Reenskaug, 1979) —
just under a different name, because "Model" is already taken by something else in
Joomla.

---

## Directory structure (reference)

```
com_untisimport/administrator/src/
├── Controller/
│   └── ImportController.php
├── Model/
│   └── ImportModel.php
├── View/
│   └── Import/HtmlView.php
├── Table/
│   ├── LessonTable.php
│   ├── TeacherTable.php
│   └── RoomTable.php
├── Service/
│   └── Import/
│       ├── UntisImportService.php
│       ├── UntisFileParser.php
│       ├── UntisDataValidator.php
│       ├── UntisEntityMapper.php
│       └── ValidationErrors.php
├── Repository/
│   ├── LessonRepository.php
│   ├── TeacherRepository.php
│   └── RoomRepository.php
├── Domain/
│   ├── Lesson.php
│   ├── Teacher.php
│   ├── Room.php
│   └── ImportResult.php
└── Extension/
    └── UntisimportComponent.php   // DI registration (service provider)
```

---

## Distinction from well-known architecture concepts

| Architecture | Why JSA is not identical |
|---|---|
| **Clean Architecture** (Uncle Bob) | No strict dependency rule with interface boundaries between *every* layer; Joomla classes (Controller, Table) are directly bound to the framework |
| **Hexagonal Architecture** (Ports & Adapters) | No explicit ports/interfaces between Service and Repository — direct class calls instead of interchangeable adapters |
| **Domain-Driven Design** | Only partial concepts adopted (Entity, Value Object); no Aggregates, Bounded Contexts, or Domain Events |
| **Plain PoEAA Service Layer** (Fowler) | JSA additionally adds an explicit, consistently framework-free domain layer |

**Short formula:**
> Joomla MVC shell (outside) + Service Layer pattern (orchestration) + framework-free
> domain layer (business logic) + Repository pattern (persistence abstraction)

---

## Rules of thumb for practice

- **Small scope, a single caller, < 100 lines of logic:** a service layer is
  overengineering — business logic may stay in the `Model`.
- **Multiple entry points foreseeable** (web + CLI + API) **or** the logic has more
  than one business step: extract a service layer.
- **The Controller always stays thin** — no exception, regardless of scope.
- **The domain layer is always Joomla-free** — the moment a `JFactory` or `Table`
  call migrates into a domain class, the separation is violated.

---

## When the next expansion step is worthwhile

If the component grows (multiple data sources, multiple teams, test coverage
becomes a bottleneck): introduce **interfaces** between Service and Repository
(`LessonRepositoryInterface`) — that would be the step toward Hexagonal
Architecture, but it is not part of the current JSA baseline version.
