<?php

declare(strict_types = 1);

namespace App\Providers;

use App\Models\UserModel;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Fortify;

final class FortifyServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        Fortify::ignoreRoutes();
    }

    public function boot(): void
    {
        Fortify::loginView(static fn (Request $request): Response => Inertia::render('Auth/Login', [
            'status' => $request->session()->get('status'),
        ]));
        Fortify::twoFactorChallengeView(static fn (): Response => Inertia::render('Auth/TwoFactorChallenge'));

        RateLimiter::for('login', static function (Request $request): array {
            $email = Str::transliterate(Str::lower($request->string(Fortify::username())->toString()));

            return [
                Limit::perMinute(5)->by($email . '|' . $request->ip()),
                Limit::perMinute(20)->by((string) $request->ip()),
            ];
        });

        RateLimiter::for('two-factor', static function (Request $request): Limit {
            $loginId = $request->session()->get('login.id');

            return Limit::perMinute(5)->by(is_scalar($loginId) ? (string) $loginId : (string) $request->ip());
        });

        RateLimiter::for('mcp', static function (Request $request): Limit {
            $user = $request->user();

            return Limit::perMinute(60)->by($user instanceof UserModel ? 'user:' . $user->id : 'ip:' . $request->ip());
        });
    }

}
