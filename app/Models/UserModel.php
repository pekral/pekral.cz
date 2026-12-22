<?php

declare(strict_types = 1);

namespace App\Models;

use App\Enums\McpAbility;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Override;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \App\Enums\UserRole $role
 * @property string|null $two_factor_secret
 * @property \Carbon\CarbonImmutable|null $two_factor_confirmed_at
 */
#[UseFactory(factoryClass: UserFactory::class)]
class UserModel extends Authenticatable
{

    use HasApiTokens;

    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * @var string
     */
    #[Override]
    protected $table = 'users';

    /**
     * @var list<string>
     */
    #[Override]
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * @var list<string>
     */
    #[Override]
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function hasConfirmedTwoFactor(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }

    public function canUseMcpAbility(McpAbility $ability): bool
    {
        return $this->role->allowsMcpAbility($ability) && $this->tokenCan($ability->value);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'two_factor_confirmed_at' => 'immutable_datetime',
        ];
    }

}
