$phpPath = 'C:\Users\acark\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe'
$iniPath = Join-Path $phpPath 'php.ini'

# Copy from development template
Copy-Item (Join-Path $phpPath 'php.ini-development') $iniPath -Force

$content = Get-Content $iniPath -Raw

# Set extension_dir to use relative path 'ext'
$content = $content -replace '; On windows:', "; On windows:`nextension_dir = `"ext`""

# Enable extensions
$content = $content -replace ';extension=openssl', 'extension=openssl'
$content = $content -replace ';extension=curl', 'extension=curl'
$content = $content -replace ';extension=mbstring', 'extension=mbstring'
$content = $content -replace ';extension=pdo_mysql', 'extension=pdo_mysql'

Set-Content $iniPath $content -Encoding UTF8
Write-Host 'php.ini configured successfully'
