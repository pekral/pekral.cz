<?php

declare(strict_types = 1);

namespace App\Concerns;

use App\Enums\UserRole;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

trait UserAccountValidationRules
{

    /**
     * @return array<string, array<int, mixed>>
     */
    protected static function newUserAccountRules(): array
    {
        return [
            ...self::userRoleRules(),
            'email' => ['required', 'string', 'lowercase', 'email:rfc,strict', 'max:254', Rule::unique('users', 'email')],
            'name' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', Password::defaults()],
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected static function userRoleRules(): array
    {
        return [
            'role' => ['required', Rule::enum(UserRole::class)],
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected static function passwordChangeRules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ];
    }

}
