param(
    [Parameter(Mandatory = $false)]
    [string]$BuildDirectory = ""
)

$ErrorActionPreference = "Stop"
$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path
if ([string]::IsNullOrWhiteSpace($BuildDirectory)) {
    $BuildDirectory = Join-Path $repoRoot "build"
}

$failed = $false

function Assert-True {
    param(
        [bool]$Condition,
        [string]$Message
    )

    if ($Condition) {
        Write-Host "[PASS] $Message"
    } else {
        Write-Host "[FAIL] $Message"
        $script:failed = $true
    }
}

Add-Type -AssemblyName "System.IO.Compression.FileSystem"

$manifestPaths = @(
    "src\com_jschedule\jschedule.xml",
    "src\lib_untisimport\untisimport.xml",
    "src\pkg_jschedule\pkg_jschedule.xml"
)
foreach ($manifestPath in $manifestPaths) {
    $fullPath = Join-Path $repoRoot $manifestPath
    try {
        $xml = [xml](Get-Content -LiteralPath $fullPath -Raw)
        Assert-True $true "XML parses: $manifestPath"
    } catch {
        Assert-True $false "XML parses: $manifestPath ($($_.Exception.Message))"
        continue
    }
}

$componentManifest = [xml](Get-Content -LiteralPath (Join-Path $repoRoot "src\com_jschedule\jschedule.xml") -Raw)
$libraryManifest = [xml](Get-Content -LiteralPath (Join-Path $repoRoot "src\lib_untisimport\untisimport.xml") -Raw)
$packageManifest = [xml](Get-Content -LiteralPath (Join-Path $repoRoot "src\pkg_jschedule\pkg_jschedule.xml") -Raw)

Assert-True ($componentManifest.extension.author -eq "LueBit Labs") "Component is branded LueBit Labs"
Assert-True ($libraryManifest.extension.author -eq "LueBit Labs") "Library is branded LueBit Labs"
Assert-True ($packageManifest.extension.author -eq "LueBit Labs") "Package is branded LueBit Labs"
Assert-True ($packageManifest.extension.name -eq "pkg_jschedule") "Package technical name is pkg_jschedule"
Assert-True ($packageManifest.extension.files.file.id -contains "com_jschedule") "Package references com_jschedule"
Assert-True ($packageManifest.extension.files.file.id -contains "lib_untisimport") "Package references lib_untisimport"

$centralLicense = Join-Path $repoRoot "LICENSE"
$libraryLicense = Join-Path $repoRoot "src\lib_untisimport\LICENSE.txt"
Assert-True (Test-Path $centralLicense -PathType Leaf) "Central LICENSE exists"
if (Test-Path $centralLicense -PathType Leaf) {
    $licenseContent = Get-Content -LiteralPath $centralLicense -Raw
    Assert-True (
        $licenseContent -match "GNU GENERAL PUBLIC LICENSE" -and
        $licenseContent -match "Version 2, June 1991"
    ) "Central LICENSE contains GPL v2"
}
if (Test-Path $libraryLicense -PathType Leaf) {
    Assert-True (
        (Get-FileHash -LiteralPath $centralLicense -Algorithm SHA256).Hash -eq
        (Get-FileHash -LiteralPath $libraryLicense -Algorithm SHA256).Hash
    ) "Library license matches central LICENSE byte-for-byte"
}

$unexpectedPatterns = @(
    "/(test|tests|fixture|fixtures|cache|tmp|report|reports|vendor|src[/\\]Joomla)/"
)

if (Test-Path $BuildDirectory -PathType Container) {
    Get-ChildItem -LiteralPath $BuildDirectory -Filter "*.zip" -File | ForEach-Object {
        $zip = [IO.Compression.ZipFile]::OpenRead($_.FullName)
        try {
            $names = @($zip.Entries | ForEach-Object { $_.FullName })
        } finally {
            $zip.Dispose()
        }

        Assert-True ($names -contains "LICENSE" -or $names -contains "LICENSE.txt") "ZIP contains license: $($_.Name)"
        $excludedFound = @($names | Where-Object {
            $_ -match "(^|/)(tests?|fixtures?|caches?|tmp|reports?|vendor)(/|$)" -or
            $_ -match "(^|/)Joomla/"
        })
        Assert-True ($excludedFound.Count -eq 0) "ZIP excludes development/Core/vendor content: $($_.Name)"
    }

    $packageArchives = Get-ChildItem -LiteralPath $BuildDirectory -Filter "pkg_jschedule-*.zip" -File
    foreach ($packageArchive in $packageArchives) {
        $zip = [IO.Compression.ZipFile]::OpenRead($packageArchive.FullName)
        try {
            $names = @($zip.Entries | ForEach-Object { $_.FullName })
        } finally {
            $zip.Dispose()
        }
        Assert-True ($names -contains "pkg_jschedule.xml") "Package contains manifest"
        Assert-True ($names -contains "LICENSE") "Package contains central LICENSE"
        Assert-True ($names -contains "com_jschedule.zip") "Package contains component archive"
        Assert-True ($names -contains "lib_untisimport.zip") "Package contains library archive"
    }
}

$ownedRoots = @(
    (Join-Path $repoRoot "src\com_jschedule"),
    (Join-Path $repoRoot "src\lib_untisimport\src")
)
foreach ($ownedRoot in $ownedRoots) {
    Get-ChildItem -LiteralPath $ownedRoot -Recurse -Filter "*.php" -File |
        Where-Object {
            $_.FullName -notmatch "[\\/](vendor|tests?|fixtures?|Joomla)[\\/]" -and
            $_.Name -ne "script.php"
        } |
        ForEach-Object {
            $firstLines = Get-Content -LiteralPath $_.FullName -TotalCount 12 -ErrorAction SilentlyContinue
            $joined = ($firstLines -join "`n")
            if ($joined -match "GPL|GNU General Public License") {
                Assert-True ($joined -match "LueBit Labs|Copyright") "Project-owned PHP header inventory: $($_.FullName)"
            }
        }
}

if ($failed) {
    throw "Release validation failed."
}

Write-Host "Release validation passed."
