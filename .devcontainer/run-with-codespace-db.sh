#!/usr/bin/env bash
# Run any command against the isolated Codespaces development database, e.g.
#   bash .devcontainer/run-with-codespace-db.sh php artisan migrate:status
#   bash .devcontainer/run-with-codespace-db.sh php artisan tinker
# Tests keep their own isolated database (phpunit.xml): do not use this for them.
set -euo pipefail
cd "$(dirname "$0")/.."
export DB_CONNECTION=sqlite DB_URL='' DB_DATABASE="$PWD/database/codespace.sqlite"
exec "$@"
