<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Data\Admin\UserAccountData;
use App\Models\UserModel;
use App\Repositories\User\UserRepository;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(value: 'List the admin accounts with their role (admin or editor) and whether two-factor authentication is set up. Admin only.')]
#[IsReadOnly]
final class ListUsersTool extends UserTool
{

    public function handle(Request $request, UserRepository $userRepository): Response
    {
        $this->authorizedUser($request);

        return Response::json($userRepository->getAllOrderedByName()
            ->map(static fn (UserModel $user): array => UserAccountData::fromModel($user)->toArray())
            ->all());
    }

}
