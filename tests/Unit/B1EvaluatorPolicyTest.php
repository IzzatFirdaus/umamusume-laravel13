<?php

declare(strict_types=1);

use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;

beforeEach(function (): void {
    $this->previousContainer = Container::getInstance();
    $container = new Container;
    $container->instance('config', new Repository);
    Container::setInstance($container);

    $this->previousPolicyEnvironment = [];
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID', 'UMA_DATABASE_ROLE',
        'UMA_OPERATOR_ACKNOWLEDGED', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE'] as $name) {
        $this->previousPolicyEnvironment[$name] = [
            array_intersect_key($_SERVER, [$name => true]),
            array_intersect_key($_ENV, [$name => true]),
            getenv($name),
        ];
        unset($_SERVER[$name], $_ENV[$name]);
        putenv($name);
    }
});

afterEach(function (): void {
    foreach ($this->previousPolicyEnvironment as $name => [$server, $environment, $process]) {
        unset($_SERVER[$name], $_ENV[$name]);
        $_SERVER += $server;
        $_ENV += $environment;
        putenv($process === false ? $name : $name.'='.$process);
    }
    Container::setInstance($this->previousContainer);
});

it('classifies a marker from its own source without connecting to a database', function (string $marker, string $source, mixed $value, bool $expected): void {
    if ($source === 'server') {
        $_SERVER[$marker] = $value;
    } elseif ($source === 'environment') {
        $_ENV[$marker] = $value;
    } elseif ($value !== null) {
        putenv($marker.'='.$value);
    }

    expect((new AgentSessionGuard(new DatabaseGuard))->isAgentSession())->toBe($expected);
})->with(function (): iterable {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        foreach (['server', 'environment', 'process'] as $source) {
            $values = ['nonempty' => ['classification-test', true], 'zero' => ['0', true],
                'empty' => ['', false], 'absent' => [null, false]];
            if ($source !== 'process') {
                $values['false'] = [false, false];
            }
            foreach ($values as $label => [$value, $expected]) {
                yield "$marker $source $label" => [$marker, $source, $value, $expected];
            }
        }
    }
});

it('detects a marker even when a different source is empty', function (string $marker): void {
    $_SERVER[$marker] = '';
    $_ENV[$marker] = false;
    putenv($marker.'=classification-test');

    expect((new AgentSessionGuard(new DatabaseGuard))->isAgentSession())->toBeTrue();
})->with(['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID']);

it('denies the operator decision when a required signal is missing or invalid', function (?string $override, ?string $acknowledgement): void {
    if ($override !== null) {
        $_SERVER['UMA_ALLOW_CANONICAL_DESTRUCTIVE'] = $override;
    }
    if ($acknowledgement !== null) {
        $_SERVER['UMA_OPERATOR_ACKNOWLEDGED'] = $acknowledgement;
    }

    expect((new DatabaseGuard)->allowsCanonicalDestructive())->toBeFalse();
})->with([
    'missing override' => [null, 'yes'],
    'missing acknowledgement' => ['true', null],
    'invalid override' => ['no', 'yes'],
    'invalid acknowledgement' => ['true', 'no'],
]);

it('routes both Composer agent scripts to the guarded launcher', function (): void {
    $manifest = json_decode(file_get_contents(dirname(__DIR__, 2).'/composer.json'), true, flags: JSON_THROW_ON_ERROR);

    expect($manifest['scripts']['agent'])->toBe('@php tools/agent-run.php')
        ->and($manifest['scripts']['agent:tinker'])->toBe('@php tools/agent-run.php --tinker');
});
