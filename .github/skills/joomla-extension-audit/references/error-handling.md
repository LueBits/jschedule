# Error Handling and Indirect Failures

PHPStan and SonarLint do not show whether a failure is handled correctly. Check every operation that can fail.

## Method
For each file, archive, network, database, parsing, mail and installer operation:
1. **How does it signal failure?** Exception, `false`, `null`, error code, HTTP status, warning, or a partial result.
2. **Is that signal checked correctly?**
3. **What happens next if it fails?** Follow the callers and later steps to the last effect: database rows, files, permissions, user message, next cron run.
4. **What is left behind?** Partial files, temp directories, half-imported records, locks, a site that no longer loads.
5. **Can it be repeated safely?**

Report the indirect consequence in the finding, not only the unchecked call. Severity follows the consequence. Also report a missing handling path that has no `try/catch` or check to search for.

## Silent failure traps
| Operation | Trap |
|---|---|
| `ZipArchive::open` | returns `true` or an integer error code; the code is truthy, so compare with `!== true` |
| `ZipArchive::extractTo`, `close`, `addFile` | return `false`; extraction may be partial |
| Joomla `Archive::extract`, `InstallerHelper::unpack` | failure by exception or `false`; handle both as the version requires |
| `json_decode` | `null` on error unless `JSON_THROW_ON_ERROR`; valid JSON may still have the wrong structure |
| `simplexml_load_string`, `simplexml_load_file` | `false` plus warnings |
| `file_get_contents`, `file_put_contents`, `fopen`, `fwrite` | `false` or fewer bytes than expected |
| `move_uploaded_file`, `rename`, `unlink`, Joomla `File`/`Folder` methods | `false` |
| `Table::store`, `Model::save` | `false`, message in `getError()` |
| Joomla HTTP client, cURL | a 4xx/5xx response or truncated body is not necessarily an exception |
| Mailer `Send`, `Installer::install` | may report failure by return value |

`@` suppression, empty `catch`, and `catch` that only logs and then continues as if successful count as missing handling.

## Archives (ZIP and others)
Cover uploads, imports, downloaded updates and archives the extension creates.
- Empty, truncated, renamed non-ZIP, encrypted and CRC-damaged archives
- Missing expected files, wrong inner folder structure, invalid manifest
- Path traversal (`../`, absolute paths), symlinks, executable files
- Very large uncompressed size or entry count (zip bomb), full disk
- Extract into a fresh temp directory, validate completely, only then move into place
- Clean up in `finally`; keep the old version until the new one is complete
- Created archives: check `close()` and reopen the result before offering or using it
- Release package: the built extension ZIP opens, matches the manifest and installs and updates cleanly

## Example

```php
$zip    = new \ZipArchive();
$result = $zip->open($source, \ZipArchive::CHECKCONS);

if ($result !== true) {
    throw new \RuntimeException('Cannot open archive, code ' . $result);
}

try {
    // Validate entry names, count and sizes here, before extracting.
    if (!$zip->extractTo($tempDir)) {
        throw new \RuntimeException('Archive extraction failed');
    }
} finally {
    $zip->close();
}
```
The caller removes `$tempDir` on failure, leaves existing data untouched, logs the cause and shows a safe message.

## Testing
`python3 scripts/make_broken_archives.py <output-dir>` creates harmless defective archives. Use them only in an approved local test environment. Expected: clear error message, log entry, no partial data, no leftover files, retry works.
