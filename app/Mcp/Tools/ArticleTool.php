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
            ...($withMarkdown ? ['markdown' => $article->markdown] : []),
            'description' => $article->description,
            'has_image' => $article->hasImage(),
            'id' => $article->id,
            'public_url' => $article->published ? route('blog.show', $article->slug) : null,
            'published' => $article->published,
            'published_date' => $article->published_date->toDateString(),
            'slug' => $article->slug,
            'title' => $article->title,
        ];
    }

}
