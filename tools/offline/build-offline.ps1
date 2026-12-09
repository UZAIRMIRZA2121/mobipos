<#
  Builds the offline (no XAMPP) MobiPOS package.

    powershell -ExecutionPolicy Bypass -File tools\offline\build-offline.ps1

  Output in dist\:
    MobiPOS\                ready-to-run folder (MobiPOS.exe + php\ + app\)
    MobiPOS-Portable.zip    the same folder zipped: unzip on the client PC and run MobiPOS.exe
    MobiPOS-Setup.exe       installer, only if Inno Setup 6 is installed on this PC

  What it does to protect the app:
    - license check is hard-wired ON (config/license.php), not switchable from .env
    - comments and formatting are stripped from the app's PHP code
    - dev tools, tests, the key generator, .git, .env and debug scripts are left out
#>
param(
    [string]$PhpDir = 'C:\xampp\php',
    [switch]$SkipZip
)

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path "$PSScriptRoot\..\..").Path
$distRoot = Join-Path $root 'dist'
$dist = Join-Path $distRoot 'MobiPOS'
$appOut = Join-Path $dist 'app'
$phpOut = Join-Path $dist 'php'
$hostPhp = Join-Path $PhpDir 'php.exe'

function Step($text) { Write-Host "==> $text" -ForegroundColor Cyan }

if (-not (Test-Path $hostPhp)) { throw "PHP not found at $hostPhp. Pass -PhpDir <folder with php.exe>." }

# The app must carry YOUR public key, otherwise no license key can ever work.
$licenseClass = Get-Content (Join-Path $root 'app\Support\License.php') -Raw
if ($licenseClass -match "PUBLIC_KEY = 'REPLACE_WITH_PUBLIC_KEY'") {
    throw "No license public key yet. Run first:  php tools\license\keygen.php init"
}

Step "Cleaning $dist"
if (Test-Path $dist) {
    & (Join-Path $dist 'MobiPOS.exe') --stop 2>$null
    Remove-Item $dist -Recurse -Force
}
New-Item -ItemType Directory -Force $appOut, $phpOut | Out-Null

# ------------------------------------------------------------------ app files
Step 'Copying app files'
foreach ($dir in 'app', 'bootstrap', 'config', 'database', 'public', 'resources', 'routes', 'storage', 'vendor') {
    $null = robocopy (Join-Path $root $dir) (Join-Path $appOut $dir) /E /NFL /NDL /NJH /NJS /NP `
        /XD node_modules .git hot `
            (Join-Path $root 'public\storage') `
            (Join-Path $root 'database\factories') `
            (Join-Path $root 'storage\app\public') `
            (Join-Path $root 'storage\app\private') `
            (Join-Path $root 'storage\app\temp_backup') `
            (Join-Path $root 'storage\browser-profile') `
            (Join-Path $root 'resources\js') `
            (Join-Path $root 'resources\css') `
        /XF *.sqlite *.sqlite-journal *.sqlite-wal *.sqlite-shm *.log check.php license.key license.seen installed_version
    if ($LASTEXITCODE -ge 8) { throw "robocopy failed for $dir" }
}
# Empty runtime folders (sessions, cache, compiled views, logs, uploads)
foreach ($dir in 'storage\app\public', 'storage\app\private', 'storage\framework\cache\data', 'storage\framework\sessions', 'storage\framework\views', 'storage\logs', 'bootstrap\cache') {
    New-Item -ItemType Directory -Force (Join-Path $appOut $dir) | Out-Null
}
Get-ChildItem (Join-Path $appOut 'storage\framework') -Recurse -File | Where-Object { $_.Name -ne '.gitignore' } | Remove-Item -Force
Get-ChildItem (Join-Path $appOut 'bootstrap\cache') -File | Where-Object { $_.Name -ne '.gitignore' } | Remove-Item -Force

Copy-Item (Join-Path $root 'artisan') $appOut
Copy-Item (Join-Path $root '.env.offline') $appOut
Copy-Item (Join-Path $root 'composer.json'), (Join-Path $root 'composer.lock') $appOut
Set-Content (Join-Path $appOut 'VERSION') (Get-Date -Format 'yyyy.MM.dd.HHmm') -Encoding ASCII

# ------------------------------------------------------------------ drop dev packages
Step 'Removing dev-only packages (composer --no-dev)'
$composer = Get-Command composer -ErrorAction SilentlyContinue
if ($composer) {
    Push-Location $appOut
    try {
        & $composer.Source install --no-dev --no-scripts --optimize-autoloader --no-interaction --quiet
        if ($LASTEXITCODE -ne 0) { Write-Warning 'composer --no-dev failed; shipping vendor as is.' }
    } finally { Pop-Location }
} else {
    Write-Warning 'composer not found; shipping vendor with dev packages.'
}
# Laravel reads composer.json at runtime (app namespace), so only the lock file goes.
Remove-Item (Join-Path $appOut 'composer.lock') -Force

# ------------------------------------------------------------------ lock + strip
Step 'Hard-wiring the license check'
Set-Content (Join-Path $appOut 'config\license.php') "<?php`n`nreturn ['enforce' => true];`n" -Encoding ASCII

