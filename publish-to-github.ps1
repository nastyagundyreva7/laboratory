$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
Push-Location $root
try {
  if (-not (git rev-parse --is-inside-work-tree 2>$null)) { throw 'Папка не содержит локальный Git-репозиторий.' }
  $remote = git remote get-url origin 2>$null
  if (-not $remote) { git remote add origin 'https://github.com/nastyagundyreva7/laboratory.git' }
  git push origin HEAD:refs/heads/rudcoins-labs
  git push origin --tags
  Write-Host 'RUDCOIN отправлен в ветку rudcoins-labs; теги lab-01…lab-12 опубликованы.' -ForegroundColor Green
} finally { Pop-Location }
