<?php

declare(strict_types = 1);

namespace App\Data\Admin;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(input: SnakeCaseMapper::class)]
final class AdminSettingsData extends Data
{

    public function __construct(public readonly int $loginLifetimeHours) {}

}
