#!/usr/bin/env bash
set -euo pipefail
APP_DIR="${APP_DIR:-/var/www/rudcoin/app}"
cd "$APP_DIR"
git fetch --all --tags
git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction
APP_ENV=prod APP_DEBUG=0 php bin/console doctrine:migrations:migrate --no-interaction
APP_ENV=prod APP_DEBUG=0 php bin/console cache:clear
APP_ENV=prod APP_DEBUG=0 php bin/console cache:warmup
curl --fail --silent --show-error http://127.0.0.1/health >/dev/null
echo 'RUDCOIN deployed.'
