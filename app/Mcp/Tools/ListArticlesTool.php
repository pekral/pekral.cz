<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Models\ArticleModel;
use App\Repositories\Blog\ArticleRepository;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(value: 'List all blog articles (drafts included), newest first, without their Markdown body.')]
#[IsReadOnly]
final class ListArticlesTool extends ArticleTool
{

    public function handle(Request $request, ArticleRepository $articleRepository): Response
    {
        $this->authorizedUser($request);

        return Response::json($articleRepository->getAllNewestFirst()
            ->map(fn (ArticleModel $article): array => $this->presentArticle($article, withMarkdown: false))
            ->all());
    }

}
