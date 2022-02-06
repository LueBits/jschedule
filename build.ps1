param([String]$name, [Int32]$version = 1)
Add-Type -assembly 'System.IO.Compression.FileSystem'

$source = ".\src\${name}"
$destination = ".\${name}_${version}.zip"
If (Test-path $destination) { Remove-item $destination }
[IO.Compression.ZipFile]::CreateFromDirectory($source, $destination)
