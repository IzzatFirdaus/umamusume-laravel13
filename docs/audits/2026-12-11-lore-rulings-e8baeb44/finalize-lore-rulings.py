#!/usr/bin/env python3
import json
import re
from collections import Counter
from pathlib import Path

BASE = Path(r'''D:/Projects/umamusume-laravel13/.worktrees/main-integration-20261211/.scratch-uma''')
COMMIT = 'e8baeb44'

BINARY_DOCS = [
    ('docs/archive/HLF_reference/FireShot Capture 003 - Trainer Desk · New Career - [ui-improvement-suggestions.v0.build].png', 'dam', '0x319aa', 'project v0.build reference-site capture'),
    ('docs/archive/HLF_reference/screencapture-ui-improvement-suggestions-v0-build-2026-10-14-22_33_42.png', 'dam', '0x630db', 'project v0.build reference-site capture'),
    ('docs/archive/mockups/screen-a-unity-cup-strategy-v8.png', 'dam', '0x77943, 0x7edb5, 0xc1a14', 'project pre-alpha mockup'),
    ('docs/archive/mockups/screen-b-guided-strategy-v8.png', 'dam', '0x11ed02', 'project pre-alpha mockup'),
    ('docs/archive/mockups/screen-b-guided-turn-variant-1-inline-preview-v1.png', 'dam', '0x83760', 'project pre-alpha mockup'),
    ('docs/archive/mockups/screen-b-race-step-goal-v6.png', 'dam', '0x84d15', 'project pre-alpha mockup'),
    ('docs/archive/mockups/screen-e-run-list-v1.png', 'dam', '0x1062a5', 'project pre-alpha mockup'),
    ('docs/audits/2026-11-28-trainerdesk-m4-002/evidence/b03-render/S-025.png', 'dam', '0xc082', 'local app/audit render'),
    ('docs/audits/RS-UC-2026-10/screens/S07-deck-empty.png', 'dam', '0xa236', 'local app/audit render'),
    ('docs/audits/RS-UC-2026-12/screens/S07e-deck-source.png', 'dam', '0x5c97', 'local app/audit render'),
    ('docs/deprecated/Uma Musume Career Tracker System Documentation.pdf', 'dam', '0x147bbb', 'legacy career-tracker documentation'),
    ('docs/research-scratch/hfw-parity/s9/database-sources-390x844.png', 'dam', '0xfeec', 'local app/parity screenshot'),
    ('docs/archive/mockups/screen-e-run-completion-v1.png', 'pony', '0xb1ba', 'project pre-alpha mockup'),
    ('docs/archive/vibe_images/screen-e-run-completion-v1_1790492552556_2e5eecca.png', 'pony', '0xb1ba', 'byte-identical project mockup re-upload'),
]
BINARY_CODE = [
    ('resources/img/backdrop-dreamers-dawn.png', 'luck', '0x27d21', 'commissioned original artwork'),
]

CLASS_NAMES = {
    1: 'naming the banned list to forbid it',
    2: 'ordinary word, proper noun, or mechanics sense sharing banned vocabulary',
    3: 'verbatim game/client source data',
    4: "lore gate's own source pattern list",
}

def terms(row):
    values = set()
    for pattern in row.get('passes', []):
        values.update(pattern.get('terms', []))
    return sorted(values)

def is_class4(row):
    path = row.get('path')
    source = row.get('source', '')
    if path == 'tools/lore.php':
        return any(value in source for value in (
            "'horse|sire|foal|", "'dam|mare|stable'", "'stallion|colt|filly|"
        ))
    if path == 'tools/gate.py':
        return row.get('line') in (27, 28, 29, 30, 31, 32, 35, 36, 37)
    return False

