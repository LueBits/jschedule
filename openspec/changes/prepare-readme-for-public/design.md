# Design

## Context

The README.md requires updates to be ready for public open-source release. The change affects the README at the project root, adds supporting files (CONTRIBUTING.md, CODE_OF_CONDUCT.md, SECURITY.md, CHANGELOG.md), and requires a GitHub Actions workflow for CI. The design addresses the structural changes needed.

## Goals / Non-Goals

**Goals:**
- Add badges section (license, CI, PHP, Joomla versions)
- Add supported version declaration (Joomla 5.x/6.x)
- Add table of contents with anchor links
- Add references to CONTRIBUTING.md, CODE_OF_CONDUCT.md, SECURITY.md, CHANGELOG.md
- Fix license consistency between README and LICENSE
- Add screenshots/demo section placeholder

**Non-Goals:**
- Do not modify the underlying component code or business logic
- Do not change the build process unless strictly necessary for README generation

## Decisions

- Use OpenSpec spec-driven workflow to define requirements and track artifacts
- Follow Joomla 5.x/6.x and PHP 8.4 coding standards from AGENTS.md
- Place new files (CONTRIBUTING.md, CODE_OF_CONDUCT.md, SECURITY.md) at project root
- Generate changelog via git-cliff, adapted for GitHub Actions

## Decisions (finalized)

- Badges: generic shields.io badges (no logo style)
- CI: replace `.gitlab-ci.yml` with a GitHub Actions workflow (PHP lint, PHPUnit, PHPStan). The workflow must not include `build.ps1` steps; `build.ps1` remains local-development only.

## Risks / Trade-offs

- License consistency fix may surprise users if README version differs from LICENSE; document the change in CHANGELOG
- Replacing GitLab CI with GitHub Actions changes the CI platform; `.gitlab-ci.yml` will be removed