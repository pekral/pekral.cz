<?php

declare(strict_types = 1);

use App\Http\Middleware\EnsureAdminLoginIsFresh;
use App\Models\UserModel;
use Inertia\Testing\AssertableInertia;
use PragmaRX\Google2FA\Google2FA;

test('a guest is redirected to the login page and the login page renders', function (): void {
    /** @var \Tests\TestCase $this */
    $this->get(adminUrl('/articles'))->assertRedirect(adminUrl('/login'));

    $this->get(adminUrl('/login'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->component('Auth/Login'));
});

test('a user with confirmed two-factor must pass the challenge before reaching the admin', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->post(adminUrl('/login'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(adminUrl('/two-factor-challenge'));
    $this->assertGuest();

    $this->post(adminUrl('/two-factor-challenge'), ['recovery_code' => 'recovery-code-one'])
        ->assertRedirect('/')
        ->assertSessionHas(EnsureAdminLoginIsFresh::SESSION_KEY);

    $this->assertAuthenticatedAs($user);
});

test('wrong credentials are rejected with one generic message', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->create();

    $this->post(adminUrl('/login'), ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('login is rate limited after five attempts', function (): void {
    /** @var \Tests\TestCase $this */
    $credentials = ['email' => 'nobody@example.com', 'password' => 'wrong'];

    foreach (range(1, 5) as $attempt) {
        $this->post(adminUrl('/login'), $credentials)->assertSessionHasErrors('email');
    }

    $this->post(adminUrl('/login'), $credentials)->assertTooManyRequests();
});

test('a user without two-factor is forced to set it up before using the admin', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->admin()->create();

    $this->actingAs($user)->get(adminUrl('/articles'))->assertRedirect(adminUrl('/two-factor/setup'));

    $this->actingAs($user)->get(adminUrl('/two-factor/setup'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->component('Auth/TwoFactorSetup')->where('step', 'enable'));
});

test('two-factor setup enables, confirms with a valid code and then shows the recovery codes once', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->create();

    $this->actingAs($user)->post(adminUrl('/two-factor/enable'))->assertRedirect();
    $user->refresh();
    $this->actingAs($user)->get(adminUrl('/two-factor/setup'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->where('step', 'confirm')->has('qrCodeSvg'));

    $secret = decrypt((string) $user->two_factor_secret);
    assert(is_string($secret));
    $code = app(Google2FA::class)->getCurrentOtp($secret);
    $this->actingAs($user)->post(adminUrl('/two-factor/confirm'), ['code' => $code])->assertRedirect();

    $this->actingAs($user)->get(adminUrl('/two-factor/setup'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->where('step', 'recovery-codes')->has('recoveryCodes', 8));
    $this->actingAs($user)->get(adminUrl('/two-factor/setup'))->assertRedirect(adminUrl('/articles'));
});

test('a user with confirmed two-factor cannot reset it through the enrolment routes', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($user)->post(adminUrl('/two-factor/enable'))->assertForbidden();
});

test('admin pages carry the security headers and public pages are not served on the admin host', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get(adminUrl('/login'));

    $response->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'no-referrer')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    expect((string) $response->headers->get('Content-Security-Policy'))
        ->toContain('default-src \'self\'')
        ->toContain('frame-ancestors \'none\'')
        ->toContain('object-src \'none\'');

    $this->get(adminUrl('/blog'))->assertNotFound();
});
