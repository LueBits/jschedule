# Security Policy

## Responsible Disclosure

If you discover a security vulnerability in JSchedule or its dependencies, please report it promptly:

- **GitHub**: Report via the repository's "Security" tab → "Report a vulnerability", or use [GitHub Security Advisories](https://github.com/security-advisories).
- **Email**: Send your findings to `mathias@luehrix.de` (the project maintainer).
- **Private channels**: Notify community leaders; all complaints will be reviewed and investigated.

We treat every reported issue as high priority. Please include:
  - A description of the vulnerability.
  - Steps to reproduce (if applicable).
  - Affected versions (e.g., Composer packages, Joomla version).

Our goal is to patch vulnerabilities quickly so users can continue using the software safely. We do not take responsibility for third-party code beyond our review.

## Code Review

All changes should pass:
- PHPStan static analysis (`vendor/bin/phpstan analyse src`)
- Phplint linting (`vendor/bin/phplint src`)
- Unit tests (`vendor/bin/phpunit --configuration phpunit.xml`)

## Contributing

Please see [CONTRIBUTING.md](CONTRIBUTING.md) for development setup and guidelines.
