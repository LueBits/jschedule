---
name: joomla-table
description: Generate a Joomla 5 namespaced Table class (src/Table/<Name>Table.php) for a component entity. Table classes are always singular - one class per entity, shared by both the item and list stacks. Use when the user asks to add a Table class, or as part of scaffolding a full Joomla view stack.
---

# Joomla 5 Table Generator

## Rule

A Table class maps to **one database row**, so it is always **singular** and
generated **once per entity** — never duplicated for the plural/list side.
Skip this skill entirely if the entity doesn't persist its own rows (e.g. it
reuses another component's table, or is a virtual/aggregated view).

## Steps

1. Ask the user (via `question`, if not already known):
   - Singular entity name (e.g. `Product`)
   - Component namespace root (e.g. `Vendor\Component\MyComponent`)
   - Side: `Administrator` or `Site`
   - Database table name including prefix placeholder, e.g. `#__mycomponent_products`
   - Primary key column, if not `id`

2. Check with `grep`/`glob` whether `src/Table/<Name>Table.php` already exists. Warn and confirm before overwriting.

3. Read the template at `references/Table.php.tpl` and substitute:
   - `{{Namespace}}` → namespace root
   - `{{Side}}` → `Administrator` or `Site`
   - `{{Name}}` → singular entity name (PascalCase)
   - `{{name_lower}}` → lowercase entity name
   - `{{table_name}}` → the DB table name given by the user
   - `{{NAMESPACE_UPPER}}` → uppercase component name for language string prefixes

4. Write the result to `src/Table/<Name>Table.php`.

5. Report the file created and remind the user to add the corresponding `CREATE TABLE` statement to the component's install SQL if this is a new table.
