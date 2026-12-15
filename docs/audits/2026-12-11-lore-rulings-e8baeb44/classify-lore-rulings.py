#!/usr/bin/env python3
import json, re
from collections import Counter
from pathlib import Path

BASE = Path(r'''D:/Projects/umamusume-laravel13/.worktrees/main-integration-20261211/.scratch-uma''')

def terms(row):
    out=[]
    for p in row.get('passes',[]): out += p.get('terms',[])
    return sorted(set(out))

def source_data_path(path):
    return path.startswith('docs/design-research/frontend-v2-wireframes/assets/data/')

def is_class4(row):
    p=row.get('path')
    if p == 'tools/lore.php':
        return any(x in row.get('source','') for x in ["'horse|sire|foal|", "'dam|mare|stable'", "'stallion|colt|filly|"])
    if p == 'tools/gate.py':
        return row.get('line') in (27,28,29,30,31,32,35,36,37)
    return False

def class2_reason(text):
    low=text.lower()
    reasons=[]
    for needle,reason in [
        ('red desire','the proper noun “Red Desire” contains “sire”'),
        ('la dama perfetta','the quoted proper name “La dama perfetta” contains “dam”'),
        ('desired','the substring “sire” occurs inside “desired”'),
        ('desire','the substring “sire” occurs inside “desire”'),
        ('surprise','the substring “sire” occurs inside “surprise”'),
        ('damaged','the substring “dam” occurs inside “damaged”'),
        ('demand','the substring “dam” occurs inside “demand”'),
        ('command','the substring “dam” occurs inside “command”'),
        ('nightmare','the substring “mare” occurs inside “nightmare”'),
        ('detail','the substring “tail” occurs inside “detail”'),
        ('retail','the substring “tail” occurs inside “retail”'),
        ('curtail','the substring “tail” occurs inside “curtail”'),
    ]:
        if needle in low: reasons.append(reason)
    if re.search(r'\bstable\s+(?:growth|value|build|version|state|order|sort|ordering|across|under|at|when|is|are|remains|without|for)\b', low):
        reasons.append('“stable” is used as an ordinary adjective')
    elif re.search(r'\bstable\b', low) and not re.search(r'\b(?:character|container|roster|team|unit|member|mascot|staff|crew|owner)\s+stable\b|\bstable\s+(?:of|contains|holds|house|houses)\b', low):
        reasons.append('“stable” is used as an ordinary adjective or technical property')
    return reasons

def class1_reason(row):
    text=row.get('source','')
    low=text.lower()
    path=row.get('path','') or ''
    if path in {'AGENTS.md','docs/research-scratch/GOVERNANCE.md','PRD.md','DESIGN.md'}:
        return 'the line names prohibited lore vocabulary or a required lore form'
    if path.startswith('docs/adr/'):
        return 'the ADR names prohibited lore vocabulary or a required lore form'
    if re.search(r'\b(?:banned|forbidden|prohibited|must not|must never|never use|no |not use|avoid|without using|replace(?:s|d)?|eliminat(?:e|ed|es|ion)|removed|out of scope|lore[- ]?(?:violation|ban|rule|integrity|vocabulary)|c-4)\b', low):
        if re.search(r'\b(?:horse|horses|sire|sires|dam|dams|mare|mares|foal|foals|stallion|colt|filly|gelding|equine|pony|thoroughbred|breeding|pairing|bloodline|pedigree|lineage|hoof|mane|tail|withers|stable|gacha|jewel|factor|grass|sand|friend|planned|archived|account|login)\b|🏇', low):
            return 'the line names prohibited lore vocabulary to forbid, replace, or eliminate it'
    return None

def class3_reason(row):
    path=row.get('path','') or ''
    text=row.get('source','')
    if source_data_path(path):
        return 'the hit is in captured client/source data, where the term is data rather than authored framing'
    if path.endswith('.json') and ('support' in path or 'skill' in path or 'race' in path):
        return 'the hit is in captured client/source data, where the term is data rather than authored framing'
    if re.search(r'[\x60"“](?:[^\x60"”\n]*(?:horse|sire|dam|mare|foal|stallion|colt|filly|gelding|equine|pony|thoroughbred|breeding|pairing|bloodline|pedigree|lineage|hoof|mane|tail|withers)[^\x60"”\n]*)[\x60"”]', text, re.I):
        if re.search(r'client|official|source string|raw |verbatim|locali[sz]ation|skill|race|card|title|legend|name', text, re.I):
            return 'the hit is a verbatim client/source-data name, not authored character framing'
    return None

def classify(row):
    if row.get('binary'):
        return None, None, 'binary file; compressed-byte match does not establish an allowed C-4 sense'
    if is_class4(row):
        return 4, 'the line is part of the lore gate’s own banned-pattern source list', 'gate-source'
    c2=class2_reason(row.get('source',''))
    c1=class1_reason(row)
    if c1 and c2:
        return 1, c1, 'rule-context'
    if c2:
        return 2, '; '.join(c2), 'substring-or-proper-noun'
    if c1:
        return 1, c1, 'rule-context'
    c3=class3_reason(row)
    if c3:
        return 3, c3, 'source-data'
    return None, None, None

out={}
for mode in ('docs','code'):
    data=json.loads((BASE/f'lore-analysis-{mode}-e8baeb44.json').read_text(encoding='utf-8'))
    records=[]
    for i,row in enumerate(data['rows'],1):
        cls,rationale,kind=classify(row)
        records.append({
            'id':f'{mode}-{i:06d}', 'mode':mode, 'report_line':row['report_line'],
            'path':row.get('path'), 'line':row.get('line'),
            'terms':terms(row), 'class':cls, 'class_name':{1:'naming the banned list to forbid it',2:'substring inside ordinary word or proper noun',3:'verbatim game/client source data',4:'lore gate’s own source pattern list'}.get(cls,'UNEXPLAINED'),
            'rationale':rationale or 'Guardian ruling required: evidence establishes no allowed C-4 class for this hit.',
            'ruling':f'Class {cls}: {rationale}' if cls else 'UNEXPLAINED: Guardian ruling required: '+('binary file; compressed-byte match does not establish an allowed C-4 sense' if row.get('binary') else 'evidence establishes no allowed C-4 class for this hit.'),
            'evidence':None if row.get('binary') else row.get('source',''),
            'kind':kind or 'unexplained'
        })
    out[mode]=records
(BASE/'lore-rulings-provisional-e8baeb44.json').write_text(json.dumps(out,ensure_ascii=False,indent=2),encoding='utf-8')

for mode,records in out.items():
    print(mode, len(records), Counter(r['class'] for r in records), Counter(r['kind'] for r in records))
