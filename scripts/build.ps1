param(
    [Parameter(Mandatory = $false)]
    [ValidateSet("com_jschedule", "lib_untisimport", "pkg_jschedule")]
    [string]$package = "",

    [Parameter(Mandatory = $false)]
    [string]$version = "",

    [Parameter(Mandatory = $false)]
    [switch]$force
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

Add-Type -AssemblyName "System.IO.Compression.FileSystem"
[System.AppContext]::SetSwitch("Switch.System.IO.Compression.ZipFile.UseBackslash", $false)

$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path
$licenseSource = Join-Path $repoRoot "LICENSE"
$buildRoot = Join-Path $repoRoot "build"

$excludedDirectoryNames = @(
    ".git", ".svn", "vendor", "tests", "fixtures", "__pycache__", ".phpunit.cache",
    ".pytest_cache", "build", "build_reports", "reports", "cache", "tmp",
    "node_modules", "Joomla"
)
$excludedFileNames = @(
    "*.log", "*.tmp", "*.cache", ".DS_Store", "Thumbs.db"
)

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
    param([string]$Source, [string]$Destination)

    New-Item -ItemType Directory -Force -Path $Destination | Out-Null

    Get-ChildItem -LiteralPath $Source -Force | ForEach-Object {
        if ($_.PSIsContainer) {
            if ($excludedDirectoryNames -notcontains $_.Name) {
                Copy-Item -LiteralPath $_.FullName -Destination $Destination -Recurse -Force
            }
        } else {
            $excluded = $false
            foreach ($excludedFile in $excludedFileNames) {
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

function Build-Package {
    param([string]$PackageName, [string]$Version, [switch]$Force)

    $source = $null
    $manifestPath = $null
    $destination = $null
    $manifestFileName = $null
    $isCombinedPackage = $false

    switch ($PackageName) {
        "com_jschedule" {
            $source = Join-Path $repoRoot "src\com_jschedule"
            $manifestPath = Join-Path $source "jschedule.xml"
            $destination = Join-Path $buildRoot "com_jschedule_$Version.zip"
            $manifestFileName = "jschedule.xml"
        }
        "lib_untisimport" {
            $source = Join-Path $repoRoot "src\lib_untisimport"
            $manifestPath = Join-Path $source "untisimport.xml"
            $destination = Join-Path $buildRoot "lib_untisimport_$Version.zip"
            $manifestFileName = "untisimport.xml"
        }
        "pkg_jschedule" {
            $source = Join-Path $repoRoot "src\pkg_jschedule"
            $manifestPath = Join-Path $source "pkg_jschedule.xml"
            $destination = Join-Path $buildRoot "pkg_jschedule-$Version.zip"
            $manifestFileName = "pkg_jschedule.xml"
            $isCombinedPackage = $true
        }
    }

    if (-not (Test-Path $source -PathType Container)) {
        throw "Extension source directory not found: $source"
    }
    if (-not (Test-Path $manifestPath -PathType Leaf)) {
        throw "Extension manifest not found: $manifestPath"
    }

    New-Item -ItemType Directory -Force -Path $buildRoot | Out-Null

    if (Test-Path $destination -PathType Leaf) {
        if (-not $Force) {
            throw "Destination ZIP already exists and will not be replaced: $destination"
        }
    }

    if ($isCombinedPackage) {
        $childNames = @("com_jschedule", "lib_untisimport")
        foreach ($childName in $childNames) {
            $childDestination = Join-Path $buildRoot "${childName}_$Version.zip"
            if (-not (Test-Path $childDestination -PathType Leaf) -or $Force) {
                $childParams = @{ package = $childName; version = $Version }
                if ($Force) { $childParams.force = $true }
                & $PSScriptRoot\build.ps1 @childParams
            } else {
                Write-Host "Reusing existing child archive: $childDestination"
            }
        }
    }

    $stagingRoot = Join-Path $env:TEMP "jschedule-build-$([guid]::NewGuid().ToString('N'))"
    $stagingSource = Join-Path $stagingRoot "source"

    try {
        if ($isCombinedPackage) {
            New-Item -ItemType Directory -Force -Path $stagingSource | Out-Null
            Copy-Item -LiteralPath $manifestPath -Destination $stagingSource -Force
            $stagedManifest = Join-Path $stagingSource $manifestFileName
            [xml]$manifest = Get-Content -LiteralPath $stagedManifest -Raw
            $versionNode = $manifest.SelectSingleNode("/extension/version")
            if ($null -eq $versionNode) {
                throw "Version node not found in manifest: $stagedManifest"
            }
            $versionNode.InnerText = $Version
            $manifest.Save($stagedManifest)
            Copy-Item -LiteralPath $licenseSource -Destination (Join-Path $stagingSource "LICENSE") -Force
            $childNames = @("com_jschedule", "lib_untisimport")
            $childEntryNames = @("com_jschedule.zip", "lib_untisimport.zip")
            for ($i = 0; $i -lt $childNames.Count; $i++) {
                $childSourceArchive = Join-Path $buildRoot "$($childNames[$i])_$Version.zip"
                $childEntryArchive = Join-Path $stagingSource $childEntryNames[$i]
                if (-not (Test-Path $childSourceArchive -PathType Leaf)) {
                    throw "Required child archive not found: $childSourceArchive"
                }
                Copy-Item -LiteralPath $childSourceArchive -Destination $childEntryArchive -Force
            }
        } else {
            Copy-ReleaseSource -Source $source -Destination $stagingSource
            Copy-Item -LiteralPath $licenseSource -Destination (Join-Path $stagingSource "LICENSE") -Force
            $stagedManifest = Join-Path $stagingSource $manifestFileName
            if (Test-Path $stagedManifest -PathType Leaf) {
                [xml]$manifest = Get-Content -LiteralPath $stagedManifest -Raw
                $versionNode = $manifest.SelectSingleNode("/extension/version")
                if ($null -eq $versionNode) {
                    throw "Version node not found in manifest: $stagedManifest"
                }
                $versionNode.InnerText = $Version
                $manifest.Save($stagedManifest)
            }

            if ($PackageName -eq "com_jschedule") {
                $assetFile = Join-Path $source "joomla.asset.json"
                $assetDestination = Join-Path $stagingSource "media\joomla.asset.json"
                if (Test-Path $assetFile -PathType Leaf) {
                    $assetContent = Get-Content -LiteralPath $assetFile -Raw
                    $assetContent = [regex]::Replace(
                        $assetContent,
                        '"version"\s*:\s*"[^"]*"',
                        "`"version`": `"$([System.Security.SecurityElement]::Escape($Version))`""
                    )
                    Set-Content -LiteralPath $assetDestination -Value $assetContent -NoNewline
                }
            }
        }

        if ($Force -and (Test-Path $destination -PathType Leaf)) {
            Remove-Item -LiteralPath $destination -Force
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
        if ($entryNames -notcontains $manifestFileName) {
            Remove-Item -LiteralPath $destination -Force
            throw "Generated archive does not contain manifest ${manifestFileName}: $destination"
        }

        if ($isCombinedPackage) {
            $requiredEntries = @("pkg_jschedule.xml", "LICENSE", "com_jschedule.zip", "lib_untisimport.zip")
            foreach ($requiredEntry in $requiredEntries) {
                if ($entryNames -notcontains $requiredEntry) {
                    Remove-Item -LiteralPath $destination -Force
                    throw "Generated package is missing required entry: $requiredEntry"
                }
            }
        }

        $excludedFound = @($entryNames | Where-Object {
            $_ -match "(^|/)(tests?|fixtures?|caches?|tmp|reports?|vendor)(/|$)" -or
            $_ -match "(^|/)Joomla/"
        })
        if ($excludedFound.Count -gt 0) {
            Remove-Item -LiteralPath $destination -Force
            throw "Generated archive contains excluded content: $($excludedFound -join ', ')"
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

    if ($isCombinedPackage) {
        Write-Host "Created package archive: $destination"
    } else {
        Write-Host "Created standalone archive: $destination"
    }
}

if ([string]::IsNullOrEmpty($package)) {
    throw "The -package parameter is required. Please select one of: com_jschedule, lib_untisimport, or pkg_jschedule."
}

if ([string]::IsNullOrWhiteSpace($version) -or $version -eq "git") {
    $gitVersionCommand = Get-Command "GitVersion" -ErrorAction SilentlyContinue
    if ($null -eq $gitVersionCommand) {
        throw "GitVersion is required when version 'git' is requested."
    }
    $version = (GitVersion /showvariable SemVer)
    if ([string]::IsNullOrWhiteSpace($version)) {
        throw "GitVersion did not return a semantic version."
    }
    Write-Host "Version from GitVersion: $version"
}

Assert-CentralLicense -Path $licenseSource
$buildParams = @{ PackageName = $package; Version = $version }
if ($force) { $buildParams.Force = $true }
Build-Package @buildParams