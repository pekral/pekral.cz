<?php

declare(strict_types = 1);

use App\Enums\UserRole;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia;

test('an editor cannot open or change the account settings', function (string $method, string $path): void {
    /** @var \Tests\TestCase $this */
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();
    $other = UserModel::factory()->create();

    $this->actingAs($editor)->json($method, adminUrl(str_replace('{id}', (string) $other->id, $path)), ['role' => 'admin'])->assertForbidden();
})->with([
    'change role' => ['PUT', '/users/{id}'],
    'create' => ['POST', '/users'],
    'delete' => ['DELETE', '/users/{id}'],
    'list' => ['GET', '/users'],
]);

test('an admin lists, creates, promotes and deletes accounts', function (): void {
    /** @var \Tests\TestCase $this */
    $admin = UserModel::factory()->admin()->withConfirmedTwoFactor()->create();

    $this->actingAs($admin)->get(adminUrl('/users'))
        ->assertInertia(
            fn (AssertableInertia $page): AssertableInertia => $page->component('Users/Index')->has('users', 1)->where('roles', ['admin', 'editor']),
        );

    $this->actingAs($admin)->post(adminUrl('/users'), [
        'name' => 'Eda Editor',
        'email' => 'eda@example.com',
        'password' => 'Str0ng!Passphrase',
        'role' => 'editor',
    ])->assertRedirect(adminUrl('/users'));
    $created = UserModel::query()->where('email', 'eda@example.com')->sole();
    expect($created->role)->toBe(UserRole::Editor)->and(Hash::check('Str0ng!Passphrase', $created->password))->toBeTrue();

    $this->actingAs($admin)->put(adminUrl('/users/' . $created->id), ['role' => 'admin'])->assertRedirect(adminUrl('/users'));
    expect($created->refresh()->role)->toBe(UserRole::Admin);

    $created->createToken('agent', ['articles:manage']);
    $this->actingAs($admin)->delete(adminUrl('/users/' . $created->id))->assertRedirect(adminUrl('/users'));
    expect(UserModel::query()->whereKey($created->id)->exists())->toBeFalse()
        ->and($created->tokens()->count())->toBe(0);
});

test('a new account needs a strong password and a unique email', function (array $override, string $errorField): void {
    /** @var \Tests\TestCase $this */
    $admin = UserModel::factory()->admin()->withConfirmedTwoFactor()->create(['email' => 'taken@example.com']);

    $this->actingAs($admin)->post(adminUrl('/users'), [
        'name' => 'N',
        'email' => 'new@example.com',
        'password' => 'Str0ng!Passphrase',
        'role' => 'editor',
        ...$override,
    ])->assertSessionHasErrors($errorField);
})->with([
    'duplicate email' => [['email' => 'taken@example.com'], 'email'],
    'unknown role' => [['role' => 'owner'], 'role'],
    'weak password' => [['password' => 'password'], 'password'],
]);

test('an admin cannot demote or delete their own account', function (): void {
    /** @var \Tests\TestCase $this */
    $admin = UserModel::factory()->admin()->withConfirmedTwoFactor()->create();

    $this->actingAs($admin)->put(adminUrl('/users/' . $admin->id), ['role' => 'editor'])->assertSessionHasErrors('role');
    $this->actingAs($admin)->delete(adminUrl('/users/' . $admin->id))->assertSessionHasErrors('user');

    expect($admin->refresh()->role)->toBe(UserRole::Admin);
});

test('a user changes the password only with the current one', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($user)->put(adminUrl('/password'), [
        'current_password' => 'wrong',
        'password' => 'N3w!Passphrase',
        'password_confirmation' => 'N3w!Passphrase',
    ])->assertSessionHasErrors('current_password');

    $this->actingAs($user)->put(adminUrl('/password'), [
        'current_password' => 'password',
        'password' => 'N3w!Passphrase',
        'password_confirmation' => 'N3w!Passphrase',
    ])->assertRedirect(adminUrl('/password'));

    expect(Hash::check('N3w!Passphrase', $user->refresh()->password))->toBeTrue();
});

test('a user opens the password change page', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($user)->get(adminUrl('/password'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->component('Account/Password'));
});
