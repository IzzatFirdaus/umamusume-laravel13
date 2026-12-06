<?php

declare(strict_types=1);

use App\Database\SafeDatabaseManager;
use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Database\Connectors\ConnectionFactory;
use Illuminate\Database\SQLiteConnection;

beforeEach(function (): void {
    $this->previousContainer = Container::getInstance();
    $this->previousRole = $_SERVER['UMA_DATABASE_ROLE'] ?? null;
    $_SERVER['UMA_DATABASE_ROLE'] = 'test';

    $protected = sys_get_temp_dir().'/trainerdesk-policy-fixtures/protected.sqlite';
    $application = new Container;
    $application->instance('config', new Repository([
        'database-safety' => [
            'canonical' => $protected,
            'isolated_roles' => ['test'],
            'destructive_commands' => ['db:wipe'],
        ],
        'database' => [
            'default' => 'scratch',
            'connections' => [
                'scratch' => ['driver' => 'sqlite', 'database' => ':memory:'],
                'protected' => ['driver' => 'sqlite', 'database' => $protected],
            ],
        ],
    ]));
    Container::setInstance($application);

    $this->guard = $application->make(DatabaseGuard::class);
    $this->factory = Mockery::mock(ConnectionFactory::class);
    $this->manager = new SafeDatabaseManager($application, $this->factory);
});

afterEach(function (): void {
    if ($this->previousRole === null) {
        unset($_SERVER['UMA_DATABASE_ROLE']);
    } else {
        $_SERVER['UMA_DATABASE_ROLE'] = $this->previousRole;
    }

    Container::setInstance($this->previousContainer);
    Mockery::close();
});

it('refuses an isolated protected connection before handing it to the factory', function (): void {
    $this->factory->shouldNotReceive('make');

    expect(fn () => $this->manager->connection('protected'))
        ->toThrow(DatabaseSafetyViolation::class, 'An isolated workflow must use');
    expect(fn () => $this->manager->reconnect('protected'))
        ->toThrow(DatabaseSafetyViolation::class, 'An isolated workflow must use');
});

it('refuses protected maintenance independently of the connection path', function (): void {
    expect($this->guard->allowsCanonicalDestructive())->toBeFalse();
    expect(fn () => $this->guard->assertCommandSafe('db:wipe', ['--database' => 'protected']))
        ->toThrow(DatabaseSafetyViolation::class, 'An isolated workflow must use');
});

it('resolves an authorized scratch connection and reads back its synthetic row', function (): void {
    $scratch = new SQLiteConnection(new PDO('sqlite::memory:'), ':memory:');
    $this->factory->expects('make')->with(
        ['driver' => 'sqlite', 'database' => ':memory:'],
        'scratch',
    )->andReturn($scratch);

    $connection = $this->manager->connection('scratch');
    expect($connection)->toBe($scratch);
    $connection->statement('CREATE TABLE fixture_marker (label TEXT NOT NULL)');
    $connection->table('fixture_marker')->insert(['label' => 'disposable']);

    $resolved = $this->manager->connection('scratch');
    expect($resolved)->toBe($scratch)
        ->and($resolved->table('fixture_marker')->value('label'))->toBe('disposable');
});
