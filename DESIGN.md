 # DESIGN.md: Trainer Desk design system

Product name **Trainer Desk**, owner decision 2026-09-27 (closes PRD OQ-1).
This file is the design contract for the app's visual system. Owner rulings
recorded here: **light-first theme** (revised same day, see §2.1), tactical-athletic
identity, catalog-first design priority, and the lore-sensitive iconography boundary.

**Audited against the tree 2026-10-04.** Every claim below now carries a status word,
because this file had drifted past the implementation in both directions: it still
described a migration that had already happened, and it described browser
verification that this host cannot currently run.

| Status                     | Meaning                                                                                                         |
| -------------------------- | --------------------------------------------------------------------------------------------------------------- |
| **Existing**               | Shipped in the tree, read from source on 2026-10-04.                                                            |
| **Established Standard**   | Binding decision, owned by an owner ruling, ADR, or `GOVERNANCE.md`. Not optional, not this file's to change.   |
| **Intended**               | Shipped, but the build diverges from the contract written here. Named as a gap, not silently normalised.        |
| **Recommended**            | A judgement from the audit. Ships nothing until an owner signs it off.                                          |
| **Unknown**                | The claim cannot be checked from this tree. Not asserted either way.                                            |

Screen-level behaviour belongs to `SCREEN_SPEC.md`; this file owns the visual
system and points at it rather than restating it.

Design Read: personal analyst desk for one Trainer of Umamusume Pretty Derby,
tactical-athletic language, dial ENERGY 1 / RHYTHM 1 / MOTION 1.
(Reason: the only viewer is the owner mid-planning; decoration costs reading
speed and buys nothing. R-31.)

Relationship to `docs/research-scratch/DESIGN-CORPUS.md` section "DESIGN.md" (the
consolidated research package, formerly `DESIGN.md`): that document is the
screenshot-anchored research package (measured color ramps, contrast tables,
cap-stack rendering spec §6.21). This file does not re-derive it. **Amended
2026-09-27:** the app default is now the research package's measured **light**
system (its §3, D-100), and its raceboard **dark anchors** (§3.7, from the game's
own raceboard screenshot) are the supported override rather than the promoted
default. The earlier decision to ship dark-first is reversed by owner ruling;
the reason is recorded in §2.1, and the two themes are now both verified
surface-down rather than one being a derivative of the other. Where a value is
genuinely new here, it is marked `Proposed`.

**Authority split (ADR-0006).** This file is the single source of truth for the app's visual
contract — what ships. `docs/research-scratch/DESIGN-CORPUS.md` section "DESIGN.md" is the
research artifact: measured anchors, ramps and contrast math that this file cites. Neither
rewrites the other's body. A superseded claim is annotated with a `> [!SUPERSEDED]` blockquote
naming the overriding document, never edited in place, so the research history stays intact
(D5). The annotation is the whole reconciliation mechanism: there is no silent winner, and a
later reader can see that a claim was overridden rather than never having existed.

## 1. Design principles

1. Data first, chrome last. Every pixel around a number earns its space by
   making the number faster to read (PRD NFR-3, Pre-Mortem: data-dense tool).
2. Colour is semantic only. A coloured element must change what the Trainer
   knows; otherwise it is neutral (research doc P1, antislop R-01/R-16).

> **Amended 2026-10-15 (Track 2-D, owner-signed): colour has three roles, not one.**
>
> The line above is preserved. What changes: colour carries **brand chrome**, **brand accent**, and **semantic state**. Semantic state is what the original line named. Brand chrome and brand accent are new and are governed by their own rules.
3. Light base by default, measured not inverted, with dark as a preference-resolved
   opt-in (ADR-0006). Both palettes are measured from client frames; the dark one
   keeps the raceboard character rather than a generic dark skin.
4. The desk is serious: no pastel anime gradients, no soft drop shadows, no
   marketing layout. It reads like a sports-science or esports analytics
   tool, never like a gacha wiki (owner ruling; antislop Part 1).

> **Amended 2026-10-15 (Track 2-D, owner-signed): the ban on "pastel anime gradients" does not extend to the client's own chrome hues.**
>
> The line above is preserved. What changes: the ban is against marketing decoration — gradient chrome, glassmorphism, glow. It is not against the source's own brand. The client's chrome (`#2255FF` family), its call-to-action (`#FF77CC` family), and its accent (`#8877FF` family) are measured, and using them is a fidelity decision, not a decoration decision. The ban on gradients-as-identity remains: a chrome header bar is a **flat fill plus a thin accent stripe**, not a gradient. A gradient is only permitted as a documented motion cue (§8), and none is proposed.
5. Every state is designed: empty, loading, error, data (CONSTRAINTS C-7,
   antislop R-27).
6. Lore compliance is a design constraint, not a copy polish pass (see §6;
   CONSTRAINTS C-4 is a hard gate).

## 2. Visual identity

### 2.1 Color system

Tokens live in the `@theme static` block of `resources/css/app.css`
(Tailwind v4 CSS-first). Source of truth for full ramps and contrast math:
`docs/research-scratch/DESIGN-CORPUS.md` section "DESIGN.md" §3. **Light is the base palette** (owner ruling
2026-09-27, reversing the earlier dark-first promotion) because the client is a
high-key light interface — research D-100. Dark ships as
`html[data-theme='dark']` and is a measured palette of its own, not an inversion.
**Light is not a forced default:** resolution is stored preference → `prefers-color-scheme` →
light, so a Trainer on a dark OS gets dark (D-104, amended the same day; preferences go to
SQLite rather than `localStorage`, because PRD §6.12 cuts browser-side storage as a second
source of truth). G-18 requires every text/background pair to pass in both themes, and G-20
requires the first paint to already be the resolved theme.

**The table gives both values per role, deliberately.** One hex per role is the
defect that keeps reappearing in prose about this system: a role's colour is safe in
one theme and fails in the other, and a table with a single column silently teaches
the wrong thing. `chrome` is the clearest case — the ink-bearing green is `#4E7906`
with white letters in the default theme and `#7FCC09` with near-black letters in the
dark one. The same hue cannot do both jobs.

