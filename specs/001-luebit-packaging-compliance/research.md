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
