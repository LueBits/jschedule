# Research: Publishing and Package Distribution

## Central License

- **Decision**: Retain root `LICENSE` as the only project license source and copy it into release staging.
- **Rationale**: It is the repository GPL v2 text and explicitly permits later GPL versions.
- **Alternatives considered**: Rename it to `LICENSE.txt` or add a duplicate. Rejected to prevent license drift.

## Existing Build

- **Decision**: Extend `build.ps1` and `build_all.ps1`; do not introduce another build framework.
- **Rationale**: Existing local builds use PowerShell and `.NET` ZipFile APIs.
- **Alternatives considered**: Bash, npm, Composer scripts. Rejected as unnecessary.

## Repository Classification

- **Decision**:
  - project-owned: `src/com_jschedule/`, `src/lib_untisimport/` subject to provenance checks
  - existing Joomla Core snapshot: `src/Joomla/`
  - Composer/dev dependencies: `vendor/`
  - package metadata: `src/pkg_jschedule/`
  - build/test/report: `build/` and test directories
- **Rationale**: This separation keeps third-party and Core files outside the branding/header scope.
- **Alternatives considered**: Global source-header or copyright replacement. Rejected due to third-party rights and provenance.

## Runtime Library Dependency

- **Decision**: `lib_untisimport` is the confirmed mandatory project library. `com_jschedule` imports `Lenne\UntisImport\UntisImport` and several DTO namespaces.
- **Rationale**: Direct source references establish the dependency.
- **Alternatives considered**: Bundling all repository ZIPs. Rejected until an actual runtime dependency is demonstrated.

## Joomla Package Structure

- **Decision**: Use a package manifest with `<extension type="package" method="upgrade">`, a `pkg_jschedule` technical identity, and nested component/library extension archives.
- **Rationale**: It follows Joomla package conventions and preserves independently maintainable child extensions.
- **Alternatives considered**: Extracting directories directly into one archive. Rejected because child extension packages are the Joomla package mechanism.

## Version Strategy

- **Decision**: Retain independent standalone versions; select one explicit package release version for package metadata and archive naming.
- **Rationale**: This preserves maintainability and provides a coherent package filename.
- **Alternatives considered**: Overwrite all child manifests to identical versions. Rejected as unnecessarily coupled.

## Compatibility

- **Decision**: Preserve existing manifests and only add verified Joomla/PHP constraints.
- **Rationale**: README and manifests do not agree completely, and guessing compatibility would risk unsupported installation claims.
- **Alternatives considered**: Assume Joomla 6/PHP 8.4. Rejected until source/manifests are confirmed.

## Open Decisions

- Compare root and library license files byte-for-byte.
- Confirm exact minimum Joomla/PHP versions.
- Confirm clean-install behavior and package scripts.
- Confirm whether overwrite protection is required for existing build ZIPs.

## Repository Boundaries (T001)

| Category | Path | Classification |
|---|---|---|
| Component source | `src/com_jschedule/` | Project-owned (branding + PHP headers scope) |
| Library source | `src/lib_untisimport/` | Project-owned (branding + PHP headers scope) |
| Package metadata | `src/pkg_jschedule/` | Project-owned package metadata |
| Joomla Core snapshot | `src/Joomla/` | Joomla Core-derived — excluded from branding/headers |
| Composer dependencies | `vendor/` | Third-party dev/runtime dependencies — excluded |
| Build / test / reports | `build/`, `tests/` | Generated artifacts — excluded |

## Verified Licenses (T002, T003)

| Check | Result |
|---|---|
| Root LICENSE contains GPL v2 text | Pass — `GNU GENERAL PUBLIC LICENSE Version 2, June 1991` |
| Root LICENSE later-version permission | Pass — includes "(at your option) any later version" |
| Root LICENSE readable before build | Pass — file exists and readable |
| `src/lib_untisimport/LICENSE.txt` == root `LICENSE` | Pass — byte-identical SHA-256 |

## Component Metadata (T006)

| Attribute | Value |
|---|---|
| Technical name | `com_jschedule` |
| Source | `src/com_jschedule/` |
| Manifest | `src/com_jschedule/jschedule.xml` |
| Namespace | `Lenne\Component\JSchedule` |
| Relationship | Requires `lib_untisimport` |

## Library Metadata (T007)

| Attribute | Value |
|---|---|
| Technical name | `lib_untisimport` |
| Source | `src/lib_untisimport/` |
| Manifest | `src/lib_untisimport/untisimport.xml` |
| Namespace | `Lenne\UntisImport` |
| Relationship | Child library of `pkg_jschedule` |

## Package and Build Conventions (T008)

| Attribute | Value |
|---|---|
| Combined package technical name | `pkg_jschedule` |
| Combined package source | `src/pkg_jschedule/` |
| Combined package manifest | `src/pkg_jschedule/pkg_jschedule.xml` |
| Children | `com_jschedule`, `lib_untisimport` |
| Package archive name | `build/pkg_jschedule-<version>.zip` |
| Update behavior | Joomla upgrade package with child upgrade manifests |
| Build output directory | `build/` |
| Standalone archive names | `build/com_jschedule_<version>.zip`, `build/lib_untisimport_<version>.zip` |
| Standalone build entry | `.\build.ps1 com_jschedule <version>`, `.\build.ps1 lib_untisimport <version>` |
| Combined build entry | `.\build_all.ps1 [-Version <version>]` |
| Required archive contents | Central `LICENSE`, manifests, nested child archives |
| Excluded archive contents | Tests, fixtures, caches, reports, development files |

## T004: Mandatory library dependency confirmation

`com_jschedule` imports `Lenne\UntisImport\UntisImport` and `Lenne\UntisImport\Untis\DTO\*` across 11 component source files (mappers, importers, synchronizer). `lib_untisimport` is confirmed as the mandatory project library per `data-model.md Component.Relationship`.
