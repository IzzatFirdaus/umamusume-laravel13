#!/usr/bin/env bash
# Shared validation for scripts that target the isolated Codespaces database.
# Source it, it is not executable on its own. It sets:
#   REPO_ROOT  repository root (this file's grandparent)
#   DB_FILE    $REPO_ROOT/database/codespace.sqlite
# and exports DB_CONNECTION=sqlite DB_URL='' DB_DATABASE=$DB_FILE.
# It refuses (exit 1) outside a Codespace, with a cached config, or when a
# caller ran it from an unexpected directory shape.
# Tests keep their own database: phpunit.xml forces an in-memory SQLite, so
# never source this for automated tests.

if [[ "${BASH_SOURCE[0]}" == "$0" ]]; then
    echo "codespace-db-env.sh is sourced by serve.sh and run-with-codespace-db.sh; do not run it directly." >&2
    exit 1
fi

_repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
if [[ ! -f "$_repo_root/artisan" || ! -d "$_repo_root/database/migrations" ]]; then
    echo "codespace-db-env.sh: $_repo_root is not the Trainer Desk repository root." >&2
    exit 1
fi
if [[ "${CODESPACES:-}" != true ]]; then
    echo "Refusing outside a Codespace (CODESPACES != true)." >&2
    exit 1
fi
if [[ -e "$_repo_root/bootstrap/cache/config.php" ]]; then
    echo "Refusing with a cached config (bootstrap/cache/config.php); run 'php artisan config:clear'." >&2
    exit 1
fi

REPO_ROOT="$_repo_root"
DB_FILE="$REPO_ROOT/database/codespace.sqlite"
export DB_CONNECTION=sqlite DB_URL='' DB_DATABASE="$DB_FILE"
cd "$REPO_ROOT"
