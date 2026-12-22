<?php

declare(strict_types = 1);

namespace App\Listeners;

use App\Http\Middleware\EnsureAdminLoginIsFresh;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

final readonly class RecordAdminLoginTime
{

    public function __construct(private Request $request) {}

    public function handle(Login $event): void
    {
        if ($event->guard !== config()->string('fortify.guard') || !$this->request->hasSession()) {
            return;
        }

        $this->request->session()->put(
            EnsureAdminLoginIsFresh::SESSION_KEY,
            CarbonImmutable::now(config()->string('app.timezone'))->getTimestamp(),
        );
    }

}
