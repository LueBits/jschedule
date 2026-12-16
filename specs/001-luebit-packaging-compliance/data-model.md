# Data Model: Release and Package Artifacts

## Central License

| Attribute | Rule |
|---|---|
| Source path | Root `LICENSE` |
| Status | MUST exist before build |
| Validation | MUST contain GPL v2 text and later-version permission |
| Distribution | Copied into staging roots only; never edited by build |

## Component

| Attribute | Rule |
|---|---|
| Technical name | `com_jschedule` |
| Source | `src/com_jschedule/` |
| Manifest | `src/com_jschedule/jschedule.xml` |
| Namespace | `Lenne\Component\JSchedule` |
| Relationship | Requires `lib_untisimport` |

## Library

| Attribute | Rule |
|---|---|
| Technical name | `lib_untisimport` |
| Source | `src/lib_untisimport/` |
| Manifest | `src/lib_untisimport/untisimport.xml` |
| Namespace | `Lenne\UntisImport` |
| Relationship | Child library of `pkg_jschedule` |

## Combined Package

| Attribute | Rule |
|---|---|
| Technical name | `pkg_jschedule` |
| Source | `src/pkg_jschedule/` |
| Manifest | `src/pkg_jschedule/pkg_jschedule.xml` |
| Children | `com_jschedule`, `lib_untisimport` |
| Archive name | `pkg_jschedule-<version>.zip` |
| Update behavior | Joomla upgrade package and child upgrade manifests |

## Build Artifact

| Attribute | Rule |
|---|---|
| Output directory | `build/` |
| Standalone names | Existing `build/<name>_<version>.zip` convention |
| Package name | `build/pkg_jschedule-<version>.zip` |
| Required contents | License, manifests, nested child archives |
| Excluded contents | Tests, fixtures, caches, reports, development files |
