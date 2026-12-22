<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\Exceptions\AdminAccountLockoutException;
use App\ModelManagers\User\UserModelManager;
use App\Models\UserModel;
use Illuminate\Support\Facades\DB;
use Pekral\Arch\Action\ArchAction;

final readonly class DeleteUserAccountAction implements ArchAction
{

    public function __construct(private UserModelManager $userModelManager) {}

    /**
     * @throws \App\Exceptions\AdminAccountLockoutException
     */
    public function __invoke(UserModel $actor, UserModel $user): void
    {
        if ($actor->is($user)) {
            throw AdminAccountLockoutException::ownAccount();
        }

        DB::transaction(function () use ($user): void {
            $this->userModelManager->revokeAllApiTokens($user);
            $this->userModelManager->delete($user);
        });
    }

}
