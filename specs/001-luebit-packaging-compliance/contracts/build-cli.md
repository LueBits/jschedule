# Contract: Local Build Commands

## Standalone Component

```text
.\build.ps1 com_jschedule <version>
```

- Retain existing source and destination conventions.
- Fail before archive creation/replacement if root `LICENSE` is missing.
- Include the license in staged component archive content.
- Patch manifest and asset metadata only when a version is requested.

## Standalone Library

```text
.\build.ps1 lib_untisimport <version>
```

- Retain existing source and destination conventions.
- Fail before archive creation/replacement if root `LICENSE` is missing.
- Preserve existing library/third-party licenses.

## Combined Package

```text
.\build_all.ps1
```

- Build or reuse standalone component/library archives.
- Create `build/pkg_jschedule-<version>.zip`.
- Include package manifest, license, component archive, and library archive.
- Fail if a required child archive or license is unavailable.
- Validate final ZIP entries before reporting success.

## Failure Contract

Build failures must terminate the build and must not replace an existing destination with partial output.
