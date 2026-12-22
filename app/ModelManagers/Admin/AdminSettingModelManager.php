<?php

declare(strict_types = 1);

namespace App\ModelManagers\Admin;

use App\Models\AdminSettingModel;
use Pekral\Arch\ModelManager\Mysql\BaseModelManager;

/**
 * @extends \Pekral\Arch\ModelManager\Mysql\BaseModelManager<\App\Models\AdminSettingModel>
 */
final class AdminSettingModelManager extends BaseModelManager
{

    protected function getModelClassName(): string
    {
        return AdminSettingModel::class;
    }

}
