# WCAG 2.2 AA | no conformance determination

Final: [targeted text, zoom, focus and palette checks](evidence/final/accessibility.md). No WCAG conformance determination. Older checkpoints describe their own batch only.

Preferences, Help, 404: three mobile light axe scans without reported violations, native 400% no page-wide overflow. Enlarged-text widths retained; no conformance verdict. [B-08 closeout](evidence/b08-render/README.md)

Ten default mobile light scans returned no reported violations. Spark disclosure restored trigger focus on Escape. Enlarged-text widths retained for final consolidation. [B-07 closeout](evidence/b07-render/README.md)

Legacy builder: two unnamed guest inputs and 20 listitem failures; F08/F09. Eight other light mobile scans had no violations reported. Enlarged-text widths retained. [B-06 closeout](evidence/b06-render/README.md)

Four light mobile axe scans reported no violation. Two distinct record controls had identical accessible names; F07 is an identification issue, not an automated conformance verdict. Enlarged-text widths retained in closeout. [B-05 closeout](evidence/b05-render/README.md)

Five B-04 mobile light axe scans: no reported violations. Enlarged text widened Unity board to 385px at 320px; no normal-size page overflow. Event and item detail triggers regained focus after Escape. [B-04 closeout](evidence/b04-render/README.md)

S-026: two definition-list errors verified; other 14 mobile light scans reported no violation. No full AT conformance claim. Enlarged overflow tracked once across four surfaces. [B-03 evidence](evidence/b03-render/README.md)

B-02: ten 390px default-state axe scans, zero violations reported; contrast incomplete. Both themes and four widths measured. Native 400% zoom no document-wide overflow; doubled root text at 320px produced 342px width throughout. [B-02 closeout and evidence](evidence/b02-render/README.md)

**Current disposition:** Native 400% zoom and enlarged-control reach now measured. Exact axe coverage and exclusions below via closeout. [B-01 closeout](evidence/b01-render/closeout.md).

No criterion passed or failed on rendered evidence. Source: S-005 radio binds checked/describedby; S-017 loading status and failure alert; global heading-focus hook skips validation redirects. These demonstrate implementation intent, not accessible names, announcements or successful navigation. No axe scan.

|Criterion|Method still needed on all applicable surfaces|Result|
|---|---|---|
|1.3.1, 4.1.2|Inspect accessibility trees, nested labels, names and values|UNMEASURED|
|1.4.1, 1.4.3, 1.4.11|Compare colour-independent cues and computed contrast in both themes|UNMEASURED|
|1.4.4, 1.4.10|200% text and 400% zoom; measure overflow and clipped controls|UNMEASURED|
|2.1.1, 2.1.2, 2.4.3, 2.4.7, 2.4.11|Traverse controls, dialogs, restoration and sticky chrome by keyboard|UNMEASURED|
|2.5.7, 2.5.8|Exercise drag alternatives; measure 24px target/spacing and applicable exceptions separately from 44px house rule|UNMEASURED|
|2.4.6, 3.2.6, 3.3.1, 3.3.2, 3.3.3, 3.3.7|Review labels, help, errors and repeated entry across steps|UNMEASURED|
|4.1.3|Observe live region updates without moving focus|UNMEASURED|
Other criteria not assessed for applicability.

## B-01 measured exceptions to initial coverage
Both pages: eight axe scans altogether (390/1280 × two themes × two routes), zero reported violations for selected WCAG A/AA tags. No blanket pass. One main and H1 per route; SC 2.4.3 sampled: skip link first, route heading focused after keyboard navigation; mobile More restores focus on Escape. Open More links measured 304×44 at 320 and 374×44 at 390. F02 violates house target guidance, not established as SC 2.5.8 failure. Root font 32px at 320px: page widths 372 and 343; no demonstrated loss under SC 1.4.4. Native 400% zoom, full focus obstruction, contrast over artwork and AT announcements remain unverified. [Evidence](evidence/b01-render/verified-metrics.json).
