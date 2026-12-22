<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Repositories\Blog\ArticleRepository;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Model;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(value: 'Get one blog article with its full Markdown body.')]
#[IsReadOnly]
final class GetArticleTool extends ArticleTool
{

    public function handle(Request $request, ArticleRepository $articleRepository): Response
    {
        $this->authorizedUser($request);
        $validated = $request->validate(['id' => ['required', 'integer', 'min:1']]);
        $article = $articleRepository->findOneByParams(['id' => $validated['id']]);

        return !$article instanceof Model
            ? Response::error('Article not found.')
            : Response::json($this->presentArticle($article, withMarkdown: true));
    }

    /**
     * @return array<string, \Illuminate\JsonSchema\Types\Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->description('Article id from list-articles-tool.')->required(),
        ];
    }

}
