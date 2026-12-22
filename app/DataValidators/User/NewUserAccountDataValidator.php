<?php

declare(strict_types = 1);

namespace App\DataValidators\User;

use App\Concerns\UserAccountValidationRules;
use App\Data\NewUserAccountData;
use Illuminate\Support\Facades\Validator;
use Pekral\Arch\DataValidation\ArchDataValidator;

final readonly class NewUserAccountDataValidator implements ArchDataValidator
{

    use UserAccountValidationRules;

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function assertValid(NewUserAccountData $account): void
    {
        Validator::make([
            'name' => $account->name,
            'email' => $account->email,
            'password' => $account->password,
            'role' => $account->role->value,
        ], self::newUserAccountRules())->validate();
    }

}
