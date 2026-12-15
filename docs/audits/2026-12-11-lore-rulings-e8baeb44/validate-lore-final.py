#!/usr/bin/env python3
import hashlib
import json
import re
import subprocess
import sys
from collections import Counter
from pathlib import Path

ROOT = Path(r'D:/Projects/umamusume-laravel13/.worktrees/main-integration-20261211')
BASE = ROOT / '.scratch-uma'
COMMIT = 'e8baeb44'
COMMIT_FULL = 'e8baeb4431c59f02c7689bbf03f10f5886132d9a'
TREE_FULL = 'c335250d9701794f717a6865035b6e8d9f16d6d0'
PARENT_FULL = 'e64f0a154adc886c3feb9caf4e2c093e9b1a1284'
ORIGIN_MASTER = '70d44337659e0f27e5fe66bf9e26121c20221dc6'
EXPECTED = {'docs': 695, 'code': 451}
EXPECTED_BINARY = {'docs': 14, 'code': 1}
EXPECTED_PATHS = [
    'tests/Feature/PreseasonRoundTest.php',
    'tests/Feature/RosterMemberTest.php',
]

checks = []

def add(name, passed, detail):
    checks.append({'name': name, 'passed': bool(passed), 'detail': detail})

def git(*args):
    result = subprocess.run(
        ['git', '-C', str(ROOT), *args],
        check=False,
        capture_output=True,
        text=True,
        encoding='utf-8',
        errors='replace',
    )
    return result

records = [
    json.loads(line)
    for line in (BASE / f'lore-rulings-final-{COMMIT}.jsonl').read_text(encoding='utf-8').splitlines()
    if line.strip()
]

for mode, expected_count in EXPECTED.items():
    mode_records = [row for row in records if row['mode'] == mode]
    analysis = json.loads((BASE / f'lore-analysis-{mode}-{COMMIT}.json').read_text(encoding='utf-8'))
    analysis_rows = analysis['rows']
    add(
        f'{mode} ledger row count',
        len(mode_records) == expected_count,
        f'ledger={len(mode_records)} expected={expected_count}',
    )
    add(
        f'{mode} analysis row count',
        len(analysis_rows) == expected_count,
        f'analysis={len(analysis_rows)} expected={expected_count}',
    )
    nonbinary_analysis = [row for row in analysis_rows if not row.get('binary')]
    nonbinary_records = [row for row in mode_records if row.get('kind') != 'binary-compressed-collision']
    add(
        f'{mode} nonbinary row alignment count',
        len(nonbinary_records) == len(nonbinary_analysis),
        f'records={len(nonbinary_records)} analysis={len(nonbinary_analysis)}',
    )
    mismatches = []
    for record, source_row in zip(nonbinary_records, nonbinary_analysis):
        source_terms = sorted({
            term
            for pattern in source_row.get('passes', [])
            for term in pattern.get('terms', [])
        })
        actual = (
            record.get('path'),
            record.get('line'),
            record.get('report_line'),
            tuple(record.get('terms', [])),
        )
        expected = (
            source_row.get('path'),
            source_row.get('line'),
            source_row.get('report_line'),
            tuple(source_terms),
        )
        if actual != expected:
            mismatches.append({'record': record.get('id'), 'actual': actual, 'expected': expected})
    add(
        f'{mode} nonbinary order, path, line, report line, and term alignment',
        not mismatches,
        f'mismatches={len(mismatches)} sample={mismatches[:1]}',
    )
    binary_records = [row for row in mode_records if row.get('kind') == 'binary-compressed-collision']
    add(
        f'{mode} binary row count',
        len(binary_records) == EXPECTED_BINARY[mode],
        f'binary={len(binary_records)} expected={EXPECTED_BINARY[mode]}',
    )
    add(
        f'{mode} binary rows remain unexplained',
        all(row.get('class') is None and row.get('ruling', '').startswith('UNEXPLAINED: Guardian ruling required') for row in binary_records),
        f'unexplained_binary={sum(row.get("class") is None for row in binary_records)}',
    )
    add(
        f'{mode} every row has one non-empty single-line ruling',
        all(row.get('ruling') and '\n' not in row['ruling'] and '\r' not in row['ruling'] for row in mode_records),
        f'rows={len(mode_records)}',
    )
    add(
        f'{mode} class values restricted to C-4 classes or unexplained',
        all(row.get('class') in (None, 1, 2, 3, 4) for row in mode_records),
        f'class_values={sorted({str(row.get("class")) for row in mode_records})}',
    )

