<?php

declare(strict_types = 1);

use App\Mcp\Servers\AdminServer;
use App\Mcp\Tools\ChangeUserRoleTool;
use App\Mcp\Tools\DeleteArticleTool;
use App\Mcp\Tools\GetArticleTool;
use App\Mcp\Tools\ListArticlesTool;
use App\Mcp\Tools\ListUsersTool;
use App\Mcp\Tools\SaveArticleTool;
use App\Mcp\Tools\SetArticleImageTool;
use App\Models\ArticleModel;
use App\Models\UserModel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tool;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpKernel\Exception\HttpException;

test('creating an mcp token shows it once and scopes it to the role', function (string $role, array $abilities): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->withConfirmedTwoFactor()->create(['role' => $role]);

    $this->actingAs($user)->post(adminUrl('/mcp-access'), ['name' => 'Claude Code'])->assertRedirect(adminUrl('/mcp-access'));

    $token = $user->tokens()->sole();
    expect($token->abilities)->toBe($abilities)->and($token->expires_at)->not->toBeNull();
    $this->actingAs($user)->get(adminUrl('/mcp-access'))
        ->assertInertia(
            fn (AssertableInertia $page): AssertableInertia => $page->component('Mcp/Index')->has('tokens', 1)->whereType('newToken', 'string'),
        );
    $this->actingAs($user)->get(adminUrl('/mcp-access'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->where('newToken', expected: null));
})->with([
    'admin' => ['admin', ['articles:manage', 'users:manage', 'settings:manage']],
    'editor' => ['editor', ['articles:manage']],
]);

test('a user revokes only their own token', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->withConfirmedTwoFactor()->create();
    $other = UserModel::factory()->create();
    $otherToken = $other->createToken('other', ['articles:manage'])->accessToken;
    $ownToken = $user->createToken('own', ['articles:manage'])->accessToken;

    $this->actingAs($user)->delete(adminUrl('/mcp-access/' . $otherToken->id));
    $this->actingAs($user)->delete(adminUrl('/mcp-access/' . $ownToken->id));

    expect($other->tokens()->count())->toBe(1)->and($user->tokens()->count())->toBe(0);
});

test('the mcp endpoint rejects requests without a valid bearer token', function (): void {
    /** @var \Tests\TestCase $this */
    $this->postJson(adminUrl('/mcp'), ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])->assertUnauthorized();

    $this->withToken('1|invalid')->postJson(adminUrl('/mcp'), ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])->assertUnauthorized();
});

