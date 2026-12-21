#!/usr/bin/env bash
# Serve the isolated Codespaces instance on 127.0.0.1:18080 (private port).
#
# The owner's Windows database is never touched: every Laravel process here
# gets DB_DATABASE pointing at database/codespace.sqlite (codespace-db-env.sh).
#
# Initialization is fail-closed:
#   - a missing file is created and initialized under a lock;
#   - an existing file is only served when it is demonstrably complete
#     (every repository migration applied AND the final seeder's rows present);
#   - anything else refuses to start and never deletes, truncates or reseeds.
# A migrations table alone is not completion evidence: a seeder can die after
# the last migration.
#
# Completion evidence is a heuristic: every expected migration NAME present
# (not a count: an obsolete row could inflate it while a required one is
# missing), plus rows in scenario_slots (the last seeder). A seed that died
# between two earlier seeders with scenario_slots already populated would
# pass; upgrade to a seeder receipt table if that matters.
set -euo pipefail

source "$(dirname "$0")/codespace-db-env.sh"

export APP_URL=http://127.0.0.1:18080 APP_DEBUG=false SESSION_COOKIE=trainerdesk_codespace

# Expected migration names, one per line, from the repository files.
expected_names=$(find database/migrations -maxdepth 1 -name '*.php' -printf '%f\n' | sed 's/\.php$//' | sort)

# 0 complete, 2 a required migration is missing (or the table is absent),
# 3 seed marker absent.
db_state() {
    php -r '
        try {
            $p = new PDO("sqlite:" . $argv[1]);
            $applied = [];
            foreach ($p->query("select migration from migrations") as $row) { $applied[$row[0]] = true; }
            foreach (array_filter(explode("\n", $argv[2])) as $name) {
                if (! isset($applied[$name])) { exit(2); }
            }
            $marker = (int) $p->query("select count(*) from scenario_slots")->fetchColumn();
            exit($marker > 0 ? 0 : 3);
        } catch (Throwable $e) {
            exit(2);
        }
    ' "$DB_DATABASE" "$expected_names"
}

refuse() {
    echo "serve.sh: $1" >&2
    echo "The database file was kept. Inspect it, or move it aside, then start again." >&2
    exit 1
}

if [[ ! -e "$DB_DATABASE" ]]; then
    mkdir -p database
    # One initializer at a time; the lock lives outside the repository.
    exec 9>"/tmp/trainerdesk-codespace-init.lock"
    if ! flock -n 9; then
        echo "serve.sh: another initialization is already running." >&2
        exit 1
    fi
    (umask 077; set -C; : > "$DB_DATABASE") || refuse "could not create $DB_DATABASE."
    php artisan migrate --no-interaction || refuse "migrations failed; the file is left in place for inspection."
    php artisan db:seed --no-interaction || refuse "seeding failed; the file is left in place for inspection."
else
    state=0
    db_state || state=$?
    case $state in
        0) ;;
        2) refuse "$DB_DATABASE exists but is not fully migrated (a required migration is missing, or the migrations table is absent)." ;;
        3) refuse "$DB_DATABASE is migrated but has no seeded scenario_slots rows; seeding looks incomplete." ;;
        *) refuse "unexpected database check status $state." ;;
    esac
fi

exec php artisan serve --host=127.0.0.1 --port=18080 --tries=1 --no-reload
