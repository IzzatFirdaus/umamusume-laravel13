# Appearance proposals A/B/C disposition 2026-12-16

Evaluated, NOT implemented. DESIGN.md §2.4 ("The three pilot palettes are preserved unchanged from
their accepted values", with the table naming `#9C287E` and `#AB2340`) and §2.1's 1.2:1 stripe guard
make any palette change a design-policy amendment, which is the owner's decision. The CSS comment
also records the current values as an accepted, frozen harness successor.

## Measured (WCAG relative-luminance formula, brand-chrome `#2455C9`)

| Option | Special Week | Ratio | Gold Ship | Ratio | Clears 1.2 |
| --- | --- | --- | --- | --- | --- |
| Current | `#9C287E` | 1.06608 | `#AB2340` | 1.05640 | no (reproduces the recorded baseline exactly) |
| A | `#8F2573` | 1.20063 | `#9C203A` | 1.20010 | by 0.0001 for Gold Ship |
| B | keep values, narrow decorative exemption | - | - | - | only by changing the guard |
| C | `#8C2471` | 1.23483 | `#991F39` | 1.23310 | with a 0.033-0.035 margin |

## Assessment

- A meets the guard with effectively no margin on Gold Ship; any rounding differs across
  evaluators. C meets it with a real margin and is the most defensible technically.
- B keeps the palette but weakens the evaluator, which is disallowed for me to implement.
- Each option also changes `--color-primary-action` if applied to both roles (the pair is
  overridden together per DESIGN §2.4), so the evaluation must include action-boundary checks,
  not only the stripe.
- `--color-brand-accent-ink` is a separate role; C's Special Week ink already equals `#8C2471`.

## Recommendation

Owner chooses. If amendment is accepted, C, then re-run `python tools/verify-appearance.py` and the
browser appearance specs before any adoption. Nothing was changed in this pass.
