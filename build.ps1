param([String]$name, [String]$version = "")
Add-Type -assembly 'System.IO.Compression.FileSystem'

$patchProject = $false
if ($version -eq "git") {
    $version = (GitVersion /showvariable SemVer)
    $patchProject = $true
}

$source = ".\src\${name}"
$project = ".\src\${name}\$(($name -split "_")[1]).xml"
$destination = ".\.build\${name}_${version}.zip"

if ($patchProject) {
    # patching project file
    (Get-Content $project) -replace '<version>.+</version>', "<version>$version</version>" | Set-Content $project
}

if (-not (Test-Path ".build" -PathType Container)) {
    New-Item -ItemType Directory -Force -Path .build
}

if (Test-path $destination) { Remove-item $destination }
[IO.Compression.ZipFile]::CreateFromDirectory($source, $destination)
