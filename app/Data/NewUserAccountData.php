<?php

declare(strict_types = 1);

namespace App\Data;

use App\Enums\UserRole;
use Spatie\LaravelData\Data;

final class NewUserAccountData extends Data
{

    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
        public readonly UserRole $role,
    ) {}

}
