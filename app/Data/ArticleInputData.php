<?php

declare(strict_types = 1);

namespace App\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapInputName(input: SnakeCaseMapper::class)]
final class ArticleInputData extends Data
{

    public function __construct(
        public readonly string $slug,
        public readonly string $title,
        public readonly string $description,
        public readonly string $markdown,
        public readonly string $publishedDate,
        public readonly bool $published,
    ) {}

}