def stable_is_adjective(text):
    low = text.lower()
    if re.search(r'\b(?:character|characters|container|containers|roster|rosters|team|teams|unit|units|member|members|mascot|staff|crew|owner|owners)\s+stable\b|\bstable\s+(?:of|contains|holds|house|houses)\b', low):
        return False
    if re.search(r'\b(?:a|an|the|very|perfectly|physically|technically|is|are|was|were|be|been|being|remain|remains|stay|stays|keep|keeps|and|or|but|if|when|while|until|once|should|must|can|could|will|would|not|no|fully|still|already|always|never|now|then|so|as|only|also|more|less|relatively|structurally|operationally|logically|visually|functionally)\s+stable\b', low):
        return True
    if re.search(r'\bstable\s+(?:id|ids|code|codes|count|fixture|fixtures|list|lists|order|ordering|sort|sorting|state|states|version|versions|build|builds|growth|value|values|focus|result|results|row|rows|format|formatting|selection|route|routes|path|paths|interface|key|keys|price|prices|storage|source|sources|set|sets|map|mapping|reference|references|revision|revisions|position|positions|default|defaults|configuration|config|schema|pattern|patterns|registry|contract|contracts|idempotency|numeric|monotonic|boundary|boundaries|output|input|payload|response|request)\b', low):
        return True
    return bool(re.search(r'\bstable\s+(?:across|under|at|when|after|before|during|for|with|without|over|between|within|as|than)\b', low))

def ordinary_tail(text):
    low = text.lower()
    return bool(re.search(r'\b(?:revision|date|file|response|json|log|output|input|story|record|event|message|page|section|block|row|rows|column|columns|table|list|report|array|buffer|stream|command|unix|shell|powershell|bash)\s+tail\b|\btail\s+(?:of|end|part|section|block|split|only|plus|value|values|row|rows|column|columns|table|list|command|output|input|content|contents)\b|\btail\s+-|\+\s*tail\b', low))

def ordinary_pairing(text):
    low = text.lower()
    return bool(re.search(r'\bpairing\s+(?:a|an|the|of|with|between|tiers?|rows?|entries|values?|tables?|columns?|glyphs?|letters?|logic|step|steps|rule|rules|section|sections)\b|\b(?:row|rows|table|entry|entries|tier|tiers|glyph|glyphs|letter|letters|logic|step|steps|rule|rules|section|sections)\s+pairing\b', low))

def mechanics_reason(text, hit_terms):
    low = text.lower()
    reasons = []
    if 'factor' in hit_terms and re.search(r'\b(?:factor analysis|factor inventory|factor grade|blue factor|\u2605\d+ factor|factor raises?|factor count|factor value|factor values|factor row|factor rows)\b', low):
        reasons.append('the term is an ordinary mechanics/property label, not character framing')
    if 'planned' in hit_terms and re.search(r'\bplanned\s+(?:skill|purchase|turn|route|item|items|state|action|actions|career|run)\b|\bplanning\b', low):
        reasons.append('the term is an ordinary mechanics/adjective sense, not character framing')
    if 'archived' in hit_terms and re.search(r'\barchived?\s+(?:panel|record|records|entry|entries|item|items|state|page|pages|run|turn)\b', low):
        reasons.append('the term is an ordinary archival-status adjective, not character framing')
    if 'account' in hit_terms and re.search(r'\baccount(?:\s+for|\s+id|\s+key|\s+level|-level)\b', low):
        reasons.append('the term is an ordinary technical/account sense, not character framing')
    if 'login' in hit_terms and re.search(r'\b(?:no login|login page|login flow|login screen|login endpoint|login state)\b', low):
        reasons.append('the term is an ordinary authentication-boundary sense, not character framing')
    if 'luck' in hit_terms and re.search(r'\b(?:luck stat|stat luck|luck value|luck values|luck factor|luck system)\b', low):
        reasons.append('the term is an ordinary mechanics label, not character framing')
    return reasons

