<?php

declare(strict_types = 1);

use App\Models\UserModel;

test('the admin shows validation errors in czech', function (string $path, array $payload, array $errors): void {
    /** @var \Tests\TestCase $this */
    $this->actingAs(UserModel::factory()->withConfirmedTwoFactor()->create())
        ->post(adminUrl($path), $payload)
        ->assertSessionHasErrors($errors);
})->with([
    'mcp token name' => ['/mcp-access', ['name' => ''], ['name' => 'Pole název tokenu je povinné.']],
    'required article field' => ['/articles', ['title' => ''], ['title' => 'Pole titulek je povinné.']],
]);

test('the admin login rejects wrong credentials in czech', function (): void {
    /** @var \Tests\TestCase $this */
    $this->post(adminUrl('/login'), ['email' => 'nobody@example.com', 'password' => 'wrong'])
        ->assertSessionHasErrors(['email' => 'Přihlašovací údaje nesouhlasí.']);
});
