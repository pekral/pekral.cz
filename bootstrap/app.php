<?php

use App\Http\Middleware\AdminSecurityHeaders;
use App\Http\Middleware\EnsureAdminLoginIsFresh;
use App\Http\Middleware\EnsureTwoFactorIsConfirmed;
use App\Http\Middleware\EnsureTwoFactorIsNotConfirmed;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SetAdminLocale;
use App\Http\Middleware\SetLocaleFromSession;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [__DIR__ . '/../routes/admin.php', __DIR__ . '/../routes/web.php'],
        api: __DIR__ . '/../routes/mcp.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        apiPrefix: '',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocaleFromSession::class,
        ]);
        $middleware->group('admin', [
            SetAdminLocale::class,
            AdminSecurityHeaders::class,
            HandleInertiaRequests::class,
        ]);
        $middleware->alias([
            'admin.login.fresh' => EnsureAdminLoginIsFresh::class,
            'two-factor.confirmed' => EnsureTwoFactorIsConfirmed::class,
            'two-factor.unconfirmed' => EnsureTwoFactorIsNotConfirmed::class,
        ]);
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        
    })->create();
