<?php

declare(strict_types = 1);

namespace App\Data;

use Spatie\LaravelData\Data;

final class ArticleInputData extends Data
{

    public function __construct(
        public readonly string $slug,
        public readonly string $title,
        public readonly string $description,
        public readonly string $markdown,
        public readonly string $published_date,
        public readonly bool $published,
    ) {}

}
