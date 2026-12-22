<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\Enums\UserRole;
use App\Exceptions\AdminAccountLockoutException;
use App\ModelManagers\User\UserModelManager;
use App\Models\UserModel;
use Pekral\Arch\Action\ArchAction;

final readonly class ChangeUserRoleAction implements ArchAction
{

    public function __construct(private UserModelManager $userModelManager) {}

    /**
     * @throws \App\Exceptions\AdminAccountLockoutException
     */
    public function __invoke(UserModel $actor, UserModel $user, UserRole $role): void
    {
        if ($actor->is($user)) {
            throw AdminAccountLockoutException::ownAccount();
        }

        $this->userModelManager->update($user, ['role' => $role]);
    }

}
