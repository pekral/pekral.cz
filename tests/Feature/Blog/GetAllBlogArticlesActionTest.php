<?php

declare(strict_types = 1);

use App\Actions\Blog\GetAllBlogArticlesAction;
use App\Data\ArticleData;
use App\Models\ArticleModel;
use Carbon\CarbonImmutable;

test('returns only published articles up to today, newest first', function (): void {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-03-01', 'UTC'));
    ArticleModel::factory()->create(['slug' => 'older', 'published_date' => '2026-01-01']);
    ArticleModel::factory()->create(['slug' => 'newer', 'published_date' => '2026-02-01']);
    ArticleModel::factory()->draft()->create(['slug' => 'draft', 'published_date' => '2026-02-15']);
    ArticleModel::factory()->create(['slug' => 'scheduled', 'published_date' => '2026-03-02']);

    $slugs = app(GetAllBlogArticlesAction::class)()->map(fn (ArticleData $article): string => $article->slug)->all();

    expect($slugs)->toBe(['newer', 'older']);
});
