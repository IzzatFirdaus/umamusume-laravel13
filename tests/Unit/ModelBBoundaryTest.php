<?php

declare(strict_types=1);

use Tests\Support\ModelBBoundary;

/*
 * B02-07 / B02-C01 Model B disposable boundary harness: fail-closed path
 * checks (Windows forward-slash and backslash forms, equivalent paths,
 * sibling-prefix escapes, relative and traversal aliases, missing and
 * unresolvable fixtures, canonical target), the exclusive run lock, failed
 * preparation cleanup and interrupted-prepare ownership refusal. No database
 * file is created or opened; placeholder fixture files are plain empty files.
 */

function modelBBoundaryFixtureFile(string $repoRoot, string $name): string
{
    $directory = $repoRoot.'/.scratch-uma/synthetic';
    if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
        throw new RuntimeException('Unable to create the synthetic fixture directory.');
    }
    $path = $directory.'/'.$name;
    if (file_put_contents($path, '') === false) {
        throw new RuntimeException('Unable to write the placeholder fixture file.');
    }

    return $path;
}

beforeEach(function (): void {
    $this->repoRoot = dirname(__DIR__, 2);
    $this->boundaryRoot = $this->repoRoot.'/.scratch-uma/forge-b02-boundary';
    $this->ownedRuns = [];
    $this->fixtures = [];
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
    }
    $this->ownedRuns = [];

    foreach ($this->fixtures as $fixture) {
        if (is_file($fixture)) {
            unlink($fixture);
        }
    }
    $this->fixtures = [];

    if (is_dir($this->boundaryRoot)) {
        $entries = scandir($this->boundaryRoot);
        if (is_array($entries) && count($entries) === 2) {
            @rmdir($this->boundaryRoot);
        }
    }
    $synthetic = $this->repoRoot.'/.scratch-uma/synthetic';
    if (is_dir($synthetic)) {
        $entries = scandir($synthetic);
        if (is_array($entries) && count($entries) === 2) {
            @rmdir($synthetic);
        }
    }
});

it('refuses a fixture path outside the synthetic scope', function () {
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/database/other.sqlite'))
        ->toThrow(RuntimeException::class, 'outside the synthetic fixture scope');
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, '/tmp/outside-scope.sqlite'))
        ->toThrow(RuntimeException::class, 'outside the synthetic fixture scope');
});

it('refuses a sibling-prefix synthetic directory as an escape', function () {
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/.scratch-uma/synthetic-evil/fixture.sqlite'))
        ->toThrow(RuntimeException::class, 'outside the synthetic fixture scope');
});

it('refuses the canonical database path and relative paths', function () {
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/database/database.sqlite'))
        ->toThrow(RuntimeException::class, 'names the canonical database');
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, '.scratch-uma/synthetic/fixture.sqlite'))
        ->toThrow(RuntimeException::class, 'must be absolute');
});

it('accepts forward-slash and backslash representations of an in-scope fixture', function () {
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-forms-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;
    $backslash = str_replace('/', '\\', $fixture);

    $forward = ModelBBoundary::prepare($this->repoRoot, $fixture, 'unit-forms-a-'.bin2hex(random_bytes(4)));
    $this->ownedRuns[] = $forward->runDirectory();
    expect($forward->assertExpected($fixture, $backslash))->toBeNull();

    $back = ModelBBoundary::prepare($this->repoRoot, $backslash, 'unit-forms-b-'.bin2hex(random_bytes(4)));
    $this->ownedRuns[] = $back->runDirectory();
    expect($back->assertExpected($backslash, $fixture))->toBeNull();

    $forward->cleanup();
    $back->cleanup();
    $this->ownedRuns = [];
});

it('accepts equivalent in-scope paths and refuses a distinct sibling after normalisation', function () {
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-equiv-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;

    $boundary = ModelBBoundary::prepare($this->repoRoot, $fixture, 'unit-equiv-'.bin2hex(random_bytes(4)));
    $this->ownedRuns[] = $boundary->runDirectory();

    $equivalent = $this->repoRoot.'/.scratch-uma/synthetic/../synthetic/./'.basename($fixture);
    expect($boundary->assertExpected($fixture, $equivalent))->toBeNull();
    expect(fn () => $boundary->assertExpected($fixture, $this->repoRoot.'/.scratch-uma/synthetic-evil/'.basename($fixture)))
        ->toThrow(RuntimeException::class);

    $boundary->cleanup();
    $this->ownedRuns = [];
});

