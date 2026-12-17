<?php

declare(strict_types=1);

use Tests\Support\ModelBBoundary;

/*
 * B02-07 Model B disposable boundary harness: fail-closed path checks, the
 * exclusive run lock and owned cleanup. No database file is created or opened.
 */

beforeEach(function (): void {
    $this->repoRoot = dirname(__DIR__, 2);
    $this->boundaryRoot = $this->repoRoot.'/.scratch-uma/forge-b02-boundary';
    $this->ownedRuns = [];
});

afterEach(function (): void {
    foreach ($this->ownedRuns as $runDir) {
        foreach (['receipt.jsonl', 'owner'] as $file) {
            $path = $runDir.'/'.$file;
            if (is_file($path)) {
                unlink($path);
            }
        }
        if (is_dir($runDir.'/.lock')) {
            rmdir($runDir.'/.lock');
        }
        if (is_dir($runDir)) {
            rmdir($runDir);
        }
        $this->ownedRuns = array_values(array_diff($this->ownedRuns, [$runDir]));
    }
});

it('refuses a fixture path outside the synthetic scope', function () {
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/database/other.sqlite'))
        ->toThrow(RuntimeException::class, 'outside the synthetic fixture scope');
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, '/tmp/outside-scope.sqlite'))
        ->toThrow(RuntimeException::class, 'outside the synthetic fixture scope');
});

it('refuses the canonical database path and relative paths', function () {
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/database/database.sqlite'))
        ->toThrow(RuntimeException::class);
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, '.scratch-uma/synthetic/fixture.sqlite'))
        ->toThrow(RuntimeException::class, 'must be absolute');
});

it('refuses a second acquisition of the same run lock', function () {
    $runId = 'unit-lock-'.bin2hex(random_bytes(6));
    $boundary = ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/.scratch-uma/synthetic/fixture-unit.sqlite', $runId);
    $this->ownedRuns[] = $boundary->runDirectory();

    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/.scratch-uma/synthetic/fixture-unit.sqlite', $runId))
        ->toThrow(RuntimeException::class);

    $boundary->cleanup();
    $this->ownedRuns = [];
});

it('records identity receipts and checks expected identity', function () {
    $runId = 'unit-receipt-'.bin2hex(random_bytes(6));
    $fixture = $this->repoRoot.'/.scratch-uma/synthetic/fixture-unit-'.$runId.'.sqlite';
    $boundary = ModelBBoundary::prepare($this->repoRoot, $fixture, $runId);
    $this->ownedRuns[] = $boundary->runDirectory();

    $boundary->recordParentIdentity();
    $boundary->recordChildIdentity('child-a');

    $status = $boundary->inspect();
    expect($status['locked'])->toBeTrue()
        ->and($status['owned'])->toBeTrue()
        ->and($status['receipt_lines'])->toBe(2);

    $boundary->assertExpected($fixture, str_replace('/', '\\', $fixture));
    expect(fn () => $boundary->assertExpected($fixture, $fixture.'.other'))
        ->toThrow(RuntimeException::class);

    $boundary->cleanup();
    $this->ownedRuns = [];
});

it('refuses cleanup when the ownership marker does not match', function () {
    $runId = 'unit-owner-'.bin2hex(random_bytes(6));
    $boundary = ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/.scratch-uma/synthetic/fixture-owner-'.$runId.'.sqlite', $runId);
    $runDir = $boundary->runDirectory();
    $this->ownedRuns[] = $runDir;

    file_put_contents($runDir.'/owner', 'tampered-'.bin2hex(random_bytes(8)));

    expect(fn () => $boundary->cleanup())->toThrow(RuntimeException::class, 'ownership marker');
    expect(is_dir($runDir))->toBeTrue();
});
