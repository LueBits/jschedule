Add-Type -assembly 'System.IO.Compression.FileSystem'

$source = '.\mod_jschedule'
$destination = '.\mod_jschedule.zip'
If (Test-path $destination) { Remove-item $destination }
[IO.Compression.ZipFile]::CreateFromDirectory($source, $destination)
