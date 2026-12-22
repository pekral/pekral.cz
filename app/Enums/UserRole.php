<?php

declare(strict_types = 1);

namespace App\Enums;

enum UserRole: string
{

    case Admin = 'admin';
    case Editor = 'editor';

    /**
     * @return list<\App\Enums\McpAbility>
     */
    public function mcpAbilities(): array
    {
        return match ($this) {
            self::Admin => [McpAbility::ManageArticles, McpAbility::ManageUsers, McpAbility::ManageSettings],
            self::Editor => [McpAbility::ManageArticles],
        };
    }

    public function allowsMcpAbility(McpAbility $ability): bool
    {
        return in_array($ability, $this->mcpAbilities(), strict: true);
    }

}
