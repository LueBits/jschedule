---
name: joomla-model
description: Generate Joomla 5 namespaced Model class(es) (src/Model/<Name>Model.php and/or src/Model/<Names>Model.php) for a component entity, correctly split between AdminModel (singular, item/form) and ListModel (plural, list). Use when the user asks to add a Model class, or as part of scaffolding a full Joomla view stack.
---

# Joomla 5 Model Generator

## Rule

Joomla resolves a Model class by appending `Model` to whatever view name is
requested, so singular and plural are genuinely different classes with
different base classes — not variants of the same one:

| View name | Class            | Base class   | Purpose                          |
|-----------|------------------|--------------|-----------------------------------|
| singular  | `<Name>Model`    | `AdminModel` | loads/saves a single record (form)|
| plural    | `<Names>Model`   | `ListModel`  | builds the filtered/sorted list   |

Both are usually generated together for a full view stack, but each can be requested independently (e.g. "just add the list model").

## Steps

1. Ask the user (via `question`, if not already known):
   - Singular entity name (e.g. `Product`)
   - Component namespace root (e.g. `Vendor\Component\MyComponent`)
   - Side: `Administrator` or `Site`
   - Which model(s) to generate: singular, plural, or both (default: both)
   - Database table name, needed for the plural (list) model's query, e.g. `#__mycomponent_products`

2. Derive the plural form of the entity name:
   - Default to standard English pluralization rules.
   - For irregular or ambiguous nouns (`Category`, `Person`, `Child`, ...), ask the user to confirm rather than guessing.

3. Check with `grep`/`glob` whether the target file(s) already exist under `src/Model/`. Warn and confirm before overwriting.

4. For the singular model, read `references/Model.singular.php.tpl`; for the plural model, read `references/Model.plural.php.tpl`. Substitute:
   - `{{Namespace}}` → namespace root
   - `{{Side}}` → `Administrator` or `Site`
   - `{{Name}}` → singular entity name (PascalCase)
   - `{{Names}}` → plural entity name (PascalCase)
   - `{{name_lower}}` / `{{names_lower}}` → lowercase forms
   - `{{namespace_lower}}` → lowercase component name (used in form/data namespacing keys)
   - `{{table_name}}` → DB table name (plural model only)

5. Write to `src/Model/<Name>Model.php` and/or `src/Model/<Names>Model.php` as requested.

6. Report the file(s) created. If a Table class doesn't exist yet for this entity, mention the `joomla-table` skill can generate it.
