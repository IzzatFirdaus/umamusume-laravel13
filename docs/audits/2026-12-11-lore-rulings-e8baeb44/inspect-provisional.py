#!/usr/bin/env python3
import json
from collections import Counter, defaultdict
from pathlib import Path
BASE=Path(r'''D:/Projects/umamusume-laravel13/.worktrees/main-integration-20261211/.scratch-uma''')
data=json.loads((BASE/'lore-rulings-provisional-e8baeb44.json').read_text(encoding='utf-8'))
for mode in ('docs','code'):
    print('\nMODE',mode)
    for cls in (1,2,3,4):
        rows=[r for r in data[mode] if r['class']==cls]
        print('CLASS',cls,'COUNT',len(rows),'PATHS',Counter(r['path'] for r in rows).most_common(20))
    for cls in (1,3):
        print('\nCLASS',cls,'ROWS')
        for r in data[mode]:
            if r['class']==cls:
                ev=(r.get('evidence') or '').replace('\r','').replace('\n','\\n')
                print(f"{r['id']} | {r['path']}:{r['line']} | {','.join(r['terms'])} | {r['rationale']} | {ev}")