it('refuses a missing fixture and an unresolvable parent', function () {
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/.scratch-uma/synthetic/missing-'.bin2hex(random_bytes(4)).'.sqlite'))
        ->toThrow(RuntimeException::class, 'does not resolve');
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $this->repoRoot.'/.scratch-uma/synthetic/missing-parent-'.bin2hex(random_bytes(4)).'/fixture.sqlite'))
        ->toThrow(RuntimeException::class, 'does not resolve');
});

it('refuses traversal aliases that escape the scope or name the canonical', function () {
    $escape = $this->repoRoot.'/.scratch-uma/synthetic/../synthetic-evil/x.sqlite';
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $escape))
        ->toThrow(RuntimeException::class, 'outside the synthetic fixture scope');

    $canonical = $this->repoRoot.'/.scratch-uma/synthetic/../../database/database.sqlite';
    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $canonical))
        ->toThrow(RuntimeException::class, 'names the canonical database');
});

it('refuses a second acquisition of the same run lock', function () {
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-lock-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;
    $runId = 'unit-lock-'.bin2hex(random_bytes(6));
    $boundary = ModelBBoundary::prepare($this->repoRoot, $fixture, $runId);
    $this->ownedRuns[] = $boundary->runDirectory();

    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $fixture, $runId))
        ->toThrow(RuntimeException::class, 'already exists');

    $boundary->cleanup();
    $this->ownedRuns = [];
});

it('records identity receipts and checks expected identity', function () {
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-receipt-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;
    $runId = 'unit-receipt-'.bin2hex(random_bytes(6));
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
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-owner-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;
    $runId = 'unit-owner-'.bin2hex(random_bytes(6));
    $boundary = ModelBBoundary::prepare($this->repoRoot, $fixture, $runId);
    $runDir = $boundary->runDirectory();
    $this->ownedRuns[] = $runDir;

    file_put_contents($runDir.'/owner', 'tampered-'.bin2hex(random_bytes(8)));

    expect(fn () => $boundary->cleanup())->toThrow(RuntimeException::class, 'ownership marker');
    expect(is_dir($runDir))->toBeTrue();
});

it('refuses inspect ownership and cleanup for an interrupted run directory without an owner file', function () {
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-interrupted-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;
    $runId = 'unit-interrupted-'.bin2hex(random_bytes(6));
    $boundary = ModelBBoundary::prepare($this->repoRoot, $fixture, $runId);
    $runDir = $boundary->runDirectory();
    $this->ownedRuns[] = $runDir;

    unlink($runDir.'/owner');

    expect($boundary->inspect()['owned'])->toBeFalse()
        ->and($boundary->inspect()['locked'])->toBeTrue();

    expect(fn () => $boundary->cleanup())->toThrow(RuntimeException::class, 'ownership marker');
    expect(is_dir($runDir))->toBeTrue()
        ->and(is_dir($runDir.'/.lock'))->toBeTrue();

    expect(fn () => ModelBBoundary::prepare($this->repoRoot, $fixture, $runId))
        ->toThrow(RuntimeException::class, 'already exists');
    expect(is_dir($runDir))->toBeTrue();
});

it('leaves a foreign boundary root file untouched when preparation fails', function () {
    if (file_exists($this->boundaryRoot)) {
        if (is_dir($this->boundaryRoot)) {
            rmdir($this->boundaryRoot);
        } else {
            unlink($this->boundaryRoot);
        }
    }
    file_put_contents($this->boundaryRoot, 'foreign-resource');
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-rootfile-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;

    try {
        expect(fn () => ModelBBoundary::prepare($this->repoRoot, $fixture, 'unit-rootfile-'.bin2hex(random_bytes(4))))
            ->toThrow(RuntimeException::class, 'boundary root could not be created');
        expect(is_file($this->boundaryRoot))->toBeTrue()
            ->and(file_get_contents($this->boundaryRoot))->toBe('foreign-resource');
    } finally {
        if (is_file($this->boundaryRoot)) {
            unlink($this->boundaryRoot);
        }
    }
});