Step 'Stripping comments from app PHP code'
# Not routes\: route:cache finds each route closure by its line number in the source
# file, and stripping puts every closure on one line, so the wrong one would run.
$stripDirs = 'app', 'config', 'database\migrations', 'database\seeders'
foreach ($dir in $stripDirs) {
    Get-ChildItem (Join-Path $appOut $dir) -Recurse -Filter *.php | ForEach-Object {
        $stripped = & $hostPhp -n -w $_.FullName
        if ($LASTEXITCODE -ne 0) { throw "php -w failed on $($_.FullName)" }
        [IO.File]::WriteAllText($_.FullName, ($stripped -join "`n"), (New-Object Text.UTF8Encoding $false))
    }
}

# ------------------------------------------------------------------ portable PHP
Step "Copying portable PHP from $PhpDir"
Copy-Item (Join-Path $PhpDir 'php.exe') $phpOut
Get-ChildItem $PhpDir -Filter *.dll | Where-Object { $_.Name -notmatch '^(icu|libpq|libenchant|glib|gmodule|php8apache|php8phpdbg)' } |
    Copy-Item -Destination $phpOut
New-Item -ItemType Directory -Force (Join-Path $phpOut 'ext') | Out-Null
$extensions = 'curl', 'fileinfo', 'gd', 'mbstring', 'openssl', 'pdo_sqlite', 'sqlite3', 'sodium', 'zip', 'opcache'
foreach ($ext in $extensions) { Copy-Item (Join-Path $PhpDir "ext\php_$ext.dll") (Join-Path $phpOut 'ext') }
# Visual C++ runtime next to php.exe, so the client PC needs nothing installed
foreach ($dll in 'vcruntime140.dll', 'vcruntime140_1.dll', 'msvcp140.dll') {
    $src = Join-Path $env:WINDIR "System32\$dll"
    if (Test-Path $src) { Copy-Item $src $phpOut }
}
$cacert = Join-Path $PhpDir 'extras\ssl\cacert.pem'
if (Test-Path $cacert) { Copy-Item $cacert $phpOut }

$ini = @"
; MobiPOS portable PHP
extension_dir = "ext"
$(($extensions | Where-Object { $_ -ne 'opcache' } | ForEach-Object { "extension=$_" }) -join "`n")
zend_extension=opcache
opcache.enable=1
opcache.enable_cli=1
opcache.memory_consumption=128
opcache.validate_timestamps=1
memory_limit = 512M
max_execution_time = 300
upload_max_filesize = 64M
post_max_size = 64M
display_errors = Off
log_errors = On
date.timezone = Asia/Karachi
curl.cainfo = "cacert.pem"
openssl.cafile = "cacert.pem"
"@
Set-Content (Join-Path $phpOut 'php.ini') $ini -Encoding ASCII

# Quick self-test of the portable PHP
$env:PHPRC = $phpOut
$mods = & (Join-Path $phpOut 'php.exe') -m
Remove-Item Env:\PHPRC
foreach ($m in 'pdo_sqlite', 'mbstring', 'openssl', 'sodium', 'gd') {
    if ($mods -notcontains $m) { throw "Portable PHP is missing extension $m" }
}

# ------------------------------------------------------------------ launcher
Step 'Building MobiPOS.exe'
$icon = Join-Path $distRoot 'mobipos.ico'
& $hostPhp (Join-Path $PSScriptRoot 'make-icon.php') (Join-Path $root 'public\assets\logo\main-logo.png') $icon
$csc = Join-Path $env:WINDIR 'Microsoft.NET\Framework64\v4.0.30319\csc.exe'
& $csc /nologo /target:winexe /optimize+ "/out:$(Join-Path $dist 'MobiPOS.exe')" "/win32icon:$icon" `
    /r:System.Windows.Forms.dll (Join-Path $PSScriptRoot 'Launcher.cs')
if ($LASTEXITCODE -ne 0) { throw 'Launcher compile failed' }

# ------------------------------------------------------------------ packages
if (-not $SkipZip) {
    Step 'Zipping MobiPOS-Portable.zip'
    $zip = Join-Path $distRoot 'MobiPOS-Portable.zip'
    if (Test-Path $zip) { Remove-Item $zip -Force }
    Add-Type -AssemblyName System.IO.Compression.FileSystem
    [IO.Compression.ZipFile]::CreateFromDirectory($dist, $zip, [IO.Compression.CompressionLevel]::Optimal, $true)
}

$iscc = @("${env:ProgramFiles(x86)}\Inno Setup 6\ISCC.exe", "$env:ProgramFiles\Inno Setup 6\ISCC.exe", "$env:LOCALAPPDATA\Programs\Inno Setup 6\ISCC.exe") |
    Where-Object { Test-Path $_ } | Select-Object -First 1
if ($iscc) {
    Step 'Building MobiPOS-Setup.exe'
    & $iscc /Q "/DAppVersion=$(Get-Content (Join-Path $appOut 'VERSION'))" (Join-Path $PSScriptRoot 'MobiPOS.iss')
    if ($LASTEXITCODE -ne 0) { throw 'Inno Setup failed' }
} else {
    Write-Host 'Inno Setup 6 not found: skipped MobiPOS-Setup.exe (the portable zip works without it).' -ForegroundColor Yellow
}

Step "Done. Output in $distRoot"
