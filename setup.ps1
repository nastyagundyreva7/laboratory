$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$app = Join-Path $root 'app'
Write-Host 'Первичная настройка RUDCOIN. Нужен запущенный MySQL 8.' -ForegroundColor Cyan
$dbUser = Read-Host 'MySQL username (обычно root)'
$secure = Read-Host 'MySQL password (Enter, если пустой)' -AsSecureString
$ptr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
try { $dbPassword = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($ptr) } finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($ptr) }
$encodedUser = [uri]::EscapeDataString($dbUser)
$encodedPassword = [uri]::EscapeDataString($dbPassword)
$url = "mysql://${encodedUser}:${encodedPassword}@127.0.0.1:3306/rudcoin?serverVersion=8.0.32&charset=utf8mb4"
$envText = @"
APP_ENV=dev
APP_SECRET=$([guid]::NewGuid().ToString('N'))
DATABASE_URL="$url"
MAILER_DSN=null://null
"@
Set-Content -Path (Join-Path $app '.env.local') -Value $envText -Encoding UTF8
$testUrl = "mysql://${encodedUser}:${encodedPassword}@127.0.0.1:3306/rudcoin_test?serverVersion=8.0.32&charset=utf8mb4"
$testEnv = @"
APP_ENV=test
APP_DEBUG=1
APP_SECRET=test-only-secret
DATABASE_URL="$testUrl"
MAILER_DSN=null://null
"@
Set-Content -Path (Join-Path $app '.env.test.local') -Value $testEnv -Encoding UTF8
Push-Location $app
try {
  composer install
  php bin/console doctrine:database:create --if-not-exists
  php bin/console doctrine:migrations:migrate --no-interaction
  php bin/console doctrine:fixtures:load --no-interaction
  php bin/console doctrine:database:create --if-not-exists --env=test
  php bin/console doctrine:migrations:migrate --no-interaction --env=test
  New-Item -ItemType File -Path '.rudcoin-ready' -Force | Out-Null
  Write-Host 'Готово. Запускайте START-RUDCOIN.bat или run-lab.ps1 -Lab 12.' -ForegroundColor Green
} finally { Pop-Location }
