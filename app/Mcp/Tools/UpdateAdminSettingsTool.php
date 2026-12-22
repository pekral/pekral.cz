<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Actions\Admin\UpdateAdminSettingsAction;
use App\Concerns\AdminSettingsValidationRules;
use App\Data\Admin\AdminSettingsData;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;

#[Description(
    value: 'Change the admin settings. login_lifetime_hours (1 to 24) is how long a login with two-factor authentication '
        . 'stays valid before the next login is required. Admin only.',
)]
final class UpdateAdminSettingsTool extends SettingsTool
{

    use AdminSettingsValidationRules;

    public function handle(Request $request, UpdateAdminSettingsAction $updateAdminSettings): Response
    {
        $this->authorizedUser($request);
        $validated = $request->validate(self::adminSettingsRules());
        $hours = $validated['login_lifetime_hours'] ?? null;
        assert(is_int($hours) || is_numeric($hours));

        $updateAdminSettings(new AdminSettingsData(loginLifetimeHours: (int) $hours));

        return Response::text('Settings saved.');
    }

    /**
     * @return array<string, \Illuminate\JsonSchema\Types\Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'login_lifetime_hours' => $schema->integer()->min(1)->max(24)->description('Login lifetime in hours.')->required(),
        ];
    }

}
