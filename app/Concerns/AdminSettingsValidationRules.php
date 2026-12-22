<?php

declare(strict_types = 1);

namespace App\Concerns;

trait AdminSettingsValidationRules
{

    /**
     * @return array<string, array<int, mixed>>
     */
    protected static function adminSettingsRules(): array
    {
        return [
            'login_lifetime_hours' => ['required', 'integer', 'min:1', 'max:24'],
        ];
    }

}
