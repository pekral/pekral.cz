<?php

declare(strict_types = 1);

namespace App\Actions\Blog;

use App\Data\ArticleData;
use App\DataBuilders\Blog\ArticleDataBuilder;
use App\Models\ArticleModel;
use App\Repositories\Blog\ArticleRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Pekral\Arch\Action\ArchAction;

final readonly class GetPaginatedBlogArticlesAction implements ArchAction
{

    private const int DEFAULT_PER_PAGE = 10;

    public function __construct(private ArticleRepository $articleRepository, private ArticleDataBuilder $articleDataBuilder) {}

    /**
     * @return \Illuminate\Pagination\LengthAwarePaginator<int, \App\Data\ArticleData>
     */
    public function __invoke(int $page): LengthAwarePaginator
    {
        $perPageConfig = config('blog.articles_per_page', self::DEFAULT_PER_PAGE);
        $perPage = is_numeric($perPageConfig) ? max(1, (int) $perPageConfig) : self::DEFAULT_PER_PAGE;

        return $this->articleRepository
            ->paginatePublished(perPage: $perPage, page: max(1, $page))
            ->through(fn (ArticleModel $article): ArticleData => $this->articleDataBuilder->build($article));
    }

}
