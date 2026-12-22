<?php

declare(strict_types = 1);

namespace App\Data\Admin;

use App\Models\ArticleModel;
use Spatie\LaravelData\Data;

final class ArticleFormData extends Data
{

    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $title,
        public readonly string $description,
        public readonly string $markdown,
        public readonly string $publishedDate,
        public readonly bool $published,
        public readonly ?string $imageUrl,
        public readonly ?string $publicUrl,
    ) {}

    public static function fromModel(ArticleModel $article): self
    {
        return new self(
            id: $article->id,
            slug: $article->slug,
            title: $article->title,
            description: $article->description,
            markdown: $article->markdown,
            publishedDate: $article->published_date->toDateString(),
            published: $article->published,
            imageUrl: $article->hasImage() ? route('admin.articles.image', ['article' => $article, 'v' => $article->updated_at?->timestamp]) : null,
            publicUrl: $article->published ? route('blog.show', $article->slug) : null,
        );
    }

}
