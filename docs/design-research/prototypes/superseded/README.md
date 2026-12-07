# Superseded prototypes

These files are kept for the record and are **not** the current design. They sit in a
subfolder so `gate.py`, which sweeps `prototypes/*.html`, stops treating them as live artifacts.

The first four were retired on 2026-09-27 when the scenario-aware work converged on one layout.
The remaining three were retired on 2026-12-06: the app they described has shipped, and the
shipped palette (Azure Daybreak / Midnight Circuit / EVA-01) replaced every colour they declare,
so no prototype hex is a shipped token any more and gate G-4 reports 123 raw-hex findings across them. Repainting
them is design work, not a stale-value remap, and they are research records rather than spec.

| File                                       | Superseded by                     | Why                                                                                                                                                                                                             |
| ------------------------------------------ | --------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `screen-a-dashboard.html`                  | `screen-a-scenario-v10.html`   | Single-scenario URA dashboard. No scenario switching, so it cannot demonstrate §10n conformance. Its stat band header is a solid `#106F9F` with white text, which is not the tint system in `DESIGN.md` §3.6.   |
| `screen-b-guided-v1-inline-preview.html`   | `screen-a-scenario-v10.html`   | One of two guided-input layout variations. The variation was dropped when the layout converged; the guided input now lives in the same spine as the dashboard. Its band header carries no tint tokens at all.   |
| `screen-b-guided-v2-side-preview.html`     | `screen-a-scenario-v10.html`   | The other variation. Its preview column sits beside the choices, and it shipped a real defect where the preview rendered **above** them. Dropped for the reasons in `DESIGN.md` §11.                            |
| `screen-e-scenario-switch.html`            | `screen-a-scenario-v10.html`   | The first scenario-switching build. v10 absorbs it and adds the stat band grade derivation, the trainee side rail, and the per-column band rules.                                                               |
| `screen-a-scenario-v10.html`               | `resources/js/pages/Career/Cockpit.vue`   | The scenario-aware dashboard this file specified now ships as the Career Cockpit. Every colour it declares predates the Azure Daybreak rework (`8fd7e18e`), so it is not a token map for the shipped theme.     |
| `screen-c-event-v1-inline.html`            | `resources/js/pages/Career/EventDecision.vue` | The in-line event decision layout now ships as EventDecision. Same palette obsolescence as the row above; gate G-4 fails every hex in the file.                                                            |
| `screen-c-event-v2-preview-column.html`    | `resources/js/pages/Career/EventDecision.vue` | The preview-column variant of the same decision surface. Retired for the same reason: shipped implementation plus a palette it no longer shares.                                                            |

Reading these for art direction is fine. Reading them for labels, tokens or layout is not: read
the shipped page named in the table, and treat `DESIGN.md` plus `resources/css/app.css` as the
only current statement of the palette.