def class2_reason(text, hit_terms):
    low = text.lower()
    reasons = []
    for needle, reason in (
        ('red desire', 'the proper noun “Red Desire” contains “sire”'),
        ('la dama perfetta', 'the quoted proper name “La dama perfetta” contains “dam”'),
        ('damaged', 'the substring “dam” occurs inside “damaged”'),
        ('desired', 'the substring “sire” occurs inside “desired”'),
        ('desire', 'the substring “sire” occurs inside “desire”'),
        ('surprise', 'the substring “sire” occurs inside “surprise”'),
        ('nightmare', 'the substring “mare” occurs inside “nightmare”'),
        ('detail', 'the substring “tail” occurs inside “detail”'),
        ('retail', 'the substring “tail” occurs inside “retail”'),
        ('curtail', 'the substring “tail” occurs inside “curtail”'),
    ):
        if needle in low:
            reasons.append(reason)
    if 'stable' in hit_terms and stable_is_adjective(text):
        reasons.append('“stable” is used as an ordinary adjective or technical property')
    if 'tail' in hit_terms and ordinary_tail(text):
        reasons.append('“tail” is used as an ordinary technical/documentation sense')
    if 'pairing' in hit_terms and ordinary_pairing(text):
        reasons.append('“pairing” is used as an ordinary mechanics/documentation sense')
    reasons.extend(mechanics_reason(text, hit_terms))
    return reasons

def source_data_reason(row):
    path = row.get('path') or ''
    text = row.get('source') or ''
    low = text.lower()
    if path.startswith('docs/design-research/frontend-v2-wireframes/assets/data/'):
        return 'the hit is in captured client/source data, where the term is data rather than authored framing'
    if path == 'tests/Fixtures/gametora-skills.sample.json':
        return 'the fixture stores captured client skill data; the term is data rather than authored framing'
    if path == 'config/scenarios.php' and 'good-luck charm' in low:
        return 'the configured item title is explicitly documented as verbatim client source data'
    if path == 'tests/Feature/ShopPurchasePayloadTest.php' and 'good-luck charm' in low:
        return 'the test asserts the configured verbatim client item title rather than authored framing'
    if path == 'tests/browser/legacy.spec.ts' and 'grass wonder' in low:
        return 'the test uses the verbatim client character name as source data'
    if path in ('tests/browser/skills.spec.ts', 'tests/browser/skill-detail.spec.ts') and 'recover endurance mid-race.' in low:
        return 'the test uses the verbatim client skill description from the source export'
    if path == 'docs/research-scratch/RACE-AND-SLICE-RESEARCH.md' and 'quoted **verbatim** from the source' in low:
        return 'the line explicitly quotes a verbatim source string; the term is source data rather than authored framing'
    if path == 'docs/UMAMUSUME_REFERENCE.md' and ('verbatim skill name' in low or 'client text' in low):
        return 'the line records an explicit client/source-data quotation rather than authored framing'
    if path == 'docs/deprecated/REVIEW-2026-09-30.md' and 'verbatim source data' in low:
        return 'the line explicitly identifies the quoted client skill name as source data'
    if path == 'docs/research-scratch/REFERENCE-GUIDE-BUILD-CHAIN.md' and 'client text' in low and ('official string' in low or 'client text' in low):
        return 'the line identifies the quoted value as client source text rather than authored framing'
    return None

def class1_reason(row):
    path = row.get('path') or ''
    text = row.get('source') or ''
    low = text.lower()
    rule_path = path in ('AGENTS.md', 'PRD.md', 'DESIGN.md', 'docs/research-scratch/GOVERNANCE.md') or path.startswith('docs/adr/')
    strong = r'\b(?:banned|forbidden|prohibited|must not|must never|never use|not use|without using|lore[- ]?(?:violation|ban|rule|integrity|vocabulary)|c-4|lore-ignore-line|allowed hit class|lore guardian|grep[^\n]{0,80}(?:banned|vocabulary)|(?:banned|forbidden|prohibited)[^\n]{0,80}vocabulary)\b'
    if rule_path and re.search(strong, low):
        return 'the rules, registry, product, design, or ADR line names prohibited vocabulary to forbid or govern it'
    if re.search(strong, low):
        return 'the line explicitly names prohibited vocabulary to forbid or govern it'
    return None

