<?php

declare(strict_types = 1);

namespace App\Repositories\User;

use App\Models\UserModel;
use Illuminate\Support\Collection;
use Laravel\Sanctum\PersonalAccessToken;
use Pekral\Arch\Repository\Mysql\BaseRepository;

/**
 * @extends \Pekral\Arch\Repository\Mysql\BaseRepository<\App\Models\UserModel>
 */
final readonly class UserRepository extends BaseRepository
{

    /**
     * @return \Illuminate\Support\Collection<int, \App\Models\UserModel>
     */
    public function getAllOrderedByName(): Collection
    {
        return UserModel::query()->orderBy('name')->orderBy('id')->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, \Laravel\Sanctum\PersonalAccessToken>
     */
    public function getApiTokens(UserModel $user): Collection
    {
        return PersonalAccessToken::query()
            ->where('tokenable_type', $user->getMorphClass())
            ->where('tokenable_id', $user->id)
            ->orderByDesc('id')
            ->get();
    }

    protected function getModelClassName(): string
    {
        return UserModel::class;
    }

}
