#!/usr/bin/env python3
import json, re, subprocess, sys
from collections import Counter, defaultdict
from pathlib import Path

ROOT = Path(sys.argv[1]).resolve()
COMMIT = sys.argv[2]
OUT = ROOT / '.scratch-uma'
PATTERNS = {
    'docs': [
        ('horse|sire|foal|🏇', False),
        ('dam|mare|stable', True),
        ('stallion|colt|filly|gelding|equine|pony|thoroughbred|breeding|pairing|bloodline|pedigree|lineage|hoof|mane|tail|withers', True),
    ],
    'code': [
        ('horse|horses|sire|sires|foal|foals|mare|mares|filly|jockey|saddle|bridle|hoof|hooves|mane|paddock|tack|reins|herd|mount', True),
        ('dam|stable|wisdom|motivation|strength|endurance|luck|agility|charisma|gacha|jewel|factor|grass|sand|friend|planned|archived|account|login', True),
        ('condition gauge|pick-?up banner|share link', False),
    ],
}

def git(*args):
    return subprocess.run(['git', *args], cwd=ROOT, check=True, stdout=subprocess.PIPE, stderr=subprocess.PIPE).stdout

def tracked(path):
    return subprocess.run(['git','ls-files','--error-unmatch','--',path], cwd=ROOT, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL).returncode == 0

SOURCE_CACHE = {}

def source_lines(path):
    if path in SOURCE_CACHE:
        return SOURCE_CACHE[path]
    if tracked(path):
        data = git('show', f'{COMMIT}:{path}')
        value = [line.rstrip('\r') for line in data.decode('utf-8', errors='replace').split('\n')]
    else:
        p = ROOT / path
        value = None if not p.exists() else [line.rstrip('\r') for line in p.read_text(encoding='utf-8', errors='replace').split('\n')]
    SOURCE_CACHE[path] = value
    return value

def report_rows(mode):
    p = OUT / f'lore-{mode}-{COMMIT[:8]}.txt'
    rows=[]
    for report_line, raw in enumerate(p.read_text(encoding='utf-8').split('\n'), 1):
        if not raw or raw.startswith(f'lore-{mode}:') or re.fullmatch(r'… \[\+\d+ chars\]', raw):
            continue
        m=re.match(r'^(.*?):(\d+):(.*)$', raw)
        if m:
            rows.append({'report_line':report_line,'path':m.group(1),'line':int(m.group(2)),'snippet':m.group(3),'raw':raw,'binary':False})
        else:
            rows.append({'report_line':report_line,'path':None,'line':None,'snippet':raw,'raw':raw,'binary':True})
    return rows

def matched_terms(text, pattern, whole):
    terms = pattern.split('|')
    out=[]
    for term in terms:
        if whole:
            hit=re.search(r'(?<![A-Za-z0-9_])(?:'+re.escape(term)+r')(?![A-Za-z0-9_])', text, re.I)
        else:
            hit=re.search(re.escape(term), text, re.I)
        if hit:
            out.append(term)
    return out

summary={}
for mode in ('docs','code'):
    rows=report_rows(mode)
    by_pos=defaultdict(list)
    for i,row in enumerate(rows,1):
        if not row['binary']:
            by_pos[(row['path'],row['line'])].append(i)
    unmatched=[]; mismatch=[]; source_missing=[]; multi=[]
    for i,row in enumerate(rows,1):
        if row['binary']:
            unmatched.append({'hit':i,**row})
            continue
        lines=source_lines(row['path'])
        if lines is None or row['line'] < 1 or row['line'] > len(lines):
            source_missing.append({'hit':i,**row})
            continue
        text=lines[row['line']-1]
        row['source']=text
        passes=[]
        for pi,(pat,whole) in enumerate(PATTERNS[mode],1):
            terms=matched_terms(text,pat,whole)
            if terms:
                passes.append({'pass':pi,'pattern':pat,'terms':terms})
        if not passes:
            mismatch.append({'hit':i,'path':row['path'],'line':row['line'],'source':text,'snippet':row['snippet']})
        else:
            row['passes']=passes
        if len(by_pos[(row['path'],row['line'])])>1:
            multi.append({'hit':i,'path':row['path'],'line':row['line'],'occurrence':len(by_pos[(row['path'],row['line'])])})
    (OUT / f'lore-analysis-{mode}-{COMMIT[:8]}.json').write_text(json.dumps({'mode':mode,'rows':rows,'unmatched':unmatched,'mismatch':mismatch,'source_missing':source_missing,'multi_positions':multi},ensure_ascii=False,indent=2),encoding='utf-8')
    summary[mode]={
      'rows':len(rows),
      'binary':sum(r['binary'] for r in rows),
      'unique_positions':len(by_pos),
      'duplicate_positions':sum(1 for v in by_pos.values() if len(v)>1),
      'duplicate_rows':sum(len(v) for v in by_pos.values() if len(v)>1),
      'mismatch_rows':len(mismatch),
      'source_missing_rows':len(source_missing),
      'pass_counts':Counter(p['pass'] for r in rows for p in r.get('passes',[])),
      'term_counts':Counter(t for r in rows for p in r.get('passes',[]) for t in p['terms']),
    }
(OUT / f'lore-analysis-summary-{COMMIT[:8]}.json').write_text(json.dumps(summary,ensure_ascii=False,indent=2,default=dict),encoding='utf-8')
print(json.dumps(summary,ensure_ascii=False,indent=2,default=dict))
