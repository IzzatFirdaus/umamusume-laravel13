<?php
/**
 * Canonical-database fingerprint + DB-safety identity probe.
 *
 * Purpose: produce BEFORE/AFTER evidence that a test or gate run did not touch
 * the operational canonical database. Reads only; never opens a connection.
 *
 * Usage: php tools/verify-canonical-untouched.php [label]
 * Output: one JSON object on stdout.
 */
$root = dirname(__DIR__);
$label = $argv[1] ?? 'unlabelled';

$canonical = $root . '/database/database.sqlite';
$files = [];
foreach ([$canonical, $canonical . '-wal', $canonical . '-shm'] as $path) {
    if (! is_file($path)) {
        $files[basename($path)] = null;
        continue;
    }
    $files[basename($path)] = [
        'bytes' => filesize($path),
        'mtime' => date('c', filemtime($path)),
        'sha256' => hash_file('sha256', $path),
    ];
}

echo json_encode([
    'label' => $label,
    'at' => date('c'),
    'php' => PHP_VERSION,
    'role' => getenv('UMA_DATABASE_ROLE') ?: null,
    'db_connection' => getenv('DB_CONNECTION') ?: null,
    'db_database' => getenv('DB_DATABASE') ?: null,
    'canonical_path' => $canonical,
    'canonical_exists' => is_file($canonical),
    'files' => $files,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL;
