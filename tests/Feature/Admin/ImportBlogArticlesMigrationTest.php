<?php

declare(strict_types = 1);

use App\Models\ArticleModel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

test('the import migration moves the markdown articles and their photos into the database once', function (): void {
    Storage::fake('local');
    config(['blog.import_path' => base_path('content/blog')]);
    $migration = require database_path('migrations/2026_12_22_195751_import_blog_articles_from_markdown.php');
    assert($migration instanceof Migration && method_exists($migration, 'up'));

    $migration->up();
    $migration->up();

    $article = ArticleModel::query()->where('slug', 'vibe-coding-with-ai-good-servant-bad-master')->sole();
    expect(ArticleModel::query()->count())->toBe(3)
        ->and($article->title)->toStartWith('Vibe coding with AI')
        ->and($article->markdown)->not->toStartWith('# ')
        ->and($article->description)->not->toBe('')
        ->and($article->published)->toBeTrue();
    Storage::disk('local')->assertExists((string) $article->image_path);
});

test('the import migration does nothing without an import path', function (): void {
    config(['blog.import_path' => '']);
    $migration = require database_path('migrations/2026_12_22_195751_import_blog_articles_from_markdown.php');
    assert($migration instanceof Migration && method_exists($migration, 'up'));

    $migration->up();

    expect(ArticleModel::query()->count())->toBe(0);
});
