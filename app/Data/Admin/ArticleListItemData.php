<?php

declare(strict_types = 1);

namespace App\Data\Admin;

use App\Models\ArticleModel;
use Spatie\LaravelData\Data;

final class ArticleListItemData extends Data
{

    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $title,
        public readonly string $publishedDate,
        public readonly bool $published,
        public readonly bool $hasImage,
    ) {}

    public static function fromModel(ArticleModel $article): self
    {
        return new self(
            id: $article->id,
            slug: $article->slug,
            title: $article->title,
            publishedDate: $article->published_date->toDateString(),
            published: $article->published,
            hasImage: $article->hasImage(),
        );
    }

}
