# Contract: Joomla `pkg_jschedule` Package Manifest

## Extension Identity

- `<extension type="package" method="upgrade">`
- Technical package name `pkg_jschedule`
- `<author>LueBit Labs</author>`
- `<copyright>` for LueBit Labs where ownership is clear
- `<license>GNU General Public License version 2 or later; see LICENSE</license>`
- No update server is declared

## Child Extensions

The package `<files>` section MUST reference:

- `com_jschedule` component archive
- `lib_untisimport` library archive

Technical IDs and namespaces MUST remain unchanged.

## Installation and Removal

- Child manifests must remain independently valid and upgradeable.
- Package installation must install children in Joomla-supported order.
- Package removal must be validated against Joomla behavior.
- Package updates must not reset existing component data or database schemas.
