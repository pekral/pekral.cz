<?php

declare(strict_types = 1);

use App\Actions\Admin\SaveArticleAction;
use App\Data\ArticleInputData;
use App\Models\ArticleModel;
use App\Models\UserModel;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

beforeEach(function (): void {
    Storage::fake('local');
});

test('an editor lists drafts and published articles', function (): void {
    /** @var \Tests\TestCase $this */
    ArticleModel::factory()->draft()->create(['title' => 'Draft one']);
    ArticleModel::factory()->create(['title' => 'Published one']);

    $this->actingAs(UserModel::factory()->withConfirmedTwoFactor()->create())
        ->get(adminUrl('/articles'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->component('Articles/Index')->has('articles', 2));
});

test('an editor creates an article with a cover image', function (): void {
    /** @var \Tests\TestCase $this */
    $this->actingAs(UserModel::factory()->withConfirmedTwoFactor()->create())
        ->post(adminUrl('/articles'), [
            'title' => 'New article',
            'slug' => 'new-article',
            'description' => 'Perex',
            'markdown' => "## Hello\n\nText.",
            'published_date' => '2026-12-01',
            'published' => '1',
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ])
        ->assertRedirect();

    $article = ArticleModel::query()->sole();
    expect($article->slug)->toBe('new-article')
        ->and($article->published)->toBeTrue()
        ->and($article->image_path)->not->toBeNull();
    Storage::disk('local')->assertExists((string) $article->image_path);
});

test('saving rejects an invalid slug, a duplicate slug and a non-jpeg image', function (array $override, string $errorField): void {
    /** @var \Tests\TestCase $this */
    ArticleModel::factory()->create(['slug' => 'taken']);

    $this->actingAs(UserModel::factory()->withConfirmedTwoFactor()->create())
        ->post(adminUrl('/articles'), [
            'title' => 'T',
            'slug' => 'fresh',
            'description' => 'D',
            'markdown' => 'M',
            'published_date' => '2026-12-01',
            'published' => '0',
            ...$override,
        ])
        ->assertSessionHasErrors($errorField);

    expect(ArticleModel::query()->count())->toBe(1);
})->with([
    'duplicate slug' => [['slug' => 'taken'], 'slug'],
    'invalid slug' => [['slug' => '../Evil Slug'], 'slug'],
    'svg instead of jpeg' => [['image' => UploadedFile::fake()->create('x.svg', 1, 'image/svg+xml')], 'image'],
]);

test('updating replaces the image and removes the old file, keeping its own slug valid', function (): void {
    /** @var \Tests\TestCase $this */
    Storage::disk('local')->put('articles/old.jpg', 'old');
    $article = ArticleModel::factory()->create(['slug' => 'kept', 'image_path' => 'articles/old.jpg']);

    $this->actingAs(UserModel::factory()->withConfirmedTwoFactor()->create())
        ->post(adminUrl('/articles/' . $article->id), [
            '_method' => 'put',
            'title' => 'Renamed',
            'slug' => 'kept',
            'description' => 'D',
            'markdown' => 'M',
            'published_date' => '2026-12-01',
            'published' => '1',
            'image' => UploadedFile::fake()->image('new.jpg'),
        ])
        ->assertRedirect(adminUrl('/articles/' . $article->id . '/edit'));

    $article->refresh();
    expect($article->title)->toBe('Renamed')->and($article->image_path)->not->toBe('articles/old.jpg');
    Storage::disk('local')->assertMissing('articles/old.jpg');
});

test('removing the image deletes the file and deleting the article deletes the record', function (): void {
    /** @var \Tests\TestCase $this */
    Storage::disk('local')->put('articles/a.jpg', 'a');
    $article = ArticleModel::factory()->create(['image_path' => 'articles/a.jpg']);
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($editor)->put(adminUrl('/articles/' . $article->id), [
        'title' => $article->title,
        'slug' => $article->slug,
        'description' => $article->description,
        'markdown' => $article->markdown,
        'published_date' => $article->published_date->toDateString(),
        'published' => '1',
        'remove_image' => '1',
    ]);

    expect($article->refresh()->image_path)->toBeNull();
    Storage::disk('local')->assertMissing('articles/a.jpg');

    $this->actingAs($editor)->delete(adminUrl('/articles/' . $article->id))->assertRedirect(adminUrl('/articles'));
    expect(ArticleModel::query()->count())->toBe(0);
});

test('the image preview streams the file with nosniff and 404s without an image', function (): void {
    /** @var \Tests\TestCase $this */
    Storage::disk('local')->put('articles/p.jpg', 'jpeg');
    $withImage = ArticleModel::factory()->draft()->create(['image_path' => 'articles/p.jpg']);
    $withoutImage = ArticleModel::factory()->create();
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($editor)->get(adminUrl('/articles/' . $withImage->id . '/image'))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->actingAs($editor)->get(adminUrl('/articles/' . $withoutImage->id . '/image'))->assertNotFound();
});

test('an editor opens the new article form and the edit form of an article', function (): void {
    /** @var \Tests\TestCase $this */
    $article = ArticleModel::factory()->create(['slug' => 'existing', 'published' => true]);
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($editor)->get(adminUrl('/articles/create'))
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->component('Articles/Edit')->where('article', expected: null));
    $this->actingAs($editor)->get(adminUrl('/articles/' . $article->id . '/edit'))
        ->assertInertia(
            fn (AssertableInertia $page): AssertableInertia => $page->component('Articles/Edit')
                ->where('article.slug', 'existing')
                ->where('article.imageUrl', expected: null)
                ->where('article.publicUrl', route('blog.show', 'existing')),
        );
});

test('deleting an article with a cover image deletes the image file', function (): void {
    /** @var \Tests\TestCase $this */
    Storage::disk('local')->put('articles/d.jpg', 'd');
    $article = ArticleModel::factory()->create(['image_path' => 'articles/d.jpg']);
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($editor)->delete(adminUrl('/articles/' . $article->id));

    Storage::disk('local')->assertMissing('articles/d.jpg');
});

test('a failed save removes the newly stored image', function (): void {
    ArticleModel::factory()->create(['slug' => 'taken']);
    $input = ArticleInputData::from([
        'slug' => 'taken',
        'title' => 'T',
        'description' => 'D',
        'markdown' => 'M',
        'published_date' => '2026-12-01',
        'published' => false,
    ]);

    expect(fn (): ArticleModel => app(SaveArticleAction::class)(null, $input, UploadedFile::fake()->image('c.jpg')))
        ->toThrow(QueryException::class);
    expect(Storage::disk('local')->allFiles('articles'))->toBe([]);
});

test('the markdown preview renders like the website and escapes raw html', function (): void {
    /** @var \Tests\TestCase $this */
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();

    $response = $this->actingAs($editor)->postJson(adminUrl('/articles/preview'), [
        'markdown' => "## Sekce\n\n<script>alert(1)</script>\n\n[odkaz](javascript:alert(1))",
    ]);

    $html = $response->assertOk()->json('html');
    assert(is_string($html));

    expect($html)
        ->toContain('<h2 id="sekce">Sekce</h2>')
        ->toContain('&lt;script&gt;')
        ->and(str_contains($html, 'javascript:'))->toBeFalse();
});

test('the markdown preview needs a text', function (): void {
    /** @var \Tests\TestCase $this */
    $editor = UserModel::factory()->withConfirmedTwoFactor()->create();

    $this->actingAs($editor)->postJson(adminUrl('/articles/preview'), ['markdown' => ''])->assertJsonValidationErrors('markdown');
});