it('refuses duplicate and interrupted run directories without emitting PHP warnings', function () {
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-nowarn-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;
    $runId = 'unit-nowarn-'.bin2hex(random_bytes(6));
    $boundary = ModelBBoundary::prepare($this->repoRoot, $fixture, $runId);
    $runDir = $boundary->runDirectory();
    $this->ownedRuns[] = $runDir;

    $warnings = [];
    set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
        $warnings[] = $errstr;

        return true;
    }, E_WARNING | E_USER_WARNING);

    try {
        expect(fn () => ModelBBoundary::prepare($this->repoRoot, $fixture, $runId))
            ->toThrow(RuntimeException::class, 'already exists');

        unlink($runDir.'/owner');

        expect(fn () => ModelBBoundary::prepare($this->repoRoot, $fixture, $runId))
            ->toThrow(RuntimeException::class, 'already exists');
    } finally {
        restore_error_handler();
    }

    expect($warnings)->toBe([]);
});

it('refuses a foreign boundary root file without emitting PHP warnings', function () {
    $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-nowarn-root-'.bin2hex(random_bytes(6)).'.sqlite');
    $this->fixtures[] = $fixture;
    if (file_exists($this->boundaryRoot)) {
        if (is_dir($this->boundaryRoot)) {
            rmdir($this->boundaryRoot);
        } else {
            unlink($this->boundaryRoot);
        }
    }
    file_put_contents($this->boundaryRoot, 'foreign-resource');

    $warnings = [];
    set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
        $warnings[] = $errstr;

        return true;
    }, E_WARNING | E_USER_WARNING);

    try {
        expect(fn () => ModelBBoundary::prepare($this->repoRoot, $fixture, 'unit-nowarn-root-'.bin2hex(random_bytes(4))))
            ->toThrow(RuntimeException::class, 'boundary root could not be created');
    } finally {
        restore_error_handler();
        if (is_file($this->boundaryRoot)) {
            unlink($this->boundaryRoot);
        }
    }

    expect($warnings)->toBe([]);
});

/*
 * R1: filesystem identity uses a runtime case-sensitivity probe, never an
 * OS-name branch. normalize() preserves case; pathsEqual() and pathWithinScope()
 * take the mode explicitly so both branches are deterministic here.
 */

it('preserves path case during normalisation and separator/segment folding', function () {
    expect(ModelBBoundary::normalize('D:\Mixed\Case\File.SQLite'))->toBe('D:/Mixed/Case/File.SQLite')
        ->and(ModelBBoundary::normalize('D:/Mixed/./Case/../Case/File.SQLite'))->toBe('D:/Mixed/Case/File.SQLite')
        ->and(ModelBBoundary::normalize('/Tmp/MixedCase/x.sqlite'))->toBe('/Tmp/MixedCase/x.sqlite');
});

it('compares paths exactly on case-sensitive filesystems and case-insensitively on case-insensitive ones', function () {
    $lower = 'D:/repo/.scratch-uma/synthetic/fixture.sqlite';
    $upper = 'D:/repo/.SCRATCH-UMA/SYNTHETIC/FIXTURE.SQLITE';

    expect(ModelBBoundary::pathsEqual($lower, $lower, false))->toBeTrue()
        ->and(ModelBBoundary::pathsEqual($lower, 'D:\repo\.scratch-uma\synthetic\fixture.sqlite', false))->toBeTrue()
        ->and(ModelBBoundary::pathsEqual($lower, $upper, false))->toBeFalse()
        ->and(ModelBBoundary::pathsEqual($lower, $upper, true))->toBeTrue()
        ->and(ModelBBoundary::pathsEqual($lower, 'D:/repo/.scratch-uma/synthetic/other.sqlite', true))->toBeFalse();
});

it('refuses a case-differing sibling scope on a case-sensitive filesystem and keeps siblings out in both modes', function () {
    $scope = 'D:/repo/.scratch-uma/synthetic';

    // Case-sensitive: the case-differing sibling directory is a distinct escape.
    expect(ModelBBoundary::pathWithinScope('D:/repo/.scratch-uma/SYNTHETIC/fixture.sqlite', $scope, false))->toBeFalse()
        ->and(ModelBBoundary::pathWithinScope('D:/repo/.scratch-uma/synthetic-evil/fixture.sqlite', $scope, false))->toBeFalse()
        ->and(ModelBBoundary::pathWithinScope('D:/repo/.scratch-uma/synthetic/fixture.sqlite', $scope, false))->toBeTrue()
        ->and(ModelBBoundary::pathWithinScope($scope, $scope, false))->toBeTrue();

    // Case-insensitive: the same directory in another case is in scope; a
    // distinct sibling prefix still is not.
    expect(ModelBBoundary::pathWithinScope('D:/repo/.scratch-uma/SYNTHETIC/fixture.sqlite', $scope, true))->toBeTrue()
        ->and(ModelBBoundary::pathWithinScope('D:/repo/.scratch-uma/synthetic-evil/fixture.sqlite', $scope, true))->toBeFalse()
        ->and(ModelBBoundary::pathWithinScope('D:/repo/.scratch-uma/SYNTHETIC-EVIL/fixture.sqlite', $scope, true))->toBeFalse();
});

