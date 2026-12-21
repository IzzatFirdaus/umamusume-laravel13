# Project Rules Index

Before planning or editing, find the row whose globs match the file's path and read that rule file.
The planning step itself follows `AGENTS.md` §2a: publish the goal, scope, acceptance criteria,
ordered TODOs, verification and risks before the first edit, and keep the TODOs current.

| Glob               | Rule file                                      |
| ------------------ | ---------------------------------------------- |
| `**/*.php`         | [code-style.md](code-style.md)                 |
| `**/*.blade.php`   | [code-style.md](code-style.md)                 |
| `app/Models/**`    | [eloquent.md](eloquent.md)                     |
| `app/**`           | [architecture.md](architecture.md)             |
| `tests/**`         | [testing-standards.md](testing-standards.md)   |

### Additional paths

Apply every matching row alongside the rules above. Section links in AGENTS.md
incorporate the detailed text in GOVERNANCE.md.

| Glob | Required context and checks |
| --- | --- |
| `resources/js/**/*.vue` | AGENTS.md §§7–9 and 13, DESIGN.md, screen state table, Vue and TS checks |
| `resources/js/**/*.ts` | §§7–9, strict types, affected consumers and focused regression |
| `resources/css/**` | §§9 and 13, DESIGN.md tokens, keyboard, contrast and viewport checks |
| `database/migrations/**` | §§8–12, architecture digest, ADR, scratch migration, seed and rollback |
| `tools/**` | §§9–12, gate registry, existing failure and exit behaviour |
| `.github/workflows/**` | §§1, 9, 11–12 and 14, explicit path authority, triggers, permissions and qualification boundaries |

Recorded against the tree at `fda8bba`. A rule states the convention only; when the code and a rule disagree, the code wins and the rule is stale.
