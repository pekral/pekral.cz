<?php

declare(strict_types = 1);

namespace App\Enums;

enum McpAbility: string
{

    case ManageArticles = 'articles:manage';
    case ManageUsers = 'users:manage';
    case ManageSettings = 'settings:manage';

}