it('refuses a case-differing canonical alias only on case-insensitive filesystems', function () {
    $canonical = 'D:/repo/database/database.sqlite';
    $alias = 'D:/repo/DATABASE/Database.SQLite';

    expect(ModelBBoundary::pathsEqual($alias, $canonical, false))->toBeFalse()
        ->and(ModelBBoundary::pathsEqual($alias, $canonical, true))->toBeTrue();
});

it('probes filesystem case sensitivity from a real path and fails closed on an unresolvable path', function () {
    expect(ModelBBoundary::detectCaseSensitivity($this->repoRoot))->toBeBool()
        ->and(ModelBBoundary::detectCaseSensitivity($this->repoRoot.'/missing-root-'.bin2hex(random_bytes(6))))->toBeNull();
});

it('treats a zero ino/dev stat identity as inconclusive instead of trusting equality', function () {
    expect(ModelBBoundary::statIdentity(['ino' => 0, 'dev' => 0], ['ino' => 0, 'dev' => 0]))->toBeNull()
        ->and(ModelBBoundary::statIdentity(['ino' => 0, 'dev' => 0], ['ino' => 5, 'dev' => 2]))->toBeNull()
        ->and(ModelBBoundary::statIdentity(['ino' => 5, 'dev' => 2], ['ino' => 0, 'dev' => 0]))->toBeNull()
        ->and(ModelBBoundary::statIdentity(['ino' => 5, 'dev' => 2], ['ino' => 5, 'dev' => 2]))->toBeTrue()
        ->and(ModelBBoundary::statIdentity(['ino' => 5, 'dev' => 2], ['ino' => 6, 'dev' => 2]))->toBeFalse();
});

it('matches the observed host behaviour for a real case-flipped directory and prepares case-differing scope consistently', function () {
    $scratch = $this->repoRoot.'/.scratch-uma';
    if (! is_dir($scratch) && ! mkdir($scratch, 0700, true) && ! is_dir($scratch)) {
        throw new RuntimeException('Unable to create the scratch directory for the case probe.');
    }
    $dirName = 'CaseProbe'.bin2hex(random_bytes(3));
    $dir = $scratch.'/'.$dirName;
    if (! mkdir($dir, 0700)) {
        throw new RuntimeException('Unable to create the mixed-case probe directory.');
    }

    try {
        $flipped = $scratch.'/'.strtr($dirName, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz');
        $realDir = realpath($dir);
        $realFlipped = realpath($flipped);
        // Observed host behaviour: independent of the probe under test.
        $observedInsensitive = $realDir !== false && $realFlipped !== false && $realDir === $realFlipped;

        expect(ModelBBoundary::detectCaseSensitivity($dir))->toBe($observedInsensitive);

        // prepare() against an actual case-differing scope path behaves the
        // same way as the observed host mode.
        $fixture = modelBBoundaryFixtureFile($this->repoRoot, 'unit-hostcase-'.bin2hex(random_bytes(6)).'.sqlite');
        $this->fixtures[] = $fixture;
        $casedScopeFixture = $this->repoRoot.'/.scratch-uma/SYNTHETIC/'.basename($fixture);

        if ($observedInsensitive) {
            $boundary = ModelBBoundary::prepare($this->repoRoot, $casedScopeFixture, 'unit-hostcase-'.bin2hex(random_bytes(4)));
            $this->ownedRuns[] = $boundary->runDirectory();
            expect($boundary->assertExpected($casedScopeFixture, $fixture))->toBeNull();
            $boundary->cleanup();
            $this->ownedRuns = [];
        } else {
            expect(fn () => ModelBBoundary::prepare($this->repoRoot, $casedScopeFixture, 'unit-hostcase-'.bin2hex(random_bytes(4))))
                ->toThrow(RuntimeException::class);
        }
    } finally {
        if (is_dir($dir)) {
            rmdir($dir);
        }
    }
});
