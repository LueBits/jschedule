# Proposal

## Why

The README.md for JSchedule is not yet ready for a public open-source release on GitHub or similar platforms. It lacks standard open-source metadata (badges, supported versions, contributing guidelines), and has a license inconsistency between the README and the LICENSE file. These gaps prevent contributors from understanding how to get involved, verify compatibility, or report issues.

## What Changes

- Add badges section (license, CI, PHP/Joomla versions)
- Add supported Joomla version declaration (5.x/6.x)
- Add table of contents anchor links
- Add contributing guide reference (CONTRIBUTING.md)
- Add code of conduct reference (CODE_OF_CONDUCT.md)
- Add security policy reference (SECURITY.md)
- Add changelog generation setup (git-cliff)
- Fix license consistency (README says GPLv2+, LICENSE is GPLv2 only)
- Add screenshots/demo section placeholder

## Capabilities

### New Capabilities

- `readme`: README.md prepared for public open-source release, including badges, version support, contributing guidelines, and license consistency.

### Modified Capabilities

- None

## Impact

- README.md updated at project root
- New files: CONTRIBUTING.md, CODE_OF_CONDUCT.md, SECURITY.md (if not already present)
- Build/CI updates: GitHub Actions workflow addition
- License consistency between README and LICENSE file

## Impacted Areas

- `README.md` - primary artifact
- `LICENSE` - license consistency fix
- `.github/workflows/` - CI pipeline addition (does not include `build.ps1`, which is local-only)