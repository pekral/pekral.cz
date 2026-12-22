<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\Data\Admin\AdminSettingsData;
use App\ModelManagers\Admin\AdminSettingModelManager;
use App\Models\AdminSettingModel;
use App\Repositories\Admin\AdminSettingRepository;
use Pekral\Arch\Action\ArchAction;

final readonly class UpdateAdminSettingsAction implements ArchAction
{

    public function __construct(private AdminSettingRepository $adminSettingRepository, private AdminSettingModelManager $adminSettingModelManager) {}

    public function __invoke(AdminSettingsData $settings): void
    {
        $attributes = ['login_lifetime_hours' => $settings->loginLifetimeHours];
        $current = $this->adminSettingRepository->findCurrent();

        if (!$current instanceof AdminSettingModel) {
            $this->adminSettingModelManager->create($attributes);

            return;
        }

        $this->adminSettingModelManager->update($current, $attributes);
    }

}
