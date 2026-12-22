<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

/**
 * @property int $id
 * @property int $login_lifetime_hours
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 */
final class AdminSettingModel extends Model
{

    /**
     * @var string
     */
    #[Override]
    protected $table = 'admin_settings';

    /**
     * @var list<string>
     */
    #[Override]
    protected $fillable = [
        'login_lifetime_hours',
    ];

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'login_lifetime_hours' => 'integer',
        ];
    }

}
