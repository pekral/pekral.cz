<?php

declare(strict_types = 1);

use App\Actions\Blog\GetPaginatedBlogArticlesAction;
use App\Data\ArticleData;
use App\Models\ArticleModel;

test('paginates published articles into article data', function (int $requestedPage, int $expectedPage, int $expectedCount): void {
    config(['blog.articles_per_page' => 2]);
    ArticleModel::factory()->count(3)->create();

    $paginator = app(GetPaginatedBlogArticlesAction::class)($requestedPage);

    expect($paginator->currentPage())->toBe($expectedPage)
        ->and($paginator->total())->toBe(3)
        ->and($paginator->items())->toHaveCount($expectedCount)
        ->and($paginator->items()[0])->toBeInstanceOf(ArticleData::class);
})->with([
    'invalid page defaults to 1' => [0, 1, 2],
    'second page' => [2, 2, 1],
]);
