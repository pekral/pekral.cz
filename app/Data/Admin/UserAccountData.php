<?php

declare(strict_types = 1);

namespace App\Data\Admin;

use App\Models\UserModel;
use Spatie\LaravelData\Data;

final class UserAccountData extends Data
{

    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $role,
        public readonly bool $twoFactorConfirmed,
    ) {}

    public static function fromModel(UserModel $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            role: $user->role->value,
            twoFactorConfirmed: $user->hasConfirmedTwoFactor(),
        );
    }

}
