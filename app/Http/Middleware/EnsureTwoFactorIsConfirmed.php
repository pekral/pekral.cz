<?php

declare(strict_types = 1);

namespace App\Http\Middleware;

use App\Models\UserModel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureTwoFactorIsConfirmed
{

    /**
     * @param \Closure(\Illuminate\Http\Request): \Symfony\Component\HttpFoundation\Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user instanceof UserModel || !$user->hasConfirmedTwoFactor()) {
            return redirect()->route('admin.two-factor.setup');
        }

        return $next($request);
    }

}
