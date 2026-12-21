# Claude Code instructions (Trainer Desk)

Read and follow `AGENTS.md` before doing repository work. It is the repository-wide
operational contract: precedence, roles and escalation, the lore gate, the Floor, coding
conventions, the pipeline rules, the validation matrix, the command reference, and the
definition of done. This file does not repeat it. It records only what is specific to
Claude Code in this repository.

If this file and `AGENTS.md` disagree, `AGENTS.md` wins. If either contradicts the binding
bar in `docs/research-scratch/GOVERNANCE.md`, section "CONSTRAINTS.md (root quality bar,
C-1 to C-9)", the bar wins and the conflict gets reported, not silently resolved.
(`CONSTRAINTS.md` was folded into that master in `1e84b0c`; the root file no longer exists.)

One correction to the previous version of this file: `CLAUDE.md` is **tracked** in git and
is yours to edit. The earlier claim that `.claude/` is gitignored does not hold on this
host: `git ls-files .claude .tooling` lists 30 tracked files (11 hook adapters, four
agents, three skills, `settings.json`, and the `.tooling/` control layer). Measured
2026-11-19 with `git check-ignore` (exit 1 = not ignored); treat those files as committed
configuration and edit them only with an explicit path authorisation.

## Reading the linked sections

The linked text remains part of this Claude contract. Read §§2–3 and §§5–14 in full
before work, observing all earlier triggers and the AGENTS.md turn-start protocol.
Consult §16 for history. Follow the existing authority order. Within each extract,
“this file” and unqualified section numbers refer to CLAUDE.md. Resolve paths from
the repository root. Stop dependent work if required instructions are inaccessible.

## 1. Instruction precedence, for Claude specifically

1. The task you were given.
2. `AGENTS.md`, then `docs/research-scratch/GOVERNANCE.md` §"CONSTRAINTS.md (root quality bar, C-1 to C-9)" for the bar.
3. Accepted ADRs (`docs/adr/`); a `Proposed` ADR is not binding.
4. `CLAUDE.md` (this file) for Claude-specific practice.
5. `.ai/rules/index.md` -> the rule files whose globs cover the paths in scope.
6. Laravel Boost's injected framework guidance.

The root quality bar (C-1..C-9) is a floor no task can relax; per `AGENTS.md` §2
("Instruction scope and precedence") it is "never weakened to pass a check."

Boost's injected block asks for Laravel policies, `Auth::user()`, Laravel Cloud deployment,
and an active `User` model. None of that exists here: there is no authorization layer by
design (`PRD.md` §5 "Non-Functional Requirements" NFR-1, and `ARCHITECTURE.md` §8 "Security
Model"), and deployment is a non-goal (`PRD.md` §6 "Non-Goals (eliminated legacy features)",
item 10). Do not add a policy, a gate, a `User` flow, or a deploy path because generic
guidance suggests it.

This repository's `AGENTS.md` is not read natively by Claude Code, because a root `CLAUDE.md` satisfies the project-instructions check, so the line-3 instruction to read `AGENTS.md` is the mechanism by which the contract is reached.

The discretionary read is deliberate: the `@AGENTS.md` import was priced at 14,043 tokens per session for `AGENTS.md` at 679 lines and declined, and the trigger to revisit is an actual miss, which is a session acting without the contract recorded in `KNOWN-ISSUES.md`.

## 2. Required reading before a substantial change

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-2)

## 3. Tooling already wired for you here

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-3)

## 4. Claude work pattern

1. Read `AGENTS.md`, then the `.ai/rules` files whose globs cover the files in scope
   (`AGENTS.md` §7 "Coding conventions").
2. Read the owning document for the class of change (§2 "Required reading before a substantial
   change"). Do not work from a summary of a document you have not opened.
3. Inspect the real flow end to end before editing. For a bug, see `AGENTS.md` §19 "Working
   style".
4. Plan before editing (AGENTS.md §2a). State the goal, scope, acceptance criteria,
   ordered TODOs, verification and risks at a detail proportional to the change, and name
   the files it will touch. Track the TODOs with Claude's native task facility
   (`TodoWrite`) when it is available, otherwise with a visible Markdown checklist; keep
   them current and leave blocked items visible. The plan is not an approval gate: proceed
   with in-scope work unless §2a's stop conditions apply.
5. Edit only those files, following sibling files for structure, naming, and idiom.
6. Run the narrow validation that covers the change (§6 "Testing and validation").
7. Run the broader gates when the change is cross-cutting (`AGENTS.md` §9 "Testing and
   validation").
8. Read `git diff` before reporting. Unrelated hunks mean something went wrong.
9. Update the document that owns the information you changed (§13 "Documentation
   maintenance").
10. Report using the format in §15 "Completion reporting", including what was not run.

Trivial copy or single-token work does not need steps 2 to 5 in full. It does still need the
lore gate and a diff review.

## 5. Search before creating

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-5)

## 6. Testing and validation

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-6)

## 7. UI and browser workflow

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-7)

## 8. Source of truth

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-8)

## 9. Protected and sensitive areas

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-9)

## 10. Generated and tool-owned files

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-10)

## 11. Large changes

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-11)

## 12. Ambiguity and unknowns

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-12)

## 13. Documentation maintenance

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-13)

## 14. Git and diff hygiene

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-14)

## 15. Completion reporting

Report in this shape, and say plainly what you did not verify:

```text
Implemented:
- <file: what changed and why>

Validated:
- <command> -> <result or the output that proves it>
- not run: <gate> (reason)

Documentation:
- <doc updated, or "none, behaviour unchanged">

Known issues / failures:
- <anything failing, skipped, or newly discovered>

Intentionally deferred:
- <what you did not touch and why>
```

Keep it short. The point is that a reader can tell what actually happened and what is still
unproven. Before writing it, run AGENTS.md §2a's completion check against the plan: compare
the result with the goal and acceptance criteria, close or disclose every TODO, and mark the
plan complete only when the stated verification was run and its output is quoted here.

## 16. Change log

[Required section](docs/research-scratch/GOVERNANCE.md#claude-section-16)

## Tooling gaps

MCP server approval must be written to `~/.claude.json` under `projects[path]`.
`enabledMcpjsonServers` in `.claude/settings.local.json` is ignored by Claude
Code. If `claude mcp list` shows fewer than five servers after clone, approve
each once interactively (or add `enableAllProjectMcpServers: true` to
`.claude/settings.local.json` if your build honors that global approval toggle).

## Agent controls

Delegation defaults live in `AGENTS.md` (delegation-default section): delegate
multi-step or context-heavy work to a subagent; inline only single-file trivial
tasks; "inline is faster" is not a valid reason to skip delegation.
