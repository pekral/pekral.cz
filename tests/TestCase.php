<?php

declare(strict_types = 1);

namespace Tests;

use App\Http\Middleware\EnsureAdminLoginIsFresh;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use Override;

abstract class TestCase extends BaseTestCase
{

    /**
     * @var \App\Models\UserModel|null
     */
    // phpcs:ignore SlevomatCodingStandard.Classes.ForbiddenPublicProperty.ForbiddenPublicProperty -- set by Pest beforeEach, read in tests
    public $user;

    /**
     * @var array{name: string, email: string, password: string, password_confirmation: string}|null
     */
    // phpcs:ignore SlevomatCodingStandard.Classes.ForbiddenPublicProperty.ForbiddenPublicProperty -- set by Pest beforeEach, read in tests
    public $userData;

    /**
     * @param string|null $guard
     */
    #[Override]
    public function actingAs(Authenticatable $user, $guard = null): static
    {
        parent::actingAs($user, $guard);

        return $this->withSession([
            EnsureAdminLoginIsFresh::SESSION_KEY => CarbonImmutable::now(config()->string('app.timezone'))->getTimestamp(),
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['inertia.ssr.enabled' => false]);
        Http::preventStrayRequests();
    }

}
