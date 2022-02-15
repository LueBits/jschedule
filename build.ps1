param([String]$name, [String]$version = "")
Add-Type -assembly 'System.IO.Compression.FileSystem'

$patchManifest = $false
if ($version -eq "git") {
    $version = (GitVersion /showvariable SemVer)
    $patchManifest = $true
}

$source = ".\src\${name}"
$manifest = ".\src\${name}\$(($name -split "_")[1]).xml"
$destination = ".\build\${name}_${version}.zip"

if ($patchManifest) {
    # patching manifest file
    (Get-Content $manifest) -replace '<version>.+</version>', "<version>$version</version>" | Set-Content $manifest
}

if (-not (Test-Path "build" -PathType Container)) {
    New-Item -ItemType Directory -Force -Path .build
}

if (Test-path $destination) { Remove-item $destination }
[IO.Compression.ZipFile]::CreateFromDirectory($source, $destination)
