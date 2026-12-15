#!/usr/bin/env python3
import json, sys
from pathlib import Path
BASE=Path(r'''D:/Projects/umamusume-laravel13/.worktrees/main-integration-20261211/.scratch-uma''')
mode=sys.argv[1]
terms=set(sys.argv[2:])
data=json.loads((BASE/'lore-rulings-provisional-e8baeb44.json').read_text(encoding='utf-8'))
for r in data[mode]:
    if r['class'] is None and (not terms or terms.intersection(r['terms'])):
        ev=(r.get('evidence') or '').replace('\r','').replace('\n','\\n')
        print(f"{r['id']} | {r['path']}:{r['line']} | {','.join(r['terms'])} | {ev}")
