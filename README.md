# JSchedule

JSchedule is published by LueBit Labs for managing class substitution plans and
importing scheduling data from UNTIS in Joomla.

## Badges

[![CI](https://github.com/LueBits/jschedule/actions/workflows/ci.yml/badge.svg)](https://github.com/LueBits/jschedule/actions/workflows/ci.yml)
![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)
![PHP Version](https://img.shields.io/badge/php-8.4-blue.svg)
![Joomla Versions](https://img.shields.io/badge/joomla-5.x%20%7C%206.x-green.svg)

## Screenshots

Get an impression of how the component is used:

### Frontend

![Frontend - substitution plan](docs/frontend.png)

### Backend

![Administration - substitutions](docs/admin-vertretungen.png)

![Administration - rooms](docs/admin-raeume.png)

![Administration - breaks](docs/admin-pausen.png)

![Administration - notices](docs/admin-hinweise.png)

![Options - import](docs/options-import.png)

![Options - schedule](docs/options-schedule.png)

## Package Contents

The `pkg_jschedule` package contains:

- `com_jschedule` - the Joomla component
- `lib_untisimport` - the shared UNTIS import library
- the central project `LICENSE`

The package does not contain Joomla Core, Composer vendor dependencies, tests,
fixtures, caches, reports, or source build directories.

## Installation

1. Download `build/pkg_jschedule-<version>.zip`.
2. In Joomla, open **Extensions > Manage > Install**.
3. Upload the package archive and install it.
4. Use **Components > JSchedule** to configure and operate the component.

The component and library remain independently installable. Package upgrades use
Joomla upgrade manifests and do not intentionally replace existing application data.

## Standalone Builds

Build the component or library independently:

```powershell
.\scripts\build.ps1 -package com_jschedule
.\scripts\build.ps1 -package lib_untisimport
```

Standalone archives use `build/com_jschedule_<version>.zip` and
`build/lib_untisimport_<version>.zip`. Pass `-version <version>` to set an
explicit version; omit it (or pass `-version git`) to obtain the Semantic
Version reported by GitVersion.

## Combined Package Build

Build or reuse both standalone child archives and assemble the package:

```powershell
.\build.ps1 -package pkg_jschedule
.\build.ps1 -package pkg_jschedule -version <version>
```

The combined archive is `build/pkg_jschedule-<version>.zip`. An explicit
`-version` value takes precedence; otherwise the build uses GitVersion's
Semantic Version. No hard-coded package version is used.

## Build Options

| Option | Description |
|--------|-------------|
| `-package <name>` | Required. One of `com_jschedule`, `lib_untisimport`, or `pkg_jschedule`. |
| `-version <version>` | Optional explicit version. Omit or pass `git` to resolve via GitVersion. |
| `-force` | Replace existing target ZIP(s) in `build/`. |

Without `-force`, an existing destination ZIP fails the build rather than being
replaced. The `-package` parameter is required; omitting it fails with an error
listing the valid package names.

## License

JSchedule is licensed under the GNU General Public License version 2 or later.
The authoritative project license is [LICENSE](LICENSE).