<?php

declare(strict_types = 1);

use App\Models\ArticleModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', fn () => $this->toBe(1));

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function createBlogArticles(): void
{
    Storage::fake('local');
    Storage::disk('local')->put('articles/vibe.jpg', UploadedFile::fake()->image('vibe.jpg')->getContent());

    ArticleModel::factory()->create([
        'slug' => 'vibe-coding-with-ai-good-servant-bad-master',
        'title' => 'Vibe coding with AI — good servant, bad master?',
        'markdown' => "Intro about my workflow.\n\n## It starts like any other project\n\nText.",
        'published_date' => '2026-02-04',
        'image_path' => 'articles/vibe.jpg',
    ]);
    ArticleModel::factory()->create([
        'slug' => 'cursor-editor-ai-productivity-developer',
        'title' => 'Cursor Editor for developers',
        'published_date' => '2026-01-10',
    ]);
}

function adminUrl(string $path = '/'): string
{
    return 'http://' . config()->string('admin.domain') . $path;
}
