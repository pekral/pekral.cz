<?php

declare(strict_types = 1);

namespace App\Http\Middleware;

use App\Actions\Admin\GetAdminSettingsAction;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class EnsureAdminLoginIsFresh
{

    public const string SESSION_KEY = 'admin.logged_in_at';

    private const int SECONDS_PER_HOUR = 3_600;

    public function __construct(private AuthFactory $auth, private GetAdminSettingsAction $getAdminSettings) {}

    public function handle(Request $request, Closure $next): Response
    {
        $loggedInAt = $request->session()->get(self::SESSION_KEY);
        $lifetimeSeconds = ($this->getAdminSettings)()->loginLifetimeHours * self::SECONDS_PER_HOUR;
        $now = CarbonImmutable::now(config()->string('app.timezone'))->getTimestamp();

        if (is_int($loggedInAt) && $now < $loggedInAt + $lifetimeSeconds) {
            $response = $next($request);
            assert($response instanceof Response);

            return $response;
        }

        $guard = $this->auth->guard('web');
        assert($guard instanceof StatefulGuard);
        $guard->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'login-expired');
    }

}
