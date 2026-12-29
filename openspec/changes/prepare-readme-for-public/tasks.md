# Tasks

## 1. Supporting Files

- [x] 1.1 Create CONTRIBUTING.md at project root, covering dev setup (Composer, PHPUnit, PHPStan), build instructions (`build.ps1` local development only), and PR guidelines; verify file exists and links resolve
- [x] 1.2 Create CODE_OF_CONDUCT.md at project root (Contributor Covenant v2.1); verify file exists and links resolve
- [x] 1.3 Create SECURITY.md at project root with responsible disclosure instructions; verify file exists
- [x] 1.4 Create CHANGELOG.md at project root (git-cliff generated or hand-seeded) and verify git-cliff config exists for regeneration

## 2. CI Migration

- [ ] 2.1 Create `.github/workflows/ci.yml` with PHP lint, PHPUnit, and PHPStan jobs mirroring `.gitlab-ci.yml`; explicitly exclude `build.ps1` (local development only); verify workflow YAML parses
- [ ] 2.2 Remove `.gitlab-ci.yml`; verify no remaining references to GitLab CI in docs

## 3. README Update

- [ ] 3.1 Add shields.io badges (license, CI, PHP version, Joomla versions) to README; verify badge URLs return HTTP 200
- [ ] 3.2 Add supported version statement (Joomla 5.x/6.x, PHP 8.4) to README; verify versions match AGENTS.md
- [ ] 3.3 Add table of contents with anchor links; verify all anchors resolve
- [ ] 3.4 Add contributing, code of conduct, security, and changelog links to README; verify all linked files exist
- [ ] 3.5 Fix license statement in README to match LICENSE file (GPL v2); verify both reference the same version
- [ ] 3.6 Add screenshots/demo section placeholder; verify section exists

## 4. Verification

- [ ] 4.1 Run `openspec validate prepare-readme-for-public` and fix any reported issues

## Workflow follow-up

- Archive the change after the project's review requirements are satisfied.
- Verify the archived result.
