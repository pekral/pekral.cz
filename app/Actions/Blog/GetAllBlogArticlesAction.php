<?php

declare(strict_types = 1);

namespace App\Actions\Blog;

use App\Data\ArticleData;
use App\DataBuilders\Blog\ArticleDataBuilder;
use App\Models\ArticleModel;
use App\Repositories\Blog\ArticleRepository;
use Illuminate\Support\Collection;
use Pekral\Arch\Action\ArchAction;

final readonly class GetAllBlogArticlesAction implements ArchAction
{

    public function __construct(private ArticleRepository $articleRepository, private ArticleDataBuilder $articleDataBuilder) {}

    /**
     * @return \Illuminate\Support\Collection<int, \App\Data\ArticleData>
     */
    public function __invoke(): Collection
    {
        return $this->articleRepository->getPublished()
            ->map(fn (ArticleModel $article): ArticleData => $this->articleDataBuilder->build($article));
    }

}
