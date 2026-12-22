<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\Data\NewUserAccountData;
use App\DataValidators\User\NewUserAccountDataValidator;
use App\ModelManagers\User\UserModelManager;
use App\Models\UserModel;
use Pekral\Arch\Action\ArchAction;

final readonly class CreateUserAccountAction implements ArchAction
{

    public function __construct(
        private NewUserAccountDataValidator $newUserAccountDataValidator,
        private UserModelManager $userModelManager,
    ) {}

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function __invoke(NewUserAccountData $account): UserModel
    {
        $this->newUserAccountDataValidator->assertValid($account);

        return $this->userModelManager->create([
            'name' => $account->name,
            'email' => $account->email,
            'password' => $account->password,
            'role' => $account->role,
        ]);
    }

}
