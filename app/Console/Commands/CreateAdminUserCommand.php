<?php

declare(strict_types = 1);

namespace App\Console\Commands;

use App\Actions\Admin\CreateUserAccountAction;
use App\Data\NewUserAccountData;
use App\Enums\UserRole;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

#[Description(description: 'Create an account for the cool.pekral.test admin')]
#[Signature(signature: 'admin:create')]
final class CreateAdminUserCommand extends Command
{

    public function handle(CreateUserAccountAction $createUserAccount): int
    {
        $account = new NewUserAccountData(
            name: text(label: 'Name', required: true),
            email: text(label: 'E-mail', required: true),
            password: password(label: 'Password (min. 12 characters, upper and lower case, digit and symbol)', required: true),
            role: UserRole::from(
                (string) select(label: 'Role', options: [UserRole::Admin->value, UserRole::Editor->value], default: UserRole::Admin->value),
            ),
        );

        try {
            $user = $createUserAccount($account);
        } catch (ValidationException $exception) {
            foreach ($exception->validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $this->components->info(
            sprintf('Account %s (%s) created. Two-factor authentication is set up at the first login.', $user->email, $user->role->value),
        );

        return self::SUCCESS;
    }

}
