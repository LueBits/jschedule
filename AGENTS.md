# AGENTS.md — src/com_jschedule

> This directory implements the **Joomla Service Architecture (JSA)**.
> Full explanation, rationale, and diagrams: see `ARCHITECTURE.md` in this same folder.
> This file is the **binding short version for the agent** — for any change inside
> `src/com_jschedule/**`, the following rules apply in addition to the global
> project instructions.

## Layers & responsibilities (mandatory reading before any change)

| Layer | Class(es) | May | Must NOT |
|---|---|---|---|
| MVC shell | `Controller` | Accept request, check auth/CSRF, call the service, set redirect/message | Business logic, direct DB access |
| MVC shell | `Model` | Call the service, map the result onto `setError()`/`getState()` | Own business logic, use-case orchestration |
| MVC shell | `View` | Presentation, formatting | Decisions, DB access |
| Service | `*Service` (e.g. `UntisImportService`) | Orchestrate the order of steps (parse → validate → map → persist), own the transaction boundary | Know about Joomla's HTTP layer, Controller, or View |
| Worker | `*Parser`, `*Validator`, `*Mapper` | Handle exactly one business step, individually testable | Take over another worker's step |
| Worker | `*Repository` | Encapsulate Joomla `Table` access and transactions | Contain business logic/validation |
| Domain | Entities, Value Objects (`Domain/*.php`) | Framework-free business logic | **Any** Joomla dependency: no `JFactory`, no `Table`, no Joomla namespace import |

**Dependency direction (must not be reversed):**
`Controller → Model → Service → (Parser/Validator/Mapper/Repository) → Domain`
The domain layer knows nothing about who calls it.

## Directory structure to follow

```
src/com_jschedule/administrator/src/
├── Controller/
├── Model/
├── View/
├── Table/
├── Service/<UseCase>/       # e.g. Service/Import/UntisImportService.php + worker classes
├── Repository/
├── Domain/
└── Extension/               # DI registration / service provider
```

Always place new classes in the matching directory — never "quietly" implement them
inside `Model/` or `Controller/`.

## Concrete checks before every edit/commit in this directory

1. **New business logic?** → Check: does the use case have more than one business
   step, or more than one entry point (web/CLI/API)? If yes: create a dedicated
   `*Service` class in `Service/<UseCase>/`, don't implement it in the `Model`.
2. **Small, single caller, < 100 lines of logic?** → Exception: allowed to stay in the
   `Model` (don't force overengineering).
3. **Domain class touched?** → Grep the file for `JFactory`, `use Joomla\`, `Table`.
   If any of these appear, the code violates the architecture — refactor instead of
   merging.
4. **Controller growing?** → No exception: always move business logic out into a
   service/worker; the Controller stays a request orchestrator.
5. **Repository access from Service or Domain?** → Only allowed from `Service/` or
   `Repository/` itself, never directly from `Domain/`.
6. Unsure whether interfaces (`LessonRepositoryInterface`) are needed? → **No**, that
   is explicitly the *next* expansion step (toward Hexagonal) and not part of the
   current JSA baseline — don't anticipate it unless explicitly requested.

## On violations

If a change would violate these rules (e.g. business logic in the Controller, a
Joomla call in the domain layer), name the violation and propose a JSA-compliant
alternative instead of implementing it silently.
