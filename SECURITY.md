# Security Policy

## Responsible Disclosure

If you discover a security vulnerability in JSchedule or its dependencies, please report it promptly:

- **GitHub**: Report vulnerabilities privately via the repository's **Security** tab → **Report a vulnerability** (Private Vulnerability Reporting).
- **Private channels**: Notify the project maintainers through GitHub. All reports will be reviewed and investigated confidentially.

Please do not disclose security vulnerabilities publicly through GitHub Issues, Discussions, or other public channels.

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