Implementation status, corrected 2026-10-04. **Existing:** the token migration this
paragraph used to call pending is complete. `resources/views` contains no `zinc-*`
utility and no `dark:` fork anywhere — the only `zinc` strings left are inside
explanatory comments. Every page named here as unmigrated (`catalog/index`,
`catalog/show`, `review/index`, `runs/create`) is token-only today, and
`tests/Feature/DesignTokensTest.php` asserts that for the shell pages
("renders each legacy shell page from tokens, with no theme fork and no skeleton
palette class", 11 passing on 2026-10-04). `design-preview` is gone from the tree
entirely and is struck from every inventory below; nothing renders it.

**Unknown, and it undercuts several "measured" claims elsewhere in this file.** The
browser contrast gate that is supposed to prove G-18 is `markTestIncomplete` behind a
`class_exists(Browser::class)` guard, and this host has neither `pestphp/pest-plugin-browser`
nor Playwright installed, so its two tests report *skipped*, not passed. Corpus figures
in the comments below are transcribed from research-phase measurements whose evidence
files are absent from the tree (docs/design-research/verification/slice-6-2026-09-28.md, cited by app.css, and FRONTEND-SPEC-DIVERGENCE.md, cited by the test, are both
missing; that directory holds four PNGs and nothing else). Treat every ratio in this
file as **documented, not re-verified here**. Closing that is a gate decision (R-class),
not a copy fix.

**Dated correction 2026-10-14.** The install half of that sentence is false, and the skip was a name.
`pestphp/pest-plugin-browser` is installed on this host (`vendor/pestphp/pest-plugin-browser/src/`), and
so is Playwright (chromium-1244, firefox-1544 and webkit-2361 in the browser cache). The guard did not
fire because a driver was missing: the file imported `Pest\Browser\Browser`, which no autoload root
provides, while the plugin's own class is `Pest\Browser\Playwright\Browser`
(`vendor/pestphp/pest-plugin-browser/src/Playwright/Browser.php:5` and `:12`), so
`class_exists(Browser::class)` answered false on a machine that has everything. `17261d4` repointed that
import on 2026-10-14; with it the guard resolves and the two tests reach their `markTestIncomplete`
calls, reporting *incomplete* rather than *skipped*. That much is derived from the guard's own semantics
plus a `php -r` class probe, not from a run of the fixed file: the working copy at that path is another
session's uncommitted gate body, so no run of HEAD's shape exists on this tree. What the correction does
not buy: the gate measures nothing yet, so every ratio in this file stays **documented, not re-verified**
and the corpus-transcription caveat above holds. Replacing those two stubs is the peer's rewrite's work
(609 lines against HEAD's 331 as this is written), and this paragraph is theirs to supersede.

| Role                     | Token                                    | Light (default)         | Dark (override)         | Why                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| ------------------------ | ---------------------------------------- | ----------------------- | ----------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Page field               | `--color-page`                           | `#F2F1F8`               | `#0D0C0F`               | pale lavender; raceboard surround, measured                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| Panel surface            | `--color-panel`                          | `#F8F8FB`               | `#121013`               | card and modal body; board charcoal                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| Raised surface           | `--color-raised`                         | `#FFFFFF`               | `#24262A`               | stat cells; unlit LED cell                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| Primary ink              | `--color-ink`                            | `#6A5641`               | `#ECEAF2`               | warm brown, never grey-900, never black                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| Heading/value ink        | `--color-ink-strong`                     | `#482720`               | `#FFFFFF`               | display numerals, and every grade letter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| Muted ink                | `--color-ink-muted`                      | `#6E6459`               | `#AAABB5`               | the accessible subordinate tier, 4.5:1+ on every surface                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| Hairline                 | `--color-rule`                           | `#E4E1EA`               | `#2E2C33`               | separation; `ink-faint` is non-text only                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| Action green             | `--color-green`                          | `#7FCC09`               | `#7FCC09`               | client action green; rings, borders, lattice — never behind white text                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| Ink-bearing green fill   | `--color-chrome` / `--color-on-chrome`   | `#4E7906` / `#FFFFFF`   | `#7FCC09` / `#121013`   | the only green allowed to carry button text, and its partner                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| Increase / gain          | `--color-up`                             | `#B45309`               | `#FF9A2C`               | **orange, never green.** Light value stepped from the client's `#FF9A2C` for 5.05:1                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| Decrease / loss          | `--color-down`                           | `#0667B0`               | `#4EA1E8`               | **blue, never red.** Stepped from the client's `#0088E0` (3.75:1 on white fails)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |
| Selection fill           | `--color-pick` / `--color-on-pick`       | `#EFC96A` / `#482720`   | `#F5B73C` / `#121013`   | gold fill with a **dark** ink in both themes: 8.34 light, 10.57 dark. Not `ink-strong`: that is white in the dark theme, and white on amber measures 1.75:1. **Fill only** — as a boundary it is 1.59:1 on light `raised` (KI-9)                                                                                                                                                                                                                                                                                                                                                                                                |
| Selection boundary       | `--color-pick-line`                      | `#7A5C10`               | `#F5B73C`               | the deep end of the same gold, for the 2px outline that says "this one is live": **6.24** on light `raised`, **8.46** on dark `raised`, against WCAG 1.4.11's 3:1. Aliases to `--color-pick` in dark because that value already cleared there. Four consumers, all measured: the calendar's `current` cell, the meter ladder's `aria-current` step, the guided step's selected card, and the step links. Known weakness: it sits 1.24:1 from `--color-goal-line` in luminance, so a goal cell and a current cell are told apart by hue and by the goal's red pennant, not by lightness — both also carry words, so D-12 holds   |
| Skill Points identity    | `--color-sp`                             | `#009FE1`               | `#4FC3F7`               | the client's cyan, exact; **fills, rules and tint only**                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| Skill Points text        | `--color-sp-ink`                         | `#0E7490`               | `#4FC3F7`               | the client cyan measures 2.66-2.98 as text on light surfaces (research §3.4 already recorded the fail), so text uses the stepped value                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| Risk / rejected          | `--color-risk`                           | `#800014`               | `#FF6B7A`               | reserved: training failure and rejection only                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   |
| Turn chip anchor         | `--color-anchor`                         | `#0B6FB8`               | `#8FC4EE`               | deliberately not `--color-down`; blue already means "went down"                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| Focus ring               | `--color-ring`                           | `#4E7906`               | `#7FCC09`               | 3:1 non-text boundary in both themes; `--color-green` alone fails light at 1.88 (see §8). Measured against the surfaces it actually sits on: **5.17 / 4.88 / 4.61** on light `raised` / `panel` / `page`, **7.61 / 9.51 / 9.79** in dark                                                                                                                                                                                                                                                                                                                                                                                        |

> **Amended 2026-10-15 (Track 2-D, owner-signed): four roles are added to the light palette; each carries a G-18 measured pair.** Values are sampled from the 11 official-site captures and cross-checked against the 19 client sheets (`docs/research-scratch/PLANS-AND-BRIEFS.md` section `## frontend-fidelity-2026-10-13.md` §2.3). They are the ruling's starting draft; the owner may adjust before the tokens land.

| Role | Token | Light | Dark | G-18 pair |
|---|---|---|---|---|
| Chrome field | `--color-brand-chrome` | `#2255FF` | `#1A3FCC` | `on-chrome on brand-chrome` (text ≥ 4.5:1) |
| Chrome ink | `--color-on-brand-chrome` | `#FFFFFF` | `#FFFFFF` | — |
| Chrome accent stripe | `--color-brand-accent` | `#FF77CC` | `#CC5FA8` | `brand-accent on brand-chrome` (non-text ≥ 1.2:1) |
| Primary action | `--color-primary-action` / `--color-on-primary-action` | `#2255FF` / `#FFFFFF` | `#1A3FCC` / `#FFFFFF` | aliases `--color-brand-chrome`; the one filled action on a screen, so it inherits that pair and owes no new G-18 row |
| Positive status | `--color-status-positive` / `--color-status-positive-ink` | `#BBDD11` / `#0D0C0F` | `#8FBF09` / `#0D0C0F` | the status pill; a status role, never an action colour |
| Brand accent (violet) | `--color-brand-accent-ink` | `#8877FF` | `#9F8FFF` | `brand-accent-ink on page` (text ≥ 4.5:1) |
| Brand accent soft (chip bg) | `--color-brand-accent-soft` | `#EEEBFF` | `#2A2640` | `brand-accent-ink on brand-accent-soft` (text ≥ 4.5:1) |
| Status positive | `--color-status-positive` | `#BBDD11` | `#8FBF09` | `status-positive-ink on status-positive` (text ≥ 4.5:1) |
| Status positive ink | `--color-status-positive-ink` | `#0D0C0F` | `#0D0C0F` | — |
| Status caution | `--color-status-caution` | `#FFE9A8` | `#8A6F1A` | `status-caution-ink on status-caution` (text ≥ 4.5:1) |
| Status caution ink | `--color-status-caution-ink` | `#6A4A00` | `#F4E4B0` | — |

> **Two guards bind this amendment.** (a) The brand chrome lives on the **top bar** and, amended 2026-10-15, on the primary action fill through the `--color-primary-action` alias; it is not a card or sidebar surface. The top bar's accent stripe is a **thin 2px rule at the bar's bottom edge**, not a gradient. (b) The status-positive lime is **not** an action colour: `--color-status-positive` (the status lime) is a status role, and the action fill is blue. A status pill and a primary button never render the same fill. Amended 2026-10-15: the action role is no longer `--color-green`, so the clause above reading "the action role is unchanged" is superseded, as is §2.1's pre-2026-10-15 sentence making green the action colour.

> **2026-10-24 — owner ruling: surfaces carry colour.** The near-white surface
> constraint in `DESIGN-CORPUS.md` P1 is overridden by owner direction ("i dont intend for
> white sheet of an ui, thats tasteless. i dont even want it to be documented to just be
> white page. it should be colourful. and in dark mode can also have some of the colours
> showing between the dark mode like neon lights in the city night."). Surfaces now carry
> visible chromatic tint in light mode and neon-accented depth in dark mode. The new
> surface tokens are: `--color-page: #F8E9F1` (soft pink), `--color-panel: #F4F5FE` (pale
> lavender), `--color-raised: #FFFFFF` (unchanged — data cells stay white),
> `--color-sunken: #F4E7F9` (pink-violet recess), `--color-idle: #D0D6EC` (pale blue),
> `--color-rule: #7A6E96` (muted violet; dark `#8A7BD0`, neon). Dark surfaces:
> `--color-page: #120A26` (deep violet), `--color-panel: #332650`, `--color-raised: #362D50`,
> `--color-sunken: #1C1433`. `--color-ink-muted` moved to `#63637A` as the consequence move
> that keeps 4.5:1 on the tinted surfaces. The semantic/accent token set is unchanged —
> colour still carries meaning on pills, badges, and status; it now also carries the page
> itself. The dark neon is box-shadow glow mixed from each element's own accent token at
> ~30% (`resources/css/app.css`), never a token fork. WCAG AA still binds; every G-18 pair
> was re-measured against the new values in the pass report and clears, including
> `ink-muted on page/sunken/panel` (4.98/4.91/5.38), `brand-accent-ink on page/sunken`
> (4.60/4.53), `rule on page` (3.98 light, 5.31 dark), and the surface steps (1.08 light
> vs the 1.05 floor; 1.40 dark vs the 1.25 floor).
>
> The pre-2026-10-15 values in the table above (`#F2F1F8`, `#F8F8FB`, `#6E6459`, `#E4E1EA`,
> `#E7E7EC`) are superseded twice: first by the Track 2-D repair (`63d1cdd2`), then by this
> ruling. The table is left as it was written; the current values are in `resources/css/app.css`.

> **2026-10-24 — second ruling: reference palette replaces derived palette.** Owner ruled the
> `e30763dc` pastel palette rejected as off-reference. The tokens now come from
> `docs/design-research/HLF_reference/` (light) and `docs/design-research/HLF_reference/dark_mode/`
> (dark), sampled directly (file + pixel coordinate per value in the pass report). Accent tokens
> are identical in both themes: they do not shift between light and dark. The current values are:
> `--color-page: #F7F5FF / #0B0B0D`, `--color-panel: #FFFEFF / #28282A`, `--color-raised:
> #FFFFFF / #303032`, `--color-sunken: #EEEBFF / #171719`, `--color-rule: #5C607B / #90A1B9`,
> `--color-ink: #24243A / #F1F5F9`, `--color-ink-strong: #24243A / #F1F5F9`, `--color-ink-muted:
> #5C607B / #90A1B9`, `--color-ink-faint: #D8D3F5 / #90A1B9`. Accent fills are not overridden in
> the dark block: `--color-brand-chrome: #2D51EF`, `--color-status-positive: #AEE327` (ink
> `#20300D`), `--color-pick: #EFC96A` and the rest are identical in both themes. The reference's
> own panel (`#111113`) and hairlines (`#ECE9F8`, `#28282A`) measure below G-18's 1.25 surface
> step and 3:1 card boundary, so `panel` uses the smallest sampled surface that clears the step
> and `rule` uses the reference's muted slate text colour; both are recorded in `app.css`. The
> tokens that sit ON a surface keep a per-theme step because no single hex clears 4.5:1 on both
> `#FFFEFF` and `#303032`; the list is in the `app.css` dark-block note.
>
> *Dated erratum 2026-11-14 (stat-colour Slice A, two corrections to this block): (1) the
> `HLF_reference/` paths above now live under `docs/archive/HLF_reference/` (15 light + 25
> `dark_mode/` captures, all tracked); `docs/design-research/HLF_reference/` does not exist, and
> the sampling citations that name these files (e.g. `app.css:161`) resolve to the archive tree.
> (2) This block's dark column was superseded the same day it was recorded: `9fa70510`
> (2026-10-25, "definitive synthesized light and dark palette") replaced it with the mockups'
> charcoal, and the current dark block (`app.css:484-493`) matches that synthesis comment
> (`app.css:475-482`) value-for-value — not this block's dark column. The light column was
> superseded by the same commit and later by `bc102252`. The block stands as decision history;
> the current values are in `resources/css/app.css`.*

> **2026-10-24 — third theme: eva01.** A standalone palette, selectable from `/preferences`'
> Theme control as "Evangelion Unit-01" and applied by `html[data-theme='eva01']`: page
> `#1A1025`, panel `#2A1C3B`, raised `#36254A`, sunken `#110A1A`, ink `#F0E6FF`, neon-lime
> action `#6EB72D` with black ink, status lime `#AEE327`, mechanical orange `pick #DE9C4E`.
> Light and dark are unchanged. The G-18 browser gate now measures all three themes; eva01's
> `rule on page` (`#65508E` on `#1A1025`, 2.70:1) is the one owner-accepted exception and is
> omitted for that theme only.

> **2026-10-24 — Umamusume Pretty Derby brand palette.** Light and dark are replaced with the
> brand's own set; `eva01` is untouched. Light: page `#F8F9FD`, panel/raised `#FFFFFF`, sunken
> `#EDE6E3`, ink `#141414`, muted `#625D7D`, royal blue `#2A5DFA`, hot pink `#FF3276`, turf green
> `#69C10C`, purple pick `#8C83FF`, alert red `#FF4400`, focus ring `#FF3276`. Dark: page
> `#121212`, panel `#2A2A2A`, raised `#333333`, sunken `#0D0D0D`, ink `#EAEAEA`, muted `#A0A0A0`,
> the same blue/pink/green accents plus orange pick `#FF7500`, focus ring `#5B85FF`. Four given
> values are stepped to clear G-18 (each recorded in `app.css`): the light hairline `#D1D3E0`
> (1.41:1) becomes `#8C8A9A`; the light white-on-green and white-on-red inks become `#141414`;
> the dark panel `#1E1E1E` (1.12:1 step) shifts the dark ramp up to `#2A2A2A`/`#333333`/`#404040`;
> the dark hairline `#333333` (1.48:1) becomes `#666666`. Known residual: `risk` `#FF4400` as
> error text on the white panel is 3.45:1 — flagged for a ruling; the palette supplies no darker
> red.

> **2026-10-24 — risk red accessibility override.** The light `--color-risk` is stepped from the
> brand `#FF4400` (3.45:1 as error text on white) to `#D32F2F`, and `--color-on-risk` returns to
> the given white; both pairs measure 4.98:1. The dark theme keeps the given `#FF4400` with its
> dark surface ink, per the owner's approval. This closes the residual flagged in the note above.

> **2026-10-24 — synthesis from the local sources.** Light and dark are re-cut from three
> in-repo sources rather than web extraction; `eva01` is untouched (block byte-identical, render
> hash unchanged). Light: warm cream page `#FAF7F2` and warm ink `#322A2F` from
> `docs/design-research/mockups/screen-c-event-resolution-v3.png` /
> `screen-b-guided-strategy-v8.png`, white panels, grass success `#5D8F03` from
> `screen-a-trainers-dashboard-v3.png`, official blue `#2756FA` from
> `docs/design-research/_scratch/references/web/en-home-hero.png`, hot pink `#FF3276`. Dark:
> charcoal page `#09090B` and ink `#FCFCFC` from `mockups/screen-f-legacy-select-v1.png`, bright
> grass action `#83B503` from `screen-c-event-resolution-v3.png`. `--color-stat-*` are the exact
> `docs/design-research/icons_svg/*.svg` hues (speed `#2F94EE`, stamina `#F05B4F`, power
> `#F7820C`, guts `#F45E96`, wit `#1AAE77`, pal `#F9A31C`, group `#26B864`); power/wit/pal/group
> are darkened in light only (`#E2770B`/`#19A772`/`#CA8417`/`#23A85B`) to clear the 3:1 raised
> boundary. The dark panel is lifted to `#2A2A2A` because the mockup's own `#121415` measures
> 1.06:1 on its page, under G-18's 1.25 floor. `green`/`chrome` stay on the client lime (eva01
> inherits them); `status-positive` carries the grass green.

> **2026-10-25 — definitive synthesized palette.** Owner-supplied final values replace the
> previous synthesis. Light: page `#F4F5F9`, panels `#FFFFFF`, sunken `#EDEDF1`, ink `#322A2F`,
> muted `#625D7D`, brand chrome the deep grass `#5D8F03`, accent hot pink `#FF4D87` (a lighter
> step of the requested `#FF3276`), blue `#2756FA` as `--color-brand-accent-ink`, success
> `#5D8F03`, warning `#C62828`. Dark: page `#09090B`, panel `#2A2A2A`, raised `#333333`, ink
> `#FCFCFC`, brand chrome the bright grass `#83B503`, pink `#FF3276`, blue step `#97D1F9`. Stat
> icons are the exact `icons_svg` hues; five new `--color-stat-*-bg` tokens carry the pastel/dark
> stat-block backgrounds. Geometry: `--radius-md` 16px and `--radius-lg` 24px (global).
> Four G-18 adjustments, all recorded in `app.css`: the requested light hairline `#D1D3E0` is
> 1.34:1 on the page so `rule` uses `#8C8A9A`; the requested dark hairline `#4D4D4D` is 2.35:1 so
> `rule` uses `#666666`; white on `#5D8F03` is 3.91:1 so `--color-on-brand-chrome` is `#141414`;
> `#FF3276` on `#5D8F03` is 1.11:1 so the light accent is `#FF4D87` (dark keeps `#FF3276`). The
> token-count gate rises 89 -> 94 for the five stat-block tokens. eva01's block is byte-identical;
> the global radii apply to every theme as instructed.

Status badges (release status is the catalog's load-bearing signal) render through
`--color-green` / `--color-sp` / `--color-pick` and their ink partners rather than
literal hexes, so they follow the active theme instead of pinning one.

| ReleaseStatus       | Treatment                                                                                                                                                                          | Rule                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `GlobalReleased`    | `--color-green` capsule with `--color-on-chrome` ink (dark) or `--color-chrome` fill with white ink (light)                                                                        | fill + text label always together; never color-only                                                                                                                                                                                                                                                                                                                                                                  |
| `GlobalAnnounced`   | `--color-sp-ink` text + hairline outline                                                                                                                                           | Proposed mapping, no fill — cyan as a fill reads as selected. Text uses `sp-ink`, not `sp`: the client cyan cannot carry a label on light surfaces                                                                                                                                                                                                                                                                   |
| `JapanOnly`         | **unimplemented** — the catalog renders this status as `--color-ink-muted` label text today (`catalog/index.blade.php:71`, inside the `text-ink-muted` meta row), not as a badge   | never color-only: the word says it (D-12). The treatment written here formerly said `--color-pick` **text** + hairline outline; gold text on a light surface is 1.59:1, so building it as specified would have shipped a text-contrast failure. Corrected during the KI-9 split rather than implemented. If a badge is ever wanted, it needs a fill + ink pair from the pair table above, not the pick hue as text   |

Never use Tailwind default `green-500` etc. as brand tokens; the client's
action green is hue ~87°, and six degrees of drift breaks the resemblance
(research doc §1 "palette drift", its §3.3 inverted delta rule).

**Existing: the table documents 20 of the 60 declared roles.** `@theme static`
carries **60** `--color-*` properties plus 2 font stacks, and
`tests/Feature/DesignTokensTest.php` pins that 60 as a tripwire ("counts every colour
token the static theme declares") — adding a role moves the number in the test and in
this file together. **(2026-10-14 erratum: the tripwire pins 59, not 60.** It reads the
stylesheet rather than a hand count — `tests/Feature/DesignTokensTest.php:237` names the
test, `:268` asserts `toHaveCount(59)` over `array_unique` of the matched names — and a
direct scan of `resources/css/app.css` on 2026-10-14 measures 110 `--color-*` declarations
resolving to **59** unique names. The cause is recorded in
`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md`, Part 1.6.2, landed at `b30906a`
(2026-10-09): `--color-on-green` lost its only consumer and went with the declaration. The
figures in the sentence above count rows, not declarations: its 20 rows name 21 distinct
tokens, all of them still declared, so 38 declared tokens have no row above and "the 40
roles" is a row subtraction.)** The 40 roles with no row above are not undocumented
decisions, they are token families whose contract lives in their own `app.css` comment block:

| Family         | Roles                                                  | Why it is not in the table above                                                                                                        |
| -------------- | ------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------- |
| Step scale     | `sunken`, `idle`, `disabled`                           | surface steps, never text-bearing on their own                                                                                          |
| Ink step       | `ink-faint`                                            | non-text only: borders, ticks, disabled glyphs. Measured as body text it fails, which is why `ink-muted` is the subordinate text tier   |
| Green family   | `on-green`, `green-deep`, `green-tint`, `green-line`   | the fill/ink pair and the tint/line pair that `chrome` and `green` are measured against                                                 |
| Goal pair      | `goal`, `goal-line`                                    | two colours on one cell (red pennant, warm outline), so neither can borrow                                                              |
| Mood           | 5 tier fills + `on-mood`                               | chrome, deliberately *not* theme-overridden: the client's pill is one pink in both themes                                               |
| Stat bands     | 6 `tint-*` + 6 `line-*`                                | per-stat whisper tints; stats carry no saturated identity hue                                                                           |
| Grade badges   | 9 `grade-*`                                            | 9 letters × 2 themes, white letters banned on the light fills                                                                           |
| Identity       | `rank`, `lattice`, `anchor`, `scrim`                   | one-off roles; `scrim` is the only overlay treatment                                                                                    |

> **Re-measured 2026-10-22 (UX audit F-08): the number in the paragraph above and in its erratum is
> stale again, and the test already says so.** Measured on `2b29a4a3`: the `@theme static` block
> declares **146** `--color-*` lines resolving to **81** unique names, which is the number
> `tests/Feature/DesignTokensTest.php:271` asserts. The 22 tokens added since the 2026-10-14 erratum are
> the seven `--color-type-*` glyph fills (`:252-256`), the nine Track 2-D brand and status roles plus the
> four `--color-mark-*` glyph roles (`:258-264`), and the primary-action pair (`:266-268`). The identity
> table above documents 21 of them, so **60 declared roles have no row above, not 40**. The sentences
> above stand as written; this note supersedes their number only. `--color-on-green` remains retired.

**Intended:** the test's own comment says a new role is added "here and in DESIGN.md
§3.1 together", but this file has no §3.1 — the token table is §2.1. The citation
inside the test is stale, not the table's location.

> **2026-11-19 — Azure Daybreak (light) and Midnight Circuit (dark).** The owner supplied a full
> visual identity for both themes and authorised the swap; the measurement, the rejected variants and
> the per-value reasoning are in
> `docs/proposals/2026-11-19-visual-identity-palette-and-backdrop.md`. This note records what landed,
> not why. **No token name was added or removed: `@theme static` still declares 102 `--color-*` names**,
> and `eva01` resolves byte-identically to its pre-change self (0 resolved-value diffs, verified
> against `HEAD`).
>
> Light, 24 declarations moved: `page` `#F4F4FF` → `#DDEEFF`; `panel` `#FBFBFD` → `#FFFFFF`;
> `sunken` `#EDEDF1` → `#CFE3F6`; `idle` `#E2E4F0` → `#BBD5EE`; `disabled` `#D1D3E0` → `#AFCBE6`;
> `ink` `#6A5641` → `#19365C`; `ink-strong` `#482720` → `#0E2745`; `ink-muted` `#6A6A75` → `#48607F`;
> `ink-faint` `#988F87` → `#8FA6BE`; `rule` `#8C8A9A` → `#5E88B5`; `rule-soft` `#D7D8E0` → `#C8DDF2`;
> `green`/`chrome` `#AEE327` → `#B9F0DE`; `on-chrome` `#20300D` → `#19365C`; `green-deep` `#20300D` →
> `#0F6B52`; `green-tint` `#F2F5EE` → `#EDFAF5`; `green-line` `#D1F490` → `#7FD3BC`; `ring` `#2756FA`
> → `#2455C9`; `pick` `#8C83FF` → `#9DDCFF`; `on-pick` `#141414` → `#0E2745`; `brand-chrome` `#2255FF`
> → `#2455C9`; `brand-accent` `#FF4D87` → `#FF65B8`; `brand-accent-ink` `#2756FA` → `#2455C9`;
> `brand-accent-soft` `#EEEBFF` → `#DCEBFC`.
>
> Dark, 22 declarations moved: `page` `#09090B` → `#050A1B`; `panel` `#2A2A2A` → `#12224F`; `raised`
> `#333333` → `#16295C`; `sunken` `#050406` → `#02060F`; `idle` `#1D1E20` → `#1A2E63`; `disabled`
> `#38383A` → `#22305A`; `ink` `#FCFCFC` → `#EAF2FF`; `ink-muted` `#A0A0A0` → `#9FB4DE`; `ink-faint`
> `#605F5F` → `#5A78BC`; `rule-soft` `#3A3A3C` → `#283B70`; `brand-chrome` `#1A3FCC` → `#164BFF`;
> `green` `#83B503` → `#B9F0DE`; `chrome` `#83B503` → `#22C8FF`; `on-chrome` `#121212` → `#04101F`;
> `green-line` `#83B503` → `#2FD3B0`; `green-deep` `#83B503` → `#7FE9CF`; `green-tint` `#19191B` →
> `#0C2A48`; `ring` `#83B503` → `#22C8FF`; `pick` `#FF7500` → `#22C8FF`; `on-pick` `#121212` →
> `#04101F`; `brand-accent` `#FF3276` → `#F02FA9`; `brand-accent-ink` `#97D1F9` → `#FF5CB8`.
>
> Four light and two dark values are **steps**, not the supplied hexes, each computed with the formula
> `tests/Feature/DesignTokensTest.php` applies: light `ink-muted` `#647B98` (3.68:1 as body text) →
> `#48607F`; light `rule` `#C8DDF2` (1.18:1 as a boundary) → `#5E88B5`; light `brand-chrome` `#347DFF`
> (white on it 3.80:1, and 3.21:1 as link text) → `#2455C9`; dark `panel` `#101F49` (1.23:1 step to
> page, under the 1.25 dark floor) → `#12224F`; dark `brand-accent-ink` → `#FF5CB8` because magenta
> `#F02FA9` is a fill and does not survive as text. Dark `rule` stays `#666666`: the supplied
> `#283B70` is 1.83:1 as a card boundary and was demoted to `rule-soft`, the hairline role.
>
> **`rule-soft` is a divider, never a card edge** — the one reading of the supplied palette that would
> otherwise re-open M-9. Two further hard rules fall out of the measurements and bind any later edit:
> **pink never carries white text in either theme** (2.69 light, 3.69 dark — it carries page ink or
> nothing), and **neon cyan never carries ink on top of it** (ink on `#22C8FF` is 1.73:1); cyan is a
> fill, a ring and a rail.
>
> **2026-11-19, follow-up — the light ramp was stepped again, because the first pass still read white.**
> The first swap landed `page` `#DDEEFF` against `panel`/`raised` `#FFFFFF`. Judged on the rendered
> dashboard, that is a near-white field carrying white cards: the theme's name was in the copy and not
> in the pixels. The cause was arithmetic, not taste. `rule on page` is the tighter of the two G-18
> pairs whose background is `page`, and `rule` `#5E88B5` cleared 3:1 with 0.13 of margin, which pinned
> the page at L 0.800 and left the backdrop a 0.20-wide legal band that only a near-white plate could
> occupy. **The pair is a ratio, so both sides move together.** `rule` `#4A73A0` on `page` `#C3D9F2` now
> measures 3.42:1 and the plate band is 0.588..1.0, three-and-a-half times wider — which is what let the
> daybreak plate carry visible structure instead of a wash.
>
> Second pass, the whole ladder compressed so nothing in the light theme is pure white: `page` `#C3D9F2`,
> `panel` `#D4E4F6`, `raised` `#E3EFFA`, `sunken` `#AECBE9`, `idle` `#9DBFE3`, `disabled` `#93B6DC`;
> `ink` `#12304F`, `ink-strong` `#081F38`, `ink-muted` `#375473`, `ink-faint` `#7492AE`; `rule` `#4E79A8`,
> `rule-soft` `#B4CFEA`. Fourteen further values are steps the gate forced, each re-measured rather than
> guessed: `risk` `#B22323` (BO-004 prints the risk hue as *text* on `page`, and the darker page drops
> `#C62828` to 3.89:1); `up` `#A14A07`; `brand-accent-ink` `#1F4AB2`; `stat-pal-ink` `#865900`;
> `stat-group-ink` `#3D6E14`; and the five `stat-*` boundary marks, darkened together with `raised`
> (`stat-speed` `#2B8ADF`, `stat-power` `#CF6C09`, `stat-guts` `#DF5589`, `stat-wit` `#169968`,
> `stat-pal` `#B97914`, `stat-group` `#1F9A53`) so each still clears 3:1 on the tinted card. `dark` and
> `eva01` are untouched by this pass.
>
> Measured on the rendered dashboard at 1920x1080 (`probe-shipped.cjs`, per-glyph boxes, plate on vs
> plate off): **light 0 failures, worst 4.73:1**; dark 5.16:1; the plate changes no ratio in either theme.
> `ink-muted`, which reads as borderline in a screenshot, measures 5.42:1 on `page` and 6.72:1 on
> `raised`. `ink-faint` stays non-text at 1.94-2.78 by contract, and `rule-soft` remains a divider only.
>
> `eva01` is untouched by ruling, and the light edits would have re-skinned it silently: `green`,
> `chrome`, `on-chrome` and `rule-soft` were inherited from the light block, which is the same trap the
> lime-pin note at `resources/css/app.css:186-189` already records. All four are now declared inside
> `html[data-theme='eva01']` at their previous light values (`#AEE327`/`#AEE327`/`#20300D`/`#D7D8E0`),
> so that block's resolved output is unchanged even though the light block beneath it moved.
>
> **D-13f, resolved against the recommendation:** no `--color-accent-sky` is minted. The proposal
> recommended it "so the charts and the bridge role have one home", but this tree has no chart,
> sparkline or trend component — measured, zero. The sky cyan the paste asks for already has a home as
> the light `--color-pick` fill (`#9DDCFF`), so minting a second token would be the one thing the
> 102-name vocabulary exists to prevent, and would move a pin in this file and in the test for a colour
> nothing reads. Mint it when a consumer exists.
>
> Measured on the written stylesheet, not asserted: surface step 1.183 light (floor 1.05) and 1.283 dark
> (floor 1.25); the 48 contracted pairs, the 9 grade rows, `--color-risk` as text on `raised`/`panel`/
> `page`, and the white-on-grade ban all clear on all three themes; `eva01`'s `rule on page` remains
> 2.700:1, the pre-existing owner-accepted exception, identical before and after. Gate evidence:
> `php artisan test --filter=DesignTokensTest` 17 passed / 480 assertions, and
> `--filter=DesignDocEnforcementTest` 2 passed / 6 assertions, both on this change.
>
> **The decorative backdrop is a page fill, not a wash (`body.app-backdrop`).** The supplied art is
> a photographic plate, and a photograph cannot legally sit under this page. Bounded by measurement:
> the only two contracted G-18 pairs whose background is `page` are `rule on page` (3:1 boundary) and
> `brand-accent-ink on page` (4.5:1 text), and light `rule` carries **3.13:1** against its 3.0 floor
> while dark carries 3.43:1. Any translucent application therefore breaks a boundary before it can
> show anything: the opacity ceiling for `ink-muted` alone is 0.17 light / 0.25 dark, and the art at
> those ceilings is invisible. Three shapes were built and measured before this one shipped: a
> full-bleed veil (invisible at a legal alpha), a baked veil (light `maxL` 0.863 against a 0.837 page,
> i.e. no art; dark dropped `ink-faint` to 2.38:1), and a four-sided `mask` confining art to the
> gutter — rejected because a mask on `body` clips every **descendant**, which faded the dark rail
> labels to **1.05:1**, and because no text-free gutter exists to mask to (glyph boxes span x −1→1812
> at 1920; gutters are 0px and 108px).
>
> What ships is a **duotone generated inside the legal luminance interval**, so contrast is a property
> of the asset rather than of an overlay: light plate Y 0.868..0.972 against an allowed 0.808..0.992,
> dark 0.0033..0.0101 against an allowed 0.0004..0.0105 (linear Rec.709 Y, measured on decoded bytes).
> Light ships lossy WebP; dark ships **lossless**, because its legal band is 0.010 of luminance wide
> and 4:2:0 chroma error alone overshoots it — an earlier lossy dark plate measured 0.0158 against the
> 0.0105 cap. `tools/verify-backdrop.py` re-measures the decoded plates and exits non-zero if a
> regenerate leaves the interval; `DesignTokensTest` pins the utility (page fill, no mask, no opacity),
> the shell hook, the absence of an opaque `bg-page` on the shell root, and the three per-theme
> resolutions (two `image-set`s, `eva01: none`).
>
> Rendered verification, three themes at 1920×1080, 98 painted text boxes each: plate-on versus
> plate-removed gives **identical** worst-case ratios and identical failure sets, so the art costs zero
> contrast. Light worst 4.63:1, dark 5.16:1, both above the 4.5 floor. `eva01` renders no plate and its
> one sub-floor run (1.92:1, `text-ink-muted` on `brand-accent-soft` in the Quick actions card) is
> present with and without art, i.e. pre-existing and not this slice's.
>
> **`eva01` opts out** (`--backdrop-image: none`): the daybreak plate is wrong against `#1A1025`, and
> the theme is fenced from this work by ruling, so it stays flat with zero visual change.
>
> **Assets.** The supplied logo (1.36 MB PNG) and favicon (1.32 MB PNG) ship re-cut: an icon ladder
> (`favicon-32/180/192/512.png`, 38 KB total, the 512 quantised) and a 44/88 WebP pair rendered at
> 22×22 in the rail with `srcset`, replacing one oversized image. `public/favicon.svg` is **not**
> linked: it is a 114 KB autotrace, and linking it would put the largest asset in the tab icon.

> **2026-11-19, third pass — eva01 became a real third identity (Unit-01), not an inherited purple.**
> The owner supplied the EVA-01 palette (purple dominant, green secondary, orange accent) plus a
> Unit-01 launch-bay plate. Measured against G-18, **8 of 18** pasted pairs failed, all in the same
> direction: on a dark page a foreground must get **lighter**, so the supplied mid-tone purples work as
> fills but not as text. The ramp splits accordingly: `page` `#1B1B22`, `panel` `#2D2F43`, `raised`
> `#34364D`; `ink` `#F0E9DC`, `ink-muted` `#B5B3C5`, `ink-faint` `#8280AA`; `rule` `#8280AA` (4.58:1 on
> page, so the old 2.70:1 exemption is **retired** and eva01 now binds every contract row);
> `brand-chrome`/`primary` `#715591` (Eva Purple as a fill, Bone on it 5.10:1); `brand-accent` `#61B856`
> (Eva Green, the brief's recognisable colour, on the header hairline); `status-positive`/`pick`/`ring`
> `#61B856`; `status-caution` `#ED9827` with Armor Black ink (7.44:1); purple and secondary-purple and
> burgundy each split into a fill and a lighter text step (`#B98DEB`, `#9A9BDE`, `#FF7581`) because the
> text roles fail as the supplied hexes.
>
> `--color-risk` is the sharpest case: BO-004 prints it as **text** on page/panel/raised, so Deep
> Burgundy `#51181D` (1.22:1) could not hold the token. It takes `#FF7581`, saturated at V=1.0 so it
> stays red instead of washing grey, and `--color-on-risk` inverts to Armor Black so burgundy still
> works as the danger fill.
>
> The eva01 plate is generated to **this theme's own ceiling**, not borrowed from the blues: its page is
> dark, so the binding pair is the lightest foreground printed on it, and the ceiling is 0.0397 linear Y
> derived from `risk`. Plates decode at 0.0012-0.0269, inside it. `verify-backdrop.py` now reads three
> theme blocks and derives each band in the direction that theme actually needs — floor for the light
> ramp, ceiling for the dark ones.
>
> Rendered at 1920x1080: **all three themes 0 failures**, eva01 worst **4.57:1** (it was 1.92 with the
> inherited purple). Green's pixel share went 0.10% to 0.26% once the hairline took it; purple holds
> 18.4%, which is the 55/30/10/5 brief expressed in pixels rather than in intent.

> **2026-11-19, fourth pass — purple restored as the foundation; EVA-01 accents kept on top.**
> The third pass moved every eva01 surface to charcoal to escape "dark mode with a purple header". The
> owner rejected that in turn, and correctly: the app's purple identity was the thing being preserved,
> so charcoal-as-default deleted the theme it was supposed to decorate. The final ramp is the owner's
> own hexes: `page` `#1E1435` (Deep Aubergine), `panel` `#34285B` (Original purple, the sidebar and
> card fill), `raised` `#49376F` (Panel Violet), `header`/`brand-chrome` `#715591`. Charcoal is gone
> from the surface ladder entirely.
>
> Identity is carried by **recurring accents, not by resaturating panels**: Eva Green `#72C068` on the
> sidebar active rail and dot, the live-careers dot and pill, and the scenario chip; Warning Orange
> `#EE9B2E` on the review-queue count chip (`brand-accent` hairline and `pick-line` also take green and
> orange). Green had to move from the header hairline into *status* roles to satisfy the "recurring
> signal" rule, and orange finally has a real job: pending review, which is the one attention state the
> dashboard already had.
>
> Four values are steps the gate forced, each measured: `rule` `#655387` → `#968AAD` (2.60:1 as a card
> edge on the new page, needs 3); `status-positive` `#61B856` → `#72C068` and `status-caution`
> `#ED9827` → `#EE9B2E` (4.13 / 4.43 on `raised`); `risk` `#A83E43` → `#FC8D93` because BO-004 prints
> the risk hue as TEXT (2.80:1). That last step is also what lifted the plate ceiling from 0.0191 to
> 0.0443, which is why the eva01 plate can ship lossy at 58 KB instead of lossless at 626 KB.
>
> Rendered at 1920x1080: **all three themes 0 failures** (light 4.73, dark 5.32, eva01 5.10). Area share
> by nearest token: deep purple 78.6%, bright violet 19.4%, green 0.27%, orange 0.15%. The base matches
> the owner's 50-55 / 20-25 intent; **the accents do not yet reach 5-7 / 3-5**, because closing that gap
> needs green in structural roles (progress bars, table active rows, section rules) rather than more
> recolouring. Recorded as an open item, not silently claimed.

> **2026-11-19, fifth pass — green given structural roles.** The fourth pass left green at 0.27% of
> painted area against the owner's 5-7% target: present, but as dots and pills, which is the "one
> horizontal line" objection one scale up. Two CSS hooks now carry it structurally, both resolving to
> the ramps' own hairline outside eva01 so light and dark are untouched:
> `--rule-card-head` paints the `.card > h2` underline that already existed on every card, and
> `--rule-card-edge` paints a 3px left rule on `.card` itself. eva01 binds both to `--color-green`.
> That is one rule per surface instead of touching ~119 components.
>
> Green also took the state jobs it was owed: the sidebar and mobile active item tints are `green/18`
> (measured 12.98:1 for white ink and 6.74:1 for the muted tier, so the marker strengthens without
> touching text contrast), the Review progress fill moved off `brand-chrome`, and the active-tab
> boundary moved from `pick-line` to `green-line`.
>
> Measured: painted-area share by nearest token went **0.27% -> 0.74%** green, with purple foundation
> 76.7% and bright violet 18.8% unchanged. Rendered contrast still **0 failures in all three themes**
> (light 4.73, dark 5.32, eva01 5.10). Rendered inspection counts ~22 green elements on the dashboard
> (8 card edges + 8 header rules + nav tint/rail/dot + two pills + dot).
>
> Finding the missing area took one more measurement: cards are **59% of the dashboard viewport**, so
> their perimeter is where a 1px line reaches furthest. Two more eva01 bindings followed —
> `--color-rule-soft` (the whisper divider: card borders, table row rules, section separators) moved to
> `#3E6B42`, which measures 2.12:1 on `panel` against the old 1.96:1 and therefore keeps the divider at
> the weight DESIGN.md sets for it; and `--color-rule` (the 3:1 control boundary) became Eva Green
> `#61B856` itself, because the owner's `#655387` is 2.60:1 as a card edge and green clears the floor on
> all three surfaces (7.04 / 5.31 / 4.13) with no further step.
>
> Measured result: green **0.27% -> 0.74% -> 2.19%** of painted area across the three passes, with
> purple foundation holding 76.7% and bright violet 18.8%. Rendered contrast stays **0 failures in all
> three themes** (light 4.73, dark 5.32, eva01 5.10), and the sweep found no text pair degraded by the
> green borders because every border stays line-weight rather than becoming a fill.
>
> **Remaining gap, stated rather than hidden:** 2.19% is short of the brief's 5-7%. Reaching it needs
> green *fills* (a progress bar on every screen, green panel headers), which the same brief forbids
> ("avoid large green backgrounds"). Green now appears on every card edge, every control outline, every
> nav state and every status indicator; the gap that remains is area-by-area, and the two instructions
> pull against each other. Escalated rather than resolved by picking one silently.

> **2026-11-19, sixth pass — the three-theme refinement, and the fifth pass's border work partially
> reversed on the owner's own instruction.** The refinement brief re-diagnoses eva01: the green had
> become the *default* border rather than a signal, so "nearly every card, field and button carries the
> same green border" and the accent stops reading as an accent. The brief is right, and the fifth pass
> above is what created it. Two of its bindings are withdrawn; the rest stand:
>
> - `--color-rule` leaves green. It is what 105 `.vue` files paint as `border-rule`, so it was the
>   uniform outline. It is now `#968AAD`, the palette's own `ink-faint`: 5.42:1 on `page`, 4.08:1 on
>   `panel`, 3.17:1 on `raised`, 5.81:1 on `sunken`, clearing the 3:1 boundary on every surface. The
>   brief's own `#655387` cannot take this role at 2.60:1 on page; it is already `rule-soft`, where it
>   belongs and stays.
> - `--color-rule-soft` leaves green entirely and goes back to the brief's Neutral Borders `#655387`
>   (1.96:1 on panel). It carries `.card`'s perimeter, so this is the line that 59% of the viewport
>   sees; at green it made every container look selected.
> - `--rule-card-edge` follows it. The 3px left rail is retained as a *depth* cue at the same violet,
>   not as a green accent, so `.card` reads as one bordered surface again.
> - `--rule-card-head` **stays** green. The `.card > h2` underline is one hairline per card heading,
>   which is a structural green that does not repeat on every control.
>
> Green therefore keeps: the card-header underline, `ring`, `status-positive`, `green-deep`,
> `brand-accent`, the chart lines, the sidebar and mobile active tints, the Review progress fill, the
> active-tab boundary, every progress bar (`ResourceMeter`, `CapsuleHeader`, `TrackblazerPanel`,
> `Dashboard`) and every semantic fill. The brief's §4 explicitly asks for green **fills** where they
> mean something, which is the resolution of the 5-7% contradiction the fifth pass escalated: the
> answer is fills that carry a value, not fills that carry area.
>
> Green now measures **0.46% of painted pixels** on the dashboard and 0.41% on the runs index, against
> purple 82.1% and 82.9%. Method matters here and is stated so the figure can be reproduced: a real
> 1920x1080 screenshot, every opaque pixel classified by channel dominance (green is `G > 95`,
> `G > 1.18*R`, `G > 1.18*B`, saturation > 0.25). That is not comparable to the fifth pass's 2.19%,
> which was element-box area bucketed to its nearest token and overcounts a 1px border as a whole
> rectangle. Both numbers describe the same direction: with the default outlines removed, green is
> back to being an accent rather than a texture. The 5-7% target remains unmet and remains recorded.
>
> A real contrast failure fell out of the sweep, unrelated to the green question:
> **`green-deep` on `green-tint` measured 3.49:1 in eva01**, which is `StatusPill`'s soft tier
> (`bg-green-tint text-green-deep`, lines 16-17) on every soft pill in the theme. G-18 never caught it
> because the list carried `ink on green-tint` (6.41:1, passing) and no row for the ink that actually
> prints. `green-tint` stepped `#315C35` -> `#254A29`, measuring **4.52:1**, and the missing row
> `green-deep on green-tint` joined the contract at **49 pairs**, so the gap cannot reopen.
>
> The same pass moved two surfaces and one missing token, each gated:
>
> - **Light** `panel` `#D4E4F6` → `#E4F1FD` and `raised` `#E3EFFA` → `#FFFFFF`. The washout was
>   measurable: the two steps read 1.117:1 and 1.109:1, clearing the 1.05 floor while reading as one
>   flat blue field over 59% of the viewport. They now read **1.260:1** and **1.148:1**, with
>   `page -> raised` at 1.446:1. `sunken`, `idle` and `disabled` did not move, so the rail and the nav
>   states keep their separation (1.160 / 1.664 / 1.836 on panel). `.card` also gained `--shadow-card`,
>   a blue-tinted lift required by brief §2 that resolves to `none` in both dark themes.
> - **Dark** `raised` `#16295C` → `#1A2F66` (1.101:1 → **1.201:1** on panel; `page -> raised` 1.541:1)
>   so a nested tile separates from its card. `idle` and `disabled` lifted with it to keep the nav
>   tiers apart.
> - **Dark** `rule` `#666666` → `#547EC8`. A neutral grey in a navy identity is the widest-reaching
>   defect the brief did not name: every control outline on every screen was grey. The blue measures
>   4.88:1 on page, 3.80:1 on panel, 3.16:1 on raised, so it carries the same 3:1 obligation the grey
>   did while belonging to the palette.
> - **Dark** gained a caution pair it never had. It inherited the light cream `#FFE9A8`/`#6A4A00`,
>   which against the dark page is 16.40:1 of glare for a warning pill. `#EE9B2E` with the page as its
>   ink measures 8.79:1 and separates from `panel` at 6.85:1.
>
> Measured: `DesignTokensTest` **18 passed / 501 assertions**, all **49** G-18 pairs and 9 grade badges
> green in all three themes, every surface floor cleared (light 1.260, dark 1.283, eva01 1.326). The
> tightest binding row is unchanged at `stat-speed-ink on tint-speed` 4.56:1, which no surface here
> touches. `npm run typecheck`, `npm run lint:ui` (exit 0, no new arbitrary values against the 209
> baseline), `npm run build`, `pint --test` and `phpstan --memory-limit=1G` all clean.
>
> **Azure Daybreak's secondary text is the one brief item not taken.** The brief's `#647B98` measures
> 3.36:1 on the old panel and 3.91:1 on the new one, so it fails 4.5 everywhere it would be set as
> text; the shipped `#375473` measures 6.76:1 on the new panel and was left alone. A stepped `#546B8C`
> would clear 4.89:1 if the brief's hue is wanted more literally, but the shipped value is both darker
> and already measured, so moving it would buy hue fidelity at the cost of contrast headroom.


### 2.2 Typography

Owner ruling 2026-09-27: monospace numerals, clean legible sans UI text, no
external fonts (offline constraint + C-8 dependency gate).

- UI text: `--font-sans: ui-sans-serif, system-ui, sans-serif`.
  **Existing (closed 2026-10-04):** the pending one-line change this bullet used to
  carry has landed. `app.css` declares the system stack and its comment records the
  close, naming the reason: the skeleton's `'Instrument Sans'` named a font the app
  neither bundles nor loads, which also broke the offline requirement (NFR-1). Nothing
  loads an external font anywhere in the tree.
- `app.css`'s own header comment still says "Dark is the shipped default" twelve lines
  above a block that correctly declares light. **Intended:** that comment is stale
  against §2.1's light-first ruling and is a source-file fix, out of scope here.
  **Closed 2026-10-09 by `554a6b4`**, which rewrote the sentence to name light as the default and
  repointed the same block's two dead citations to `docs/research-scratch/DESIGN-CORPUS.md`; §11's
  close-out list carries the detail. The text above stands as the record of what was stale.
- Numerals, stats, dates, ids: `--font-mono: ui-monospace, 'Cascadia Mono',
  'Segoe UI Mono', Consolas, monospace` with
  `font-variant-numeric: tabular-nums` on every stat cell and timestamp.
  Raceboard amber display numerals are the motif (research doc §3.7).
- Scale (Proposed, standard Tailwind sizes, reason = desk density):
  body `text-sm`, table cells `text-sm`, section headers `text-lg font-600`,
  page title `text-2xl font-600`, one `h1` per page.
  **Amended 2026-10-14 (Track 2-F/2-C, owner-signed): the Critical tier gets its own step, so the
  page title moves to `text-3xl font-semibold`.** Measured across twelve screens at 1280×900, every
  `h1` computed 24px while section headers computed 18px — a 6px gap, one step on the Tailwind ramp,
  which is why the title read as a section header that happened to come first rather than as the
  page's own voice. `text-3xl` (30px) doubles the gap to 12px without touching the Heading, Body or
  Metadata tiers. The four tiers as they now stand:

  | Tier | Contains | Treatment |
  | --- | --- | --- |
  | Critical | Page title | `text-3xl font-semibold text-ink-strong` |
  | Heading | Section headers, panel titles | `text-lg font-semibold text-ink-strong` |
  | Body | Content | `text-sm` |
  | Metadata | Labels, hints, timestamps | `text-xs text-ink-muted` |

  The size carries the tier, not a typeface: the display-font proposal below stays parked, so the
  Critical tier renders from the same system stack as everything else. One `h1` per page still holds.
  It is emitted in **two** kinds of place, and the second is not an oversight: `AppLayout.vue`'s
  `#title` heading, which `CareerLayout.vue` and `SetupLayout.vue` forward into rather than rendering
  their own, and the three standalone error documents (`errors/404`, `errors/419`, `errors/500`),
  which are full documents that cannot mount the shell — `errors.500` deliberately never touches the
  database, so it cannot share a path that reads a preference from it. A first pass at this amendment
  claimed one home for the `h1`; the measured 404 at 24px against the shell's 30px is what disproved
  it. The sentence above stands as the record of the 24px rule.

> **Amended 2026-10-15 (Track 2-F, owner-signed, extending the typography amendment above): the four tiers carry colour and position, not only size.** The table above names the sizes; this paragraph names the rest of each tier.
>
> | Tier | Colour | Position | What sits here |
> |---|---|---|---|
> | Critical | `text-ink-strong` | Top of the page, above the fold | The page `h1`, the primary action, the KPI value in a stat card |
> | Heading | `text-ink-strong` | Above its region | Section headers, panel titles, dialog titles |
> | Body | `text-ink` | In its region | Content, table cells, form values, list rows |
> | Metadata | `text-ink-muted` | Beside or below its Body | Labels, hints, timestamps, provenance, row counts |
>
> The rule the tiers carry: **weight and colour are monotone across the four tiers** — Critical is the heaviest and strongest, Metadata is the lightest and quietest, and no tier reverses the order. A Metadata element that renders at Body weight is a defect, not a styling choice.
>
> > **Amended 2026-10-17 (design-contract pass, plan slice 0.2, owner instruction): the page `h1` is the shell's, and a page never repeats it in body copy.**
> >
> > "One `h1` per page" gains its mechanism, measured on the 2026-10-17 tree: the `h1` is emitted once, by `AppLayout.vue`'s `#title` slot, and `CareerLayout.vue` and `SetupLayout.vue` forward their pages' titles into that slot rather than rendering their own. A page that needs a title-level element below the shell `h1` uses an `h2` region heading, never a second title at the same weight, and content headings begin at `h2` without skipping a level; a card's block title sits at `h3` under its `h2` region (the Cockpit's "Recommendation" block, 2026-10-08, is the recorded precedent).
> >
> > The wizard's six steps demonstrated the failure both ways and their fixes are the record: the 2026-10-17 UX audit measured every step with no page heading after the in-body `<h1>` became a styled `<p>` (finding A-102, `0d3a69c`), and `253f957` closed the other direction by deleting the in-body title that duplicated the layout `h1`. The net state on `253f957`: the shell `#title` `h1` alone names each step (`66f2029` moved the six names to the owner-signed Critical tier through that one slot), and the step's content begins with eyebrow, subtitle and card `h2`s below it. The 2026-10-15 Critical-tier table above is unchanged; this amendment fixes where the `h1` lives, not its size or colour.
>
> > **Amended 2026-10-17 (design-contract pass, plan slice 0.3, owner instruction): the primary action's Critical-tier membership is weight, position and target size, not ink.**
> >
> > The 2026-10-15 tier table places "the primary action" in a row whose colour column reads `text-ink-strong`, and for the one filled action on a screen that cell is superseded: a filled primary carries its own pair, `--color-primary-action` with `--color-on-primary-action`. That pair is not pending: it landed with the 2026-10-15 Track 2-D ruling in `resources/css/app.css:292` (aliased from the brand-chrome pair) and reads 29 `bg-primary-action` consumers across `resources/js` measured on 2026-10-17. What the Critical tier owns for the primary action is its weight, its once-per-screen position under §2.3's structure rule, and the house 44px target; the status lime (`--color-status-positive`) never fills it, exactly as §2.1's guard (b) rules. The 2026-10-17 UX audit measured the one-filled-primary convention holding across all 48 routes (finding X-4). Its "lime primary" phrasing on the Cockpit rows echoes the 2026-10-12 audit's pre-Track-2-D screenshots and is superseded by the landed token, not by a re-style.
> >
> > **Re-measured 2026-10-22 (UX audit F-20): 33 consumers, not 29** — `bg-primary-action` counted over
> > `resources/js/**/*.{vue,ts}` on this tree. The rest of the paragraph stands; only the count moved,
> > which is what a dated number does. Nothing here is a contract row, so no pair list changes.

- The research package's rounded display-font proposal ("M PLUS Rounded 1s" /
   self-hosted Nunito) stays parked: it needs a C-8 dependency approval and
   the owner's ruling asks for a neutral sans.

> **Amended 2026-10-15 (Track 2-C, owner-signed): the display-font proposal is closed permanently.**
>
> The Critical tier (`text-3xl font-semibold` per the 2026-10-14 amendment) renders from the system stack named in §2.2's first bullet, at the size and weight that amendment already set. No display face is added; no `@font-face` block ships; no `resources/fonts/` directory is created. C-8 stays unexercised for typography.
>
> **Why the proposal closed rather than shipped.** Four reasons, recorded so a later pass does not re-open the question on the same evidence. (a) The 2026-10-14 size amendment already carries the tier: the `h1` at 30px against section headers at 18px is a 12px step, double the previous 6px gap, and it reads as a tier without a face. (b) §7's offline constraint binds: a bundled face is a second asset to version and load, for a page title whose content is Latin and whose character is carried by weight. (c) C-8 approval is a permanent governance cost — would need to exist and stay valid — for an aesthetic gain the size amendment already delivers. (d) The HLF reference the proposal cited renders its `h1` at heavy weight from a system-adjacent sans; what reads as display in the reference is size and weight, not typeface identity, and this amendment follows the reference rather than inventing a face for it.
>
> **What reads as the app's visual voice, since it is not the face.** `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## frontend-fidelity-2026-10-13.md` §2.1 lists "no display voice" as one of its wireframe tells. What clears the tell is the header convention (eyebrow + `h1` + one-line subtitle), the accent budget (one action per screen — the blue `--color-primary-action`; amended 2026-10-15 from lime), the chip and badge vocabulary, and the sub-cell density — all of which ship in Track 1 slices without a font. The tier system carries the hierarchy; the face is redundant to it.

### 2.3 Spacing and layout

- Desktop-first: primary target 1280px+. **Existing:** `max-w-6xl` appears nowhere in
  the tree, so the proposal below it is superseded by what shipped. The measured widths
  are `max-w-5xl` for the shell (nav and `main`, `components/layout.blade.php`), `max-w-3xl`
  for the in-page forms and long copy blocks on the run screen, and `max-w-lg` for the
  single-column create form. Mobile must not break (R-03 floor: no overflow, tap targets
  via labeled controls) but is not a design driver (PRD §2, PRODUCT Operating Context).
  *Dated correction 2026-10-08 (documentation-sync pass): the shell the 5xl width belongs to is no
  longer a Blade component. Slice B1 deleted `components/layout.blade.php`; the shipped shell is the
  Inertia `AppLayout.vue` (with `CareerLayout.vue` / `SetupLayout.vue` for the career surfaces).
  The width value stands — only the host it is named on is stale.*
- **Recommended:** retire the `max-w-6xl` line rather than keep a proposed token that
   no surface uses. Ratified widths, in one place: 5xl shell, 3xl form, lg narrow form.

> **Amended 2026-10-15 (Dashboard layout, owner-signed): a fourth shell width joins the ratified set — `max-w-7xl` — gated by a preference and an env flag.**
>
> The three widths below remain the defaults. `max-w-7xl` (1280px) is added as a **user-selectable** wider shell for the Dashboard only, activated by `dashboard_layout = 'wide'` **and** `DASHBOARD_WIDE_BENTO_ENABLED=true`. Absent either condition, the Dashboard falls back to `max-w-5xl`.
>
> The reason: the Dashboard's bento grid carries five regions; at 1920+ the 5xl shell leaves a disproportionate right margin. The wider shell is a display optimisation for wide monitors, not a change to the shell's default or its mobile behaviour. Below 1280px the width collapses to the same breakpoints the current bento uses.
>
> Enforcement: `PreferenceControllerTest` pins the flag → preference → render chain; the Dashboard's browser spec asserts 5xl at flag=false, 7xl at flag=true. The wide shell does **not** appear as a default in this bullet's opening sentence; it appears as a conditional fourth option.
>
> **Amended 2026-10-15 (wide-screen measure, owner instruction): the two Dashboard shell widths above move, and the wide one moves again.** The text above stands as written on the day it was signed; this supersedes its numbers.
>
> Bento's shell default is now `max-w-6xl` (1152px) rather than `max-w-5xl` (1024px), and the user-selectable wide shell is 1536px rather than 1280px. Focused is unchanged: its own `max-w-3xl` grid is what makes it narrow, and the shell around it stays at the ratified 5xl. Because the measure lives on `main` in `AppLayout.vue`, the 6xl default reaches every screen that layout renders, not only the Dashboard; the 1536px step stays Dashboard-only, since it needs the `dashboard` prop the other screens do not carry.
>
> The wide shell is carried by a new token, `--container-shell-wide: 96rem` in `resources/css/app.css`, because Tailwind v4's container scale stops at `--container-7xl` (1280px) and this section's own rule forbids an arbitrary value. `max-w-screen-2xl` is not available in v4 at all: it compiles to no CSS, which would leave `main` uncapped and the page edge-to-edge.
>
> Two corrections to the bullets above, from the shipped code: the stored value is `dashboard_layout = 'wide_bento'`, not `'wide'`; and the Dashboard's grid no longer carries a page-level `max-w-*`, because a cap on the grid re-caps the widened shell back to its own value.
>
> Enforcement: `dashboard.spec.ts` asserts the shell class and measures `#main`'s bounding box at a 1920 viewport in three bands (bento ~1152, wide ~1536, focused grid ~768 with `#main` at 1024). Bands, not `>=` floors, so a cap that fails to compile and runs uncapped to the full 1,664px column fails the spec.
>
> **Amended 2026-10-15 (vocabulary rename and vertical fill): the sentence above about `'wide_bento'` is superseded, and it flipped back.** The stored values are now `compact` / `standard` / `wide`, with `resources/js/composables/useLayout.ts` mapping the legacy `focused` / `bento` / `wide_bento` in one place, so the original `'wide'` in this block's first paragraph is the current truth again. Compact now carries its own shell cap (`max-w-3xl` on `main`, 768px), which is why the enforcement line's `#main at 1024` no longer describes it. Vertically, the Dashboard grid carries `min-h-full`: `main` already stretches to the viewport, and a grid's default `align-content: stretch` gives the leftover to both auto rows, so the regions end at the shell's content box instead of mid-screen. Measured at 1920 × 1080 the column `main` offers is 950px (viewport less the 82px banner and `main`'s own 48px padding) and the grid fills all 950. A `>= 1000` fill floor is therefore unreachable on this shell without `h-screen`, and the spec measures the fill against the column instead.
>
> **Amended 2026-10-15 (same day, vertical fill withdrawn): the fill above is reverted and it was the wrong move.** `min-h-full` stretched every region to the shell's height, so each card became a border around its own content with 200-250px of empty space below it. A bordered box that is mostly empty reads as a broken panel; a page with a bottom margin reads as a finished page, so the margin is the lesser defect. The grid is now `items-start` with `gap-6`: every region keeps its own content height, no card carries more than 6px of internal void, and the shorter cards in a row no longer inflate to their tallest sibling. Standard and wide end at 577px and 541px of the 950px column. Filling the rest with content rather than boxes was measured and does not work at this density: the career stat cells are 70px and the Data Status KPI tiles 106px, so the largest available increase returns about 24px of a 373px gap. Closing that gap needs regions this screen does not have, which is a content decision and not a layout one.
>
> **Erratum 2026-10-16 (owner ruling).** The Dashboard-only scope of the 1536px wide step, ruled in the third amendment above, is superseded. Every screen renders the composition its configured mode names: **standard** renders the bento composition at the 1152px shell; **wide** renders the wide-bento composition at the 1536px shell; **compact** renders the focused composition at the 768px reading measure. The legacy `wide_bento` stored value remains valid and maps to `wide`. The sentence above stands as written on the day it was signed; this replaces its scope, not its record.
- **768px is the supported minimum (amended 2026-09-29, KI-25), and the floor above
  is narrower than it read.** "No overflow" was measured and is false below 768px for
  exactly two surfaces: the race calendar and the turn log are wide tables whose content
  is 476px at the narrowest viewport tested. Neither is squeezed to fit and neither is
  hidden — both scroll horizontally inside a focusable region (`overflow-x-auto` with
  `role="region"`, `tabindex="0"` and an `aria-label`), so the clipped columns are
  reachable by arrow keys and not by trackpad alone. Below 768px that is the contract for
  these two regions: usable and scrolling, deliberately not reflowed. Everything else on
  those screens still reflows as before.
- **Status of the line above (2026-09-29, R85):** the 768px minimum is a **proposal, not a ratified
  contract**, and it rests on an attribute read rather than a browser measurement. It was written on the
  strength of closing KI-25; KI-25 is re-opened, and the measurement that would justify the number —
  arrow-key traversal, the document `scrollWidth` after scoping, the other columns and regions — has not
  been taken. It also contradicts `docs/research-scratch/DESIGN-CORPUS.md` section "CONSTRAINTS.md" D-40's standing sentence that no
  mobile-first compromise is accepted in exchange for desktop density; that reconciliation is a ruling
  (R82) and is deliberately **not** made here. Read this bullet as held, not landed.
- Scale: Tailwind default 0.25rem increments, no arbitrary values
  (tailwindcss-development rule). Table rows `py-1.5 px-3`; forms
  `space-y-3`; cards `p-4`; section gaps `mt-8`.
- Structure per surface: one h1, one primary action per screen, filters as a
  single inline form row, pagination under tables.
- Radius `rounded-md` consistently; borders `1px --color-rule`.
  **Amended 2026-10-14 (Track 2-A, owner-signed): radius is a declared scale, not one value.**
  `app.css`'s `@theme static` carries `--radius-sm: 6px`, `--radius-md: 10px`, `--radius-lg: 14px`,
  `--radius-xl: 16px` and `--radius-pill: 999px`. Cards take `rounded-md` or `rounded-lg`, dialogs
  `rounded-xl`, pills and chips `rounded-pill`. Borders stay `1px --color-rule`; the sentence above
  stands as the record of what was ruled before this amendment. One exception is deliberate:
  `turn-chip` is pinned to `--radius-sm`, because its 6px corner is measured from client frame
  `194819` and a scale amendment must not move a measured motif.
- Shadows: none. Separation comes from the rule edge and the raised/sunken step
   (research doc §3.7 consequence 2).

> **Amended 2026-10-15 (Track 2-B, owner-signed): elevation is permitted for overlays only, and the mechanism is `drop-shadow`, not `box-shadow`.**
>
> The line above is preserved as the record of the flat era. What changes: a single elevation tier exists for **overlays** — modal dialogs, floating panels, the recommendation card, and dropdown menus — and nowhere else. Cards, tables, list rows, and form fields keep the flat contract; separation on those surfaces still comes from the rule edge and the raised/sunken step.
>
> The mechanism is `filter: drop-shadow()`, not `box-shadow`. The precedent is the official properties' own CSS, measured in the research corpus's §6 web study (`docs/research-scratch/DESIGN-CORPUS.md:4104-4116`): the site carries **zero** `box-shadow` and **zero** `linear-gradient`/`radial-gradient`, and all depth comes from `drop-shadow`. A `box-shadow` implementation would be a house invention; a `drop-shadow` implementation matches the source.
>
> One token is declared: `--shadow-overlay` in `app.css`'s `@theme static` block. The value is `0 4px 12px rgb(0 0 0 / 0.18)` in the light theme and `0 6px 16px rgb(0 0 0 / 0.32)` in the dark theme — the only pair this amendment adds. The token is `static` (not pruned), and G-18's pair list gains one row: `scrim-overlay on page` (non-text, ≥ 1.2:1).
>
> **What this does not do:** it does not give cards elevation, it does not add a hover-lift, and it does not resurrect the "soft drop shadows" that §1.4 banned. The ban was about *marketing* shadow — a decorative glow that costs reading speed and buys nothing. An overlay shadow is functional: it says "this surface is above the page, and dismissing it returns you to the page behind." Two surfaces, no more.
- **Amended 2026-09-27: three franchise motifs are material, not elevation, and are
  allowed.** An earlier reading of this section treated them as generic decoration and
  banned them along with drop shadows. That was wrong on the evidence: each is measured
  from a specific client frame and each carries meaning rather than gloss. They are
  implemented as named `@utility` rules in `app.css`, not as arbitrary values.

  | Motif | Spec | Where | Why it is not decoration |
  | --- | --- | --- | --- |
  | Enamel sheen | research §6.1 | primary action button only | The client's buttons are glossy enamel, and the sheen marks the one confirm control per screen. Hard-edged single split at about 34%, never a feathered ramp (research D-112). |
  | Argyle lattice bleed | research §6.3 | capsule headers | The client's most repeated element, measured across frames `234521`, `230755`, `232345`. It identifies a header as chrome rather than as data. |
  | Torn-page turn chip | research §6.6 | the Turn widget in the resource strip | Frame `194819`. Tab strip plus two punch holes. It is the run's timeline anchor, and in a run list it is the row's identity, because turn depth is the first thing a Trainer reads. |

  Two limits survive the amendment. A capsule always carries a word, so its fill stays on
  the accessible chrome step and never the client's bright lime, where white measures
  1.99:1 (research §6.3, D-3). And none of the three is a shadow: the rule above is
  untouched.

  *Dated exception 2026-11-10 (Scenario detail only).* The **Career Scenario detail** page
  (`SCR-CAR-029`, `/training-runs/{run}/scenario`) heads its cards with the plain `h2` the
  other twenty-one career pages use, and prints no `CapsuleHeader` anywhere. Owner ruling
  **W.1 = C** (section `## 2026-11-10-scenario-detail-remodel.md` of
  `docs/research-scratch/PROCESS-PLANS.md`, "Addendum — 2026-11-10",
  §A.4) applied page-wide, on the target drawing
  `docs/design-research/scenario-detail-hfw-2026-11-09/scenario-detail-hfw.html`, which renders
  fourteen `h2` and zero capsule elements. The reason is measured rather than aesthetic: the
  design-language survey (section `## scenario-detail-design-language-survey-2026-11-09.md` of
  `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, §2–§3) found the capsule this page's single divergence from the app's majority — one call
  site, zero other pages — so the page adopts the majority and the motif keeps its remaining
  use elsewhere. This does not amend the argyle row above: the motif stays sanctioned, its
  tokens and `CapsuleHeader.vue` are unchanged, and no other page moves. A scenario panel that
  draws on another host keeps whatever chrome that host's page uses.

### 2.4 Character accents (OD-CAS)

**2026-12-03 source amendment.** Ten backend-owned identifiers compose with Azure Daybreak (`light`)
and Midnight Circuit (`dark`). Dreamer's Dawn and retained EVA-01 are standalone: they do not apply
an overlay, and the requested accent remains stored. The normal theme picker has four choices;
EVA-01 is shown only for an existing legacy selection.

Each CSS overlay changes exactly `--color-brand-accent`, `--color-brand-accent-ink`,
`--color-primary-action` and `--color-on-primary-action`. The 102 existing colour names and 19 `useRole`
mappings are unchanged. All other ordinary base roles retain their values. Light selectors explicitly
match an absent or `light` theme attribute; neither standalone base can match them accidentally.

The first three characters retain their exact frozen pilot values. For the seven additions, the
original design fills alone were insufficient functional evidence: all seven dark white labels and
all seven light accent text values failed the applicable text pairs. Functional ink/action values are
qualified below. Small fill adjustments to Tokai Teio, Mayano Top Gun, Haru Urara and Agnes Tachyon
also make the decorative brand stripe exceed 1.2:1 without changing brand chrome. Silence Suzuka,
Mejiro McQueen, Symboli Rudolf and Agnes Tachyon have darker primary fills to retain hover contrast.

Ratios below are **source calculations**, using WCAG relative luminance and sRGB alpha compositing.
Hover is the 90% primary fill over each of `page`, `panel`, `raised`, `sunken` and `brand-accent-soft`.
Ink is the minimum accent-text ratio over those same surfaces; boundary is the conservative minimum
solid/hover fill distinction. Bordered BaseButton controls retain an opaque primary border during
hover; unbordered primary consumers also exist. Runtime applicability and visual acceptance remain
owed. All twenty rows pass the recorded 4.5:1 normal/hover/text and 3:1 boundary checks.

| Base | Character | Accent fill | Accent ink | Action fill | Action ink | Normal | Min hover | Min text | Min boundary | Disposition |
|---|---|---|---|---|---|---:|---:|---:|---:|---|
| light | `special-week` | `#9C287E` | `#8C2471` | `#9C287E` | `#FFFFFF` | 6.96 | 5.72 | 4.80 | 3.70 | Frozen stripe exception |
| light | `rice-shower` | `#384A86` | `#384A86` | `#384A86` | `#FFFFFF` | 8.43 | 6.45 | 5.02 | 4.16 | Static pairs pass |
| light | `gold-ship` | `#AB2340` | `#9A203A` | `#AB2340` | `#FFFFFF` | 6.89 | 5.77 | 4.74 | 3.74 | Frozen stripe exception |
| light | `silence-suzuka` | `#087A46` | `#065F37` | `#087342` | `#FFFFFF` | 5.93 | 4.84 | 4.64 | 3.10 | Static pairs pass |
| light | `tokai-teio` | `#366CB1` | `#1F5294` | `#245EAA` | `#FFFFFF` | 6.45 | 5.17 | 4.65 | 3.31 | Static pairs pass |
| light | `mejiro-mcqueen` | `#00787F` | `#005C62` | `#006F75` | `#FFFFFF` | 5.95 | 4.86 | 4.62 | 3.10 | Static pairs pass |
| light | `symboli-rudolf` | `#1C7763` | `#165D4D` | `#1A6F5D` | `#FFFFFF` | 6.04 | 4.88 | 4.62 | 3.13 | Static pairs pass |
| light | `mayano-top-gun` | `#AB5120` | `#8A3A0F` | `#A64612` | `#FFFFFF` | 5.99 | 4.92 | 4.65 | 3.20 | Static pairs pass |
| light | `haru-urara` | `#B44366` | `#922C4C` | `#AE345A` | `#FFFFFF` | 6.11 | 5.08 | 4.66 | 3.29 | Static pairs pass |
| light | `agnes-tachyon` | `#1A777B` | `#115A5E` | `#156E73` | `#FFFFFF` | 5.98 | 4.84 | 4.73 | 3.10 | Static pairs pass |
| dark | `special-week` | `#EE6DCB` | `#EE6DCB` | `#EE6DCB` | `#050A1B` | 7.21 | 5.95 | 4.68 | 4.05 | Static pairs pass |
| dark | `rice-shower` | `#A6B6F5` | `#A6B6F5` | `#A6B6F5` | `#050A1B` | 9.98 | 8.15 | 6.47 | 5.55 | Static pairs pass |
| dark | `gold-ship` | `#FF8098` | `#FF8098` | `#FF8098` | `#050A1B` | 8.25 | 6.77 | 5.35 | 4.59 | Static pairs pass |
| dark | `silence-suzuka` | `#29BD70` | `#29BD70` | `#29BD70` | `#050A1B` | 8.08 | 6.64 | 5.24 | 4.53 | Static pairs pass |
| dark | `tokai-teio` | `#79AFFF` | `#79AFFF` | `#79AFFF` | `#050A1B` | 8.81 | 7.23 | 5.72 | 4.94 | Static pairs pass |
| dark | `mejiro-mcqueen` | `#44D7DE` | `#44D7DE` | `#44D7DE` | `#050A1B` | 11.28 | 9.17 | 7.32 | 6.24 | Static pairs pass |
| dark | `symboli-rudolf` | `#66D5B7` | `#66D5B7` | `#66D5B7` | `#050A1B` | 11.04 | 8.98 | 7.16 | 6.11 | Static pairs pass |
| dark | `mayano-top-gun` | `#FFAC72` | `#FFAC72` | `#FFAC72` | `#050A1B` | 10.69 | 8.70 | 6.94 | 5.88 | Static pairs pass |
| dark | `haru-urara` | `#FA7395` | `#FA7395` | `#FA7395` | `#050A1B` | 7.46 | 6.14 | 4.84 | 4.17 | Static pairs pass |
| dark | `agnes-tachyon` | `#61D8DC` | `#61D8DC` | `#61D8DC` | `#050A1B` | 11.60 | 9.43 | 7.53 | 6.41 | Static pairs pass |

The project decorative stripe target is 1.2:1. Frozen light Special Week and Gold Ship measure
1.066:1 and 1.056:1 against the unchanged brand chrome. Those values are preserved because the brief
explicitly freezes the pilot; this is a documented contract conflict, not a passing result. All seven
new characters pass this additional stripe check. No accent retains both original palettes: text and
hover-label pairs pass; the unchanged dark default has eight conservative fill/boundary diagnostics
below 3:1 across the tested surfaces (minimum 1.962:1). Rendered consumer applicability and any change
to the protected base/pilot require a separate disposition. The verifier exits nonzero while these ten
diagnostics remain; no threshold or test is weakened.

#### Dreamer's Dawn source candidate

`html[data-theme='dreamers-dawn']` explicitly defines all 102 existing colour roles. Its plum page
`#251832`, panel `#30203A`, raised surface `#3B2A4A`, rose primary `#EE6DCB`, lavender `#B583E4`,
gold focus `#D4AF55` and main ink `#FFF4FC` retain the supplied direction. Brand chrome `#4F315D`
separates the header from its accent stripe; on-chrome and gameplay roles are complete rather than
silently inherited from the light palette.

The supplied `docs/design-research/bg-dawn_uma_specialweek.png` is copied byte-for-byte to
`resources/img/backdrop-dreamers-dawn.png`. Verified PNG/RGBA: 1672 × 941, 2,832,040 bytes,
SHA-256 `021f2ebbd9bc85f5f9fbd2e69d9d93261752b03b0e240c959dff355a928ae56a`. Its external generator
provenance remains owner-reported; no generation receipt is present. A uniform 92% `#251832` CSS
scrim bounds the candidate backdrop. All 1,573,352 decoded pixels were evaluated: minimum body text
12.445:1, muted text 4.656:1, accent text 4.880:1, rule 4.656:1 and focus ring 6.390:1. The image is
registered in this source candidate only; production adoption and rendered review are pending.

Static Dawn coverage: the existing 49 G-18 pairs plus 30 control, 9 grade, 5 mood, 5 stat-ink and
7 backdrop checks all pass. Existing day/night/EVA artwork and its verification script are preserved.
The backdrop keeps cover sizing, top-centre positioning, no tiling and viewport attachment. Print
and forced colours remove decorative backgrounds; forced colours give primary shared buttons a
double border so they remain distinguishable from secondary buttons at rest. Existing reduced-motion
rules remain active. Error documents keep their existing base-only scope; 500 remains database-free.

Reproduce numerical evidence with `python tools/verify-appearance.py --output <private-report.json>`.
This does not launch the application. See [2026-12-03 source repair handoff](docs/sitrep/2026-12-03-appearance-source-repair.md) for the exact scope, dependency limitations and
remaining runtime/independent-acceptance gates. Historical dated rulings elsewhere in this document are preserved.

## 3. Component inventory (Vue, and the surviving Blade)

The shell is `resources/js/layouts/AppLayout.vue` (sidebar + mobile bottom nav + skip link,
`ADR-0020` §1). The Blade shell this section used to name — `resources/views/components/layout.blade.php`
— was deleted in slice B1, along with `resources/views/components/` itself: the ports A1–A4 retired the
views that consumed those components, and B1 removed the remainder (`app-button`, `capsule-header`,
`deck-editor`, `energy-gauge`, `grade-badge`, `grade-point-meter`, `guided-step`, `race-calendar`,
`resource-strip`, `run-header`). `resources/views/` now holds `app.blade.php` (the Inertia root) and
`errors/{404,419,500}.blade.php` (which render themselves and are composed by `AppServiceProvider` in
place of the shell).

**Existing:** 0 Blade components, 30+ Vue single-file components under `resources/js/components/` and
`resources/js/pages/**`, 9 browser specs under `tests/browser/`. `resources/views/components/` is an
empty directory; `grep -rn "<img" resources/views` is zero, because the `<img>` elements now come from
`.vue` files. The ported pages are `Dashboard.vue`, `Catalog/{Index,Show}.vue`, `Review/Index.vue`,
`Preferences/Edit.vue`, `Skills/{Index,Show}.vue`, `SupportCards/{Index,Show}.vue`,
`Runs/{Index,Create,Show,Import}.vue`, `Legacy/{Index,Builder,Compare}.vue`, `Support/Builder.vue`, and
the `Career/*` set (`ScenarioSelect`, `TraineeSelect`, `TraineeProfile`, `BuildTarget`, `Cockpit`,
`TrainingDetail`, `RaceDecision`, `EventDecision`, `InheritanceEvent`, `SkillsPlanner`, `Timeline`,
`Result`, `Preflight`, `SaveVeteran`), with `Veterans/{Index,Show,Compare}.vue` and `Database/Database.vue`.

Of the Vue tree, 2 have no call site at all, and `EnergyGauge` is reachable only through
one of those 2. All of them are token-only — the skeleton-palette migration is finished,
so no row below is blocked on it. `design-preview` is removed from the tree and struck.

Two columns carry the audit's findings. **Reachable** is measured by call site, not by
intent. **Loading** is uniformly `gap`: the app is server-rendered end to end, so C-7's
loading state has no surface to live on, and the "fetch in flight" affordance §7 defers
is the only thing that would ever create one. That is a deliberate absence, not an
oversight, and it is cheaper than the indicator would be.

**This table is the Blade-era surface map, kept for reference and mostly superseded by the ports.** The
surfaces it lists are now Vue pages or components; the Reachable column reflects the 2026-10-04 read and
has not been re-measured against the Vue tree. `run-header`, `deck-editor` and `energy-gauge` no longer
exist. `capsule-header` and `grade-badge` are still mounted in Blade, but the ports reimplement both in
Vue, so the "adopted since this section was written" paragraph below is now a claim about a pair of
components whose only remaining consumer is the run record screen (`runs/show.blade.php`), which A4b
replaced with `Runs/Show.vue` and B1 deleted. The two art-slot rows (`character-portrait`, `support-thumb`)
were deleted the same day they were added and replaced by `ArtworkSlot.vue`; see §4.7.

| Component                    | Route                                         | Purpose                                                                              | Empty                                      | Error                                                                     | Reachable   |
| ---------------------------- | --------------------------------------------- | ------------------------------------------------------------------------------------ | ------------------------------------------ | ------------------------------------------------------------------------- | ----------- |
| Catalog filter form          | `catalog.index`                               | status + search + unconfirmed opt-in                                                 | n/a                                        | n/a                                                                       | yes         |
| Catalog roster rows          | `catalog.index`                               | trainee header + her costume forms                                                   | dashed panel naming the remedy             | 404 page                                                                  | yes         |
| Catalog detail `dl`          | `catalog.show`                                | identity, profile fields, dates                                                      | "unpublished" wording                      | 404 page                                                                  | yes         |
| Trainee artwork slot         | `catalog.index`, `catalog.show`               | `ArtworkSlot`: a mirrored portrait streamed from `artwork.show`, geometry per §4.7   | renders nothing; the row stays text-only   | the stream route 404s if the file goes missing between page and request   | yes         |
| Support-card artwork slot    | `support-cards.index`, `support-cards.show`   | `ArtworkSlot`: a mirrored thumbnail, same stream and rules                           | renders nothing; the row stays text-only   | the stream route 404s                                                     | yes         |
| Costume form tabs            | `catalog.show`                                | one panel per form, CSS/native-radio tabs                                            | single form draws no strip                 | 404 page                                                                  | yes         |
| Aptitude grid                | `catalog.show`                                | 10 letters, letter **and** word (D-12)                                               | "unpublished", never half a grid           | 404 page                                                                  | yes         |
| Aliases / provenance lists   | `catalog.show`                                | aliases, source URL + fetched stamp in `display_timezone`                            | "No aliases yet"                           | 404 page                                                                  | yes         |
| Run rows                     | `runs.index`                                  | trainee, scenario, status, date (mono)                                               | dashed panel, "No runs yet"                | n/a                                                                       | yes         |
| Run create form              | `runs.create`                                 | trainee combobox, scenario, status, legacy slots, notes                              | n/a                                        | `@error` per field                                                        | yes         |
| Turn table                   | `runs.show`                                   | five stats + SP + condition, tabular numerals                                        | "No turns logged yet"                      | gap                                                                       | yes         |
| Guided step                  | `runs.show`                                   | discipline pick, preview, confirm                                                    | n/a                                        | one error list for field + request errors                                 | yes         |
| Stat band                    | `runs.show`                                   | grade badges, values, cap markers                                                    | "No turns"                                 | gap                                                                       | yes         |
| Resource strip               | `runs.show`                                   | turn, energy, fans, scenario widgets                                                 | n/a                                        | gap                                                                       | yes         |
| Race calendar                | `runs.show`                                   | scenario timeline, gates, goal pennants                                              | n/a                                        | gap                                                                       | yes         |
| Grade point meter            | `runs.show`                                   | Trackblazer objectives, progress                                                     | n/a                                        | gap                                                                       | yes         |
| Race panel / fatigue chip    | `runs.show`                                   | race entry + declared fatigue                                                        | n/a                                        | `@error`                                                                  | yes         |
| Shop panel                   | `runs.show`                                   | purchase form + rotation countdown                                                   | n/a                                        | `@error`                                                                  | yes         |
| Deck panel                   | `runs.show`                                   | equip one open picker, closed rows post hidden inputs                                | n/a                                        | `@error` per row                                                          | yes         |
| Team panels                  | `runs.show`                                   | team race, rank gauge, spirit burst roster, epithet checklist                        | varies                                     | `@error`                                                                  | yes         |
| Skill state groups           | `runs.show`                                   | Suggested / Acquired / Skipped lists                                                 | "None." per group                          | n/a                                                                       | yes         |
| Skill rows form              | `runs.show`                                   | per-row skill id, status, turn acquired                                              | n/a                                        | `@error` per field                                                        | yes         |
| Hand-correction form         | `runs.show`                                   | `<details>` escape hatch, every field at once                                        | n/a                                        | `$errors` list                                                            | yes         |
| Delete run                   | `runs.show`                                   | `<details>` disclosure wrapping the destructive POST                                 | n/a                                        | n/a                                                                       | yes         |
| Export links                 | `runs.show`                                   | csv / json download                                                                  | n/a                                        | gap                                                                       | yes         |
| Skill filter form            | `skills.index`                                | search, type, unique-only, all `h-11`                                                | invitation shown only with no query        | `@error('type')`                                                          | yes         |
| Skill rows                   | `skills.index`                                | name, name_ja, Unique mark, type, SP cost                                            | two distinct no-data states                | n/a                                                                       | yes         |
| Candidate cards              | `review.index`                                | proposed name, tier, source, suggestion                                              | "Nothing pending" + command                | stacked `role="alert"` list                                               | yes         |
| Resolve form                 | `review.index`                                | confirm / alias / reject per candidate                                               | n/a                                        | same stacked list                                                         | yes         |
| Pagination                   | all index routes                              | two responsive blocks, token-only                                                    | n/a                                        | n/a                                                                       | yes         |
| 404                          | error page                                    | branded recovery, named routes out                                                   | n/a                                        | n/a                                                                       | yes         |

**Closed 2026-10-05.** The three components this block named (`deck-editor`, `energy-gauge`,
`run-header`) are gone: A4b retired the run page's Blade, and B1 deleted the zero-consumer remainder.
The two energy representations this block flagged as a defect (`run-header`→`energy-gauge` against
`resource-strip`/`guided-step`) are now one, because the Vue tree ships `EnergyGauge.vue` and the
other two Blade components no longer exist. The unreachable-component question is closed by deletion,
not by adoption, and the reasoning is preserved here because a future author who reads §3 in an older
commit needs to know which of the two answers landed.

**Blade-era note (superseded by the ports):** `capsule-header` and `grade-badge` had call
sites that re-implemented them: eight panels hand-copied the lattice-bleed capsule div and
`stat-band` carried its own copy of the nine grade fills beside its own badge span. Both are
mounted now, so the franchise motif §2.3 rules material reaches the surfaces it was ruled for
and the grade letters §2.1 routes through `ink-strong` have one implementation instead of two.
`DesignTokensTest` (tokens) and `BrowserSpecClassAssertionsTest` (shipped class contract) fail if either visual is defined a second time.

**Blade-era note (superseded by the ports):** for each of the three, either adopt the component at its call site or
delete it. A component that exists only as an unimplemented decision is the cheapest
thing in the tree to keep and the most expensive to leave, because a future author will
read it as the pattern.

### 3.x Parity classification (2026-10-22)

§3 remains the durable component inventory. The per-component parity classification is derived
and lives at `primitive-reconciliation.md §7`; it is revised whenever either side moves, so
where the two disagree, §3 is the inventory and §7 is the classification — a disagreement
signals that §7 must be re-derived, not that §3 must be rewritten.


### 3.x Parity classification (2026-10-23)

§3 remains the durable component inventory. The per-component parity
classification is derived and lives at `primitive-reconciliation.md §7`
(§7.1 selector axis, §7.2 component axis); it is revised whenever either
side moves, so where the two disagree, §3 is the inventory and §7 is the
classification — a disagreement signals that §7 must be re-derived, not
that §3 must be rewritten.

## 4. Surface specifications

### 4.1 Catalog index `/umamusume` (first surface, owner priority)

**Existing, and it is not what this section used to describe.** The old contract ruled
"table, not card grid" with columns for name, `name_ja`, release badge, aliases count and
last-fetched date. The shipped page is a **two-level roster tree**: one card per trainee
(`<li>` with a bordered `bg-raised` surface) whose header carries her name, her `name_ja`,
her max rarity chip, her form count and her release status, and whose body is a
`divide-y` list of her costume forms, each with title, rarity chip, debut marker,
confirmation warning and Global release date.

Why the tree and not the table is the right call, recorded because the old ruling got
this backwards: search matches **forms and aliases**, not only trainee names, so a table
keyed on the trainee row would hide the row a search actually matched. The tree keeps the
match visible at the level it occurred.

- Filter row: one `GET` form, one inline row, all controls `h-11` — search, release
  status, an unconfirmed-cards opt-in checkbox, submit. It is a reload, not live typing,
  and the view says so in its own comment rather than implying otherwise.
- The trainee badge reads max rarity over the cards the filter let through, so hiding an
  unconfirmed card moves the badge with it. Absence is worded ("no forms recorded"),
  never a bare `0`, because `0` reads as a count.
- Empty state names the remedy (seed or `uma:fetch`) in a dashed panel, already shipped.
- Loading: static server render; the fetch-in-flight indicator belongs to the
  refresh affordance gap (§7), not to this page's initial paint.

### 4.2 Catalog detail `/umamusume/{slug}`

~~Definition list: status, JP/Global debut, Trainer-edited flag.~~
~~Provenance list is visible by default: URL, source key, fetched timestamp rendered in
`config('uma.display_timezone')` (PRODUCT principle 2).~~
~~JapanOnly renders the amber notice; dateless rows show "Unknown", never a sentinel (CLAUDE.md data
rules).~~

**Withdrawn 2026-09-29, and the page is not at fault.** `catalog/show.blade.php` implements all three
lines faithfully. The specification under-designed the surface: it names three items for a page a Trainer
opens to decide *which trainee to run*, and it converted the storage rule — "no sentinel
**dates** for 'unreleased' (use nullable date + `release_status`)" — into display copy, which is where the
word "Unknown" on this page comes from. No other surface in the tool uses it. Its "amber notice" is
likewise unimplementable: the token set has no caution chrome and `pick` measures 1.60:1 on the raised
surface, so the notice is copy over `ink-faint` (3.26:1 light / 4.21:1 dark) as the view's own comment at
`:33-38` records.

**Erratum 2026-10-20.** The sentence above read `CLAUDE.md:23`'s storage rule. That is where the rule
was written on 2026-09-29; it now sits in `ARCHITECTURE.md` §3, and `CLAUDE.md` has not held a storage
rule since `228011e` (2026-10-04).

**Ported 2026-10-05.** `SCR-CAT-002` now renders through `resources/js/pages/Catalog/Show.vue`; the
`catalog/show.blade.php` view and its `form-detail` partial are deleted. The withdrawal above stands as
written for the 2.0.0 view it describes, and the eight-section workspace below is the ported page's shape.

**The trainee page is a workspace for that trainee.** Eight sections, in this order:

1. **Identity** — name, Japanese name, release status, JP debut, Global debut, Trainer-edited flag.
2. **Aptitudes** — Track (Turf, Dirt), Distance (Sprint, Mile, Medium, Long), Style (Front Runner, Pace
   Chaser, Late Surger, End Closer), in `ADR-0004`'s element order, each cell letter **and** word (D-12).
3. **Skills** — Her innate · Her unique · Her awakening ladder.
4. **Costume forms** — bracketed title, rarity, debut marker, Global release date.
5. **Goal races** — turn, race, tier, distance, required placement, in goal order.
6. **Her runs** — her run rows and the page's **primary action**, "New run for <name>".
7. **Aliases.**
8. **Provenance** — URL, source key, fetched timestamp in `config('uma.display_timezone')`
   (PRODUCT principle 2). Last, and quiet: it leads the page only when it is the page's content.

**Absence has exactly two forms on this page.** A value the record does not carry renders as `N/A` with a
`title` naming the kind of absence, per the reasoning already written into
`resources/views/components/resource-strip.blade.php` — never `Unknown`, never a dash, never zero. A
*Dated correction 2026-10-08 (documentation-sync pass): the Blade file this reasoning was "already
written into" was deleted in slice B1; the landed owner of the same reasoning is
`resources/js/components/ResourceStrip.vue` (and its `ResourceMeter` / `StatBand` companions). The
rule — an unrecorded value renders `N/A` with a `title`, never `Unknown`, never a dash, never zero —
is unchanged.*
section the record cannot yet supply keeps its heading and says **"not yet recorded"**, which is the
pattern every run-screen panel already uses. The heading is the honest part: a missing section states "she
has none" where a heading with an empty body states "this tool has not recorded it", and on sections 3, 4
and 5 the second sentence is the true one today.

*Dated correction 2026-10-17 (design-contract pass, plan slice 0.1, owner instruction of the same day):
the `title` that carries the reason here is no longer the channel. §5's reachable-reason rule supersedes
it: a `title` is reachable with a mouse and by nothing else, so the reason now renders through
`AbsenceValue`'s disclosure or as visible prose beside the marker. This paragraph stands as the record of
the shipped idiom, and §5's 2026-10-17 amendment carries the migration inventory.*

**A cell reading *absent* is a hard requirement, not an option** (D-220's rule, applied to a trainee
rather than to a scenario). **The reason:** the page has existed since Phase 1 and its specification has
never been revisited, so it under-specifies the one surface every other trainee-facing decision starts
from. Sections 3-5 have no stored data on this ref; the sections are not blocked on it, and neither is the
disclosure wording. Filed as KI-35.

### 4.3 Runs index and create `/training-runs`

- Index: compact run rows (Umamusume, scenario, status, created date).
- Create: single-column form, `max-w-lg`; selects over free text where an
  enum exists.
- Ancestor selection, when it ships, is **Legacy Select**: a pre-run step only
  (never reachable from a turn, D-260), labeled Legacy/Ancestor in copy while
  the schema keeps `inheritance_parent_*` identifiers (D-267). Its full
  six-slot client state is not persistable in today's two FK columns; the
  screen must not imply it is until a schema proposal lands (D-268).

### 4.4 Run detail `/training-runs/{run}`

- Turn table: mono numerals, tabular-nums, newest turn last, stable row
  heights; no sparklines until a derived number is explainable from turns
  (CLAUDE.md planner rule 5).
- Stat bars (when added): render the 1200 halved-gains soft cap and the
  scenario ceiling as visually distinct markers with a disclosure line for
  untracked components (ADR-0002 UI requirement, research doc §6.21).
- Skill column grouped Suggested / Acquired / Skipped; the group label is the
  plan-vs-actual story (US-4).
- Export links in the header row, not hidden in menus.

### 4.5 Review queue `/review`

> **Dated note 2026-10-22 (UX audit F-06): "tier badge (Fuzzy/None) and source key always visible" holds,
> but the two halves are no longer carried by the same component.** A no-match row rendered a
> `StatusPill` reading "No match" *and* a `ProvenanceBadge` reading "Unknown" for one tier fact, which
> §5 (b)'s 2026-10-17 amendment forbids — `ProvenanceBadge` is the single owner of the state word. The
> badge keeps the "None" half and the pill keeps only the "Fuzzy match" half, so **every row still
> states its tier and its source key**, and the density claim stands. What changed is the number of
> labels, not the facts they carry. `review.spec.ts` asserts one state label per card and that the
> duplicate word is gone. The row above stands as written.

- Queue density: newest candidates first; tier badge (Fuzzy/None) and source
  key always visible; resolve controls inline per card (no detail page).
- Resolved rows leave the view (Pending filter); history is the row status,
  not a separate screen.

### 4.6 API (no visual surface)

`/api/v1/*` is read-only JSON; shapes and error envelope are fixed in
`ARCHITECTURE.md` §4. No design decisions belong here.

### 4.7 Sourced artwork slots (`ADR-0021`; mirror and slots built)

**Status: the mirror exists and so do slots, on the ported screens.** `uma:fetch-art` and its
`artwork/` directory are built (`ADR-0021`, 2026-10-05). The read half landed the same day:
`ArtworkAssetController` streams a mirrored file over the loopback route `artwork.show`,
`ArtworkMirror::url()` hands the pages that route and returns `null` for a miss, and
`resources/js/components/ArtworkSlot.vue` is the single owner of the slot contract.

**The slots live in Vue, not Blade, and that is the port's doing rather than a preference.**
`x-character-portrait` and `x-support-thumb` were built for the three Blade screens the artwork
work originally targeted, then deleted the same day: the A1 to A3 ports retired
`catalog/show.blade.php` and both support-card Blade views, and those components had no other call
site (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §5.1 step 8: delete at zero call sites). `ArtworkSlot.vue`
replaced them and is now used by all four slot-bearing screens. `grep -rn "<img" resources/views`
is zero again, and that is now the correct answer rather than a gap: the screens render `<img>` from
`.vue` files.

**Which screens carry a slot is still PRD OQ-6's remainder, and the shipped answer is partial.** The
slots are on the catalog index and detail, the support-card index and detail. They are **not** on the
run create screen: that screen's trainee picker is a native `<select>` whose `<option>` content model
is text, plus a client-rendered combobox listbox, so neither surface hosts a frame today. Skill rows
remain deferred because `skills` has no `icon` column (`ADR-0021` Verification).

**Which card supplies a trainee's portrait differs by screen, and that split is deliberate.** The
index row is identity, so it frames the debut form: the export derives `is_debut_form` by rule, and a
trainee who later gained an SSR costume is still the trainee she was at debut. The detail page is the
form in view, so it frames `activeCard`, which follows the costume tab and the `?form=` deep link. A
multi-form trainee therefore shows two different portraits across the two screens by design, and the
rarity badge on the index row keeps naming the top form on the same line as its debut portrait. Both
read `?? cards->first()` as their fallback, so a trainee whose rows carry no debut flag cannot make
the two screens disagree by accident. `tests/Feature/CatalogIndexPortraitTest.php` pins the split.

Every row that has no slot still renders text only: name, `name_ja`, rarity chip, counts. That
text-only rendering is what this section calls the fallback, and it is not a decorative gap waiting to
be filled — R-31 already rules that decoration costs reading speed and buys nothing, and §1's design
read is an analyst desk.

Which surfaces get a picture at all is **PRD OQ-6**, the owner's call, not this file's.
What this file owns is the behaviour once a surface is chosen, and five rules bind it:

- **Absence is a normal state, never an error state.** A file that was never mirrored, or
  that no longer exists upstream, renders the fallback. No broken frame, no grey box, no
  loader, no placeholder glyph. This is §4.2's absence discipline applied to an image
  rather than to a value: the mirror is partial by nature, and a broken visual would claim
  a   defect the tool does not have. `ArtworkSlot.vue` implements this by rendering nothing
  when the mirror misses: the guard wraps both of its branches rather than the `<img>`
  inside one, so an absent file leaves no frame and no anchor either.
- **The slot's geometry is decided once, at build time, and recorded here.** Either the box
  is reserved and a fallback paints inside it, or the element is omitted and the row
  reflows. Both are defensible; a per-page mixture is not, and neither is a size class that
  only exists in one view. **This section names the values, because the slots exist and
  leaving it silent would leave the rule unenforced.** No `width`/`height` attributes are
  emitted: the size class sets both edges, so the square is reserved before the file
  arrives and there is no layout shift for intrinsic dimensions to paper over. Recorded
  geometry, and where each is used:

  **A row reserves its cell; a detail header does not.** The choice above is per surface, and
  this is the record of it. `ArtworkSlot.vue`'s `reserve` prop renders an empty, transparent
  cell of the same size when the mirror holds no file, so a row's label keeps one x whether or
  not the bytes exist; nothing is painted, so the absence rule still forbids a grey box, a
  loader and a glyph, and the cell is `aria-hidden`. The two index screens set it. The two
  detail headers do not, because an invisible box above a heading is only a gap.

  The reason is measured, not stylistic. With the slot as a bare sibling of the label inside a
  `justify-between` row, three flex children centred the label: 89px from its own portrait, at
  a different x in every row (411 to 447 across eight), and the label jumped 137px between a
  mirrored and an unmirrored trainee. Grouping frame and label into one child and reserving the
  cell puts every label at one x and the frame 12px from its name. The support-card row needed
  the reserve alone; its label was already 8px from the frame.

  | Box | Surface | Click action | Source |
  | --- | --- | --- | --- |
  | `size-16` | trainee portrait on catalog detail; support thumb on support-card detail | no action | `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §45a |
  | `size-12` | trainee portrait on catalog index; support thumb on support-card index | navigates to detail | `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §45a |
  | `size-10` | trainee portrait on the catalog index's costume-form row | no action | `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §45a |

  The three values are pinned as a TypeScript union on `ArtworkSlot.vue`'s `size` prop
  rather than passed as free strings, so Tailwind's scanner — which reads raw source text —
  is guaranteed to see all three even though the binding is dynamic. `size-10` is the one
  class that appears in a single screen, which the rule above forbids. It is recorded here
  as a deliberate exception rather than left as an accident: the costume-form row is a
  denser row nested under a trainee header that already carries a `size-12` frame, so a
  second `size-12` beside it would dominate its own row header. Reconciling that row with
  the header is a layout decision, not a geometry one.
- **`src` is a local path.** §7's rule (no CDNs, all assets local, the catalog works with
  zero network) means hotlinking a third-party host in rendered HTML is out even though the
  host is reachable: the page would then depend on someone else's uptime to render, and the
  offline promise would be false on exactly the surfaces that have a picture. The route is
  id-addressed rather than path-addressed: `artwork.show` validates `kind` against the
  asset host's two declared paths and casts `id` to an integer, so a request naming a
  traversal cannot reach storage.
- **Alt text is inside the C-4 boundary** (§6 governs its vocabulary, so the alt is the client
  display name and nothing else). No invented descriptor either, because the tool cannot see
  inside the file it is describing. Where the same name is already printed beside the image,
  the image is decorative in that position and takes `alt=""`, so a screen reader does not
  read the name twice.
- **A decorative image and an unnamed link are different defects, and the two must be chosen
  separately.** WCAG 2.2 AA 4.1.2 needs every focusable control to have an accessible name, and
  §42's label-in-name clause needs a clickable slot's accessible name to contain the printed label
  verbatim. So "the name prints beside the image" (which argues for `alt=""`) does **not** imply
  "the link needs no name", and §45a's *no action* click action does **not** imply "render a link to
  the page you are already on". `ArtworkSlot.vue` therefore takes the two decisions as separate props:
  `alt` for the image, and `href` plus `linkLabel` for the link, with an absent `href` rendering a
  bare frame and no anchor at all. That is what lets the three no-action slots (catalog detail,
  support-card detail, and the catalog index rows whose own name link is already the destination)
  carry a decorative `alt=""` without leaving a nameless focus target behind, and it is why the
  unnamed self-link the deleted Blade components produced does not exist to fail 4.1.2.

## 5. Data display rules with open implementation gaps

- Validation bound: shipped code accepts stats 0..1200
  (`StoreTurnEntryRequest`); ADR-0002 (accepted) rules the bound 0..2000 and
  requires the UI to keep the 1200 soft cap and the scenario ceiling
  distinct. Until that lands, do not display any ceiling claim beyond what
  the form enforces.
- Timestamps: always `display_timezone`, always with zone suffix; date-only
  values never render a time (PRD US-7).
- **An absence states its reason where a keyboard and a screen reader can reach it.**
  `N/A` carrying only a `title` was the shipped idiom, and a `title` is reachable with a mouse and by
  nothing else, so the reason behind an absence — the half that tells a Trainer whether to go and enter a
  reading or to stop looking — was unavailable to everyone else. `components/AbsenceValue.vue` is the
  pattern: the marker is a native `<details>` whose summary carries the reason as its accessible name, so
  it is one statement in two media and opens for a sighted keyboard user with no script. A caller that
  already prints the reason as visible prose beside the marker keeps doing that and needs no component.
  `compact` is the dense-row form at 24px, WCAG 2.2 SC 2.5.8's floor, against the house 44px for a
  primary control (§12). Recorded 2026-10-08: the pattern is shipped and the migration is partial, with
  the migrated screens named in `SCREEN_SPEC.md` and the remaining ones counted there.
- **Three measured constraints on where the marker may sit.** Measured in Chromium the same day: the
  summary keeps its disclosure triangle only while its display stays `list-item`, so `inline-flex`,
  `block` and `inline-block` each compute a `disclosure-closed` marker and paint none of it, which leaves
  an absence that opens with no visible hint that it opens. The open reason is width-capped, because the
  marker box is shrink-to-fit: uncapped, one sentence measured 795px on a 1200px viewport and pushed the
  provenance badge beside it to x=824, away from the value it explains. Where a disclosure does carry a
  badge, the pair sits in a baseline-aligned row (`flex items-baseline`, marker `min-w-0 flex-1`, badge
  `shrink-0`), because an opened reason grows the marker's box and a badge in plain inline flow falls
  below the paragraph; measured at 1280px all three badge-bearing rows hold the badge on the marker's
  line, and the residual at three-column widths is a horizontal gap — the badge keeps the row's right
  edge rather than hugging the `N/A`, which is what line-one association costs without moving the reason
  outside the disclosure. And `<details>` is flow content,
  so it belongs in a field or cell container (`dd`, `div`, `td`, `li`) and not inline in a `<p>` or a
  `<span>`; an absence inside a sentence needs the sentence restructured into a row, which is a design
  change and not a migration.
- **Absences are worded by kind, and the component does not decide the kind.** "not recorded" is the
  Trainer's own gap, "no source" is the corpus's, and a held computation is the product's refusal; the
  caller owns its sentence and passes it through. This is deliberately not the unresolved provenance
  vocabulary question — that one is recorded in `PRODUCT.md` under "Open" and stays the owner's, and
  nothing here re-badges a figure.

> **Corrected 2026-10-22 (UX audit F-01, F-18): the pointers in the paragraph above are stale, and the
> unsound index it describes has moved and been guarded.** `ProvenanceBadge.vue` is now a 29-line
> compatibility alias: the canonical union lives in `resources/js/types.ts`, the three exception marks
> live in `ProvenanceMark.vue`, and the `BADGES[props.state]` index this paragraph names is
> `ProvenanceMark.vue:53`. That index was genuinely unsound in the way described — `defineProps`
> validates nothing at runtime, so an out-of-vocabulary `state` produced `undefined` and the template
> threw on `mark.glyph`, taking the whole Database page with it. It now carries `?? null` and degrades
> to no mark, as `confirmed` already did, and `tests/browser/provenance-mark.spec.ts` pins an
> out-of-vocabulary state. The paragraph's two standing claims are unchanged and still true: the type is
> shared where the meaning is not, and nothing validates a config string at build time.

- **The four trust labels carry two axes, and the axis is set by surface class** (owner ruling 2026-10-09,
  recorded in `docs/research-scratch/PLANS-AND-BRIEFS.md` §"provenance-and-absence-contracts.md" §9). On the Trainer Advisor's surfaces the
  state describes how a figure relates to its inputs: `Confirmed` is a reading taken as-is from a named
  owner — a source-published value, a declared constant, or a value the Trainer entered — and `Calculated`
  is this tool's own arithmetic over readings, deterministic, with the arithmetic stated beside it. On the
  Database reference views the state describes how well the row is sourced, exactly as
  `config/reference.php:30-33` defines it, and `calculated` stays reserved there because no reference row
  is derived by this app. Neither reading governs the other's surfaces, and no surface sits under both.
  Two consequences recorded so a later pass does not re-derive them. **The type is shared where the meaning
  is not:** `ProvenanceState` is one union in `ProvenanceBadge.vue:12`, re-declared locally in
  `resources/js/pages/Database/{Events,ShopItems,Sparks}.vue` because a consuming SFC cannot name an imported
  type inside `defineProps<>`, so a fifth label is a four-file change even when it applies to one surface
  class. **And nothing validates a config string against that union:** `ProvenanceBadge.vue:61` indexes
  `BADGES[props.state]` with no fallback, so an out-of-vocabulary `state` in `config/reference.php` is a
  render-time failure on a Database page rather than a build failure. What the ruling settled against what
  it left open: `Unknown` survives only as the reference views' source-strength mark, and the four chips
  that sat beside absences were removed as **policy**, not as enforcement of this file's absence rule —
  the rule fixes how an absence renders and is silent on whether a badge may accompany it.

> **Amended 2026-10-17 (design-contract pass, plan slice 0.1, owner instruction): one absence channel and
> one provenance label per fact.**
>
> The bullets above are consolidated as a two-part contract, so a screen cannot carry two competing
> channels for one fact. Every original sentence is preserved.
>
> **(a) One absence channel per component.** The reason behind an absence renders either through
> `AbsenceValue`'s disclosure (whose summary is the reason's accessible name) or as visible prose beside
> the marker. A `title`-only reason is the superseded idiom and is migration debt wherever it still
> ships, not a second sanctioned channel. The 2026-10-17 UX audit's remaining inventory:
> `AncestryNode.vue:102,118` (finding F-E3, extended) and the Dashboard's `Energy` and `Team Rank` tiles
> (finding F-B2). Both are Phase 1's to migrate.
> **Amended 2026-10-25 (owner ruling R3): the channel is permitted in the Scenario region.** The
> 2026-10-11 ruling that nothing in that region may be clicked open is lifted for this channel only, and
> the ruling's premise is corrected with it: the region was never control-free, because
> `TeamRankLadderPanel` renders one "Record this race" link per ladder row and both measure at navigation
> rather than at state. A guard over the region therefore asserts what a stop can do — no form control, no
> `tabindex` outside a `role="img"` mark, every link to the run's own races screen, every disclosure
> `AbsenceValue`'s — and not that the region is free of focusable nodes.
>
> **(b) One provenance-state label per fact.** `ProvenanceBadge` is the single owner of the state word;
> a second provenance-shaped label beside it states one fact twice. The shipped case is the review queue,
> where a row carries both a `StatusPill` ("No match") and a `ProvenanceBadge` ("Unknown") for the same
> tier fact (2026-10-17 UX audit finding A-96); the fix keeps the badge and drops the pill when the tier
> is not `Fuzzy`. This is the same defect class the one-fact-once rule closed on the Cockpit's team card
> on 2026-10-16, and it fixes how many labels render, not which words they use: the 2026-10-09
> per-surface-class ruling above is unchanged, and no badge is re-worded by this amendment.
>
> **Amended 2026-10-17 (design-contract pass, plan slice 0.11, owner instruction): an unreachable
> destination renders as a named absence, and a disabled control that still activates is a truthfulness
> defect.** Three rules, all consolidations of shipped behavior rather than new decisions. (a) A control
> whose destination does not exist is not a link. The wizard's `to: null` step row
> (`SCR-CAR-002`'s "Unbuilt steps" state) and the Dashboard quick-action rule (`SCR-CAR-001`: "a
> destination whose slice had not landed would render as a named absence, not a dead link") are the
> shipped shape: non-focusable text naming the absence in the same sentence voice as an absent value.
> `aria-disabled` alone is not that shape and never may be used as one, because it announces a state
> without cancelling activation, and an ordinary link stays clickable. (b) A reachable action the screen
> forbids renders with a native disabled state or as a named absence with its reason, never as an enabled
> control whose label promises what the product cannot perform; the `N/A`-not-a-dash rule of §5 applies to
> affordances as it does to values. (c) An empty state states what is missing, why it matters and what to
> do (the `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §29 voice the shipped screens carry); this amendment binds that voice as the rule
> every migrated screen inherits, so Phase 3+ does not re-invent it per page.

## 6. Lore-sensitive design rules (hard gate)

- Characters are Umamusume, a humanoid race. UI copy, labels, alt text, and
  iconography never use equine vocabulary or framing (CONSTRAINTS C-4; a
  confirmed violation fails the change).
- Visual motifs that are allowed (owner ruling): stopwatches, bar charts,
  tactical grids, target reticles, athletic track lines, abstract geometric
  data-visualization shapes.
- Visual motifs that are forbidden: saddles, whips, reins, hay, horseshoes,
  🏇, any equestrian or animal iconography, and racing-trope decoration that
  frames the characters as animals.
- Inheritance terminology (owner ruling 2026-09-27, matching
  `docs/UMAMUSUME_REFERENCE.md` §1.5): the system is **Inspiration**, the two
  ancestors picked for a run are **Legacies**, inheritable traits are
  **Sparks**, and the pre-run pick screen/widget is labeled **Legacy Select**
  (rules D-260 through D-268, `docs/research-scratch/DESIGN-CORPUS.md` section "CONSTRAINTS.md" §10q;
  anatomy in that master's "DESIGN.md" section §6.27). Never "sire" / "dam", never
  family-tree-with-animal-motifs (PRD §6.3). Two caveats carried with the
  ruling: shipped identifiers stay `inheritance_parent_a_id` /
  `inheritanceParentA()` while copy uses Legacy (D-267, identifier rename is
  schema-phase work), and full Legacy Select state exceeds today's two-id
  columns; do not imply the six-slot payload persists until the ADR-0003
  pattern proposal lands (D-268).
- UI labels follow the Global client wording in
  `docs/UMAMUSUME_REFERENCE.md` Section 6 and §1.5: Speed / Stamina / Power / Guts /
  Wit; Trainee Umamusume; Veteran Umamusume; Scout (not gacha); Uncap;
  Carats; Front Runner / Pace Chaser / Late Surger / End Closer. Fan-English
  strings from exports are never UI copy.
- The five mood tier labels are no longer in this category. `GREAT` / `GOOD` /
  `NORMAL` / `BAD` / `AWFUL` are measured client strings (research doc §6.17, D-203
  withdrawn), and a mood pill renders the word, its colour and its directional arrow
  (D-259). Still blocked: the outing labels and any other term the corpus has not
  captured.
- Naming: the app is "Trainer Desk"; it does not adopt the game's trademarks
  into the product name.
- **Amended 2026-10-17 (design-contract pass, plan slice 0.4, owner instruction): the user-facing word
  for a run is "career", and the identifier vocabulary never renders.** The shipped surfaces already
  point this way — the sidebar reads Careers, the wizard reads career, and the run's decision surface is
  the Career Cockpit — while other copy still prints "run" (the runs index's "New run" and run rows, the
  catalog detail's run section). Those strings are named as copy migration debt for the Phase 5 copy
  pass, not normalized here, because each is pinned by tests that move with the copy, not before it, and
  a rename is verified against the rendered result rather than asserted in place. The rule binds copy
  only: route names (`runs.*`), the table (`training_runs`), controllers, models, tests and every other
  identifier keep the word they carry, on the same split `D-267` records for Legacy (identifier versus
  copy). Client vocabulary stays governed by the bullet above; nothing in this amendment licenses a
  fan-English string or a wiki gloss, and no domain concept is renamed — a run and a career are the same
  stored object, printed with the one word the product uses for it.

## 7. Offline and low-bandwidth constraints

- No external font loading, no CDNs, no analytics. All assets local;
  system font stacks only (§2.2).
- **Closed 2026-10-04.** This file carried a standing "known violation":
  `resources/views/welcome.blade.php` (framework default) linking
  `fonts.bunny.net`. That view does not exist in the tree, so the only CDN font
  reference is gone and the offline requirement holds by absence of the page rather
  than by a fix to it. Nothing else in `resources/` references an external origin.
- The fetch engine is optional connectivity: with zero network the catalog,
  runs, review, and export all work from SQLite (PRODUCT principle, PRD
  NFR-2). Catalog data shows last-fetched timestamps so staleness is visible
  without a refresh (research-doc staleness-flag discipline applied to UI).
- Pending affordance (not built): a "fetch in flight" indicator for
  queue-driven refreshes; when it ships it is the loading state for C-7 on
  catalog surfaces.

## 8. Motion

Dial MOTION 1: hover and focus states only, `transition-colors` on
interactive elements, `focus-visible` rings using `--color-ring`
(2px outline, 2px offset). No page animations; a desk does not move (R-19).

> **Amended 2026-10-15 (Track 2-E, owner-signed): MOTION 2 for state transitions only.**
>
> The line above is preserved as the record of MOTION 1. What changes: `transition-colors` and `transition-transform` ship on interactive elements, at `duration-150` and `ease-out`. Page animations, entrance/exit animations, list staggering, and scroll-triggered motion remain forbidden — "a desk does not move" still binds those. The dial raises from 1 to 2 for the **state** of an interactive element, not for the **arrival** of a page or the **appearance** of a list.
>
> | Motion tier | Scope | Value |
> |---|---|---|
> | 0 | Page arrival, list appearance, scroll-triggered motion | Forbidden |
> | 1 | Focus-visible ring, hover background | Instant (no easing) |
> | 2 | Hover, focus, dialog open/close, tab switch, disclosure toggle | `duration-150 ease-out` |
> | 3 | Entrance/exit, list stagger | Forbidden |
>
> The `prefers-reduced-motion: reduce` block already shipped in `app.css` (§8's "Corrected 2026-10-05" note) collapses tier 2 to tier 1 for a Trainer with the OS setting on. No new machinery is needed.

The ring is its own token rather than `--color-green`, which this section used to specify.
That prescription predates the light-first flip: `#7FCC09` measures 9.51:1 on the dark panel
but only **1.88:1 on the light panel and 1.99:1 on white**, against WCAG 1.4.11's 3:1 floor for
non-text boundaries. No single green clears both themes — the deep `--color-chrome` passes the
light surfaces at 4.88 but drops to 2.93 on the dark raised cell — so the ring splits per theme
exactly as `chrome`/`on-chrome` do, and components stay theme-agnostic (D-101, D-258's rule
that a contrast rule must name its second colour).

**Intended: the `transition-colors` half of this section ships nowhere.** The tree contains
zero `transition-*`, `duration-*` and `animate-*` utilities, so hover and focus changes are
instant on every surface. The contract's *intent* — "a desk does not move" — is honoured
more completely than the contract's own text, because nothing eases at all.

**What is shipped, from `app.css`'s base layer, is three treatments this section did not
previously name:**

| Treatment                                | Value                                            | Why it is here                                                                                            |
| ---------------------------------------- | ------------------------------------------------ | --------------------------------------------------------------------------------------------------------- |
| `:focus-visible` ring                    | `2px solid var(--color-ring)`, `2px` offset      | one rule covers every focusable element, so a component cannot ship without a ring                        |
| `::selection`                            | `--color-pick` fill with `--color-on-pick` ink   | the amber selection, never white on amber (G-47)                                                          |
| `caret-color` on input/textarea/select   | `var(--color-chrome)`                            | the caret was a browser default belonging to no system, which is the cheapest tell of an assembled page   |

**Fixed in tree 2026-10-09: controls specified `focus-visible:outline-green` inline, bypassing
`--color-ring`.** Twenty-two of them, in seven Vue components — `skills/SkillCatalog.vue`,
`support/SupportCardCatalog.vue`, `support/SupportSlot.vue`, `TraineeCombobox.vue`,
`Runs/Show.vue`, `Support/Builder.vue`, `Veterans/Index.vue` — not the two Blade files this
paragraph used to name: the Blade shell went in slice B1 (`0ea8d43`), so `runs/show.blade.php`
and `resources/views/vendor/pagination/tailwind.blade.php` are not in the tree. `green` is
`#7FCC09`, which measures 1.88 on the light panel against WCAG 1.4.11's 3:1 for a non-text
boundary — the exact failure `--color-ring` exists to prevent. All 22 overrides are deleted and
each site keeps its outline width and offset, so the base-layer rule supplies the colour. The
contrast is not browser-measured: the shared harness is blocked by KI-80.

**Unverified, and deliberately not recommended here:** whether the tree stays motionless is
section 11 question 3. Nothing eases today, so any `transition-colors` would be the app's first.

**Corrected 2026-10-05.** The sentence that stood here read: "Also absent: any
`prefers-reduced-motion` block. With zero motion that block is currently unnecessary, and it
becomes mandatory the moment the ruling above goes the other way." The block now ships in
`app.css`'s base layer (§12), so the absence it recorded no longer holds. It is the escape
hatch for the operating-system setting and the guard for the first easing a later slice adds;
the MOTION dial stays 1 and no `transition-*` utility was added.

## 9. Where tokens live

- `resources/css/app.css` `@theme static` block: single source of truth.
  There is no `tailwind.config.js` and none may be created (Tailwind v4
  CSS-first; ARCHITECTURE §1). **`static` is load-bearing:** without it Tailwind
  prunes any custom property no utility class references yet, an undefined
  `var()` silently inherits instead of failing, and a contrast check then reports
  a pass on a token that is not in the stylesheet (research `CONSTRAINTS.md` D-288).
- `docs/research-scratch/DESIGN-CORPUS.md` section "DESIGN.md" (formerly
  `DESIGN.md`): measured ramps, contrast tables,
  cap-stack rendering spec (§6.21), and the light theme that is now the app default.
- `docs/research-scratch/DESIGN-CORPUS.md` section "CONSTRAINTS.md" (formerly
  `docs/research-scratch/DESIGN-CORPUS.md`): the research-phase design rules
  (D-numbers) this file cites (D-12, D-20, D-101).
- Proposed values in this file (scale numbers, the mono stack) need owner sign-off before
  they become tokens. The Announced-cyan proposal is now a shipped pair — `--color-sp` for
  identity surfaces, `--color-sp-ink` for text. `max-w-6xl` is retired: it never shipped,
  and §2.3 now records the three widths that did.

## 10. What is enforced, and what is only claimed

The gap between these two columns is the honest state of design verification in this
repo, and it is the finding most worth carrying out of this audit.

| Claim                                                                            | Enforced by                                    | State 2026-10-04                                            |
| -------------------------------------------------------------------------------- | ---------------------------------------------- | ----------------------------------------------------------- |
| No `zinc-*` utility, no `dark:` fork, on shell pages                             | `DesignTokensTest` (data provider over URLs)   | **passing**                                                 |
| Pagination renders from tokens                                                   | `DesignTokensTest`                             | **passing**                                                 |
| Exactly 60 colour tokens in `@theme static`                                      | `DesignTokensTest`                             | **passing** (11 passed, 42 assertions) **(2026-10-14: the number this row states is 59, and the row was left behind by the §2.1 erratum above. The tripwire counts the stylesheet rather than a hand list — `tests/Feature/DesignTokensTest.php:268` asserts `toHaveCount(59)` — and a comment-stripped scan of `resources/css/app.css` measures 110 `--color-*` declarations resolving to 59 unique names. The count test passes: 1 passed, 3 assertions, measured 2026-10-14.)**  |
| Selection boundary uses `pick-line`, never `pick`                                | `DesignTokensTest` (whole view tree)           | **passing**                                                 |
| Theme preference is one keyed row, SQLite only                                   | `DesignTokensTest`                             | **passing**                                                 |
| First paint is the resolved theme; unknown stored value ignored                  | `DesignTokensTest`                             | **passing**                                                 |
| All 60 tokens resolve non-empty in both themes (D-288)                           | `DesignTokensTest`, browser block              | **skipped** — no Playwright, test is `markTestIncomplete` **(2026-10-14: the driver is installed and, since `17261d4` repointed `DesignTokensTest.php:9`, the guard resolves — so this row now reports the `markTestIncomplete` state, which is *unimplemented*, not *skipped for want of Playwright*. Cause and state both move; nothing is measured yet.)**   |
| All 19 text/background pairs + 9 grade fills clear 4.5:1 in both themes (G-18)   | `DesignTokensTest`, browser block              | **skipped** — same cause **(2026-10-14: the cause is replaced and the list is not there. The driver is installed; the guard resolves since `17261d4`; and HEAD's `DesignTokensTest.php` contains no pair list at all — `g18ContractPairs` is absent and the block ends in `markTestIncomplete` at `:320` and `:329`. The 19 pairs are a number this file carried from a contract the committed test never enforced. Ratios stay documented; the enforcement is a peer's uncommitted rewrite, 609 lines against HEAD's 331.)**   |
| Rendered copy: `N/A` for absence, never a dash, no `Unknown`                     | `RenderedCopyHygieneTest`, view tests          | **passing**                                                 |
| Flash banners use tokens                                                         | `FlashBannerTokensTest`                        | **passing**                                                 |
| 768px minimum width is safe                                                      | nothing                                        | **Unverified** — see §2.3's held proposal                   |

> **Re-read 2026-10-22 (UX audit F-07, F-08): four rows above describe a tree that no longer exists,
> and the erratum text is right about the tree it was written against and wrong about this one.**
> Measured on `2b29a4a3` by reading the committed files, not by running the gate:
>
> - **The count row's number is 81.** `tests/Feature/DesignTokensTest.php:271` asserts
>   `toHaveCount(81)`, and §2.1's own note carries the measurement. "59" anywhere above is superseded.
> - **The D-288 row and the G-18 row are no longer `markTestIncomplete` and no longer unimplemented.**
>   The block at `DesignTokensTest.php:549-760` resolves each token through a probe element, fails on an
>   empty value, and computes WCAG ratios in PHP (`relativeLuminance()`/`contrastRatio()`); the pair list
>   is `g18ContractPairs()` at `:373-427` with **31** pairs, and `g18GradeBadgeTokens()` at `:439-445`
>   supplies the 9 grade fills. `markTestIncomplete` appears **zero** times anywhere in `tests/`. So the
>   "19 pairs" figure was a doc-carried number; the committed gate carries 31.
> - **Their state is neither `passing` nor `skipped` on this tree: it is `Unknown`.** The assertion body
>   exists, but this host cannot run a browser test — the sandbox denies the write that
>   `pest-plugin-browser` makes to `vendor/pestphp/pest-plugin-browser/.temp/playwright-server.json`, and
>   the run reports `ErrorException … Permission denied` on every case in the block. The gate is
>   *implemented and unrun here*, which is a third state this table does not have. Every ratio in §2.1
>   therefore stays **documented, not re-verified** — for the reason just given, not for the reason the
>   rows above give.
> - **§8's "zero `transition-*`, `duration-*`"** is false: 92 such utilities ship across `resources/js`,
>   in MOTION 2's `duration-150 ease-out` form with `motion-reduce:transition-none` beside them.
| Every ratio quoted in this file                                                  | research-phase measurement, files absent       | **documented, not reproducible here**                       |

_Dated correction 2026-10-09: the "no `Unknown`" clause of the rendered-copy row above is not enforced by
`RenderedCopyHygieneTest`. Read on this tree, that file checks em and en dashes, the `N/A`-instead-of-a-
glyph rule, and its own scan coverage, and contains no occurrence of the word `Unknown` at all — so the
row's **passing** status is evidence about dashes, not about the label. The clause is not therefore
unenforced by anything else either: `ProvenanceBadge.vue:26-27` defines `Unknown` as "the state for 'there
is no number'" and renders that word at four call sites, three of them beside an `N/A`. The conflict
between §4.2's absence rule and the shipped badge is recorded as an open owner decision at
`SCREEN_SPEC.md` §7 item 18; this row is corrected to stop citing a test that does not speak to it._

The two skipped rows are why this file's contrast numbers cannot be treated as verified on
this host: they were transcribed from research captures whose evidence files are not in
the tree. Installing `pestphp/pest-plugin-browser` plus a Playwright driver and replacing
the two `markTestIncomplete` calls with real assertions is the single change that would move
the whole §2.1 table from *documented* to *enforced*.

*Dated re-read 2026-10-08 (documentation-sync pass, on the Phases A–E completion brief; the table
above is preserved as the 2026-10-04 read it records). The enforcement story has moved twice since
that read, and both moves are upward. First, the two `markTestIncomplete` rows are no longer skipped
for lack of a driver: `@axe-core/playwright@^4.13.0` is installed (`package.json:13`) and the
browser suite asserts axe A + AA clean on `#app` across the career screens, so G-18's pair checks are
exercised in Chromium rather than skipped in PHPUnit. Second, the assertion base is no longer the
Blade page set this table's "renders each legacy shell page" wording assumes: the ported Inertia pages
are the shipped surface, `DesignTokensTest` sweeps both source trees for `dark:` and skeleton-palette
classes, and the browser specs carry the 44px floor and the reflow checks the Blade era could not run.
What the re-read does **not** change: the ratio figures themselves stay "documented, not re-verified",
because the evidence files the §2.1 comment cites are still absent from the tree, and the §2.3 768px
row stays Unverified as §2.3's held proposal records.*

_Dated correction 2026-10-14, on the two passages immediately above._ The re-read's first move is a
category error, and it is the reason this file has carried two accounts of one gate.
`@axe-core/playwright` and the axe A + AA runs on `#app` belong to the **Playwright browser specs** under
`tests/browser/`, which assert accessibility rules against rendered pages; the D-288 / G-18 block in
`tests/Feature/DesignTokensTest.php` is a **different instrument**, resolving custom properties and
computing contrast ratios inside a Pest browser test. A green browser suite was never evidence that the
PHPUnit gate ran, and it never ran: first because its `:9` import named a class that does not exist in the
installed plugin, and now because its body is still the pair of `markTestIncomplete` calls. So
"no longer skipped for lack of a driver" was true of the specs and false of the gate — the gate is
unimplemented, and the half-sentence above about installing the package has since been overtaken by facts:
the package is installed, the pin in `composer.json:27` is `"*"` and uncommitted, and the only remaining
work in that "single change" is the assertion body, which a peer session holds uncommitted. The re-read's
second move (the Inertia page set as the assertion base, the `dark:` and skeleton-palette sweep, the 44px
floor and reflow checks in the browser specs) stands exactly as written._

*Dated update 2026-10-23 (Phase 6 close-out; the table and every dated read above are preserved as written).*
The enforcement story this table records has moved again, and this time the moves are measurements rather
than re-reads.

- **The token count is 89, and it is enforced.** `DesignTokensTest.php` resolves
  `themeStaticColorTokens()` and asserts `toHaveCount(89)`; the eight added since the 81-figure reads above
  are the seven `--color-stat-*` and `--color-on-risk` minted in Phase 2.2. The token row's "60" and the
  2026-10-22 note's "81" are both superseded.
- **D-288 and G-18 are live and green, in both themes.** `php artisan test --filter='browser contrast'` runs
  three cases over **245 assertions** and exits 0: every declared token resolves non-empty in light and dark,
  and `g18ContractPairs()` carries **41 pairs** plus the **9** grade fills. The threshold model is
  three-way — text 4.5:1, boundary 3.0:1, hairline 1.2:1 — and the hairline branch is exercised by
  `brand-accent on brand-chrome`.
- **One pair was withdrawn after being added, and the reason is a measurement defect rather than a colour.**
  `scrim on page` was added at `1fc3cba0` and failed in dark at 1.0451:1 (`45adcab9`). The cause is the
  instrument, not the token: `parseComputedColor()` reads an `rgba()` as three channels and drops alpha, so a
  62%-black overlay was compared to a near-black page as if it were opaque. An overlay separates from the
  content it covers, not from the page beneath it, so a contrast pair is the wrong instrument for this token.
  The token is still declared, and `--shadow-overlay` plus its `toContain` assertion at
  `DesignTokensTest.php:324` keep the overlay treatment enforced.
- **Three previously uncovered colours are covered**: `--color-risk`, `--color-pick-line` and `--color-ring`
  each resolve to a colour in both themes as named tokens, alongside the pairs that use them.
- **§8's "zero `transition-*`/`duration-*`" is false and was already corrected above** at the 2026-10-22
  re-read: 92 such utilities ship, in the `duration-150 ease-out` form with `motion-reduce:transition-none`
  beside them. The §11 question 3 that rests on it is therefore not open for the reason it states.
- **Rule 8 is at zero unallowlisted debt, not zero arbitrary values.** `tools/ui-lint-baseline.json` sets
  `count: 0` and names all **23** remaining values individually (`b7f74d88`); a new arbitrary value in any
  file now fails at 0 + 1 rather than hiding under a ceiling. Three of the 23 are deferred with a named
  intent rather than retired: `[40rem]` (4 sites) as a `--measure-md` token candidate,
  `[minmax(0,Nrem)_minmax(0,1fr)]` (6 sites) as a `--grid-sidebar-main` candidate, and `[26rem]` as a
  sibling of the measure. The other 12 are one-offs (viewport heights, layout fixes, a vendor selector).

*Dated update 2026-11-14 (stat Slice A + C1a; the 2026-10-27 note above is preserved as written).*

- **The token count is now stated as 102 and the pin is reconciled to the stylesheet.** Stat Slice A
  minted seven `--color-stat-*-ink` text-tier tokens, so `DesignTokensTest.php` asserts
  `toHaveCount(102)` in both the static count and the browser gate, and `DesignDocEnforcementTest`
  holds this sentence to those two pins (the fourth ratchet, after 59→81→89→95). The C1a ink ruling
  (the 2026-10-31 grey-parity report's declined option 3) also moved the light ink family to the
  HFW/corpus warm-brown set in the same pass; all 24 ink-family contract pairs were recomputed and
  the browser gate holds.

*Dated update 2026-10-27 (mechanics sync; every dated read above is preserved as written).*

- **The token count is now stated as 95 and the pin is reconciled to the stylesheet.** `DesignTokensTest.php`
  asserts `toHaveCount(95)` in both the static count and the browser gate, and `DesignDocEnforcementTest`
  holds this sentence to those two pins. The figure was measured rather than carried forward:
  `resources/css/app.css` at `d55927cd` already declares **95** unique `--color-*` names while the pin
  still said 94, so the ratchet had drifted behind the tree — the fourth time this section records that
  failure. No colour role was added or removed by the 2026-10-27 work (`app.css` is byte-identical to
  `d55927cd`). The "89" above is superseded, as are "81", "60" and "59" before it.

*Dated update 2026-11-10 (Scenario detail W.1=C implementation, `S-RS-VISUAL-1`).*
- The **Career Scenario Detail** page (`SCR-CAR-029`, `/training-runs/{run}/scenario`) now heads every card with the plain `<h2>` the app's other career pages use and prints no `CapsuleHeader` anywhere. The exception is the reference strip's scenario label, which sits outside the grid. The implementation uses the existing `.card > h2` style (`app.css:1022`), keeps the 16px base tier, and applies to the Unity Cup cards extracted for this pass and to the Career Goals groups. Owner ruling **W.1 = C** (section `## 2026-11-10-scenario-detail-remodel.md` of `docs/research-scratch/PROCESS-PLANS.md`, Addendum, §A.4) and the HFW drawing at `docs/design-research/scenario-detail-hfw-2026-11-09/scenario-detail-hfw.html` are the sources. `CapsuleHeader.vue` and the argyle lattice utility (`lattice-bleed`) are unchanged and remain available on other surfaces.

## 11. Open questions for the owner

Not defects; decisions this file cannot make for itself.

1. **The three unreachable components** (§3): adopt or delete? Two of them block a motif
   this file already rules material.
2. **The stale `app.css` header comment** declaring dark the shipped default, twelve lines
   above a light-default block (§2.2). Source-file fix, needs owner go-ahead.
3. **`transition-colors`**: keep the tree motionless, or ratify a single transition token?
   The contract currently prescribes something that ships nowhere (§8).
4. **The four inline `outline-green` overrides** (§8): a correctness fix, not a decision.
   Listed here only because it touches a vendored pagination view.
5. **The 768px minimum** (§2.3): ratify with the measurement, or withdraw the number.
6. **Loading states** (§3): with no client-side fetching, C-7's loading state has no
   surface. Confirm that "no loading state, because nothing loads client-side" is the
   accepted answer, or approve the fetch-in-flight affordance §7 defers.
7. **Which surfaces get artwork, and whether the box is reserved** (§4.7): `ADR-0021`
   authorizes sourced art and §4.7 fixes how an absent file behaves, but neither decides
   where a picture appears or whether the layout reserves its box. Recorded as PRD OQ-6.
   No pixel value is proposed here for the same reason §2.3's 768px number is question 5:
   a number this file invents is a number no measurement supports.

*Dated close-outs 2026-10-08 (documentation-sync pass, on the Phases A–E completion brief; the
question list above is preserved as written).*

- **Question 1 is closed by deletion.** The three unreachable components the question names were the
  zero-consumer Blade set; slice B1 (`0ea8d43`, 2026-10-05) deleted `run-header`, `deck-editor` and
  `energy-gauge` along with `resources/views/components/` itself, and the Vue ports replaced them on
  the run record screen and the deck surfaces (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §4's B1 row). The
  question's "adopt or delete" pair was answered with delete, which its own framing allowed. The §3
  table above records the same outcome in its dated paragraphs.
- **Question 6 is answered by the tree the way the question's own first reading suggested, and the
  answer is now stronger than the question assumed.** The 2.0 screens that initiate async visits
  (the Cockpit and the career detail screens) render their own `role="status"` loading line while a
  visit is in flight (ADR-0007's user-initiated-async exception), so "no loading state, because
  nothing loads client-side" is false for those surfaces and true for the reference-data reads. The
  fetch-in-flight affordance §7 defers is still unbuilt.
- **Question 7's placement half is answered in part and recorded as such.** §4.7 now names the four
  slot-bearing screens and the run-create and skill-row remainders; the question itself stays open as
  PRD OQ-6, exactly as §4.7 records.
- **Questions 2, 3, 4 and 5 are unchanged by Phases A–E** and stay open as written.

*Dated close-out 2026-10-09 (provenance/absence remaining-work pass, on the owner's instruction to
fix the source file rather than keep naming it).*

- **Question 2 is closed by `554a6b4`.** `app.css`'s header comment now states that light is the
  shipped default, naming the owner ruling of 2026-09-27 that reversed dark-first, and describes dark
  as the preference-resolved override §2.1's own third principle calls it. The same six lines carried
  two dead citations, which are repointed in that commit: the measured ramps and the contrast contract
  live in `docs/research-scratch/DESIGN-CORPUS.md` §3 and §3.4 since the design master was folded, and
  D-101 is in that corpus rather than in a `research CONSTRAINTS.md` that no longer exists.
- **Question 3 is narrower than it was, and still open.** §8 no longer asserts that a motionless tree
  is "a deliberate choice to keep" (`b3ba5f3` removed a recommendation that had pre-decided this
  question), and `4f1aae8` deleted the 22 inline `outline-green` overrides that §8 had described as
  four call sites in two Blade files. Whether to add a transition token is still the owner's.

## 12. Accessibility conformance

**Target: WCAG 2.2 level AA on every shipped screen**, the ported Inertia pages and the live
Blade screens alike, verified by an axe pass plus a keyboard-only pass, 200% zoom, 320px
reflow, and a reduced-motion check. The criterion-by-criterion disposition lives in
`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §12; this section records only what the visual
system owns.

- **Focus.** One base-layer `:focus-visible` rule (2px `--color-ring`, 2px offset) covers every
  focusable element, so a component cannot ship without a ring. The four inline `outline-green`
  overrides named in §8 remain the one violation; deleting them is the fix.
- **Focus not obscured (2.4.11).** Below the `md` breakpoint the shell pins a nav bar to the
  viewport bottom; `scroll-padding-bottom: 4rem` on `html` keeps a focused control or a fragment
  jump from landing underneath it.
- **Reduced motion.** A `prefers-reduced-motion: reduce` block in `app.css` collapses any
  animation and transition to a single frame and disables smooth scrolling. With the MOTION dial
  at 1 there is nothing to collapse today; the block is the escape hatch and the guard for later
  work.
- **Target size.** The house bar is 44px (`min-h-11`/`h-11`), stricter than WCAG 2.2 AA's 24px
  minimum (2.5.8). Every control meets the 24px floor; 44px is the design intent.
- **Colour is never the only signal.** Every state carries a word or a glyph beside its hue
  (§5, §6).
- **Risk ink (BO-004, 2026-11-16).** `--color-risk` is printed as *text* on `panel` (the Dashboard's
  `To do` pill), on `raised` (the risk rail) and on `page`, so it owes the 4.5:1 WCAG 2.2 AA text
  threshold on all three, not the 3:1 non-text one. The dark value was `#FF4400`, which measured
  **3.66:1 on raised** and **4.16:1 on panel** — both failures. It is now `#FF6F3B`: **4.57:1 on
  raised**, **5.19:1 on panel**, **7.19:1 on page**. `#FF6D38` was rejected at 4.51:1 because a
  0.01 margin does not survive subpixel rendering and display gamma. Enforced by
  `tests/Feature/DesignTokensTest.php` → "keeps --color-risk legible as text on every surface it is
  set on", which was observed failing at 3.66:1 on the old value before the token moved.

## Change log

- **2026-11-19** — Azure Daybreak (light) and Midnight Circuit (dark) replace both ramps; `eva01` is
  unchanged. 24 light and 22 dark `--color-*` declarations moved inside `resources/css/app.css`; **no
  token name was added or removed**, so the 102-name pin in this file and in `DesignTokensTest` did not
  move. Six supplied hexes are stepped rather than adopted, each computed with the test's own formula
  and recorded with its ratio in §2.1. `eva01`'s `green`, `chrome`, `on-chrome` and `rule-soft` were
  inherited from the light block, so they are now declared inside that block at their old values to keep
  its resolved output identical; verified as 0 resolved-value diffs against `HEAD`. D-13f resolved
  against the proposal's own recommendation: no `--color-accent-sky`, because the tree has no chart or
  sparkline consumer and the sky cyan already lives on light `--color-pick`. Two browser specs that pin
  the light chrome hex (`tests/browser/dashboard.spec.ts`, `tests/browser/shell.spec.ts`) moved
  `#2255FF` → `#2455C9` with it. Measured: steps 1.183 light / 1.283 dark, all 48 contracted pairs, 9
  grade rows and the risk-as-text rows green on three themes, `eva01`'s `rule on page` still 2.700.
  `DesignTokensTest` 17 passed / 480 assertions; `DesignDocEnforcementTest` 2 passed / 6 assertions. The
  reasoning, the rejected variants and the per-pixel backdrop measurements are in
  `docs/proposals/2026-11-19-visual-identity-palette-and-backdrop.md`.

- **2026-11-19, same day — slices B and C: the backdrop plate and the asset set.** `body` gains the
  `app-backdrop` utility, fed by one non-`--color-*` token (`--backdrop-image`, an `image-set` at 1x/1.5x,
  which keeps the 102-name colour vocabulary intact) and `none` in `eva01`. The plate ships **baked
  inside the legal luminance interval** rather than composited through a veil or a mask: the two
  contracted G-18 pairs whose background is `page` (`rule on page` 3:1, `brand-accent-ink on page` 4.5:1)
  leave light `rule` only 3.13:1 of headroom, so no translucent photograph survives, and a mask on `body`
  fades every descendant (measured: dark rail labels 1.05:1). Verified on rendered pixels at 1920×1080:
  98 painted text boxes per theme, plate-on against plate-removed **identical** (worst 4.63 light / 5.16
  dark). The shell root lost its opaque `bg-page`, which had made the whole slice inert in the app while
  the error blades still showed it. Dark ships lossless WebP because its legal band is 0.010 of luminance
  and lossy 4:2:0 overshot it (0.0158 against a 0.0105 cap); light tolerates lossy. Assets re-cut to an
  icon ladder (38 KB total) and a 44/88 WebP logo pair at 22×22, replacing a 1.36 MB PNG and a 1.32 MB
  favicon. `tools/verify-backdrop.py` guards the decoded plates; `DesignTokensTest` gains a backdrop case
  (utility shape, shell hook, per-theme resolution, no mask, no opacity).

- **2026-11-16** — BO-004 erratum: dark `--color-risk` moved `#FF4400` → `#FF6F3B` so risk ink clears
  WCAG AA 4.5:1 on all three surfaces it is set on (raised 3.66→4.57, panel 4.16→5.19, page
  5.76→7.19). The light (`#C62828`) and eva01 (`#FF7E8C`) values already cleared it and did not move.
  No layout, component or motion change; one token declaration in `resources/css/app.css` plus the
  new DesignTokensTest case. The audit's measurement is
  `docs/audits/browser-observation-2026-11-14/01-findings.md` §BO-004.

- **2026-10-22** — UX-audit fix pass: the absence channel and the §10 enforcement index. Six `N/A`
  markers whose reason was reachable only by a `title` moved to `AbsenceValue` or to visible prose
  (`ScenarioPanel.vue`, `TrackblazerRoutePlanner.vue`, plus the redundant `title` removed where the
  reason was already printed — `TrackblazerFatiguePanel`, `UraMilestoneTracker`, `CareerGoalsPanel`,
  `TeamRankLadderPanel`, `UraMandatoryLadder`); `DataTable.vue` and `SubCell.vue` gained the same
  disclosure for their absent cells, and `ProvenanceMark.vue` stopped throwing on an out-of-vocabulary
  state. §10 gained a 2026-10-22 re-read note replacing three stale rows (the count is 81, the D-288
  and G-18 rows are implemented rather than `markTestIncomplete`, and their state on this host is
  `Unknown` because the browser gate cannot run here), §2.1's token count was re-measured to 81, and
  §2.2's primary-action count was re-measured to 33. Doc and test now agree by gate:
  `tests/Feature/DesignDocEnforcementTest.php`. No token, radius, motion tier or colour role changed.

- **2026-10-05** — §4.7 and §3 corrected after the artwork slots moved from Blade to Vue. The two
  rows the read-half entry below added named `x-character-portrait` and `x-support-thumb`; both
  components were deleted the same day because the A1 to A3 ports retired their only call sites, and
  `ArtworkSlot.vue` replaced them across all four slot-bearing screens. Changed: the §3 count (11
  Blade components and 26 Vue SFCs, with the two-day lifespan of the Blade slot components recorded
  rather than hidden), §4.7's status paragraph (the slots are in `.vue` files, so
  `grep -rn "<img" resources/views` being zero is again the correct answer and not a gap), the
  geometry rule (`ArtworkSlot` emits no `width`/`height`, the size class reserves the square, and the
  three values are pinned as a TypeScript union so Tailwind's scanner sees them), and the fifth
  bullet — which had recorded the `decorative`-flag limitation as a known owner-visible gap and now
  records its resolution: `alt` and `href`/`linkLabel` are separate props, so the three no-action
  slots carry a decorative `alt=""` with no anchor at all rather than a nameless self-link that
  failed WCAG 2.2 AA 4.1.2. Unchanged: all four original rules, the absence discipline, the C-4 alt
  boundary, the `64 64`-free geometry decision in favour of CSS reservation, the run-create carve-out,
  the skill-row deferral, and OQ-6 remaining the owner's call. **Superseded in part:** the entry below
  claims `size-*` defaults and a reserved-pixel pair that the deleted Blade components carried.
- **2026-10-05** — Declared the WCAG 2.2 AA conformance target (§12) and shipped its three
  visual-system pieces: a `prefers-reduced-motion` block and `scroll-padding-bottom` for the
  pinned mobile nav in `app.css`, and a `role="banner"` landmark on the shell header. Corrected
  the §8 sentence that recorded the reduced-motion block as absent. The 2.0.0 Blade and Vue
  screens were remediated to the same bar (Japanese names carry `lang="ja"`, the guided-rail
  heading skip is closed, the error-page actions meet the 44px bar, and the ported pages gained
  loading and processing states).
- **2026-10-05** — §4.7 added (sourced artwork slot behaviour) and §11 item 7 added, both
  following `ADR-0021`. No token, component, motif or ruling was changed, and no size class
  was invented: the section states the four rules that bind a slot and names the two open
  decisions it refuses to guess at, which are `PRD.md` OQ-6 and the reserved-box question.
  The measured starting point is recorded rather than assumed — there is no image element
  anywhere in `resources/views/`, so today's text-only row is the fallback. `ADR-0021`'s fetch
  half landed the same day as `uma:fetch-art`, which changes no rule in §4.7: the mirror can now
  be filled, and no slot exists to read it.
- **2026-10-05** — §4.7 rewritten for the read half. The `ADR-0021` fetch half (`uma:fetch-art`) was
  already recorded; this row records the display half landing on the catalog and support-card screens.
  Changed: the heading status (`mirror built, slots not` → `mirror and slots built`), the status
  paragraph (the "no image element anywhere in `resources/views/`" claim above is now false and is
  superseded by this row, not edited), the run-create carve-out and the skill-row deferral, the
  geometry rule (this section now records `64 64` as the reserved pair and the three painted boxes,
  with `size-10` named as the one single-view class and the reason it stays), the `src` rule (now that
  a route exists, it records that the route is id-addressed and cannot be walked), and a new fifth
  bullet separating a decorative image from an unnamed link. §3 count corrected to 26 components and
  24 reachable, and two artwork-slot rows added to the surface table. Unchanged: all four original
  rules, the absence discipline, the C-4 alt boundary, and OQ-6 remaining the owner's call. The
  known gap named in the new bullet is real and unfixed; two call sites currently hold it apart by
  opposite workarounds rather than by one decision.
- **2026-10-04** — 2.0 design target filed for reference at `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md`
  (with `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md`), the Inertia/Vue rewrite reference (`ADR-0020` §1).
  This file still owns the shipped Blade visual system. The target's trust-model, explainability,
  no-false-precision and accessibility rules align with `ADR-0001` and are the intended carry-across;
  its one conflict (a race win-chance example) is governance-held in the target's banner. No token,
  component, or ruling in this file was changed.
- **2026-10-04** — Mounted the two adopted orphans. `capsule-header` now renders the
  capsule on all eight panels that were hand-copying the div, and `grade-badge` now owns the
  grade fill in `stat-band`, which had carried a second copy of the nine-letter map and its own
  badge span. §3 reachability recounted (24 components, 22 reachable, `deck-editor` and
  `run-header` with no call site, `energy-gauge` only through `run-header`), the seven-unreachable
  paragraph replaced with the three that remain and the reasons they are still parked, and open
  question 1 narrowed to match. The ruling that these motifs are material is unchanged and now
  reaches the surfaces it was ruled for.
- **2026-10-04** — Audited this file against the tree. Corrected four stale claims
  (token migration complete, font stack shipped, `welcome.blade.php` gone, catalog is a
  roster tree not a table). Added the status legend, the 40 undocumented token roles,
  reachability across all 28 components, the shipped base-layer treatments, the
  enforcement table, and the owner questions. No owner ruling was changed or reversed.
- **2026-10-08** — Documentation-sync pass (owner brief: bring the documentation set into
  agreement with the completion of Phases A–E). §11 gained dated close-outs for questions 1
  (closed by B1's deletion of the unreachable Blade set), 6 (answered by the career screens'
  own `role="status"` loading lines) and 7 (placement half answered, OQ-6 stays open), with
  2–5 recorded as unchanged. §10 gained a dated re-read recording the browser-spec enforcement
  of the two formerly-skipped rows and the move from the Blade page set to the ported Inertia
  pages, without re-verifying the ratio figures, whose evidence files are still absent. §3 and
  §4.7 were already corrected by the 2026-10-05 pass and needed no change this pass. | The owner
  asked for the documentation set to be brought into agreement with the frontend completion; this
  file's own §11 and §10 were the two places that still read against the pre-port tree. Every
  original sentence is preserved and a dated note is appended beside it, per the file's established
  pattern. This pass did not run the browser suite; the enforcement claims it records are the
  slices' own, taken on their own trees.
- 2026-09-29 — Catalog detail specification withdrawn and rewritten; 768px minimum
   recorded as a held proposal rather than a contract.
- 2026-09-27 — Light-first owner ruling; lattice/enamel/torn-chip motifs ruled material.
- **2026-10-15** — Six owner-signed amendments in one pass, unblocking the Track 2 and Dashboard-layout gates. §2.3 gains the overlay-elevation exception (§9.2, drop-shadow only, `--shadow-overlay`); §2.2 gains the display-face approval (§9.3, C-8 for one self-hosted rounded face on Critical only); §1.2 and §1.4 gain the three-role colour ruling and §2.1 gains nine brand/status tokens with G-18 pairs (§9.4); §8 gains the MOTION 2 tier table (§9.5); §2.3 gains `max-w-7xl` as a preference-gated fourth shell width (DL.3); and the 2026-10-14 typography amendment is extended with the colour-and-position tiers (§9.6). Every original sentence is preserved; each amendment names its enforcement; three slices (§10.1–§10.3) are recorded as outside this file's authority. No token moves without its G-18 pair; the enforcement gate is `tests/Feature/DesignTokensTest.php` and the browser axe pass.
    Track 2-C is closed by the same pass: the display-font proposal does not ship, the 2026-10-14 size amendment is the terminal state, and no C-8 dependency is taken for typography.
- **2026-10-17** — Design-contract pass, plan slice 0.1 (owner execution contract of 2026-10-17): §4.2's
  `title`-channel wording gains its dated supersession beside it, and §5 gains the two-part amendment —
  one absence channel per component (`AbsenceValue` or visible prose; a `title`-only reason is migration
  debt) and one provenance-state label per fact (`ProvenanceBadge` owns the state word; the review
  queue's pill-plus-badge doubling is the named shipped case). The 2026-10-09 per-surface-class ruling and
  every original sentence are preserved. No token moves, no shipped string changes in this slice, and no
  audit finding is closed by the amendment alone.
- **2026-10-17** — Design-contract pass, plan slice 0.2: §2.2's tier amendment gains the mechanism for
  "one `h1` per page" — the shell `#title` slot emits it, layouts forward into it, content begins at
  `h2`, and a page never repeats its title in body copy. The wizard's A-102 lineage (`0d3a69c`'s styled
  `<p>`, `66f2029`'s Critical tier, `253f957`'s duplicate-title deletion) is recorded as the precedent.
  No size, colour or token moves.
- **2026-10-17** — Design-contract pass, plan slice 0.3: §2.2's Critical-tier row for the primary action
  is narrowed to weight, position and target size; the filled pair is `--color-primary-action` /
  `--color-on-primary-action`, recorded as landed (29 consumers) rather than pending, and the status lime
  stays a non-action role. The audit's "lime primary" Cockpit phrasing is marked superseded by the token
  landing. No component changes in this slice.
- **2026-10-17** — Design-contract pass, plan slice 0.4: §6 gains the vocabulary rule — "career" is the
  user-facing word for a stored run, identifiers keep their names, and the remaining "run" strings are
  named as Phase 5 copy debt. `SCREEN_SPEC.md` §8 gains the matching authority row in the same commit. No
  shipped string changes in this slice.
- **2026-10-17** — Design-contract pass, plan slice 0.11: §5 gains the unreachable-destination amendment -
  a missing destination renders as non-focusable named absence (the shipped `to: null` and quick-action
  shapes), `aria-disabled` is not an acceptable substitute because it does not cancel activation, a
  forbidden reachable action uses native disabled semantics or a named absence, and the §29 empty-state
  voice is bound as the rule migrated screens inherit. `SCR-CAR-002` gains the dated note recording the
  mechanism and the `stepAbsent` defect found in it. Consolidation of shipped behavior; no component
  changed and no owner ruling moved.
