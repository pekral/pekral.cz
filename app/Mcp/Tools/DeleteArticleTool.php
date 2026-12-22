<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Actions\Admin\DeleteArticleAction;
use App\Repositories\Blog\ArticleRepository;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Model;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;

#[Description(value: 'Permanently delete a blog article and its image.')]
#[IsDestructive]
final class DeleteArticleTool extends ArticleTool
{

    public function handle(Request $request, ArticleRepository $articleRepository, DeleteArticleAction $deleteArticle): Response
    {
        $this->authorizedUser($request);
        $validated = $request->validate(['id' => ['required', 'integer', 'min:1']]);
        $article = $articleRepository->findOneByParams(['id' => $validated['id']]);

        if (!$article instanceof Model) {
            return Response::error('Article not found.');
        }

        $deleteArticle($article);

        return Response::text('Article deleted.');
    }

    /**
     * @return array<string, \Illuminate\JsonSchema\Types\Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->description('Id of the article to delete.')->required(),
        ];
    }

}
