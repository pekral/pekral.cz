<?php

declare(strict_types = 1);

use App\Enums\UserRole;
use App\Models\UserModel;
use Illuminate\Testing\PendingCommand;

test('admin:create creates an admin account', function (): void {
    /** @var \Tests\TestCase $this */
    $command = $this->artisan('admin:create');
    assert($command instanceof PendingCommand);

    $command->expectsQuestion('Name', 'Petr')
        ->expectsQuestion('E-mail', 'admin@example.com')
        ->expectsQuestion('Password (min. 12 characters, upper and lower case, digit and symbol)', 'Str0ng!Passphrase')
        ->expectsChoice('Role', 'admin', ['admin', 'editor'])
        ->assertSuccessful()
        ->run();

    expect(UserModel::query()->where('email', 'admin@example.com')->sole()->role)->toBe(UserRole::Admin);
});

test('admin:create refuses a weak password', function (): void {
    /** @var \Tests\TestCase $this */
    $command = $this->artisan('admin:create');
    assert($command instanceof PendingCommand);

    $command->expectsQuestion('Name', 'Petr')
        ->expectsQuestion('E-mail', 'admin@example.com')
        ->expectsQuestion('Password (min. 12 characters, upper and lower case, digit and symbol)', 'short')
        ->expectsChoice('Role', 'admin', ['admin', 'editor'])
        ->assertFailed()
        ->run();

    expect(UserModel::query()->count())->toBe(0);
});
