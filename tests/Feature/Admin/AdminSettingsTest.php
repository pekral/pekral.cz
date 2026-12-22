<?php

declare(strict_types = 1);

use App\Http\Middleware\EnsureAdminLoginIsFresh;
use App\Mcp\Servers\AdminServer;
use App\Mcp\Tools\GetAdminSettingsTool;
use App\Mcp\Tools\UpdateAdminSettingsTool;
use App\Models\AdminSettingModel;
use App\Models\UserModel;
use Illuminate\Auth\Events\Login;
use Inertia\Testing\AssertableInertia;
use Laravel\Sanctum\Sanctum;

test('an editor cannot open or change the settings', function (): void {
    /** @var \Tests\TestCase $this */
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($editor)->get(adminUrl('/settings'))->assertForbidden();
    $this->actingAs($editor)->put(adminUrl('/settings'), ['login_lifetime_hours' => 8])->assertForbidden();
});

test('an admin sees the default login lifetime and changes it', function (): void {
    /** @var \Tests\TestCase $this */
    $admin = UserModel::factory()->admin()->withConfirmedTwoFactor()->create();

    $this->actingAs($admin)->get(adminUrl('/settings'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->component('Settings/Edit')->where('settings.login_lifetime_hours', 4));

    $this->actingAs($admin)->put(adminUrl('/settings'), ['login_lifetime_hours' => 8])->assertRedirect(adminUrl('/settings'));
    $this->actingAs($admin)->put(adminUrl('/settings'), ['login_lifetime_hours' => 2])->assertRedirect(adminUrl('/settings'));

    expect(AdminSettingModel::query()->sole()->login_lifetime_hours)->toBe(2);
});

test('the login lifetime must be between 1 and 24 hours', function (mixed $hours): void {
    /** @var \Tests\TestCase $this */
    $admin = UserModel::factory()->admin()->withConfirmedTwoFactor()->create();

    $this->actingAs($admin)->put(adminUrl('/settings'), ['login_lifetime_hours' => $hours])->assertSessionHasErrors('login_lifetime_hours');
})->with([0, 25, 'four']);

test('a login is valid for the configured hours and then needs a new login', function (): void {
    /** @var \Tests\TestCase $this */
    AdminSettingModel::query()->create(['login_lifetime_hours' => 2]);
    $user = UserModel::factory()->withConfirmedTwoFactor()->create();
    $this->actingAs($user);

    $this->travel(119)->minutes();
    $this->get(adminUrl('/articles'))->assertOk();

    $this->travel(1)->minutes();
    $this->get(adminUrl('/articles'))
        ->assertRedirect(adminUrl('/login'))
        ->assertSessionHas('status', 'login-expired');
    $this->assertGuest();
});

test('a session without a recorded login time is signed out', function (): void {
    /** @var \Tests\TestCase $this */
    $user = UserModel::factory()->withConfirmedTwoFactor()->create();
    $this->be($user);

    $this->get(adminUrl('/articles'))->assertRedirect(adminUrl('/login'));
    $this->assertGuest();
});

test('a login through another guard does not record the admin login time', function (): void {
    $user = UserModel::factory()->create();
    request()->setLaravelSession(app('session.store'));

    event(new Login('sanctum', $user, remember: false));

    expect(session()->has(EnsureAdminLoginIsFresh::SESSION_KEY))->toBeFalse();
});

test('an admin agent reads and changes the settings and an editor agent does not see them', function (): void {
    $editor = UserModel::factory()->create();
    Sanctum::actingAs($editor, ['articles:manage']);
    AdminServer::actingAs($editor)->tools()->assertNotRegistered([GetAdminSettingsTool::class, UpdateAdminSettingsTool::class]);

    $admin = UserModel::factory()->admin()->create();
    Sanctum::actingAs($admin, ['articles:manage', 'users:manage', 'settings:manage']);
    AdminServer::actingAs($admin)->tool(UpdateAdminSettingsTool::class, ['login_lifetime_hours' => 6])->assertOk();
    AdminServer::actingAs($admin)->tool(UpdateAdminSettingsTool::class, ['login_lifetime_hours' => 30])->assertHasErrors();

    AdminServer::actingAs($admin)->tool(GetAdminSettingsTool::class)->assertOk()->assertSee('"login_lifetime_hours":6');
});
