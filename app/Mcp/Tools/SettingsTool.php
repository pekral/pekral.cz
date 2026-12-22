<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Enums\McpAbility;

abstract class SettingsTool extends RoleScopedTool
{

    protected function requiredAbility(): McpAbility
    {
        return McpAbility::ManageSettings;
    }

}
