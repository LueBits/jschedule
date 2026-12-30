---
name: joomla-controller
description: Generate Joomla 5 namespaced Controller class(es) (src/Controller/<Name>Controller.php and/or src/Controller/<Names>Controller.php) for a component entity, correctly split between FormController (singular, save/apply/cancel) and AdminController (plural, batch/publish/delete). Use when the user asks to add a Controller class, or as part of scaffolding a full Joomla view stack.
---

# Joomla 5 Controller Generator

## Rule

Same principle as the Model: the view name requested determines the class,
and singular/plural mean genuinely different responsibilities:

| View name | Class               | Base class       | Purpose                                   |
|-----------|---------------------|-------------------|---------------------------------------------|
| singular  | `<Name>Controller`  | `FormController`  | save / apply / cancel for one record         |
| plural    | `<Names>Controller` | `AdminController` | batch actions, publish/unpublish, delete, ...|

Both are usually generated together for a full view stack, but each can be requested independently.

## Steps

1. Ask the user (via `question`, if not already known):
   - Singular entity name (e.g. `Product`)
   - Component namespace root (e.g. `Vendor\Component\MyComponent`)
   - Side: `Administrator` or `Site`
   - Which controller(s) to generate: singular, plural, or both (default: both)

2. Derive the plural form of the entity name (same rule as the Model skill — confirm with the user for irregular nouns rather than guessing).

3. Check with `grep`/`glob` whether the target file(s) already exist under `src/Controller/`. Warn and confirm before overwriting.

4. For the singular controller, read `references/Controller.singular.php.tpl`; for the plural controller, read `references/Controller.plural.php.tpl`. Substitute:
   - `{{Namespace}}` → namespace root
   - `{{Side}}` → `Administrator` or `Site`
   - `{{Name}}` → singular entity name (PascalCase)
   - `{{Names}}` → plural entity name (PascalCase)
   - `{{NAMESPACE_UPPER}}` → uppercase component name for the `text_prefix` language constant
   - `{{NAME_UPPER}}` / `{{NAMES_UPPER}}` → uppercase singular/plural forms

5. Write to `src/Controller/<Name>Controller.php` and/or `src/Controller/<Names>Controller.php` as requested.

6. Report the file(s) created and remind the user that the corresponding Model(s) must exist (or be generated via the `joomla-model` skill) for these controllers to work.
