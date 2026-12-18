<?php

declare(strict_types=1);

use App\Services\SkillExecutor;
use App\Services\SkillMatcher;
use App\Services\SkillRegistry;
use Illuminate\Support\Facades\File;

/*
 * KI-24b: the registry input is a repo-owned synthetic fixture under tests/Fixtures, not the
 * gitignored `.agents/skills.json`, so the suite runs on a fresh clone with no personal files.
 * `SkillRegistry` takes an explicit path, so no production change is needed.
 */

function skillAutomationFixturePath(): string
{
    return base_path('tests/Fixtures/skills.sample.json');
}

beforeEach(function () {
    expect(File::exists(skillAutomationFixturePath()))->toBeTrue();
});

it('discovers skills from the registry', function () {
    $registry = new SkillRegistry(skillAutomationFixturePath());

    expect($registry->count())->toBeGreaterThan(0)
        ->and($registry->countEnabled())->toBeLessThanOrEqual($registry->count())
        // The fixture carries one disabled skill, so the comparison is not vacuous.
        ->and($registry->countEnabled())->toBeLessThan($registry->count())
        ->and($registry->registryPath())->toBe(skillAutomationFixturePath());
});

it('matches skills to task descriptions by relevance', function () {
    $registry = new SkillRegistry(skillAutomationFixturePath());
    $matcher = new SkillMatcher($registry);

    $matches = $matcher->find('create a migration for users table');

    expect($matches)->not->toBeEmpty()
        ->and($matches[0]['skill']['id'])->toBe('migration_create')
        ->and($matches[0]['relevance'])->toBeGreaterThanOrEqual(0.6);
});

it('ranks the most relevant skill first', function () {
    $registry = new SkillRegistry(skillAutomationFixturePath());
    $matcher = new SkillMatcher($registry);

    $matches = $matcher->find('run the full test suite');

    expect($matches[0]['skill']['id'])->toBe('test_run');
});

it('builds an execution plan in dependency order', function () {
    $registry = new SkillRegistry(skillAutomationFixturePath());
    $matcher = new SkillMatcher($registry);

    $matches = $matcher->find('create a migration for users table');
    $plan = $matcher->plan($matches);

    expect($plan)->toContain('migration_create')
        // The fixture declares migration_create depends on schema_inspect: the dependency is emitted first.
        ->and($plan)->toBe(['schema_inspect', 'migration_create']);
});

it('executes a skill without parameters', function () {
    $registry = new SkillRegistry(skillAutomationFixturePath());
    $executor = new SkillExecutor($registry);

    $result = $executor->execute('route_list');

    expect($result['status'])->toBe('success')
        ->and($result['error'])->toBeNull();
});

it('returns an error for an unknown skill', function () {
    $registry = new SkillRegistry(skillAutomationFixturePath());
    $executor = new SkillExecutor($registry);

    $result = $executor->execute('does_not_exist');

    expect($result['status'])->toBe('error')
        ->and($result['error'])->toContain('not found');
});

it('auto-executes skills for a task and discloses matches', function () {
    $registry = new SkillRegistry(skillAutomationFixturePath());
    $executor = new SkillExecutor($registry);

    $result = $executor->autoExecute('show me the application routes');

    expect($result['disclosure'])->toContain('Route Inspector')
        ->and($result['matches'])->not->toBeEmpty()
        ->and($result['results'])->not->toBeEmpty()
        ->and($result['results'][0]['status'])->toBe('success');
});

it('returns an empty registry and no matches for an absent registry path', function () {
    $missing = base_path('tests/Fixtures/absent-'.bin2hex(random_bytes(4)).'.json');
    $registry = new SkillRegistry($missing);
    $matcher = new SkillMatcher($registry);

    expect($registry->count())->toBe(0)
        ->and($registry->countEnabled())->toBe(0)
        ->and($registry->all())->toBe([])
        ->and($matcher->find('create a migration for users table'))->toBe([]);
});

it('returns an error when executing a skill against an absent registry', function () {
    $missing = base_path('tests/Fixtures/absent-'.bin2hex(random_bytes(4)).'.json');
    $executor = new SkillExecutor(new SkillRegistry($missing));

    $result = $executor->execute('route_list');

    expect($result['status'])->toBe('error')
        ->and($result['error'])->toContain('not found');
});

it('refuses a malformed registry payload', function () {
    $temp = sys_get_temp_dir().'/skills-malformed-'.bin2hex(random_bytes(4)).'.json';
    file_put_contents($temp, '{"skills": [ broken');

    try {
        expect(fn () => new SkillRegistry($temp))->toThrow(JsonException::class);
    } finally {
        if (is_file($temp)) {
            unlink($temp);
        }
    }
});
