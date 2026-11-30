# B-02 closeout | AUD-20261128-002
2026-11-28T11:29:28.285Z. Localhost:8000, Chromium 153.0.8010.12, source `cae5068e17fd310861e0f13cf9138358b3856b48`. Actual bundle names in measurements; no rebuild or claim of bundle-wide source parity. Isolated browser, service workers blocked; only approved GET/HEAD routes and local assets. Fresh-session read only. No setup draft or career persisted.

|Surface|Verdict|Walkthrough and remaining boundary|
|---|---|---|
|S-003|BLOCKED for full acceptance; M2 partial|Single Career form, combined trainee/costume control, optional scenario, enabled Create run and Cancel to Careers. Shop-rotation hint uses an implementation term (F03). Validation, actual cap enforcement and commit unmeasured.|
|S-004|BLOCKED for full acceptance; M2 partial|Source comes before import instructions. Paste/Upload/Paste switched locally, exposed file input then restored text entry. Copy distinguishes preview from commit. Cancel targets Careers. No file uploaded or preview body submitted; mapping, rejection and final import unmeasured.|
|S-012|BLOCKED for full acceptance; M2 partial|Entry marked as current; Review disabled with no parked draft. Enter the snapshot activated via keyboard and reached Setup. Back points to Dashboard. Wording distinguishes existing position from a new turn-one career.|
|S-013|BLOCKED for full acceptance; M2 partial|Setup marked current. Scenario, trainee, career position and current state precede notes. Eight unknown-value choices; checking one disabled its numeric input, unchecking re-enabled it. Four scenario names in select. Back targets Entry. No review POST: it parks a draft.|
|S-014|BLOCKED for full acceptance; M2 partial|Direct empty Review marked current. Explains Not provided versus Unknown, gives Edit the snapshot and skill-planner handoff. Checking acknowledgement alone did not enable Record snapshot. Review GET only used with empty session and no payload. No data-bearing review or irreversible action executed.|

S-005–S-011: **BLOCKED; RENDERED_EVIDENCE = FALSE**. Not simply missing a selected scenario. Each GET calls `SetupDraft::markVisited`; a new visit writes `visited` inside session key `career.setup`, part of the setup draft. Draft persistence excluded. No route called, no preselected identity reused. Profile consistency, six-step orientation, Global choices in wizard, cap constraints, legacy candidates, support slots and preflight gating remain UNMEASURED. This safety boundary is not a product defect. To verify, use separately authorised disposable draft state.

**Rendered results:** five pages, light/dark, widths 320/390/768/1280 at height 900, DPR 1. No document horizontal overflow at normal size. Body backgrounds verified #c3d9f2 / #050a1b. Ten 390px full-document axe-core 4.13.0 scans across WCAG 2 A/AA, 2.1 A/AA and 2.2 AA tags: zero reported violations; contrast incomplete throughout, aria-valid-attr-value also incomplete on S-014. Not conformance. Native 400% zoom: 316 CSS px viewport, DPR 4, no page-wide overflow; first Tab reached skip link on all five. Doubling root text at 320px: document width 342 on all five; consistent with B-01 shared chrome measurements, not independently proved identical cause. No reported console/page errors, HTTP failures or blocked requests in sweep.

**Frameworks:** H1/H4: snapshot current steps and empty-review feedback; H5/H9: prevents empty commit and directs user back; H6: states required information at entry and distinguishes unknown from blank; H2: F03 on creation form. Grouping: source and guidance separated on import, state sections explicit on snapshot. Keyboard navigation and native semantics sampled, not every control or AT announcement. Actual validation, recovery after failed writes, data-bearing resume and closure UNMEASURED. Four snapshot scenario names align with dated domain corpus §§2.2 and 2.8 (including Our Grand Concert); no current-release or persisted numerical correctness conclusion.

[Measurements](measurements.json) · [Interactions](interactions.json) · [Native zoom](zoom.json) · [Enlarged text](resize.json). Mobile screenshots: inputs masked; one per rendered route and theme.
- [S-003-dark](S-003-dark.png)
- [S-003-light](S-003-light.png)
- [S-004-dark](S-004-dark.png)
- [S-004-light](S-004-light.png)
- [S-012-dark](S-012-dark.png)
- [S-012-light](S-012-light.png)
- [S-013-dark](S-013-dark.png)
- [S-013-light](S-013-light.png)
- [S-014-dark](S-014-dark.png)
- [S-014-light](S-014-light.png)