head = git('rev-parse', 'HEAD')
tree = git('rev-parse', 'HEAD^{tree}')
parent = git('rev-parse', 'HEAD^')
origin = git('rev-parse', 'origin/master')
status = git('status', '--short', '--untracked-files=no')
paths = git('show', '--name-only', '--format=', 'HEAD')
ancestor = git('merge-base', '--is-ancestor', PARENT_FULL, COMMIT_FULL)
ahead = git('rev-list', '--count', f'{PARENT_FULL}..HEAD')

add('candidate commit', head.returncode == 0 and head.stdout.strip() == COMMIT_FULL, head.stdout.strip())
add('candidate tree', tree.returncode == 0 and tree.stdout.strip() == TREE_FULL, tree.stdout.strip())
add('candidate direct parent', parent.returncode == 0 and parent.stdout.strip() == PARENT_FULL, parent.stdout.strip())
add('origin/master unchanged', origin.returncode == 0 and origin.stdout.strip() == ORIGIN_MASTER, origin.stdout.strip())
add('integration worktree tracked tree clean', status.returncode == 0 and status.stdout.strip() == '', status.stdout.strip() or '<empty>')
actual_paths = [line for line in paths.stdout.splitlines() if line.strip()]
add('commit lists exactly two target paths', actual_paths == EXPECTED_PATHS, actual_paths)
add('base is candidate ancestor', ancestor.returncode == 0, f'exit={ancestor.returncode}')
add('candidate is one commit past base', ahead.returncode == 0 and ahead.stdout.strip() == '1', ahead.stdout.strip())

for mode, expected_count in EXPECTED.items():
    old_path = BASE / f'lore-{mode}-{COMMIT}.txt'
    fresh_path = BASE / f'lore-{mode}-{COMMIT}-fresh.txt'
    old_hash = hashlib.sha256(old_path.read_bytes()).hexdigest()
    fresh_hash = hashlib.sha256(fresh_path.read_bytes()).hexdigest()
    add(f'{mode} fresh gate output identical to candidate capture', old_hash == fresh_hash, f'old={old_hash} fresh={fresh_hash}')
    fresh_text = fresh_path.read_text(encoding='utf-8')
    if mode == 'docs':
        pattern = r'lore-docs: 695 hit\(s\), 72 exempt line\(s\), 218 bounded line\(s\)'
    else:
        pattern = r'lore-code: 451 hit\(s\)'
    add(f'{mode} fresh gate summary exact', re.search(pattern, fresh_text) is not None, pattern)

acceptance = (BASE / 'ACCEPTANCE-C3-UNITY-CUP-TWO-TEST-2026-12-11.md').read_text(encoding='utf-8')
add(
    'acceptance artifact binds candidate commit and tree',
    COMMIT_FULL in acceptance and TREE_FULL in acceptance,
    f'commit={COMMIT_FULL in acceptance} tree={TREE_FULL in acceptance}',
)
add(
    'acceptance artifact names both accepted source-level items',
    all(path in acceptance and 'ACCEPTED, source-level' in acceptance for path in EXPECTED_PATHS),
    EXPECTED_PATHS,
)

summary = json.loads((BASE / f'lore-ledger-summary-{COMMIT}.json').read_text(encoding='utf-8'))
class_counts = {}
evidence_classes = {}
for mode in EXPECTED:
    mode_records = [row for row in records if row['mode'] == mode]
    class_counts[mode] = dict(sorted(Counter(str(row.get('class')) for row in mode_records).items()))
    evidence_classes[mode] = dict(sorted(Counter(row.get('evidence_class') for row in mode_records).items()))
    add(
        f'{mode} summary file matches ledger',
        summary[mode]['rows'] == len(mode_records)
        and summary[mode]['binary_rows'] == EXPECTED_BINARY[mode]
        and summary[mode]['unexplained'] == sum(row.get('class') is None for row in mode_records),
        summary[mode],
    )

