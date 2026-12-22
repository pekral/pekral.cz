<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\Data\McpTokenData;
use App\Enums\McpAbility;
use App\ModelManagers\User\UserModelManager;
use App\Models\UserModel;
use Carbon\CarbonImmutable;
use Pekral\Arch\Action\ArchAction;

final readonly class CreateMcpTokenAction implements ArchAction
{

    private const int DEFAULT_LIFETIME_DAYS = 90;

    public function __construct(private UserModelManager $userModelManager) {}

    public function __invoke(UserModel $user, string $name): McpTokenData
    {
        $lifetimeConfig = config('admin.mcp_token_lifetime_days', self::DEFAULT_LIFETIME_DAYS);
        $lifetimeDays = is_numeric($lifetimeConfig) ? max(1, (int) $lifetimeConfig) : self::DEFAULT_LIFETIME_DAYS;
        $abilities = array_map(static fn (McpAbility $ability): string => $ability->value, $user->role->mcpAbilities());

        $token = $this->userModelManager->createApiToken($user, $name, $abilities, CarbonImmutable::now()->addDays($lifetimeDays));

        return new McpTokenData(plainTextToken: $token->plainTextToken);
    }

}
