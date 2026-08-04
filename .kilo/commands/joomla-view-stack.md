---
description: Scaffold a complete Joomla 5 MVC view stack (Table, Model, Controller, View - singular + plural) for one entity, by orchestrating the joomla-table, joomla-model, joomla-controller and joomla-view skills.
agent: code
---

# Joomla View Stack Workflow

You are orchestrating four skills — `joomla-table`, `joomla-model`,
`joomla-controller`, `joomla-view` — to scaffold a full MVC view stack for
one entity in a Joomla 5 component. Each skill can also be triggered on its
own later (e.g. "just regenerate the Model"); this workflow's job is to
collect the inputs **once** up front so none of the four skills has to ask
again, then run them in the right order.

## 1. Gather inputs (single `question` call)

Ask for everything all four skills will need, in one pass:

- Singular entity name (e.g. `Product`) — accept `$ARGUMENTS` as this value if provided when the command was invoked
- Component namespace root (e.g. `Vendor\Component\MyComponent`)
- Side: `Administrator` or `Site`
- Generate a Table class? (y/n) — remind the user: skip if this entity reuses another table or has no DB backing of its own
- If yes: database table name (e.g. `#__mycomponent_products`) and primary key column (default `id`)

## 2. Derive the plural form

Default to standard English pluralization. For irregular/ambiguous nouns
(`Category`, `Person`, `Child`, ...), ask the user to confirm or supply the
plural explicitly. Derive this **once** here and reuse it for every skill
below — do not let individual skills re-derive or re-ask.

## 3. Pre-flight check

Use `grep`/`glob` to check whether any of the target files already exist:

- `src/Table/<Name>Table.php`
- `src/Model/<Name>Model.php`, `src/Model/<Names>Model.php`
- `src/Controller/<Name>Controller.php`, `src/Controller/<Names>Controller.php`
- `src/View/<Name>/HtmlView.php`, `src/View/<Names>/HtmlView.php`

If any exist, list them and confirm with the user before continuing —
either overwrite, skip that file, or abort.

## 4. Run the skills in order

Apply each skill's template-and-write steps using the values already
collected above (namespace, side, name, plural, table name). Do **not**
re-trigger their own input-gathering steps — you already have everything
they need.

1. **`joomla-table`** — only if the user opted in at step 1. Generates `src/Table/<Name>Table.php`.
2. **`joomla-model`** — generate both singular and plural. Generates `src/Model/<Name>Model.php` and `src/Model/<Names>Model.php`.
3. **`joomla-controller`** — generate both singular and plural. Generates `src/Controller/<Name>Controller.php` and `src/Controller/<Names>Controller.php`.
4. **`joomla-view`** — generate both singular and plural. Generates `src/View/<Name>/HtmlView.php` and `src/View/<Names>/HtmlView.php`.

Run them in this order because the Model depends on the Table name, and the
Controller/View skeletons reference the Model's task/state names — table
first keeps everything consistent if something needs to be re-derived
mid-way.

## 5. Summary

After all skills have run, report:

- A checklist of every file created (or skipped, with reason)
- Manual follow-ups the user still needs to do, which none of the four skills handle:
  - `tmpl/<name_lower>/default.php` and `tmpl/<names_lower>/default.php` template files
  - Install SQL for the new table, if `joomla-table` ran
  - Language strings (`COM_<NAMESPACE>_<NAME>...`) referenced in the toolbar/controller templates
  - Menu item / router registration if this view should be reachable from the frontend menu
