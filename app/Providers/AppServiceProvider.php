<?php

declare(strict_types = 1);

namespace App\Providers;

use App\Models\UserModel;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('pagination::tailwind');
        Paginator::defaultSimpleView('pagination::simple-tailwind');

        Gate::define('manage-users', static fn (UserModel $user): bool => $user->isAdmin());
        Gate::define('manage-settings', static fn (UserModel $user): bool => $user->isAdmin());

        Password::defaults(function (): Password {
            $password = Password::min(12)->letters()->mixedCase()->numbers()->symbols();

            return $this->app->isProduction() ? $password->uncompromised() : $password;
        });
    }

}