def classify(row):
    if row.get('binary'):
        return None, None, 'unexplained'
    if is_class4(row):
        return 4, 'the line is part of the lore gate’s own banned-pattern source list', 'gate-source'
    hit_terms = terms(row)
    c2 = class2_reason(row.get('source') or '', hit_terms)
    if c2:
        return 2, '; '.join(c2), 'ordinary-or-mechanics-sense'
    c3 = source_data_reason(row)
    if c3:
        return 3, c3, 'source-data'
    c1 = class1_reason(row)
    if c1:
        return 1, c1, 'rule-context'
    return None, None, 'unexplained'

def decode_gate_octal_escapes(text):
    return re.sub(r'\\([0-7]{3})', lambda match: chr(int(match.group(1), 8)), text)

def classify_binary(mode, row, index):
    rows = BINARY_DOCS if mode == 'docs' else BINARY_CODE
    if index >= len(rows):
        raise RuntimeError(f'{mode}: binary row {index + 1} has no evidence mapping')
    path, term, offset, provenance = rows[index]
    basename = path.rsplit('/', 1)[-1]
    raw = row.get('raw', '')
    normalized_raw = decode_gate_octal_escapes(raw)
    byte_form = basename.encode('utf-8').decode('latin-1')
    if basename not in normalized_raw and byte_form not in normalized_raw:
        raise RuntimeError(f'{mode}: binary mapping order mismatch at {index + 1}: {basename!r} not in {normalized_raw!r}')
    rationale = (
        f'compressed-byte collision: {term!r} at {offset}; provenance is {provenance}; '
        'not game/client source data and not gate source; no C-4 class 1–4 evidence'
    )
    return {
        'id': f'{mode}-{index + 1:06d}',
        'mode': mode,
        'report_line': row.get('report_line'),
        'path': path,
        'line': None,
        'terms': [term],
        'class': None,
        'class_name': 'UNEXPLAINED',
        'ruling': f'UNEXPLAINED: Guardian ruling required: {rationale}.',
        'evidence': rationale,
        'evidence_class': 'direct-byte-and-provenance-observation',
        'kind': 'binary-compressed-collision',
    }

output = {}
summary = {}
for mode in ('docs', 'code'):
    analysis = json.loads((BASE / f'lore-analysis-{mode}-{COMMIT}.json').read_text(encoding='utf-8'))
    records = []
    binary_index = 0
    for row in analysis['rows']:
        if row.get('binary'):
            records.append(classify_binary(mode, row, binary_index))
            binary_index += 1
            continue
        cls, rationale, kind = classify(row)
        ruling = (
            f'Class {cls}: {rationale}.'
            if cls is not None
            else 'UNEXPLAINED: Guardian ruling required: evidence establishes no allowed C-4 class for this hit.'
        )
        records.append({
            'id': f'{mode}-{len(records) + 1:06d}',
            'mode': mode,
            'report_line': row.get('report_line'),
            'path': row.get('path'),
            'line': row.get('line'),
            'terms': terms(row),
            'class': cls,
            'class_name': CLASS_NAMES.get(cls, 'UNEXPLAINED'),
            'ruling': ruling,
            'evidence': row.get('source'),
            'evidence_class': 'direct-candidate-source-line' if row.get('source') is not None else 'direct-report-row',
            'kind': kind,
        })
    expected_binary = len(BINARY_DOCS if mode == 'docs' else BINARY_CODE)
    if binary_index != expected_binary:
        raise RuntimeError(f'{mode}: binary count mismatch: {binary_index} != {expected_binary}')
    output[mode] = records
    summary[mode] = {
        'rows': len(records),
        'class_counts': {str(k): v for k, v in sorted(Counter(r['class'] for r in records).items(), key=lambda item: (item[0] is not None, item[0]))},
        'unexplained': sum(r['class'] is None for r in records),
        'binary_rows': binary_index,
        'evidence_classes': dict(Counter(r['evidence_class'] for r in records)),
    }

