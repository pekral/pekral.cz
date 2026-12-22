<?php

use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ArticlePreviewController;
use App\Http\Controllers\Admin\McpAccessController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\TwoFactorSetupController;
use App\Http\Controllers\Admin\UserAccountController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\ConfirmedTwoFactorAuthenticationController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticationController;

Route::domain((string) config('admin.domain'))->group(function (): void {
    Route::middleware('admin')->group(function (): void {
        Route::middleware('guest')->group(function (): void {
            Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
            Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login')->name('login.store');
            Route::get('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'create'])->name('two-factor.login');
            Route::post('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'store'])->middleware('throttle:two-factor')->name('two-factor.login.store');
        });

        Route::middleware(['auth', 'auth.session', 'admin.login.fresh'])->group(function (): void {
            Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
            Route::get('/two-factor/setup', TwoFactorSetupController::class)->name('admin.two-factor.setup');

            Route::middleware(['two-factor.unconfirmed', 'throttle:10,1'])->group(function (): void {
                Route::post('/two-factor/enable', [TwoFactorAuthenticationController::class, 'store'])->name('two-factor.enable');
                Route::post('/two-factor/confirm', [ConfirmedTwoFactorAuthenticationController::class, 'store'])->name('two-factor.confirm');
            });

            Route::middleware('two-factor.confirmed')->name('admin.')->group(function (): void {
                Route::redirect('/', '/articles')->name('home');
                Route::get('/articles/{article}/image', [ArticleController::class, 'image'])->name('articles.image');
                Route::post('/articles/preview', ArticlePreviewController::class)->middleware('throttle:60,1')->name('articles.preview');
                Route::resource('articles', ArticleController::class)->except('show');

                Route::get('/mcp-access', [McpAccessController::class, 'index'])->name('mcp.index');
                Route::post('/mcp-access', [McpAccessController::class, 'store'])->middleware('throttle:10,1')->name('mcp.store');
                Route::delete('/mcp-access/{token}', [McpAccessController::class, 'destroy'])->whereNumber('token')->name('mcp.destroy');

                Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
                Route::put('/password', [PasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');

                Route::middleware('can:manage-settings')->group(function (): void {
                    Route::get('/settings', [AdminSettingsController::class, 'edit'])->name('settings.edit');
                    Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
                });

                Route::middleware('can:manage-users')->group(function (): void {
                    Route::get('/users', [UserAccountController::class, 'index'])->name('users.index');
                    Route::post('/users', [UserAccountController::class, 'store'])->name('users.store');
                    Route::put('/users/{user}', [UserAccountController::class, 'update'])->name('users.update');
                    Route::delete('/users/{user}', [UserAccountController::class, 'destroy'])->name('users.destroy');
                });
            });
        });
    });

    Route::any('/{path?}', static fn () => abort(404))->where('path', '.*')->name('admin.fallback');
});
