<?php

declare(strict_types = 1);

namespace App\Actions\Blog;

use App\Data\ArticleData;
use App\DataBuilders\Blog\ArticleDataBuilder;
use App\Models\ArticleModel;
use App\Repositories\Blog\ArticleRepository;
use Pekral\Arch\Action\ArchAction;

final readonly class GetBlogArticleBySlugAction implements ArchAction
{

    public function __construct(private ArticleRepository $articleRepository, private ArticleDataBuilder $articleDataBuilder) {}

    public function __invoke(string $slug): ?ArticleData
    {
        $article = $this->articleRepository->findPublishedBySlug($slug);

        return !$article instanceof ArticleModel ? null : $this->articleDataBuilder->build($article);
    }

}