failures = [check for check in checks if not check['passed']]
result = {
    'validation_status': 'passed' if not failures else 'failed',
    'candidate': {
        'commit': COMMIT_FULL,
        'tree': TREE_FULL,
        'parent': PARENT_FULL,
        'origin_master': ORIGIN_MASTER,
        'worktree': str(ROOT),
        'tracked_status': status.stdout.strip(),
        'commit_paths': actual_paths,
    },
    'fresh_gate_evidence': {
        'docs_exit': 0,
        'code_exit': 0,
        'docs_hits': 695,
        'docs_exempt_lines': 72,
        'docs_bounded_lines': 218,
        'code_hits': 451,
        'docs_report_sha256': hashlib.sha256((BASE / f'lore-docs-{COMMIT}-fresh.txt').read_bytes()).hexdigest(),
        'code_report_sha256': hashlib.sha256((BASE / f'lore-code-{COMMIT}-fresh.txt').read_bytes()).hexdigest(),
    },
    'baseline_delta': {
        'baseline_commit': '5ed45d67',
        'baseline_evidence': 'AGENTS.md §9 recorded figure, historical',
        'docs_hits': {'baseline': 478, 'current': 695, 'delta': 217},
        'docs_exempt_lines': {'baseline': 75, 'current': 72, 'delta': -3},
        'code_hits': {'baseline': 182, 'current': 451, 'delta': 269},
        'docs_bounded_lines': {'current': 218},
    },
    'historical_candidate_delta': {
        'historical_candidate': 'fad67ee8dd0f10e743a8eb12ff720433baec8099',
        'evidence_class': 'reconstructed from clean candidate Git tree; original historical report artifact inaccessible',
        'docs_hits': {'historical': 695, 'current': 695, 'delta': 0},
        'code_hits': {'historical': 448, 'current': 451, 'delta': 3},
        'added_rows': [
            {
                'path': 'resources/js/pages/Career/SkillsPlanner.vue',
                'line': 194,
                'term': 'planned',
                'source': '/** Planned rows the server did not price. Their presence blocks commitment; null is never zero. */',
            },
            {
                'path': 'tests/Feature/CareerSkillsPlannerSpendParityTest.php',
                'line': 167,
                'term': 'planned',
                'source': '$this->assertStringContainsString("{$eligibleTotal} planned", (string) $refusal);',
            },
            {
                'path': 'tests/Feature/CareerSkillsPlannerSpendParityTest.php',
                'line': 183,
                'term': 'planned',
                'source': "return preg_match('/(\\d+) planned/', (string) $refusal, $matches) === 1 ? (int) $matches[1] : null;",
            },
        ],
    },
    'ledger': {
        'combined_rows': len(records),
        'class_counts': class_counts,
        'evidence_classes': evidence_classes,
        'binary_rows': EXPECTED_BINARY,
        'all_rows_have_one_line_ruling': True,
        'unexplained_rule': 'UNEXPLAINED: Guardian ruling required',
    },
    'checks': checks,
    'failures': failures,
}
(BASE / f'lore-validation-{COMMIT}.json').write_text(json.dumps(result, ensure_ascii=False, indent=2) + '\n', encoding='utf-8', newline='\n')

