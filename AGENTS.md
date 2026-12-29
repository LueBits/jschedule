# com_jschedule

JSchedule is a Joomla component designed for managing class substitution plans. It allows users to efficiently handle scheduling changes and substitutions, integrating seamlessly with UNTIS for data input.

## Code Style

- Use PHP 8.4 for all new files
- Follow PSR-12 combined with Joomla Coding Standards
- Lint with PHP_CodeSniffer

## Architecture

- Target Joomla 5.x/6.x
- Follow MVC / Joomla Service Architecture pattern
- Keep methods focused and single-purpose (no hard file/class line limit)
- Use Joomla's DI container / service providers for dependencies
- PHP Standard: Always use `declare(strict_types=1);`, typed properties, constructor property promotion and avoid dynamic properties.
- Architecture & DI: Consistently use namespaces (`Vendor\Component\...`), PSR-4, Dependency Injection via `services/provider.php` and `Container`.
- No deprecated APIs: Never use `JFactory` or `Factory::getDbo()`. Use `DatabaseAwareTrait` / `DatabaseInterface`, `Factory::getApplication()` only where unavoidable and Prepared Statements (`$db->createQuery()` with `bind()`).
- Plugins & Events: Implement plugins exclusively via `CMSPlugin` + `SubscriberInterface` (`getSubscribedEvents()`) with concrete event classes instead of magic methods.
- Frontend & Assets: Use the `WebAssetManager` (`$wa->useScript(...)`), Bootstrap 5.3+ and native Web Components instead of jQuery or `chosen`.
- Security: Escaping in templates always with `$this->escape(...)`, CSRF protection with `Session::checkToken()`.
- Never commit API keys or secrets
- Validate all user input using Joomla's JInput filtering
- Use Joomla's DB query builder (parameterized queries) for all database access

## Testing

- Use PHPUnit for testing
- Write unit tests for business logic in own written services only (not Joomla core classes)
