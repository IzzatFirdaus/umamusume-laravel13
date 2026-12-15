# Trainer Desk v3.0.0 · Isolated Chromium visual remediation · 15 December 2026

**PARTIAL — HOLD — NOT RELEASE QUALIFIED.** Frontend-only evidence. No Laravel kernel, server on 8000, database, migrations, scheduler, live provider, operational data or witnessed case. P0 and S1 held, #234 and #294 active, Decision D excluded. Retain 35 PRD requirements, 19 qualification checkpoints and 0/8 B1 witnessed. Neither the nine-package proposal nor permanent refusal for B1 case 8 has owner ratification. Composer lock SHA-256 remains `255fd5bd7171cb9a1a3fc26c3e85c032df1cdcff68e6cf65c4fceadb8e815bc2`.

## Checkpoint and execution

GitHub branch [codex/cloud-4e9f4955](https://github.com/IzzatFirdaus/umamusume-laravel13/tree/codex/cloud-4e9f4955) started at verified d26e9ebe3d0fe65ecdc442eeb707915a55395c24. The existing clean Cloud checkout was older (80222342). A separate worktree retained the accumulated candidate including D-2. Each increment was pushed and checked against the remote.

| Commit | Scope |
|---|---|
| 0e1a8e60 | package.json registers Preferences in test:mjs |
| c3938b3e | resources/css/app.css and resources/js/pages/Preferences/Edit.vue |
| 720b9424 | Form/SearchableSkillPicker, Career/BuildTarget, Career/SkillsPlanner and career-skills-planner-quote.test.mjs |
| da163bb626efb1bb272e15e39c6b9832ca35fe01 | Final application source, shared setup header and Planner status placement |
| 2d6a512c | tools/frontend-lab.mjs and tools/frontend-lab-fixtures.mjs |

Node 24.22.3, npm 11.19.1, Vite 7.3.7 and Chromium 156.0.8078.79 ran here. Offline npm ci lacked a cached package. Reused ignored dependencies from a checkout with identical npm lock. PHP 8.4.27 CLI plus intl and mbstring were staged in scratch for pure normalization checks using existing vendor autoload from a different Composer lock. No Composer install or dependency acceptance. No lock changes.

The browser lab intercepts a synthetic origin on 127.0.0.1 port 4179 before navigation. No listening server. Real compiled SPA, CSS and lazy Vue pages consume synthetic Inertia data and disabled telemetry status. Other requests are denied. Fresh contexts, reduced motion, no service workers. Production asset response hashes were checked against private build files. No hot file. Browser launch needed Cloud sandbox approval. Run only in a private checkout with separate build output and installed dependencies, setting CHROMIUM to a local executable if needed.

```sh
node --test tests/Unit/preferences-evidence.test.mjs
npm run test:mjs
node --test --test-isolation=none tests/Unit/*.test.mjs
npm run typecheck
npm run build
node tools/frontend-lab.mjs
node tools/frontend-lab.mjs --screens
node tools/frontend-lab.mjs --spot --axe
```

Native evaluator 3/3, registered suite passed, combined native suite 20/20 with zero skips including the original 17. Negative controls covered tile floor, fallback cap, 14px displacement, second-row spans, overlap and CSS mismatch. Typecheck and build passed. Vite warned about unresolved /img/backdrop.webp, absent from fixture requests. A separate output directory reproduced the final build byte for byte.

## M2 · Matched visual evidence

[Wide](../audits/2026-12-15-frontend-lab/wide.webp) · [Standard](../audits/2026-12-15-frontend-lab/standard.webp) · [Compact](../audits/2026-12-15-frontend-lab/compact.webp) · [accent boundaries](../audits/2026-12-15-frontend-lab/accent.webp) · [mobile](../audits/2026-12-15-frontend-lab/mobile.webp) · [setup](../audits/2026-12-15-frontend-lab/setup.webp) · [skill selection](../audits/2026-12-15-frontend-lab/skills.webp)

The three desktop strips show Dashboard, original Preferences and corrected Preferences at 1920×1080, default zoom, expanded sidebar, Azure Daybreak and no accent. Cropped and scaled for comparison. Dashboard PNGs matched byte for byte between builds. Headings shared y=109 and x=336/528/720 in Wide/Standard/Compact. The old layout sketches occupied much of the first card, leaving a detached note and a large blank area below Theme. Inline sketches keep the choices recognisable and bring accents closer. The settings form still has some unequal row space, especially by Data. Preserve natural heights under SCR-SYS-002 research R-06. No filler or changes to form order, revision handling, saving or committed layout.

[Baseline measurements](../audits/2026-12-15-frontend-lab/baseline.jsonl) and [candidate measurements](../audits/2026-12-15-frontend-lab/candidate.jsonl) record browser geometry, loaded paths and diagnostics. The original baseline used an earlier collector. Use the candidate checks for focus and interactions. Wide 1920 contains width probes. [SHA256SUMS](../audits/2026-12-15-frontend-lab/SHA256SUMS) covers comparisons, measurements and asset maps. The setup and skill strips use intermediate pre-fix builds with manifest prefixes 942850fc and a890e305 respectively.

### Findings and acceptance checks

All rows are confirmed in synthetic Chromium and corrected within existing authority by da163bb6. Preferences observations start at d26e9ebe. Setup and picker observations use the intermediate builds above. Measurements are CSS pixels at default scale.

| ID / state | Impact and cause | Expected and rechecked outcome |
|---|---|---|
| PREF-GRID-01 · Wide accents · medium | Forced four tracks at 1280 squeezed tiles to 195.66 in 812.66 usable, below 220. | SCR-SYS-002, UX-R03. Inner capacity with a 13.75rem floor and relative gaps gives three at 264.22, then four at 220 when inner reaches 910. |
| PREF-GRID-02 · Wide fallback · medium | Stored Wide escaped the Standard cap, showing five columns at 1279. | Effective composition caps at three in 1243 usable. Compact caps at two. Narrow safeguard holds through 480 inner. |
| PREF-RHYTHM-01 · layout choice · low | Stacked schematic and verbose note delayed following sections. | UX-R01/03/05. Layout height fell from 529 to 385 Wide, 495 to 368 Standard and 459 to 350 Compact. Historical PREF-VIS-01 row offset absent. |
| PREF-FOCUS-01 · Dashboard toggles · medium | Narrow 24×44 hit region and edge focus clipping complicated keyboard and pointer use. | UX-R07. 44×44 label and scroll clearance. Tab checks require visible ring at Theme, Accents and Dashboard. |
| SKILL-CHOICE-01 · BuildTarget and SkillsPlanner · medium | Wrapping label reactivated the cleared field after pointer selection. Planner left the pending choice unclear. | H6, UX-R04/08. Scope label to input, close options, show current catalogue name immediately before Add to run. Editing invalidates selection and disables adding. |
| SKILL-TARGET-01 · options and removal · medium | 36px option and 16px removal control were hard to hit. | UX-R07 house target. Option height and removal dimensions now at least 44. |
| SETUP-HEADER-01 · seven setup views across six steps · medium | Notice track consumed heading space, forcing awkward word stacks. | UX-R01/03/05. Limit the track, align at top. Standard 1440 gives title 424 instead of 166.72. Mobile initial frames unchanged. |

## M3 and M4 · Coverage delta

Reused the [previous inventory and handoff](sitrep-2026-12-15-preferences-evidence.md). **17/58** page targets rendered and visually sampled, six with interaction probes, zero fully accepted integrated pages or end-to-end journeys. The other 41 remain unrendered in this cycle. No expansion of the release denominators.

* 27 default runs. Dashboard and Preferences as above, plus each Preferences mode at 1536×864 Midnight Circuit, 1440×900 Dreamer's Dawn collapsed, 1280×720 EVA-01, 1024×768 OS dark collapsed, 768×1024 light, 390×844 dark and 320×800 light. Last seven request Symboli Rudolf, including standalone suppression. Other desktop states use expanded navigation. Phone states use mobile navigation. No full Cartesian sweep.
* 18 forced outer widths in Wide, at and ±1 around 388, 516, 716, 760, 1280 and 1426. Theme split at 352 inner, accent transitions at 481, 680 and 910 where eligible. One, two and twelve outer tracks, including 4/8, 8/4 and 6/3/3 spans. 20px root and CSS zoom 2 stress passed. Native browser zoom remains unmeasured.
* 30 entry or empty-state renders, Standard light at 1440×900 and 390×900. Career/{ScenarioSelect,TraineeSelect,TraineeProfile,BuildTarget,LegacySelect,DeckSelect,Preflight,SkillsPlanner}, {Legacy,Runs,Veterans,Skills,Database,Review}/Index and Help.
* Dashboard rail reversal, Preferences draft mode and Save availability, accent and standalone notice, Help More/Escape focus return, Veterans disclosure, BuildTarget search/add/remove and SkillsPlanner select/edit invalidation. No submit, reload, validation response, server persistence or genuine navigation. No unexpected requests, console errors or evaluator failures in the final matrix.
* Six axe spot checks on Compact EVA-01 Preferences at 1280, Help at 390 and both skill consumers at 1440 and 390 reported no violations. Contrast incomplete in all six and th-has-data-cells incomplete on Planner. No AA certification. WCAG 1.4.10, 2.4.7 and 2.4.11 informed reflow and focus observations. The 44px house target exceeds the 24 CSS pixel minimum with exceptions in 2.5.8.

## Delivery integrity and Windows

| Build | Manifest SHA-256 | CSS / SPA / Preferences |
|---|---|---|
| [d26e9ebe](../audits/2026-12-15-frontend-lab/baseline-assets.json) | 89b30d57e62725a28142db2f1bad779bb8fcdc848130179bee1033847f40df26 | app-DJFOtuMH.css / spa-D5lmPj6u.js / Edit-DcWujtqL.js |
| [da163bb6](../audits/2026-12-15-frontend-lab/candidate-assets.json) | da4d2cfdf8402d17fe3cb5b6e9ed062ed050e8133b10a39d616ab7dab1a9858c | app-BZL8Q8k-.css / spa-DwHGplyj.js / Edit-CaAzBnTu.js |

Replaying the old private build with --boundary reproduced both grid defects. Comparing old paths with the new manifest detected all three missing entries. This demonstrates a stale bundle can retain the defect. It cannot establish what the Lenovo served. No owner process, junction, hot client, cache or document root was inspected.

Use the [PowerShell and existing-tab procedure](sitrep-2026-12-15-preferences-evidence.md#verification-and-windows-handoff) in the intended worktree. Also run `Get-FileHash public/build/manifest.json -Algorithm SHA256` if present. Compare the actual Network response paths and saved decoded response bytes via Get-FileHash against the matching asset map above. If hot is active, identify the Vite listener and source root first. A different local build needs its own manifest and byte comparison. Do not change shared files or refresh a held runtime. After separate runtime clearance verify fresh delivery with cache disabled and repeat 1279/1280/1426, keyboard focus, Save and reload.

## Review and next work

M1 §11 Q1/2/8/10 cover targets, alignment, recognition and copy. The selected name exposes an existing state. Its contrast remains unmeasured. UX-R02 palettes, R06 motion and R09 statistical meaning preserved, no new policy or attribution. Used the existing framework, supplied V5 attachment (SHA-256 aaded4eb428799e76521f71696e066c74f7a508614fc33fbe19800d4b0d90a5d) and docs/research-scratch/DESIGN-CORPUS.md. No new external claim or framework amendment.

| §11 | Change question | Result for changed surfaces |
|---|---|---|
| 1 | Does the change add, remove or move a control? | PASS · controls retained and resized, same order |
| 2 | Does it change what is on screen at once? | PASS · improved grouping in matched frames |
| 3 | Does it change a colour, a tint or a state? | UNMEASURED · new selected text is visible, contrast unresolved |
| 4 | Does it change a type size or a weight? | N/A · unchanged |
| 5 | Does it change what the user can undo, or where the action is? | N/A · actions and reversibility retained |
| 6 | Does it change where a thing lives, or what it is called? | N/A · same locations and names |
| 7 | Does it change a progress, an incomplete state or a boundary? | N/A · same task boundaries |
| 8 | Does it change what the user has to read or remember? | PASS · pending choice visible before Add |
| 9 | Does it add a new destination, a new landmark or a new control type? | N/A · none added |
| 10 | Does it change the words? | PASS · shorter guidance and selected name, no changed error path |

Native read-only reviewers /root/review (isolation, evaluator, rendered pairs, boundaries, scaled probes, focus, setup and skills) and /root/inventory (matched visual comparisons, setup headers, mobile choice placement) challenged intermediate results. Capping the notice child alone left the track wide. The final fix limits the track itself. The pending name moved before the action for mobile. Four initially flagged clipping candidates were screen-reader-only content. /root/history assisted PHP readiness. These scoped reviews do not confer independent product acceptance.

Next priority is a synthetic populated Career Cockpit and training fixture. Verify keyboard reachability, unknown versus recorded values and visible stat identity at desktop and 320px under UX-R07/08/09. Capture before changes. Manual contrast, populated tables, failure and recovery states, native zoom and integrated workflows remain open.
