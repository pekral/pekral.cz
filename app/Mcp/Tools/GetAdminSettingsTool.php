<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Actions\Admin\GetAdminSettingsAction;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(value: 'Read the admin settings: login_lifetime_hours is how long a login with two-factor authentication stays valid. Admin only.')]
#[IsReadOnly]
final class GetAdminSettingsTool extends SettingsTool
{

    public function handle(Request $request, GetAdminSettingsAction $getAdminSettings): Response
    {
        $this->authorizedUser($request);

        return Response::json($getAdminSettings()->toArray());
    }

}
