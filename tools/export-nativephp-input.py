"""Export a Windows package input from positively selected Git blobs."""

import argparse
import hashlib
import json
import os
from pathlib import Path, PurePosixPath
import re
import subprocess


ROOT_FILES = {
    'artisan', 'composer.json', 'composer.lock', 'package.json', 'package-lock.json',
    'vite.config.js', 'tsconfig.json', 'tsconfig.vue.json', 'VERSION.md',
    'tools/check-electron-env.php',
}
ROOT_DIRECTORIES = {
    'app', 'bootstrap', 'config', 'database', 'lang', 'nativephp',
    'public', 'resources', 'routes', 'storage',
}
REVIEWED_ELECTRON_DOTFILES = {'nativephp/electron/.npmrc'}
FORBIDDEN_NAMES = {
    '.git', '.scratch-uma', '.worktrees', 'node_modules', 'vendor', 'advisor-index', 'dist',
    'hot', 'backups', 'snapshots', 'agent-sessions', 'auth.json', 'credentials.json',
}
FORBIDDEN_FILE = re.compile(
    r'(?:\.sqlite[\w-]*$|\.db(?:[.-]|$)|\.(?:bak|backup|sql|dump|pem|key|pfx|p12|log|7z|zip|tar|gz)(?:[.-]|$))',
    re.IGNORECASE,
)


def included(path: str) -> bool:
    parts = PurePosixPath(path).parts
    if path == 'public/favicon-bak.svg':
        return False
    if path not in ROOT_FILES and parts[0] not in ROOT_DIRECTORIES:
        return False
    if (parts[0] == 'storage' or parts[:2] == ('bootstrap', 'cache')) and parts[-1] != '.gitignore':
        return False
    if any(part.lower() in FORBIDDEN_NAMES for part in parts):
        return False
    if path not in REVIEWED_ELECTRON_DOTFILES and any(
        part.startswith('.') and part not in {'.gitignore', '.htaccess'} for part in parts
    ):
        return False
    return not FORBIDDEN_FILE.search(parts[-1])


def tree_id(entries: dict[str, tuple[str, str]]) -> str:
    def hash_node(node: dict) -> bytes:
        def sort_key(name: str) -> bytes:
            return os.fsencode(name + ('/' if isinstance(node[name], dict) else ''))

        rows = []
        for name in sorted(node, key=sort_key):
            value = node[name]
            mode, oid = ('40000', hash_node(value)) if isinstance(value, dict) else (value[0], bytes.fromhex(value[1]))
            rows.append(mode.encode() + b' ' + os.fsencode(name) + b'\0' + oid)
        content = b''.join(rows)
        return hashlib.sha1(b'tree ' + str(len(content)).encode() + b'\0' + content).digest()

    root: dict = {}
    for path, entry in entries.items():
        *parents, leaf = path.split('/')
        node = root
        for parent in parents:
            node = node.setdefault(parent, {})
        node[leaf] = entry
    return hash_node(root).hex()


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('revision', help='Frozen source tree or commit')
    parser.add_argument('destination', type=Path, help='A new directory under a known private scratch path')
    parser.add_argument('--overlay', action='append', default=[], help='An explicit reviewed working-file change')
    args = parser.parse_args()
    destination = args.destination.absolute()
    if destination.parent.resolve(strict=True) != destination.parent:
        raise SystemExit('Destination parent must be a real, non-redirected directory')
    if destination.exists() or destination.is_symlink():
        raise SystemExit('Destination already exists')

    def git(*command: str, data: bytes | None = None) -> bytes:
        return subprocess.run(
            ['git', *command], input=data, stdout=subprocess.PIPE, check=True,
        ).stdout

    base = git('rev-parse', '--verify', f'{args.revision}^{{tree}}').decode().strip()
    entries = {}
    for row in git('ls-tree', '-rz', base).split(b'\0')[:-1]:
        metadata, raw_path = row.split(b'\t', 1)
        mode, _, oid = metadata.decode().split()
        path = raw_path.decode()
        entries[path] = (mode, oid)
    if tree_id(entries) != base:
        raise SystemExit('Frozen tree identity failed to round-trip')

    overlays = {}
    for name in args.overlay:
        path = Path(name)
        if (path.is_absolute() or '..' in path.parts or path.as_posix() != name
                or FORBIDDEN_FILE.search(name)
                or not name.startswith(('.github/workflows/', 'tests/browser/', 'tools/', 'nativephp/', 'config/', 'playwright.nativephp.config.ts'))
                or path.resolve(strict=True) != path.absolute() or path.is_symlink()):
            raise SystemExit('Unexpected source overlay')
        data = path.read_bytes()
        if b'\0' in data:
            raise SystemExit('Expected text source overlay')
        data = data.replace(b'\r\n', b'\n')
        mode = entries.get(name, ('100644', ''))[0]
        entries[name] = (mode, git('hash-object', '--stdin', data=data).decode().strip())
        overlays[name] = data

    selected = {path: val for path, val in entries.items() if included(path)}
    folded: dict[str, str] = {}
    reserved = re.compile(r'(?i)^(?:aux|con|nul|prn|com[1-9¹²³]|lpt[1-9¹²³])(?:\.|$)')
    for path, (mode, _) in selected.items():
        parts = path.split('/')
        if (mode not in {'100644', '100755'}
                or not all(re.fullmatch(r'[\w .@+(),!~#&=\-]+', part)
                           and not part.endswith((' ', '.')) and not reserved.match(part)
                           for part in parts)):
            raise SystemExit(f'Ambiguous Windows source path: {path}')
        for depth in range(1, len(parts) + 1):
            prefix = '/'.join(parts[:depth])
            if folded.setdefault(prefix.casefold(), prefix) != prefix:
                raise SystemExit(f'Case-colliding Windows source path: {path}')
    destination.mkdir()
    hashes = {}
    # Fetch only selected blobs, after checking modes and Windows path identities.
    with subprocess.Popen(['git', 'cat-file', '--batch'], stdin=subprocess.PIPE, stdout=subprocess.PIPE) as batch:
        assert batch.stdin is not None and batch.stdout is not None
        for path, (_, oid) in sorted(selected.items()):
            if path in overlays:
                data = overlays[path]
            else:
                batch.stdin.write(f'{oid}\n'.encode())
                batch.stdin.flush()
                blob, kind, size = batch.stdout.readline().decode().split()
                if blob != oid or kind != 'blob':
                    raise SystemExit(f'Unexpected Git object for {path}')
                data = batch.stdout.read(int(size))
                if len(data) != int(size) or batch.stdout.read(1) != b'\n':
                    raise SystemExit(f'Truncated Git object for {path}')
            target = destination / path
            target.parent.mkdir(parents=True, exist_ok=True)
            with target.open('xb') as output:
                output.write(data)
            hashes[path] = hashlib.sha256(data).hexdigest()
        batch.stdin.close()
        if batch.wait() != 0:
            raise SystemExit('Git blob export failed')

    manifest = {
        'candidateTree': tree_id(entries),
        'baseTree': base,
        'overlays': {path: entries[path][1] for path in overlays},
        'sourceFiles': hashes,
        'excludedPaths': sorted(entries.keys() - selected.keys()),
    }
    receipt = destination.with_name(destination.name + '.source.json')
    with receipt.open('x', encoding='utf-8') as output:
        json.dump(manifest, output, ensure_ascii=False, indent=2)
        output.write('\n')
    print(f"{manifest['candidateTree']} | {len(hashes)} files | {receipt}")


if __name__ == '__main__':
    main()
