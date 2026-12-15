#!/usr/bin/env python3
import json
from pathlib import Path
BASE = Path(r'''D:/Projects/umamusume-laravel13/.worktrees/main-integration-20261211/.scratch-uma''')
data = json.loads((BASE/'lore-unexplained-summary-e8baeb44.json').read_text(encoding='utf-8'))
for mode, summary in data.items():
    print(f'=== {mode} unexplained={summary["unexplained"]} ===')
    print('BY TERM')
    for term, count in summary['by_term'].items():
        print(f'{count:4} {term}')
    print('BY PATH')
    for path, count in summary['by_path'].items():
        print(f'{count:4} {path}')
