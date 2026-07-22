# Joomla Model & Coding Style Rules

> **Authority note:** This file covers coding *style* only (PSR-12, naming,
> DocBlocks). It does not override the *architecture* — layering and where
> logic is allowed to live are defined by `ARCHITECTURE.md` (JSA) and
> `joomla-component-architecture.md`. Where a style example below (e.g. a
> query in a Model) could be read as endorsing business logic or direct DB
> access inside a Model, `ARCHITECTURE.md` wins: Models stay thin adapters
> that delegate to `Service/`.

You must strictly adhere to the Joomla! Programmers Manual coding standards
(PSR-12 base) and modern architectural patterns for all PHP Model files.

## 1. File & PSR-12 Structure
*   **Indentation:** Use **Tabs** for indentation, NOT spaces (this is an
    intentional core divergence from strict PSR-12).
*   **Line Endings:** Use Unix-style Line Feeds only (`LF`). No `CRLF`.
*   **Strict Types:** Every PHP file must declare strict types at the very
    top: `declare(strict_types=1);`.
*   **Namespaces:** Use modern vendor namespaces matching your extension
    structure (e.g., `namespace MyVendor\Component\MyComponent\Site\Model;`).
*   **File Entry Protection:** Always include the core secure entry check
    immediately following the namespace block:
    ```php
    \defined('_JEXEC') or die;
    ```

## 2. Model Architecture & Boilerplate
*   **Inheritance:**
    *   For standard database-driven list models, extend
        `\Joomla\CMS\MVC\Model\ListModel`.
    *   For single item forms (CRUD), extend `\Joomla\CMS\MVC\Model\FormModel`.
    *   For basic custom data models, extend
        `\Joomla\CMS\MVC\Model\BaseDatabaseModel`.
*   **Thin by design (per JSA):** the Model is the single entry point into
    `Service/` and must not contain business logic itself — see
    `ARCHITECTURE.md` and `joomla-component-architecture.md` for the
    small-scope exception (< ~100 lines, single caller). Outside that
    exception, a Model method should be a one- or two-line handoff to a
    `Service`, not a place to build queries or apply rules.
*   **Dependency Injection:** Prefer constructor injection via the
    Container or utilizing modern core service providers over global
    factory definitions (`Factory::getContainer()`), except at the
    Controller/Model boundary as described in
    `joomla-component-architecture.md`.
*   **Database Interactions:** Never write raw SQL strings. Always use the
    safe, fluently chained JDatabaseQuery API — this applies wherever DB
    access legitimately happens (i.e., in `Table` and `Repository` classes,
    or in a Model only under the small-scope exception above):
    ```php
    $db    = $this->getDatabase();
    $query = $db->getQuery(true);
    $query->select($db->quoteName(['id', 'title']))
        ->from($db->quoteName('#__my_table'));
    ```

## 3. Strict Naming Conventions
*   **Variables/Methods:** Use `camelCase` (e.g., `$myVariable`,
    `public function getItems()`).
*   **DB Fields:** Use snake_case internally for database items, matching
    native table mapping.
*   **Strict Equality:** Always enforce strict comparison operators (`===`
    and `!==`). Never use type-coercion testing (`==`).

## 4. Documentation & DocBlocks
*   Every class and method must feature a structurally sound DocBlock
    detailing types.
*   Methods returning queries should use structural typehints:
    `\Joomla\Database\DatabaseQuery`.

## 5. Style Enforcement Workflow
If available in the environment workspace, always double-check style
alignment before finalizing tasks by referencing standard project
triggers:
*   Verify syntax issues: `composer run phpcs`
*   Auto-format corrections if deviations occur:
    `./libraries/vendor/bin/phpcbf --extensions=php -p --standard=ruleset.xml .`
