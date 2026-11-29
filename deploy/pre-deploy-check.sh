#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/../app"
composer validate --strict
composer audit
php bin/console lint:yaml config
php bin/console lint:twig templates
php bin/console doctrine:schema:validate
php bin/phpunit
APP_ENV=prod APP_DEBUG=0 php bin/console cache:clear
if [ "${APP_DEBUG:-0}" = "1" ]; then echo 'APP_DEBUG=1 is forbidden for production' >&2; exit 1; fi
echo 'Pre-deploy checks completed.'