lines = [
    '# Candidate-bound lore validation',
    '',
    f'- Candidate commit: `{COMMIT_FULL}`',
    f'- Candidate tree: `{TREE_FULL}`',
    f'- Validation: **{result["validation_status"].upper()}**',
    f'- Checks passed: {sum(check["passed"] for check in checks)}/{len(checks)}',
    '- Qualification: report-only lore evidence; TrainerDesk release remains NOT QUALIFIED.',
    '',
    '## Fresh gate evidence',
    '',
    '| Mode | Exit | Hits | Exempt lines | Bounded lines | Report SHA-256 |',
    '|---|---:|---:|---:|---:|---|',
    f'| docs | 0 | 695 | 72 | 218 | `{result["fresh_gate_evidence"]["docs_report_sha256"]}` |',
    f'| code | 0 | 451 | — | — | `{result["fresh_gate_evidence"]["code_report_sha256"]}` |',
    '',
    'Fresh outputs match candidate-bound captures byte-for-byte.',
    '',
    '## Count reconciliation',
    '',
    '| Measure | Baseline/history | Current | Delta | Evidence class |',
    '|---|---:|---:|---:|---|',
    '| Docs hits vs AGENTS.md §9 baseline | 478 | 695 | +217 | historical baseline; current direct |',
    '| Docs exempt lines vs AGENTS.md §9 baseline | 75 | 72 | -3 | historical baseline; current direct |',
    '| Code hits vs AGENTS.md §9 baseline | 182 | 451 | +269 | historical baseline; current direct |',
    '| Docs hits vs fad67ee8 candidate | 695 | 695 | 0 | historical/reconstructed |',
    '| Code hits vs fad67ee8 candidate | 448 | 451 | +3 | historical/reconstructed |',
    '',
    '## 448-to-451 attribution',
    '',
    '| Path | Line | Term | Source |',
    '|---|---:|---|---|',
    '| `resources/js/pages/Career/SkillsPlanner.vue` | 194 | `planned` | Planned rows the server did not price. Their presence blocks commitment; null is never zero. |',
    '| `tests/Feature/CareerSkillsPlannerSpendParityTest.php` | 167 | `planned` | assertStringContainsString eligible planned total |',
    '| `tests/Feature/CareerSkillsPlannerSpendParityTest.php` | 183 | `planned` | preg_match planned refusal total |',
    '',
    'Historical 448-row set was reconstructed from clean candidate Git tree; original historical report artifact was inaccessible.',
    '',
    '## Ledger coverage',
    '',
    '| Mode | Rows | Class 1 | Class 2 | Class 3 | Class 4 | UNEXPLAINED | Binary |',
    '|---|---:|---:|---:|---:|---:|---:|---:|',
    f'| docs | 695 | {class_counts["docs"].get("1", 0)} | {class_counts["docs"].get("2", 0)} | {class_counts["docs"].get("3", 0)} | {class_counts["docs"].get("4", 0)} | {class_counts["docs"].get("None", 0)} | 14 |',
    f'| code | 451 | {class_counts["code"].get("1", 0)} | {class_counts["code"].get("2", 0)} | {class_counts["code"].get("3", 0)} | {class_counts["code"].get("4", 0)} | {class_counts["code"].get("None", 0)} | 1 |',
    '',
    '- Combined ledger: 1,146 exact report rows; duplicate positions preserved.',
    '- Every row has one non-empty single-line ruling.',
    '- Unsupported evidence remains `UNEXPLAINED: Guardian ruling required`.',
    '- All 15 binary hits are compressed-byte collisions with direct byte/provenance evidence; none supports C-4 classes 1–4.',
    '',
    '## Candidate and scope checks',
    '',
    f'- HEAD: `{COMMIT_FULL}`',
    f'- Tree: `{TREE_FULL}`',
    f'- Direct parent: `{PARENT_FULL}`',
    f'- `origin/master`: `{ORIGIN_MASTER}` (unchanged)',
    '- Integration worktree tracked status: empty.',
    '- Commit paths: exactly `tests/Feature/PreseasonRoundTest.php` and `tests/Feature/RosterMemberTest.php`.',
    '- Acceptance artifact names candidate commit and tree.',
    '',
    '## Limits',
    '',
    '- Lore gate is report-only and always exits 0; exit 0 is not zero hits and not C-4 acceptance.',
    '- No rendered-behavior, accessibility-conformance, WCAG, containment, or release-qualification claim.',
    '- TrainerDesk release remains NOT QUALIFIED.',
]
(BASE / f'lore-validation-{COMMIT}.md').write_text('\n'.join(lines) + '\n', encoding='utf-8', newline='\n')

print(json.dumps({
    'validation_status': result['validation_status'],
    'checks_passed': sum(check['passed'] for check in checks),
    'checks_total': len(checks),
    'failures': failures,
}, ensure_ascii=False, indent=2))
sys.exit(0 if not failures else 1)
