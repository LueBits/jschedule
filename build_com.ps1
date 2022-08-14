[System.AppContext]::SetSwitch('Switch.System.IO.Compression.ZipFile.UseBackslash', $false)
param([Int32]$version = 1, [String]$name = "jschedule")
Add-Type -assembly 'System.IO.Compression.FileSystem'

$source = "./src/com_${name}"
$destination = "./com_${name}_${version}.zip"
If (Test-path $destination) { Remove-item $destination }
[IO.Compression.ZipFile]::CreateFromDirectory($source, $destination)
