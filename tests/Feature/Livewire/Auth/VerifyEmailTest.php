<?php

declare(strict_types = 1);

use App\Models\UserModel;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

beforeEach(function (): void {
    /** @var \Tests\TestCase $this */
    $this->user = UserModel::factory()->create([
        'email' => 'test@example.com',
        'email_verified_at' => null,
    ]);
});

it('renders verify email component for unverified user', function (): void {
    /** @var \Tests\TestCase $this */
    $user = $this->user;
    assert($user !== null);
    $this->actingAs($user);

    $response = $this->get(route('verification.notice'));
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertStatus(200)->assertSeeLivewire('auth.verify-email');
});

it('handles verified user correctly', function (): void {
    /** @var \Tests\TestCase $this */
    $this->actingAs(UserModel::factory()->create());
    Notification::fake();

    Livewire::test('auth.verify-email')
        ->call('sendVerification')
        ->assertRedirect(route('dashboard'));

    Notification::assertNothingSent();
});

it('sends verification email', function (): void {
    /** @var \Tests\TestCase $this */
    $user = $this->user;
    assert($user !== null);
    $this->actingAs($user);
    Notification::fake();

    Livewire::test('auth.verify-email')
        ->call('sendVerification')
        ->assertHasNoErrors();
});

it('shows verification link sent message', function (): void {
    /** @var \Tests\TestCase $this */
    $user = $this->user;
    assert($user !== null);
    $this->actingAs($user);

    session(['status' => 'verification-link-sent']);

    Livewire::test('auth.verify-email')
        ->assertSee('A new verification link has been sent to the email address you provided during registration.');
});
