# Contributing

Thank you for considering a contribution to JSchedule. This document explains how to set up the development environment, run checks, and submit changes.

## Development setup

JSchedule targets Joomla 5.x/6.x and requires PHP 8.4+ for development.

1. Clone the repository and change into the project directory.

2. Install dependencies with Composer (this installs PHPUnit, PHPStan, and phplint as dev dependencies):

   ```bash
   composer install --no-interaction --prefer-dist
   ```

## Running checks

- Unit tests:

  ```bash
  vendor/bin/phpunit --configuration phpunit.xml
  ```

- Static analysis (PHPStan):

  ```bash
  vendor/bin/phpstan analyse src --memory-limit=1G
  ```

- PHP lint:

  ```bash
  vendor/bin/phplint src
  ```

## Build instructions

Use `build.ps1` (PowerShell) for local development builds only:

```powershell
.\build.ps1 -package com_jschedule
.\build.ps1 -package lib_untisimport
.\build.ps1 -package pkg_jschedule
```

`build.ps1` is local-development only and is not executed by CI.

## Pull request guidelines

- Follow the project code style (AGENTS.md): PHP 8.4, PSR-12, Joomla Coding Standards.
- Write unit tests for business logic in your own services only (not Joomla core classes).
- Never commit API keys or secrets.
- Validate all user input using Joomla's input filtering and use prepared statements for database access.
- Keep methods focused and single-purpose.
- Run the checks above before opening a pull request.
