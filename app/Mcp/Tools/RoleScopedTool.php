<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Enums\McpAbility;
use App\Models\UserModel;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tool;

/**
 * A tool that only the holder of a token with the given ability and a matching role can see and call.
 */
abstract class RoleScopedTool extends Tool
{

    abstract protected function requiredAbility(): McpAbility;

    public function shouldRegister(AuthFactory $auth): bool
    {
        $user = $auth->guard()->user();

        return $user instanceof UserModel && $user->canUseMcpAbility($this->requiredAbility());
    }

    protected function authorizedUser(Request $request): UserModel
    {
        $user = $request->user();

        if (!$user instanceof UserModel || !$user->canUseMcpAbility($this->requiredAbility())) {
            abort(403);
        }

        return $user;
    }

}
