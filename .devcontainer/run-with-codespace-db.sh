#!/usr/bin/env bash
# Run any command against the isolated Codespaces development database, e.g.
#   bash .devcontainer/run-with-codespace-db.sh php artisan migrate:status
#   bash .devcontainer/run-with-codespace-db.sh php artisan tinker
# Same guards as serve.sh: Codespace only, no cached config, fixed database.
# Tests keep their own database (phpunit.xml): do not use this for them.
set -euo pipefail
source "$(dirname "$0")/codespace-db-env.sh"

if [[ ! -s "$DB_FILE" ]]; then
    echo "run-with-codespace-db.sh: $DB_FILE does not exist yet; start .devcontainer/serve.sh once." >&2
    exit 1
fi
if [[ $# -eq 0 ]]; then
    echo "usage: run-with-codespace-db.sh <command> [args...]" >&2
    exit 2
fi
exec "$@"
