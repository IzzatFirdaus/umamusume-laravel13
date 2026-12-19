#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
export XDEBUG_MODE=off

composer --no-plugins --no-scripts check-platform-reqs --lock
if [[ ! -e .env ]]; then
    cp .env.example .env
fi
composer install --prefer-dist --no-interaction --no-progress
if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --no-interaction
fi
npm ci --no-audit --no-fund
npm run build
test -s vendor/autoload.php
test -s public/build/manifest.json
echo 'Trainer Desk dependencies and assets ready. No migrations run.'
