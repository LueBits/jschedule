param([parameter(Mandatory = $true)][String]$name, [parameter(Mandatory = $false)][String]$version = "")
Add-Type -assembly 'System.IO.Compression.FileSystem'
[System.AppContext]::SetSwitch('Switch.System.IO.Compression.ZipFile.UseBackslash', $false)

$patchManifest = ($version.Length -gt 0)
if ($version -eq "git") {
    $version = (GitVersion /showvariable SemVer)
    $patchManifest = $true
}

$source = ".\src\${name}"
$splitName= $name -split "_"
$fileName = $splitName[1]
$manifest = ".\src\${name}\${fileName}.xml"
$destination = ".\build\${name}_${version}.zip"

if ($patchManifest) {
    Write-Host "patching manifest file: " $manifest
    (Get-Content $manifest) -replace '<version>.+</version>', "<version>$version</version>" | Set-Content $manifest
}

if (-not (Test-Path "build" -PathType Container)) {
    New-Item -ItemType Directory -Force -Path .build
}

if (Test-path $destination) { Remove-item $destination }
[IO.Compression.ZipFile]::CreateFromDirectory($source, $destination)
