# Joomla 5/6 Security Review Checklist

An audit aid, not an automatic determination. Search terms only locate candidates; trace each one. Verify APIs against the supported Joomla version.

## Authorization and CSRF
Search: `function ` in `*Controller.php`, `onAjax`, `Ajax(`, `checkToken`, `authorise(`
- Every state-changing task checks token AND permission before any side effect.
- `Session::checkToken()` returns a boolean: is the result actually enforced? (`$this->checkToken()` in controllers redirects by default.)
- Permissions are checked on the concrete asset/record, including ownership (`core.edit.own`), not only on the component.
- IDs from the request (`id`, `cid[]`, category, user, file) are checked for access by this user.
- Models used by list and item views filter by published state, access level and language.
- Overrides of `allowAdd`, `allowEdit`, `canDelete`, `canEditState` do not weaken the parent checks.
- Administrator code checks `core.manage` and does not rely on the menu being hidden.
- No state change via GET.

## com_ajax and Web Services API
Search: `onAjax`, `getAjax`, `Ajax(`, `createCRUDRoutes`, `'public'`
- Each plugin, module or template AJAX method does its own login, ACL and token checks.
- No request-controlled method, class, file or path names.
- Public API routes (`public` flag, `createCRUDRoutes` public GETs) are intentional and expose no private fields.
- API controllers enforce ACL and limit readable and writable fields.

## Input and database
Search: `->where(`, `->order(`, `setQuery`, `'raw'`, `RAW`, `$_GET`, `$_POST`, `$_REQUEST`
- Typed input filters are used. Note that `getString` protects against neither SQL injection nor XSS.
- Values are bound (`bind`, `whereIn`); `LIKE` values are escaped.
- Ordering column and direction come from an allowlist (`filter_fields` in list models).
- Table and column names are not user-controlled.
- Form data is validated against the form; sensitive fields (`state`, `created_by`, `access`, `rules`, price) are protected on the server.

## Output
Search: `echo`, `<?=`, `innerHTML`, `Text::sprintf`
- Escaping matches the context: HTML, attribute, URL, JavaScript.
- PHP values reach JavaScript via `addScriptOptions` or safe JSON encoding.
- Stored values, language string placeholders and custom field values are escaped.
- Intentionally allowed HTML is filtered.

## Files, commands, outgoing requests
Search: `upload`, `move_uploaded_file`, `File::`, `unlink`, `include`, `require`, `unserialize`, `eval`, `exec`, `HttpFactory`, `curl`, `file_get_contents`, `extractTo`
- Uploads: authorization first, extension allowlist, content check, size limit, server-generated name, fixed target directory without script execution.
- Paths are normalized and confined to a base directory, also for delete, download, copy and archive extraction.
- No `unserialize` of untrusted data.
- Outgoing URLs are restricted (scheme, host, redirects, internal addresses); TLS verification is on.
- Redirect targets from the request are validated (`Uri::isInternal`).

## Secrets, disclosure, deployment
- No hard-coded keys, tokens or credentials, including in JavaScript.
- Random tokens use `random_bytes`/`random_int`; comparisons use `hash_equals`.
- No stack traces, debug output or internal paths shown to users; no sensitive data in logs.
- PHP files with side effects are guarded with `\defined('_JEXEC') or die;`.
- No test, debug or example endpoints in the release package.
- Bundled third-party libraries are current.

## Error handling
- Apply `error-handling.md` to every operation that can fail, including archives.

## Extension lifecycle and compatibility
- Update server uses HTTPS; update XML provides a checksum.
- Install/update scripts are safe to repeat and do not loosen permissions.
- Manifest, namespaces and paths are consistent; removed files are cleaned up on update.
- Joomla 6: no hidden dependency on the backward compatibility plugin (e.g. `\Joomla\CMS\Input`, `\Joomla\CMS\Filesystem`).

## Tests
- Guest, low-privileged user, foreign record, missing or invalid token and malformed input are covered.
- Dependency failures and edge cases are covered.
