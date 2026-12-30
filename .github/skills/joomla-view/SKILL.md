---
name: joomla-view
description: Generate Joomla 5 namespaced HtmlView class(es) (src/View/<Name>/HtmlView.php and/or src/View/<Names>/HtmlView.php) for a component entity, correctly split between the singular edit/form view and the plural list view. Use when the user asks to add a View class, or as part of scaffolding a full Joomla view stack.
---

# Joomla 5 View Generator

## Rule

Both the singular and plural views use the same class name, `HtmlView` — the
distinction lives entirely in the **folder** the file sits in:

| View name | Path                              | Purpose                        | Pairs with        |
|-----------|-------------------------------------|----------------------------------|---------------------|
| singular  | `src/View/<Name>/HtmlView.php`     | edit/add form for one record     | `<Name>Model`         |
| plural    | `src/View/<Names>/HtmlView.php`    | list/table of records            | `<Names>Model`        |

Both are usually generated together for a full view stack, but each can be requested independently.

## Steps

1. Ask the user (via `question`, if not already known):
   - Singular entity name (e.g. `Product`)
   - Component namespace root (e.g. `Vendor\Component\MyComponent`)
   - Side: `Administrator` or `Site`
   - Which view(s) to generate: singular, plural, or both (default: both)

2. Derive the plural form of the entity name (same rule as the Model/Controller skills — confirm with the user for irregular nouns rather than guessing).

3. Check with `grep`/`glob` whether `src/View/<Name>/HtmlView.php` or `src/View/<Names>/HtmlView.php` already exist. Warn and confirm before overwriting.

4. For the singular view, read `references/HtmlView.singular.php.tpl`; for the plural view, read `references/HtmlView.plural.php.tpl`. Substitute:
   - `{{Namespace}}` → namespace root
   - `{{Side}}` → `Administrator` or `Site`
   - `{{Name}}` → singular entity name (PascalCase)
   - `{{Names}}` → plural entity name (PascalCase)
   - `{{name_lower}}` / `{{names_lower}}` → lowercase forms (used in toolbar task names)

5. Write to `src/View/<Name>/HtmlView.php` and/or `src/View/<Names>/HtmlView.php` as requested.

6. Report the file(s) created and remind the user to add the matching template file(s): `tmpl/<name_lower>/default.php` (singular) and/or `tmpl/<names_lower>/default.php` (plural), which this skill does not generate.
