<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Enums\McpAbility;
use App\Models\ArticleModel;

abstract class ArticleTool extends RoleScopedTool
{

    protected function requiredAbility(): McpAbility
    {
        return McpAbility::ManageArticles;
    }

    /**
     * @return array<string, mixed>
     */
    protected function presentArticle(ArticleModel $article, bool $withMarkdown): array
    {
        return [
            'id' => $article->id,
            'slug' => $article->slug,
            'title' => $article->title,
            'description' => $article->description,
            'published_date' => $article->published_date->toDateString(),
            'published' => $article->published,
            'has_image' => $article->hasImage(),
            'public_url' => $article->published ? route('blog.show', $article->slug) : null,
            ...($withMarkdown ? ['markdown' => $article->markdown] : []),
        ];
    }

}
