# Shared surfaces

Final: enlarged widths share some chrome constraints but separate deck wrapping, Legacy minimum width, table and pager behaviours; see [measurements](evidence/final/accessibility.md). No shared WCAG failure established.

Race identity and grade carried from slot list to detail. Review source name carried from queue to detail, but copy described a different entity type (F11). [B-07 closeout](evidence/b07-render/README.md)

F07 not reproduced in Legacy comparison. Available candidate includes run number, and only one saved pair is selectable. Catalog links sampled without assuming names uniquely identify all records. [B-06 closeout](evidence/b06-render/README.md)

Shared Veteran label collides between distinct careers in both library selection and comparison. Source-run mapping for sampled detail verified independently of that label. [B-05 closeout](evidence/b05-render/README.md)

Cockpit says secured where same-career detail says Estimated. Counts agree; certainty differs (F06). [B-04 closeout](evidence/b04-render/README.md)

Same Unity Cup fixture: one logged turn at 67, 173 SP on cockpit, log and planner; unrecorded Energy consistent. Completed URA fixture kept separate. [B-03 evidence](evidence/b03-render/README.md)

B-02: historical import describes row-based CSV preview; snapshot screens describe an in-progress position rather than a turn-one start. Both expose a way back before commitment. No observed state transfer across the two workflows. [B-02 closeout and evidence](evidence/b02-render/README.md)

**Current disposition:** B-01 supplementary checks complete; earlier source-only and unmeasured statements are dated checkpoints. F01 and F02 unchanged. [B-01 closeout](evidence/b01-render/closeout.md).

`resources/js/spa.ts` mounts the shared theme and, on successful component-changing navigation without validation errors, focuses the first main heading or h1 on nextTick. That condition excludes same-component visits. Actual order, focus obstruction and restoration remain unmeasured. Three shell layouts and their navigation are accounted for in the inventory; route count does not establish discoverability. S-017 repeats one null-presentation defect across two components. No evidence extends that finding to every view. Turn, Energy, Mood and snapshot consistency need the same record and turn on both surfaces.

## Dashboard and Career list | OBSERVED_RENDERED
Matched Dashboard cockpit link and Career list row by identical href without opening it. Unity Cup sample: Dashboard TURN 1 of 72, with explicit “Turn 1 logged · imported at turn 67”; list 67 / 72, Senior Year · Early October, Active. Calendar position agrees. `DashboardController.php:182-224` distinguishes logged and decision turns deliberately. This is not evidence of data corruption. Energy explicitly unrecorded on Dashboard; no equivalent Energy or Mood observation in sampled row. Do not generalise to all careers. Both pages share working mobile More and heading-focus behaviour.
