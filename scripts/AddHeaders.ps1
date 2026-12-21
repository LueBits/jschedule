$root = 'D:\source\jschedule\src'

function Process-File($path, $subPackage) {
    $header = @"
/**
 * @package     JSchedule
 * @subpackage  $subPackage
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */
"@
    $headerLines = $header -split "`n"

    $lines = Get-Content -Path $path
    $newLines = @()
    $headerInserted = $false

    foreach ($line in $lines) {
        $newLines += $line
        if (-not $headerInserted -and $line -eq '<?php') {
            $headerInserted = $true
            $newLines += ''
            foreach ($h in $headerLines) { $newLines += $h }
            $newLines += ''
        }
    }

    # Only write if changed
    if ($headerInserted) {
        Set-Content -Path $path -Value $newLines
    }
}

$comFiles = Get-ChildItem -Path "$root\com_jschedule" -Recurse -Filter "*.php"
$untisFiles = Get-ChildItem -Path "$root\lib_untisimport" -Recurse -Filter "*.php"

Write-Host "Processing com_jschedule ($($comFiles.Count) files)..."
foreach ($f in $comFiles) { Process-File $f.FullName 'com_jschedule' }

Write-Host "Processing lib_untisimport ($($untisFiles.Count) files)..."
foreach ($f in $untisFiles) { Process-File $f.FullName 'untisimport' }

Write-Host "All done."
