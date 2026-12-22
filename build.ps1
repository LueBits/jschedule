param(
    [Parameter(Mandatory = $true)]
    [ValidateSet("com_jschedule", "lib_untisimport", "pkg_jschedule")]
    [string]$name,

    [Parameter(Mandatory = $false)]
    [string]$version = ""
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

Add-Type -AssemblyName "System.IO.Compression.FileSystem"
[System.AppContext]::SetSwitch("Switch.System.IO.Compression.ZipFile.UseBackslash", $false)

$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot ".")).Path
$licenseSource = Join-Path $repoRoot "LICENSE"
$source = Join-Path $repoRoot "src\$name"
$buildRoot = Join-Path $repoRoot "build"
$splitName = $name -split "_"
$fileName = $splitName[1]
$manifest = Join-Path $source "$fileName.xml"

function Assert-CentralLicense {
    param([string]$Path)

    if (-not (Test-Path $Path -PathType Leaf)) {
        throw "Required central license not found: $Path"
    }

    $content = Get-Content -LiteralPath $Path -Raw
    if ($content -notmatch "GNU GENERAL PUBLIC LICENSE" -or
        $content -notmatch "Version 2, June 1991" -or
        $content -notmatch "either version 2 of the License, or" -or
        $content -notmatch "at your option") {
        throw "Central license is unreadable or does not contain GPL v2 or later permission: $Path"
    }
}

function Copy-ReleaseSource {
    param(
        [string]$Source,
        [string]$Destination
    )

    New-Item -ItemType Directory -Force -Path $Destination | Out-Null
    $excludedDirectories = @(
        ".git", ".svn", "vendor", "tests", "fixtures", "__pycache__", ".phpunit.cache",
        ".pytest_cache", "build", "build_reports", "reports", "cache", "tmp",
        "node_modules", "Joomla"
    )
    $excludedFiles = @("*.log", "*.tmp", "*.cache", ".DS_Store", "Thumbs.db")

    Get-ChildItem -LiteralPath $Source -Force | ForEach-Object {
        if ($_.PSIsContainer) {
            if ($excludedDirectories -notcontains $_.Name) {
                Copy-Item -LiteralPath $_.FullName -Destination $Destination -Recurse -Force
            }
        } else {
            $excluded = $false
            foreach ($excludedFile in $excludedFiles) {
                if ($_.Name -like $excludedFile) {
                    $excluded = $true
                    break
                }
            }
            if (-not $excluded) {
                Copy-Item -LiteralPath $_.FullName -Destination $Destination -Force
            }
        }
    }
}

Assert-CentralLicense -Path $licenseSource
if (-not (Test-Path $source -PathType Container)) {
    throw "Extension source directory not found: $source"
}
if (-not (Test-Path $manifest -PathType Leaf)) {
    throw "Extension manifest not found: $manifest"
}

$patchVersion = $version.Length -gt 0
if ($version -eq "git") {
    $gitVersionCommand = Get-Command "GitVersion" -ErrorAction SilentlyContinue
    if ($null -eq $gitVersionCommand) {
        throw "GitVersion is required when version 'git' is requested."
    }
    $version = (GitVersion /showvariable SemVer)
    if ([string]::IsNullOrWhiteSpace($version)) {
        throw "GitVersion did not return a semantic version."
    }
    $patchVersion = $true
    Write-Host "Version from GitVersion: $version"
}

$destination = Join-Path $buildRoot "${name}_${version}.zip"
New-Item -ItemType Directory -Force -Path $buildRoot | Out-Null

if (Test-Path $destination -PathType Leaf) {
    throw "Destination ZIP already exists and will not be replaced: $destination"
}

$stagingRoot = Join-Path $env:TEMP "jschedule-build-$([guid]::NewGuid().ToString('N'))"
$stagingSource = Join-Path $stagingRoot "source"

try {
    Copy-ReleaseSource -Source $source -Destination $stagingSource
    Copy-Item -LiteralPath $licenseSource -Destination (Join-Path $stagingSource "LICENSE") -Force

    $stagedManifest = Join-Path $stagingSource "$fileName.xml"
    if ($patchVersion) {
        Write-Host "Patching staged manifest: $stagedManifest"
        $manifestContent = Get-Content -LiteralPath $stagedManifest -Raw
        $manifestContent = [regex]::Replace(
            $manifestContent,
            "<version>[^<]*</version>",
            "<version>$([System.Security.SecurityElement]::Escape($version))</version>",
            [System.Text.RegularExpressions.RegexOptions]::None
        )
        Set-Content -LiteralPath $stagedManifest -Value $manifestContent -NoNewline

        $assetFile = Join-Path $source "joomla.asset.json"
        $assetDestination = Join-Path $stagingSource "media\joomla.asset.json"
        if (Test-Path $assetFile -PathType Leaf) {
            $assetContent = Get-Content -LiteralPath $assetFile -Raw
            $assetContent = [regex]::Replace(
                $assetContent,
                '"version"\s*:\s*"[^"]*"',
                "`"version`": `"$([System.Security.SecurityElement]::Escape($version))`""
            )
            Set-Content -LiteralPath $assetDestination -Value $assetContent -NoNewline
        }
    }

    [IO.Compression.ZipFile]::CreateFromDirectory($stagingSource, $destination)

    $zip = [IO.Compression.ZipFile]::OpenRead($destination)
    try {
        $entryNames = @($zip.Entries | ForEach-Object { $_.FullName })
    } finally {
        $zip.Dispose()
    }
    if ($entryNames -notcontains "LICENSE") {
        Remove-Item -LiteralPath $destination -Force
        throw "Generated archive does not contain LICENSE: $destination"
    }
    if ($entryNames -notcontains "$fileName.xml") {
        Remove-Item -LiteralPath $destination -Force
        throw "Generated archive does not contain manifest $fileName.xml: $destination"
    }
}
catch {
    if (Test-Path $destination -PathType Leaf) {
        Remove-Item -LiteralPath $destination -Force
    }
    throw
}
finally {
    if (Test-Path $stagingRoot -PathType Container) {
        Remove-Item -LiteralPath $stagingRoot -Recurse -Force
    }
}

Write-Host "Created standalone archive: $destination"
