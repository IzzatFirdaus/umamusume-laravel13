# Local-only trainer tool. Windows: run through Git Bash.
.PHONY: install dev test lint stan migrate seed fetch reparse backup lore lore-code audit

install:
	composer install
	npm install

dev:
	composer run dev

test:
	php artisan test --compact

# The bar's shape is `--test` (writes nothing) over the explicit paths the
# author changed; `--dirty` is banned (KI-75, AGENTS.md §9) because it
# restyles every file differing from HEAD in one pass, other sessions'
# uncommitted work included. PATHS is the caller's:
#   make lint PATHS="app/Services/Advisor/NextDecision.php tests/Feature/CareerAdvisorFinaleTest.php"
PATHS ?= app config database resources routes tests
lint:
	vendor/bin/pint --test --format agent $(PATHS)

stan:
	vendor/bin/phpstan analyse --no-progress

# This is documentation, not a door: `migrate:fresh --seed` drops every
# table and destroys local Trainer data. AGENTS.md §10 requires a backup
# (`php artisan uma:backup`) or an empty scratch file first, and explicit
# owner approval to run it against the shared dev file; the floor rules
# that a destructive write names the guard that ran (`uma:db-guard`).
# The registry's KI-60 line is this dev-file discipline's provenance.
migrate:
	@echo "migrate:fresh --seed is destructive and this target never runs it."
	@echo "Read AGENTS.md section 10: back up with uma:backup first, or point"
	@echo "DB_DATABASE at an empty scratch file. Owner approval gates the dev file."

seed:
	php artisan db:seed

fetch:
	php artisan uma:fetch

reparse:
	php artisan uma:reparse $(SOURCE)

backup:
	php artisan uma:backup

# C-4 lore gate (GOVERNANCE.md "CONSTRAINTS.md (root quality bar, C-1 to C-9)" and §2):
# violations are hard failures. tools/lore.php is authoritative: it owns the patterns,
# exclusions, line-marker filter (R51) and bounded diagnostics (L1). This target
# delegates so `make lore` and `composer lore` cannot drift.
# Every hit still needs a context ruling. A line carrying a well-formed
# `lore-ignore-line` comment is a ruling already on the page rather than a new hit.
lore:
	php tools/lore.php

# Extended gate over shipped code, additive to `lore` rather than a replacement.
# It scans untracked files and adds the Global client terminology; docs/ is out of
# scope because it quotes the wiki English the ban warns against. Same runner, code mode.
lore-code:
	php tools/lore.php code

audit:
	composer audit
	npm audit --omit=dev
