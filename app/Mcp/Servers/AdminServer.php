<?php

declare(strict_types = 1);

namespace App\Mcp\Servers;

use App\Mcp\Tools\ChangeUserRoleTool;
use App\Mcp\Tools\DeleteArticleTool;
use App\Mcp\Tools\GetAdminSettingsTool;
use App\Mcp\Tools\GetArticleTool;
use App\Mcp\Tools\ListArticlesTool;
use App\Mcp\Tools\ListUsersTool;
use App\Mcp\Tools\SaveArticleTool;
use App\Mcp\Tools\SetArticleImageTool;
use App\Mcp\Tools\UpdateAdminSettingsTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;
use Override;

#[Instructions(
    value: 'Manage the blog articles of pekral.cz. Articles are Markdown without the H1 title; the website renders the title itself. '
        . 'Drafts (published=false) are not visible on the website. Accounts with the admin role also see the account and settings tools.',
)]
#[Name(value: 'pekral.cz admin')]
#[Version(value: '1.0.0')]
final class AdminServer extends Server
{

    /**
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    #[Override]
    protected array $tools = [
        ListArticlesTool::class,
        GetArticleTool::class,
        SaveArticleTool::class,
        SetArticleImageTool::class,
        DeleteArticleTool::class,
        ListUsersTool::class,
        ChangeUserRoleTool::class,
        GetAdminSettingsTool::class,
        UpdateAdminSettingsTool::class,
    ];

}
