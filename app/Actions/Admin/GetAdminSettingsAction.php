<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\Data\Admin\AdminSettingsData;
use App\Repositories\Admin\AdminSettingRepository;
use Pekral\Arch\Action\ArchAction;

final readonly class GetAdminSettingsAction implements ArchAction
{

    public function __construct(private AdminSettingRepository $adminSettingRepository) {}

    public function __invoke(): AdminSettingsData
    {
        $settings = $this->adminSettingRepository->findCurrent();

        return new AdminSettingsData(
            loginLifetimeHours: $settings->login_lifetime_hours ?? config()->integer('admin.login_lifetime_hours'),
        );
    }

}
