<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

// Recovers the intent of the NativePHP secret gate from
// origin/copilot/worktreecherry-pick-recover-nativephp-packaging (blob 5bc19aaa),
// retargeted onto master's actual contract. The recovered version keyed on
// `nativephp-internal.{secret,running}`, which master does not have: the
// middleware reads `nativephp.secret` only (EnforceNativePHPSecret.php, and
// config/nativephp.php:12 publishes it from NATIVEPHP_SECRET), and the gate is
// registered on the web group in bootstrap/app.php.

beforeEach(function (): void {
    Route::middleware('web')->get('/native-secret-gate-probe', static fn () => response('ok'));
});

it('allows requests when no native secret is configured', function (): void {
    config(['nativephp.secret' => null]);

    $this->get('/native-secret-gate-probe')->assertOk();
});

it('rejects requests that omit the native secret when one is configured', function (): void {
    config(['nativephp.secret' => 'test-native-secret']);

    $this->get('/native-secret-gate-probe')->assertForbidden();
});

it('rejects requests with an invalid native secret', function (): void {
    config(['nativephp.secret' => 'test-native-secret']);

    $this->withHeaders([
        'X-NativePHP-Secret' => 'not-the-secret',
    ])->get('/native-secret-gate-probe')->assertForbidden();
});

it('allows requests with the native header secret', function (): void {
    config(['nativephp.secret' => 'test-native-secret']);

    $this->withHeaders([
        'X-NativePHP-Secret' => 'test-native-secret',
    ])->get('/native-secret-gate-probe')->assertOk();
});

it('allows requests with the native cookie secret', function (): void {
    config(['nativephp.secret' => 'test-native-secret']);

    // `_php_native` is in EncryptCookies' except list (bootstrap/app.php:43), so the browser
    // sends it unencrypted; `withCookie` would encrypt it and the gate would never see it.
    $this->withUnencryptedCookie('_php_native', 'test-native-secret')
        ->get('/native-secret-gate-probe')
        ->assertOk();
});
