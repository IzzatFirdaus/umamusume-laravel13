#!/usr/bin/env python3
import json
from collections import Counter, defaultdict
from pathlib import Path

BASE = Path(r'''D:/Projects/umamusume-laravel13/.worktrees/main-integration-20261211/.scratch-uma''')
prov = json.loads((BASE/'lore-rulings-provisional-e8baeb44.json').read_text(encoding='utf-8'))
summary = {}
for mode, records in prov.items():
    rows = [r for r in records if r['class'] is None]
    by_path = Counter((r['path'] or '<binary>') for r in rows)
    by_term = Counter(t for r in rows for t in r['terms'])
    by_path_term = Counter((r['path'] or '<binary>', tuple(r['terms'])) for r in rows)
    samples = {}
    for key in sorted(by_path_term):
        sample = next(r for r in rows if (r['path'] or '<binary>', tuple(r['terms'])) == key)
        samples[f'{key[0]} :: {",".join(key[1])}'] = {
            'count': by_path_term[key],
            'example': sample.get('evidence'),
            'example_line': sample.get('line'),
            'report_line': sample.get('report_line'),
        }
    summary[mode] = {
        'unexplained': len(rows),
        'by_path': dict(by_path.most_common()),
        'by_term': dict(by_term.most_common()),
        'by_path_term': samples,
    }
(BASE/'lore-unexplained-summary-e8baeb44.json').write_text(json.dumps(summary, ensure_ascii=False, indent=2), encoding='utf-8')
print(json.dumps(summary, ensure_ascii=False, indent=2))
