<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific
| PHPUnit test case class. By default, that class is "PHPUnit\Framework\TestCase".
| Of course, you may need to change it using the "uses()" function to bind a
| different classes or set of classes.
|
*/

uses(TestCase::class, RefreshDatabase::class)
    ->in('Feature')
    ->beforeEach(function (): void {
        $this->withoutVite();
    });

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain
| conditions. The "expect()" function gives you access to a set of "expectations"
| that may be used to assert different things.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code
| specific to your project that you don't want to repeat in every file. Here
| you can also expose helpers as global functions to help you to reduce the
| number of lines of code in your test files.
|
*/

/**
 * Create and authenticate an admin user for feature tests.
 */
function actingAsAdmin(): User
{
    $user = User::factory()->create(['is_admin' => true]);

    test()->actingAs($user);

    return $user;
}

/**
 * The `@theme static` block with its comments stripped, read from the stylesheet.
 *
 * Shared by DesignTokensTest (colour count, scale presence) and DesignDocEnforcementTest
 * (DESIGN.md token-count parity). Defined here so the doc tripwire does not depend on
 * DesignTokensTest being collected first — a cross-file load-order dependency that broke
 * the count test whenever DesignTokensTest was excluded from a run.
 */
function themeStaticBlock(): string
{
    $css = (string) file_get_contents(base_path('resources/css/app.css'));
    $theme = substr($css, strpos($css, '@theme static'));
    $open = strpos($theme, '{');
    $depth = 0;
    $end = strlen($theme);

    for ($i = $open; $i < strlen($theme); $i++) {
        if ($theme[$i] === '{') {
            $depth++;
        } elseif ($theme[$i] === '}') {
            $depth--;

            if ($depth === 0) {
                $end = $i;
                break;
            }
        }
    }

    return (string) preg_replace('#/\*.*?\*/#s', '', substr($theme, $open + 1, $end - $open - 1));
}

/**
 * Unique `--color-*` names declared in the `@theme static` block.
 */
function themeStaticColorTokens(): array
{
    preg_match_all('/(--color-[a-z0-9-]+)\s*:/', themeStaticBlock(), $matches);

    return array_values(array_unique($matches[1]));
}
