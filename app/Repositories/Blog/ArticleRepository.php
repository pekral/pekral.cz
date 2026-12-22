<?php

declare(strict_types = 1);

namespace App\Repositories\Blog;

use App\Models\ArticleModel;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Pekral\Arch\Repository\Mysql\BaseRepository;

/**
 * @extends \Pekral\Arch\Repository\Mysql\BaseRepository<\App\Models\ArticleModel>
 */
final readonly class ArticleRepository extends BaseRepository
{

    /**
     * @return \Illuminate\Support\Collection<int, \App\Models\ArticleModel>
     */
    public function getPublished(): Collection
    {
        return ArticleModel::query()
            ->visibleOn($this->today())
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @return \Illuminate\Pagination\LengthAwarePaginator<int, \App\Models\ArticleModel>
     */
    public function paginatePublished(int $perPage, int $page): LengthAwarePaginator
    {
        return ArticleModel::query()
            ->visibleOn($this->today())
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->paginate(perPage: $perPage, page: $page);
    }

    public function findPublishedBySlug(string $slug): ?ArticleModel
    {
        return ArticleModel::query()
            ->visibleOn($this->today())
            ->where('slug', $slug)
            ->first();
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Models\ArticleModel>
     */
    public function getAllNewestFirst(): Collection
    {
        return ArticleModel::query()
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->get();
    }

    protected function getModelClassName(): string
    {
        return ArticleModel::class;
    }

    private function today(): string
    {
        $timezone = config('app.timezone');

        return CarbonImmutable::today(is_string($timezone) ? $timezone : 'UTC')->toDateString();
    }

}
