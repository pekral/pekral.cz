<?php

declare(strict_types = 1);

namespace App\Repositories\Admin;

use App\Models\AdminSettingModel;
use Pekral\Arch\Repository\Mysql\BaseRepository;

/**
 * @extends \Pekral\Arch\Repository\Mysql\BaseRepository<\App\Models\AdminSettingModel>
 */
final readonly class AdminSettingRepository extends BaseRepository
{

    public function findCurrent(): ?AdminSettingModel
    {
        return AdminSettingModel::query()->orderBy('id')->first();
    }

    protected function getModelClassName(): string
    {
        return AdminSettingModel::class;
    }

}
