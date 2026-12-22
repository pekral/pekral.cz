<?php

declare(strict_types = 1);

use App\Actions\Blog\GetBlogArticleBySlugAction;
use App\Data\ArticleData;
use App\Data\ArticleHeadingData;
use App\Models\ArticleModel;

test('builds article data with html, headings and reading time', function (): void {
    ArticleModel::factory()->withImage()->create([
        'slug' => 'my-article',
        'title' => 'My article',
        'markdown' => "## First section\n\n" . str_repeat('word ', 450) . "\n\n### Detail\n\nText.",
        'published_date' => '2026-02-04',
    ]);

    $article = app(GetBlogArticleBySlugAction::class)('my-article');

    expect($article)->toBeInstanceOf(ArticleData::class);
    assert($article instanceof ArticleData);
    expect($article->title)->toBe('My article')
        ->and($article->date->toDateString())->toBe('2026-02-04')
        ->and($article->hasImage)->toBeTrue()
        ->and($article->readingTimeMinutes)->toBe(3)
        ->and($article->htmlContent)->toContain('<h2 id="first-section">')
        ->and(array_map(static fn (ArticleHeadingData $heading): array => [$heading->id, $heading->text], $article->headings))
        ->toBe([['first-section', 'First section'], ['detail', 'Detail']]);
});

test('escapes raw html and drops unsafe links in the markdown', function (): void {
    ArticleModel::factory()->create([
        'slug' => 'unsafe',
        'markdown' => "<script>alert(1)</script>\n\n[click](javascript:alert(1))",
    ]);

    $article = app(GetBlogArticleBySlugAction::class)('unsafe');

    assert($article instanceof ArticleData);
    expect($article->htmlContent)->not->toContain('<script>')
        ->and($article->htmlContent)->toContain('&lt;script&gt;')
        ->and($article->htmlContent)->not->toContain('javascript:');
});

test('returns null for a draft, a scheduled or a missing article', function (string $slug): void {
    ArticleModel::factory()->draft()->create(['slug' => 'draft']);
    ArticleModel::factory()->create(['slug' => 'scheduled', 'published_date' => '2999-01-01']);

    expect(app(GetBlogArticleBySlugAction::class)($slug))->toBeNull();
})->with(['draft', 'scheduled', 'missing']);

test('returns one minute reading time for an empty body and uses the default rate for an invalid config', function (): void {
    config(['blog.reading_words_per_minute' => 'invalid']);
    ArticleModel::factory()->create(['slug' => 'empty', 'markdown' => '']);

    $article = app(GetBlogArticleBySlugAction::class)('empty');

    assert($article instanceof ArticleData);
    expect($article->readingTimeMinutes)->toBe(1)
        ->and($article->headings)->toBe([]);
});
