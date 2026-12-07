<?php

declare(strict_types=1);

use App\Database\SafeDatabaseManager;
use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Database\Connectors\ConnectionFactory;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\ConfigurationUrlParser;

beforeEach(function (): void {
    $this->previousContainer = Container::getInstance();
    $this->previousEnvironment = [];
    foreach ([
        'CLAUDE_SESSION_ID' => null,
        'CODEBUDDY_SESSION_ID' => null,
        'UMA_EXPECTED_DATABASE' => null,
        'UMA_DATABASE_ROLE' => 'test',
        'UMA_ALLOW_CANONICAL_DESTRUCTIVE' => 'true',
        'UMA_OPERATOR_ACKNOWLEDGED' => 'yes',
    ] as $name => $value) {
        $this->previousEnvironment[$name] = [$_SERVER[$name] ?? null, $_ENV[$name] ?? null, getenv($name)];
        unset($_SERVER[$name], $_ENV[$name]);
        putenv($name);
        if ($value !== null) {
            $_SERVER[$name] = $_ENV[$name] = $value;
            putenv($name.'='.$value);
        }
    }

    $protected = sys_get_temp_dir().'/trainerdesk-policy-fixtures/protected.sqlite';
    $this->protected = $protected;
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
    foreach ($this->previousEnvironment as $name => [$server, $environment, $process]) {
        unset($_SERVER[$name], $_ENV[$name]);
        if ($server !== null) {
            $_SERVER[$name] = $server;
        }
        if ($environment !== null) {
            $_ENV[$name] = $environment;
        }
        putenv($process === false ? $name : $name.'='.$process);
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
    $scratch = new SQLiteConnection(new PDO('sqlite::memory:'), ':memory:', '', ['driver' => 'sqlite', 'database' => ':memory:']);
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

it('validates and forwards Laravel’s effective configuration without changing ordinary routing', function (): void {
    $config = Container::getInstance()->make('config');
    $config->set('database.connections.scratch', [
        'driver' => 'sqlite',
        'database' => 'unused-synthetic-default.sqlite',
        'url' => 'sqlite:///:memory:',
    ]);
    $expected = (new ConfigurationUrlParser)->parseConfiguration(
        $config->get('database.connections.scratch')
    );
    expect($expected['database'])->toBe(':memory:');
    $connection = new SQLiteConnection(new PDO('sqlite::memory:'), ':memory:', '', $expected);
    $this->factory->expects('make')->with($expected, 'scratch')->andReturn($connection);

    expect($this->manager->connection('scratch'))->toBe($connection);
});

it('keeps a normal cached scratch read bound to its generated file', function (): void {
    $root = realpath(dirname(__DIR__, 2));
    if ($root === false) {
        throw new RuntimeException('Could not resolve the checkout for the unit fixture.');
    }

    $scope = $root;
    foreach (['.scratch-uma', 'synthetic'] as $component) {
        $scope .= DIRECTORY_SEPARATOR.$component;
        if ((! is_dir($scope) && ! mkdir($scope, 0700) && ! is_dir($scope)) || realpath($scope) !== $scope) {
            throw new RuntimeException('The unit fixture scope must resolve inside the checkout.');
        }
    }
    $directory = $scope.DIRECTORY_SEPARATOR.'trainerdesk-cache-'.bin2hex(random_bytes(16));
    if (! mkdir($directory, 0700)) {
        throw new RuntimeException('Could not allocate a private unit fixture.');
    }
    $path = $directory.DIRECTORY_SEPARATOR.'scratch.sqlite';

    try {
        $config = ['driver' => 'sqlite', 'database' => $path];
        Container::getInstance()->make('config')->set('database.connections.scratch', $config);
        $_SERVER['UMA_EXPECTED_DATABASE'] = $path;
        $scratch = new SQLiteConnection(new PDO('sqlite:'.$path), $path, '', $config);
        $this->factory->expects('make')->with($config, 'scratch')->once()->andReturn($scratch);

        $connection = $this->manager->connection('scratch');
        $connection->statement('CREATE TABLE fixture_marker (label TEXT NOT NULL)');
        $connection->table('fixture_marker')->insert(['label' => 'owned-scratch']);
        $cached = $this->manager->connection('scratch');
        $main = $cached->selectOne("SELECT file FROM pragma_database_list WHERE name = 'main'");

        expect($cached)->toBe($connection)
            ->and(realpath($main->file))->toBe(realpath($path))
            ->and($cached->table('fixture_marker')->value('label'))->toBe('owned-scratch');
    } finally {
        $this->manager->purge('scratch');
        if (realpath($directory) !== $directory) {
            throw new RuntimeException('The private unit fixture directory changed.');
        }
        foreach ([$path, $path.'-journal', $path.'-wal', $path.'-shm'] as $file) {
            if (is_file($file) && ! is_link($file)) {
                unlink($file);
            }
        }
        rmdir($directory);
    }
});


it('resolves an authorized in-memory connectUsing target through the factory', function (): void {
    // An in-memory target has no file identity, so the identity check is
    // skipped by design; the next case covers a declared, file-backed identity.
    $config = ['driver' => 'sqlite', 'database' => ':memory:'];
    $scratch = new SQLiteConnection(new PDO('sqlite::memory:'), ':memory:', '', $config);
    $this->factory->expects('make')->once()->with($config, 'runtime')->andReturn($scratch);

    expect($this->manager->connectUsing('runtime', $config))->toBe($scratch);
});

it('accepts a connectUsing target that matches the declared expected database', function (): void {
    $path = sys_get_temp_dir().'/trainerdesk-connect-using-'.bin2hex(random_bytes(8)).'.sqlite';
    $_SERVER['UMA_EXPECTED_DATABASE'] = $path;
    $config = ['driver' => 'sqlite', 'database' => $path];
    $scratch = new SQLiteConnection(new PDO('sqlite::memory:'), ':memory:', '', $config);
    $this->factory->expects('make')->once()->with($config, 'identity-matched')->andReturn($scratch);

    expect($this->manager->connectUsing('identity-matched', $config))->toBe($scratch);
});

it('refuses a canonical connectUsing target before the factory and keeps the refusal', function (): void {
    $config = ['driver' => 'sqlite', 'database' => $this->protected];
    $this->factory->shouldNotReceive('make');

    expect(fn () => $this->manager->connectUsing('protected-runtime', $config))
        ->toThrow(DatabaseSafetyViolation::class, 'An isolated workflow must use');
    expect(fn () => $this->manager->connectUsing('protected-runtime', $config))
        ->toThrow(DatabaseSafetyViolation::class, 'An isolated workflow must use');
    // The refusal happens before Laravel registers the name, so nothing is left
    // behind to reuse: a later `connection()` cannot resolve it at all.
    expect(fn () => $this->manager->connection('protected-runtime'))
        ->toThrow(InvalidArgumentException::class, 'Database connection [protected-runtime] not configured.');
});

it('refuses a canonical build target and the dynamic name it registered', function (): void {
    $config = ['driver' => 'sqlite', 'database' => $this->protected];
    $name = SafeDatabaseManager::calculateDynamicConnectionName($config);
    $this->factory->shouldNotReceive('make');

    expect(fn () => $this->manager->build($config))
        ->toThrow(DatabaseSafetyViolation::class, 'An isolated workflow must use');
    expect(fn () => $this->manager->connection($name))
        ->toThrow(DatabaseSafetyViolation::class, 'An isolated workflow must use');
});

it('refuses a connectUsing target that drifted from the expected database', function (): void {
    $_SERVER['UMA_EXPECTED_DATABASE'] = $this->protected.'-expected';
    $this->factory->shouldNotReceive('make');

    expect(fn () => $this->manager->connectUsing('drifted', [
        'driver' => 'sqlite',
        'database' => $this->protected.'-drifted',
    ]))->toThrow(DatabaseSafetyViolation::class, 'after a runtime config switch');
});
