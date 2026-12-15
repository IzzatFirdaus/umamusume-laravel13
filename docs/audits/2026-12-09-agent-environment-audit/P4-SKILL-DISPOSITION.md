# Phase 3 — P4: per-skill disposition plan (PROPOSAL — no action taken)

**Prepared 2026-12-09. The lockfile (`.agents/skills-lock.json`, v2, 35 entries) is untouched. The 33 unlocked on-disk skills are untouched. Nothing was reinstalled, removed, or re-pinned. This file is the approval basis for a separate, later execution slice.**

## Facts established (Phase 2 + this phase)

- `.agents/` is fully gitignored (0 tracked files) — the lock and skills are host-local, and there is no git history to arbitrate drift.
- 35 locked / 49 on-disk dirs / **35 of the on-disk dirs have a SKILL.md** (the rest are tool dirs like `templates/`, `config.json`).
- All 19 "missing" locked skills **exist in user-scope skill dirs** (`~/.qoder/skills` primarily; `i-have-adhd` in all three of qoder/agents/claude; `design-taste-frontend` in qoder+agents). They are missing only from **this repo's** `.agents/skills/`.
- Hash verification: 0 of the 15 installed skills with a recorded `computedHash` match (8 drifted: antislop family ×6, modern-web-guidance, typesafe-ai); 8 have empty hash fields (un-pinnable as recorded).
- The QwenWork mission file (`.qoder-input-files/d419…txt`, R8) independently orders the same reconciliation and names the three no-hash misplaced skills.

## Disposition table

Legend: **R** = restore from pinned source into `.agents/skills/`, **P** = update pin (re-hash current install), **I** = investigate before touching, **A** = adopt (add to lock), **X** = remove from lock (drop the lock entry, not the files).

### Locked skills (35)

| Skill | State | Lock hash | Proposal | Rationale |
|---|---|---|---|---|
| antislop, -code, -copywriting, -human, -layoutmobile, -ui (6) | installed | drifted | **P** | Content moved since pin (upstream aff9f889 updated). Current copies are in active use; re-pin to current content + new upstream commit after a `git log` check of the upstream repo. |
| modern-web-guidance | installed | drifted | **P** | Same as above; three host dirs hold it, repo copy is the working one. |
| typesafe-ai | installed | drifted | **P** | Same as above. |
| browser-testing-with-devtools | installed | no-hash | **P** | Re-record hash so future drift is detectable. |
| code-review-and-quality, doubt-driven-development, incremental-implementation, planning-and-task-breakdown, spec-driven-development, test-driven-development, using-agent-skills (7) | installed | no-hash | **P** | Same — hash the installed copy, verify against upstream HEAD first. |
| api-and-interface-design | missing here | no-hash | **R** | Exists at `~/.qoder/skills/` — copy from there (verified content) or reinstall from addyosmani/agent-skills at the recorded commit. |
| ci-cd-and-automation, code-simplification, constraint-driven-development, context-engineering, debugging-and-error-recovery, deprecation-and-migration, documentation-and-adrs, frontend-ui-engineering, git-workflow-and-versioning, idea-refine, interview-me, observability-and-instrumentation, performance-optimization, security-and-hardening, shipping-and-launch, source-driven-development (16) | missing here | no-hash | **R** | All live in `~/.qoder/skills/` (verified sample); copy with hash verification against upstream. If a copy is absent at restore time, fall back to `npx skills add --copy` per MCP_SETUP's install notes. |
| i-have-adhd | missing here | no-hash | **I then R** | Exists in all three user dirs but the memory record notes it carries `disable-model-invocation` (author-gated); confirm the owner still wants it in the repo scope before copying. |
| design-taste-frontend | missing here | no-hash | **I** | Two installed variants exist (`design-taste-frontend` v2 and the preserved `-v1`); owner should pick which line the lock tracks before restore. |

### Unlocked on-disk skills (33) — the other half of the drift

| Group | Skills | Proposal |
|---|---|---|
| Laravel Boost-generated (project toolchain, already mirrored in `.ai/skills/`) | creating-models, deploying-to-cloud, fetch-pipeline, inertia-vue-development, infer-conventions, laravel-best-practices, pest-testing, playwright-cli, running-tests, testing-best-practices, verification-before-completion (11) | **A** — these are load-bearing for this repo (`.ai/rules` + skill layer); add to the lock with hashes from their authoritative source (`boost:update` output). |
| 9router family (8) + awesome-design, banner-design, brand, design, design-system, design-review, impeccable, jev-eval, review, retro, slides, tailwindcss-development, ui-styling, ui-ux-pro-max (rest, 22) | user-scope tooling installs, not repo-specific | **A or X per owner taste** — adopt into the lock (reproducibility) or leave un-locked (they are user-scope; the repo lock arguably shouldn't own them). Recommend **X-from-lock-scope**: keep them installed, out of the repo lock, and shrink the lock to repo-load-bearing skills. |

## Execution order when approved

1. Hash-and-pin the 16 installed-with-hash-gap skills (**P**) — smallest, no content change.
2. Copy the 16 plain **R** skills from `~/.qoder/skills/` (byte copy + lock update with computed hash + upstream commit when determinable).
3. Resolve the two **I** cases with the owner.
4. Apply the 33 unlocked skills' **A/X** ruling.
5. Re-run `node .tooling/hooks-preflight.mjs` — expect the drift WARN to clear only after the lock and disk agree.

## Rollback

All steps are additive to a gitignored directory: `cp -r .agents/skills .agents/skills.bak-<date>` before step 1 makes the whole plan reversible with one directory restore; the lockfile itself gets a timestamped `.bak` (it is the single file the plan edits).
