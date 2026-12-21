param(
    [Parameter(Mandatory = $false)]
    [string]$Version = ""
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

Add-Type -AssemblyName "System.IO.Compression.FileSystem"
[System.AppContext]::SetSwitch("Switch.System.IO.Compression.ZipFile.UseBackslash", $false)

$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot ".")).Path
$buildRoot = Join-Path $repoRoot "build"
$packageSource = Join-Path $repoRoot "src\pkg_jschedule"
$licenseSource = Join-Path $repoRoot "LICENSE"

function Assert-CentralLicense {
    param([string]$Path)
    if (-not (Test-Path $Path -PathType Leaf)) {
        throw "Required central license not found: $Path"
    }
    $content = Get-Content -LiteralPath $Path -Raw
    if ($content -notmatch "GNU GENERAL PUBLIC LICENSE" -or
        $content -notmatch "Version 2, June 1991") {
        throw "Central license is unreadable or not GPL v2: $Path"
    }
}

Assert-CentralLicense -Path $licenseSource
New-Item -ItemType Directory -Force -Path $buildRoot | Out-Null

if ([string]::IsNullOrWhiteSpace($Version)) {
    $gitVersionCommand = Get-Command "GitVersion" -ErrorAction SilentlyContinue
    if ($null -eq $gitVersionCommand) {
        throw "A package version is required when GitVersion is unavailable."
    }
    $Version = (GitVersion /showvariable SemVer)
}
if ([string]::IsNullOrWhiteSpace($Version)) {
    throw "Package version could not be resolved."
}

$componentArchive = Join-Path $buildRoot "com_jschedule_$Version.zip"
$libraryArchive = Join-Path $buildRoot "lib_untisimport_$Version.zip"
$destination = Join-Path $buildRoot "pkg_jschedule-$Version.zip"

if (Test-Path $destination -PathType Leaf) {
    throw "Destination package already exists and will not be replaced: $destination"
}

if (-not (Test-Path $componentArchive -PathType Leaf)) {
    & (Join-Path $repoRoot "build.ps1") "com_jschedule" $Version
}
if (-not (Test-Path $libraryArchive -PathType Leaf)) {
    & (Join-Path $repoRoot "build.ps1") "lib_untisimport" $Version
}

foreach ($requiredChild in @($componentArchive, $libraryArchive)) {
    if (-not (Test-Path $requiredChild -PathType Leaf)) {
        throw "Required child archive not found: $requiredChild"
    }
}
if (-not (Test-Path $packageSource -PathType Container)) {
    throw "Package source directory not found: $packageSource"
}

$stagingRoot = Join-Path $env:TEMP "jschedule-package-$([guid]::NewGuid().ToString('N'))"
$stagingSource = Join-Path $stagingRoot "package"

try {
    New-Item -ItemType Directory -Force -Path $stagingSource | Out-Null
    Copy-Item -LiteralPath (Join-Path $packageSource "pkg_jschedule.xml") -Destination $stagingSource -Force
    $stagedPackageManifest = Join-Path $stagingSource "pkg_jschedule.xml"
    $packageManifestContent = Get-Content -LiteralPath $stagedPackageManifest -Raw
    $packageManifestContent = [regex]::Replace(
        $packageManifestContent,
        "<version>[^<]*</version>",
        "<version>$([System.Security.SecurityElement]::Escape($Version))</version>"
    )
    Set-Content -LiteralPath $stagedPackageManifest -Value $packageManifestContent -NoNewline
    Copy-Item -LiteralPath $licenseSource -Destination (Join-Path $stagingSource "LICENSE") -Force
    Copy-Item -LiteralPath $componentArchive -Destination (Join-Path $stagingSource "com_jschedule.zip") -Force
    Copy-Item -LiteralPath $libraryArchive -Destination (Join-Path $stagingSource "lib_untisimport.zip") -Force

    [IO.Compression.ZipFile]::CreateFromDirectory($stagingSource, $destination)

    $zip = [IO.Compression.ZipFile]::OpenRead($destination)
    try {
        $entryNames = @($zip.Entries | ForEach-Object { $_.FullName })
    } finally {
        $zip.Dispose()
    }

    $requiredEntries = @(
        "pkg_jschedule.xml",
        "LICENSE",
        "com_jschedule.zip",
        "lib_untisimport.zip"
    )
    foreach ($requiredEntry in $requiredEntries) {
        if ($entryNames -notcontains $requiredEntry) {
            throw "Generated package is missing required entry: $requiredEntry"
        }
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

Write-Host "Created package archive: $destination"
