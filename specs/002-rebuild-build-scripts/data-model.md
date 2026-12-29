# Data Model: Consolidated Build Script

## Build Request (Input Entity)

| Attribute | Type | Rule |
|---|---|---|
| Package | `string` | One of `com_jschedule`, `lib_untisimport`, `pkg_jschedule`; required; invalid → `ValidateSet` rejection; omitted/empty → clear error listing valid names |
| Version | `string` | Optional; explicit value used as-is; empty or keyword `git` → GitVersion SemVer; GitVersion unavailable → terminating error |
| Force | `bool` (switch) | Optional; default `false`; `true` → replace existing target ZIP(s) in `build/` |

## Central License

| Attribute | Rule |
|---|---|
| Source path | Root `LICENSE` |
| Status | MUST exist before build |
| Validation | MUST contain GPL v2 text and later-version permission |
| Distribution | Copied into staging roots only; never edited by build |

## Extension Entities

### com_jschedule (component)

| Attribute | Rule |
|---|---|
| Technical name | `com_jschedule` |
| Source | `src/com_jschedule/` |
| Manifest | `src/com_jschedule/jschedule.xml` |
| Namespace | `Lenne\Component\JSchedule` |
| Standalone archive | `build/com_jschedule_<version>.zip` |
| Relationship | Requires `lib_untisimport` |
| Version patching | Manifest `<version>` + `joomla.asset.json` `version` patched in staging |

### lib_untisimport (library)

| Attribute | Rule |
|---|---|
| Technical name | `lib_untisimport` |
| Source | `src/lib_untisimport/` |
| Manifest | `src/lib_untisimport/untisimport.xml` |
| Namespace | `Lenne\UntisImport` |
| Standalone archive | `build/lib_untisimport_<version>.zip` |
| Relationship | Child library of `pkg_jschedule` |

### pkg_jschedule (combined package)

| Attribute | Rule |
|---|---|
| Technical name | `pkg_jschedule` |
| Source | `src/pkg_jschedule/` |
| Manifest | `src/pkg_jschedule/pkg_jschedule.xml` |
| Children | `com_jschedule`, `lib_untisimport` |
| Child archive entries | `com_jschedule.zip`, `lib_untisimport.zip` (per manifest `<files>` ids) |
| Package archive | `build/pkg_jschedule-<version>.zip` |
| Update behavior | Joomla upgrade package and child upgrade manifests |
| Version patching | Package manifest `<version>` patched in staging |

## Build Artifact

| Attribute | Rule |
|---|---|
| Output directory | `build/` |
| Standalone names | `build/com_jschedule_<version>.zip`, `build/lib_untisimport_<version>.zip` |
| Package name | `build/pkg_jschedule-<version>.zip` |
| Required standalone contents | `LICENSE`, manifest, source files |
| Required package contents | `pkg_jschedule.xml`, `LICENSE`, `com_jschedule.zip`, `lib_untisimport.zip` |
| Excluded contents | `tests`, `fixtures`, `caches`, `reports`, `vendor`, `src/Joomla`, `.phpunit.cache`, `.pytest_cache`, `node_modules`, `build`, `tmp`, `*.log`, `*.tmp`, `*.cache`, `.DS_Store`, `Thumbs.db` |

## Build Flow (State Transitions)

1. **Request validation** — `-package` must be one of `com_jschedule`, `lib_untisimport`, `pkg_jschedule`; root `LICENSE` must exist and be readable; source directory and manifest must exist.
2. **Version resolution** — explicit `-version <value>` wins; otherwise empty or keyword `git` resolves via GitVersion Semantic Version; if GitVersion unavailable → terminating error.
3. **Collision check** — destination ZIP already exists without `-force` → terminating error; with `-force` → replace target.
4. **Dependency build** (only for `-package pkg_jschedule`) — ensure children `com_jschedule` and `lib_untisimport` exist: build missing ones, rebuild existing when `-force`, otherwise reuse them.
5. **Staging** — copy sources with exclusions, stage root `LICENSE`, patch manifest version, patch `joomla.asset.json` for `com_jschedule`.
6. **Package assembly** — copy child archives as `com_jschedule.zip` / `lib_untisimport.zip`; output `build/pkg_jschedule-<version>.zip`.
7. **Validation** — verify ZIP entries: manifests, `LICENSE`, child archives; reject excluded content.
8. **Cleanup & report** — remove temporary staging; print success/failure status.

## Failure States (Terminating, No Partial Output)

- Missing root `LICENSE` → `Required central license not found`.
- Missing source directory → `Extension source directory not found`.
- Missing manifest → `Extension manifest not found`.
- Invalid package name → `ValidateSet` rejection.
- Destination collision without `-force` → `Destination ZIP already exists and will not be replaced`.
- Unresolvable version (`git` without GitVersion) → `GitVersion is required when version 'git' is requested.`
- Verification mismatch → clear failure listing archive entries.
- Any failure removes temporary staging and leaves existing destinations unchanged (unless `-force` replacement was already committed).