with (BASE / f'lore-rulings-final-{COMMIT}.jsonl').open('w', encoding='utf-8', newline='\n') as handle:
    for mode in ('docs', 'code'):
        for record in output[mode]:
            handle.write(json.dumps(record, ensure_ascii=False, sort_keys=True) + '\n')

for mode in ('docs', 'code'):
    with (BASE / f'lore-ledger-{mode}-final-{COMMIT}.jsonl').open('w', encoding='utf-8', newline='\n') as handle:
        for record in output[mode]:
            handle.write(json.dumps(record, ensure_ascii=False, sort_keys=True) + '\n')

lines = [
    '# Candidate-bound lore ruling ledger',
    '',
    f'- Candidate commit: `e8baeb4431c59f02c7689bbf03f10f5886132d9a`',
    f'- Candidate tree: `c335250d9701794f717a6865035b6e8d9f16d6d0`',
    '- Scope: exact lore-gate report rows; duplicate rows preserved; one ruling per row.',
    '- Ruling boundary: only evidence-backed C-4 classes 1–4 are ruled. Unsupported hits remain UNEXPLAINED.',
    '- Binary boundary: compressed-byte collisions are evidence-classified but remain UNEXPLAINED.',
    '',
    '## Counts',
    '',
    '| Mode | Rows | Class 1 | Class 2 | Class 3 | Class 4 | UNEXPLAINED | Binary |',
    '|---|---:|---:|---:|---:|---:|---:|---:|',
]
for mode in ('docs', 'code'):
    counts = Counter(r['class'] for r in output[mode])
    lines.append(f"| {mode} | {len(output[mode])} | {counts[1]} | {counts[2]} | {counts[3]} | {counts[4]} | {counts[None]} | {summary[mode]['binary_rows']} |")
lines.extend(['', '## Per-hit rulings', ''])
for mode in ('docs', 'code'):
    lines.extend([f'### {mode}', ''])
    for record in output[mode]:
        location = record['path'] if record['line'] is None else f"{record['path']}:{record['line']}"
        terms_text = ','.join(record['terms'])
        lines.append(f"- `{record['id']}` | `{location}` | `{terms_text}` | {record['ruling']}")
    lines.append('')

(BASE / f'lore-ledger-final-{COMMIT}.md').write_text('\n'.join(lines), encoding='utf-8', newline='\n')
(BASE / f'lore-ledger-summary-{COMMIT}.json').write_text(json.dumps(summary, ensure_ascii=False, indent=2), encoding='utf-8', newline='\n')

binary_lines = [
    '# Binary lore-hit evidence',
    '',
    f'- Candidate commit: `e8baeb4431c59f02c7689bbf03f10f5886132d9a`',
    '- Finding: all 15 binary hits are compressed-byte collisions; none supports C-4 classes 1–4.',
    '- Disposition: every row remains UNEXPLAINED; Guardian ruling required.',
    '',
    '| Mode | Path | Byte term | Offset | Provenance | Ruling |',
    '|---|---|---|---|---|---|',
]
for mode, rows in (('docs', BINARY_DOCS), ('code', BINARY_CODE)):
    for path, term, offset, provenance in rows:
        binary_lines.append(f"| {mode} | `{path}` | `{term}` | `{offset}` | {provenance} | UNEXPLAINED: Guardian ruling required |")
(BASE / f'lore-binary-evidence-{COMMIT}.md').write_text('\n'.join(binary_lines) + '\n', encoding='utf-8', newline='\n')

print(json.dumps(summary, ensure_ascii=False, indent=2))
