#!/usr/bin/env bash
# Serve the isolated Codespaces instance. The owner's Windows database is never
# touched: every path here overrides the default database/database.sqlite.
[[ "$CODESPACES" == true && ! -e bootstrap/cache/config.php ]] || exit 1
export DB_CONNECTION=sqlite DB_URL='' DB_DATABASE="$PWD/database/codespace.sqlite"
export APP_URL=http://127.0.0.1:18080 APP_DEBUG=false SESSION_COOKIE=trainerdesk_codespace
if [[ ! -e "$DB_DATABASE" ]]; then
    (umask 077; set -C; : > "$DB_DATABASE")
    php artisan migrate --no-interaction
    php artisan db:seed --no-interaction
else
    # An existing file does not prove initialization completed. Fail closed
    # instead of silently migrating or seeding over data that may be partial.
    if ! php -r '$p = new PDO("sqlite:" . $argv[1]); $n = (int) $p->query("select count(*) from sqlite_master where type = \"table\" and name = \"migrations\"")->fetchColumn(); exit($n === 1 ? 0 : 1);' "$DB_DATABASE"; then
        echo "FATAL: $DB_DATABASE exists but has no migrations table; refusing to initialize." >&2
        echo "Recover by inspecting it, or move it aside, then restart the launcher." >&2
        exit 1
    fi
fi
exec php artisan serve --host=127.0.0.1 --port=18080 --tries=1 --no-reload
