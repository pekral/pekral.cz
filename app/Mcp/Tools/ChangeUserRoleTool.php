<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Actions\Admin\ChangeUserRoleAction;
use App\Concerns\UserAccountValidationRules;
use App\Enums\UserRole;
use App\Exceptions\AdminAccountLockoutException;
use App\Repositories\User\UserRepository;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Model;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;

#[Description(value: 'Change the role of another admin account to admin or editor. Admin only; your own role cannot be changed.')]
final class ChangeUserRoleTool extends UserTool
{

    use UserAccountValidationRules;

    public function handle(Request $request, UserRepository $userRepository, ChangeUserRoleAction $changeUserRole): Response
    {
        $actor = $this->authorizedUser($request);
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            ...self::userRoleRules(),
        ]);
        $user = $userRepository->findOneByParams(['id' => $validated['id']]);

        if (!$user instanceof Model) {
            return Response::error('User not found.');
        }

        $role = UserRole::tryFrom(is_string($validated['role'] ?? null) ? $validated['role'] : '');

        if ($role === null) {
            return Response::error('Unknown role.');
        }

        try {
            $changeUserRole($actor, $user, $role);
        } catch (AdminAccountLockoutException $exception) {
            return Response::error($exception->getMessage());
        }

        return Response::text('Role changed.');
    }

    /**
     * @return array<string, \Illuminate\JsonSchema\Types\Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->description('Id of the user from list-users-tool.')->required(),
            'role' => $schema->string()->enum(['admin', 'editor'])->description('The new role.')->required(),
        ];
    }

}
