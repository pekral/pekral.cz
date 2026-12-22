<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Actions\Admin\SaveArticleAction;
use App\Concerns\ArticleValidationRules;
use App\Data\ArticleInputData;
use App\Repositories\Blog\ArticleRepository;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Model;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;

#[Description(
    value: 'Create a blog article (omit id) or update one (give id; omitted fields keep their value). '
        . 'The Markdown body must not repeat the title as an H1; use ## and ### headings.',
)]
final class SaveArticleTool extends ArticleTool
{

    use ArticleValidationRules;

    public function handle(Request $request, ArticleRepository $articleRepository, SaveArticleAction $saveArticle): Response
    {
        $this->authorizedUser($request);
        $articleId = $request->get('id');
        $article = null;

        if ($articleId !== null) {
            $article = is_numeric($articleId) ? $articleRepository->findOneByParams(['id' => (int) $articleId]) : null;

            if (!$article instanceof Model) {
                return Response::error('Article not found.');
            }
        }

        $current = !$article instanceof Model ? [] : [
            'description' => $article->description,
            'markdown' => $article->markdown,
            'published' => $article->published,
            'published_date' => $article->published_date->toDateString(),
            'slug' => $article->slug,
            'title' => $article->title,
        ];
        $fields = array_intersect_key($request->all(), array_flip(['slug', 'title', 'description', 'markdown', 'published_date', 'published']));
        $validated = validator([...$current, ...$fields], self::articleRules($article?->id))->validate();

        $saved = $saveArticle($article, ArticleInputData::from($validated));

        return Response::json($this->presentArticle($saved, withMarkdown: false));
    }

    /**
     * @return array<string, \Illuminate\JsonSchema\Types\Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'description' => $schema->string()->description('Perex shown in listings and meta description (max 500 characters).'),
            'id' => $schema->integer()->description('Id of the article to update. Omit to create a new article.'),
            'markdown' => $schema->string()->description('Article body in Markdown, without the H1 title. Raw HTML is escaped.'),
            'published' => $schema->boolean()->description('true publishes the article on the website, false keeps it a draft.'),
            'published_date' => $schema->string()->description('Publication date, YYYY-MM-DD.'),
            'slug' => $schema->string()->description('URL slug: lowercase letters, digits and hyphens.'),
            'title' => $schema->string()->description('Article title (max 200 characters).'),
        ];
    }

}
