<?php

declare(strict_types = 1);

namespace App\Data\Admin;

use Laravel\Sanctum\PersonalAccessToken;
use Spatie\LaravelData\Data;

final class McpTokenListItemData extends Data
{

    /**
     * @param list<string> $abilities
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly array $abilities,
        public readonly ?string $lastUsedAt,
        public readonly ?string $expiresAt,
    ) {}

    public static function fromModel(PersonalAccessToken $token): self
    {
        /** @var list<string> $abilities */
        $abilities = $token->abilities ?? [];
        $id = $token->getKey();

        return new self(
            id: is_numeric($id) ? (int) $id : 0,
            name: $token->name,
            abilities: $abilities,
            lastUsedAt: $token->last_used_at?->toDateTimeString(),
            expiresAt: $token->expires_at?->toDateString(),
        );
    }

}