test('a valid editor token lists the article tools over http', function (): void {
    /** @var \Tests\TestCase $this */
    $token = UserModel::factory()->create()->createToken('agent', ['articles:manage'])->plainTextToken;

    $response = $this->withToken($token)->postJson(adminUrl('/mcp'), ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list']);

    $response->assertOk()
        ->assertSee('list-articles-tool')
        ->assertDontSee('list-users-tool');
});

test('a valid admin token lists the account and settings tools over http', function (): void {
    /** @var \Tests\TestCase $this */
    $token = UserModel::factory()->admin()->create()->createToken('agent', ['articles:manage', 'users:manage', 'settings:manage'])->plainTextToken;

    $response = $this->withToken($token)->postJson(adminUrl('/mcp'), ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list']);

    $response->assertOk()
        ->assertSee('list-users-tool')
        ->assertSee('update-admin-settings-tool');
});

test('an editor token sees only the article tools and an admin token sees the user tools too', function (): void {
    $editor = UserModel::factory()->create();
    Sanctum::actingAs($editor, ['articles:manage']);
    AdminServer::actingAs($editor)->tools()
        ->assertRegistered([ListArticlesTool::class, SaveArticleTool::class])
        ->assertNotRegistered([ListUsersTool::class, ChangeUserRoleTool::class]);

    $admin = UserModel::factory()->admin()->create();
    Sanctum::actingAs($admin, ['articles:manage', 'users:manage']);
    AdminServer::actingAs($admin)->tools()->assertRegistered([ListUsersTool::class, ChangeUserRoleTool::class]);
});

test('an admin token that lacks the users ability cannot manage users', function (): void {
    $admin = UserModel::factory()->admin()->create();
    Sanctum::actingAs($admin, ['articles:manage']);

    AdminServer::actingAs($admin)->tools()->assertNotRegistered(ListUsersTool::class);
});

test('the article tools create, update, read and delete an article', function (): void {
    $editor = UserModel::factory()->create();
    Sanctum::actingAs($editor, ['articles:manage']);

    AdminServer::actingAs($editor)->tool(SaveArticleTool::class, [
        'slug' => 'from-agent',
        'title' => 'From agent',
        'description' => 'Perex',
        'markdown' => '## Section',
        'published_date' => '2026-12-01',
        'published' => false,
    ])->assertOk()->assertSee('from-agent');
    $article = ArticleModel::query()->sole();

    AdminServer::actingAs($editor)->tool(SaveArticleTool::class, ['id' => $article->id, 'published' => true])->assertOk();
    expect($article->refresh()->published)->toBeTrue()->and($article->title)->toBe('From agent');

    AdminServer::actingAs($editor)->tool(ListArticlesTool::class)->assertOk()->assertSee('from-agent');
    AdminServer::actingAs($editor)->tool(GetArticleTool::class, ['id' => $article->id])->assertOk()->assertSee('## Section');
    AdminServer::actingAs($editor)->tool(DeleteArticleTool::class, ['id' => $article->id])->assertOk();
    expect(ArticleModel::query()->count())->toBe(0);
});

test('the save tool rejects an invalid slug', function (): void {
    $editor = UserModel::factory()->create();
    Sanctum::actingAs($editor, ['articles:manage']);

    AdminServer::actingAs($editor)->tool(SaveArticleTool::class, [
        'slug' => 'Bad Slug',
        'title' => 'T',
        'description' => 'D',
        'markdown' => 'M',
        'published_date' => '2026-12-01',
        'published' => false,
    ])->assertHasErrors();

    expect(ArticleModel::query()->count())->toBe(0);
});

test('the image tool stores a base64 jpeg and rejects anything else', function (): void {
    Storage::fake('local');
    $editor = UserModel::factory()->create();
    Sanctum::actingAs($editor, ['articles:manage']);
    $article = ArticleModel::factory()->create();

    AdminServer::actingAs($editor)->tool(SetArticleImageTool::class, [
        'id' => $article->id,
        'image_base64' => base64_encode(UploadedFile::fake()->image('a.jpg')->getContent()),
    ])->assertOk();
    expect($article->refresh()->image_path)->not->toBeNull();

    AdminServer::actingAs($editor)->tool(SetArticleImageTool::class, [
        'id' => $article->id,
        'image_base64' => base64_encode('<svg onload="alert(1)"></svg>'),
    ])->assertHasErrors();
    AdminServer::actingAs($editor)->tool(SetArticleImageTool::class, ['id' => $article->id, 'image_base64' => '!!not base64!!'])
        ->assertHasErrors(['The image is not valid base64.']);
});

test('the tools that take an id report a missing article or account', function (Tool $tool, array $arguments): void {
    $admin = UserModel::factory()->admin()->create();
    Sanctum::actingAs($admin, ['articles:manage', 'users:manage']);

    /** @var array<string, mixed> $arguments */
    AdminServer::actingAs($admin)->tool($tool, $arguments)->assertHasErrors();
})->with([
    'change role' => [new ChangeUserRoleTool(), ['id' => 999, 'role' => 'admin']],
    'delete article' => [new DeleteArticleTool(), ['id' => 999]],
    'get article' => [new GetArticleTool(), ['id' => 999]],
    'save article' => [new SaveArticleTool(), ['id' => 999, 'title' => 'T']],
    'set article image' => [new SetArticleImageTool(), ['id' => 999, 'remove' => true]],
]);

test('a tool refuses a caller without the ability even when called directly', function (): void {
    expect(fn (): mixed => app()->call([new ListArticlesTool(), 'handle'], ['request' => new Request()]))
        ->toThrow(HttpException::class);
});

test('the change role tool refuses the caller own account', function (): void {
    $admin = UserModel::factory()->admin()->create();
    $editor = UserModel::factory()->create();
    Sanctum::actingAs($admin, ['articles:manage', 'users:manage']);

    AdminServer::actingAs($admin)->tool(ChangeUserRoleTool::class, ['id' => $admin->id, 'role' => 'editor'])->assertHasErrors();
    AdminServer::actingAs($admin)->tool(ChangeUserRoleTool::class, ['id' => $editor->id, 'role' => 'admin'])->assertOk();
    AdminServer::actingAs($admin)->tool(ListUsersTool::class)->assertOk()->assertSee($editor->email);

    expect($admin->refresh()->isAdmin())->toBeTrue()->and($editor->refresh()->isAdmin())->toBeTrue();
});
