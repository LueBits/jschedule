# com_jschedule

JSchedule is a Joomla component designed for managing class substitution plans. It allows users to efficiently handle scheduling changes and substitutions, integrating seamlessly with UNTIS for data input.

## Code Style

- Use PHP 8.4 for all new files
- Follow PSR-12 combined with Joomla Coding Standards
- Lint with PHP_CodeSniffer

## Architecture

- Target Joomla 5.x
- Follow MVC / Joomla Service Architecture pattern
- Keep methods focused and single-purpose (no hard file/class line limit)
- Use Joomla's DI container / service providers for dependencies

## Testing

- Use PHPUnit for testing
- Write unit tests for business logic in own written services only (not Joomla core classes)

## Security

- Never commit API keys or secrets
- Validate all user input using Joomla's JInput filtering
- Use Joomla's DB query builder (parameterized queries) for all database access
