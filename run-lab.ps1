param([ValidateRange(1,12)][int]$Lab = 12)
$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$tag = 'lab-{0:D2}' -f $Lab
Push-Location $root
try {
  if (Test-Path (Join-Path $root '.git')) {
    git checkout $tag
    if ($LASTEXITCODE -ne 0) { throw "Не удалось переключиться на $tag. Проверьте незакоммиченные изменения." }
  } else { Write-Warning 'Архив без Git-истории: запускается текущая версия проекта.' }
  if ($Lab -le 2) {
    Push-Location (Join-Path $root 'plain-php')
    if (!(Test-Path '.env') -and (Test-Path '.env.example')) { Copy-Item '.env.example' '.env' }
    if (!(Test-Path 'vendor/autoload.php')) { composer install }
    php -S 127.0.0.1:8080 -t public
    Pop-Location
  } else {
    Push-Location (Join-Path $root 'app')
    if (!(Test-Path 'vendor/autoload.php')) { composer install }
    if ($Lab -ge 5 -and !(Test-Path '.rudcoin-ready')) { & (Join-Path $root 'setup.ps1') }
    php -S 127.0.0.1:8000 -t public
    Pop-Location
  }
} finally { Pop-Location }
