<?php

declare(strict_types = 1);

namespace App\ModelManagers\User;

use App\Models\UserModel;
use Carbon\CarbonImmutable;
use Laravel\Sanctum\NewAccessToken;
use Laravel\Sanctum\PersonalAccessToken;
use Pekral\Arch\ModelManager\Mysql\BaseModelManager;

/**
 * @extends \Pekral\Arch\ModelManager\Mysql\BaseModelManager<\App\Models\UserModel>
 */
final class UserModelManager extends BaseModelManager
{

    /**
     * @param list<string> $abilities
     */
    public function createApiToken(UserModel $user, string $name, array $abilities, CarbonImmutable $expiresAt): NewAccessToken
    {
        return $user->createToken($name, $abilities, $expiresAt);
    }

    public function revokeApiToken(UserModel $user, int $tokenId): void
    {
        PersonalAccessToken::query()
            ->where('tokenable_type', $user->getMorphClass())
            ->where('tokenable_id', $user->id)
            ->whereKey($tokenId)
            ->delete();
    }

    public function revokeAllApiTokens(UserModel $user): void
    {
        PersonalAccessToken::query()
            ->where('tokenable_type', $user->getMorphClass())
            ->where('tokenable_id', $user->id)
            ->delete();
    }

    protected function getModelClassName(): string
    {
        return UserModel::class;
    }

}
