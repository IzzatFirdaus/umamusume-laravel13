#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
[[ "$CODESPACES" == true && ! -e bootstrap/cache/config.php ]] || exit 1
export DB_CONNECTION=sqlite DB_URL='' DB_DATABASE="$PWD/database/codespace.sqlite"
export APP_URL=http://127.0.0.1:18080 APP_DEBUG=false SESSION_COOKIE=trainerdesk_codespace
if [[ ! -e "$DB_DATABASE" ]]; then
    (umask 077; set -C; : > "$DB_DATABASE")
    php artisan migrate --no-interaction
php artisan db:seed --no-interaction
fi
exec php artisan serve --host=127.0.0.1 --port=18080 --tries=1 --no-reload
