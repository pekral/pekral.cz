<?php

declare(strict_types = 1);

use App\Data\ArticleData;
use App\Repositories\BlogContentRepository;

test('each published article has a Czech translation with the same date and cover', function (): void {
    $repository = new BlogContentRepository(base_path('content/blog'));
    app()->setLocale('en');
    $articles = $repository->getAll();
    expect($articles)->not->toBeEmpty();

    app()->setLocale('cs');

    foreach ($articles as $original) {
        $cover = getimagesize(base_path('content/blog/' . $original->slug . '/photo.jpg'));
        expect($cover[0] ?? null)->toBe(1_280)
            ->and($cover[1] ?? null)->toBe(720)
            ->and($cover['mime'] ?? null)->toBe('image/jpeg');

        $translated = $repository->getBySlug($original->slug);
        expect($translated)->not->toBeNull();
        assert($translated instanceof ArticleData);
        expect($translated->title)->not->toBe($original->title)
            ->and($translated->description)->not->toBe($original->description)
            ->and($translated->htmlContent)->not->toBe($original->htmlContent)
            ->and($translated->date)->toEqual($original->date)
            ->and($translated->imageVersion)->toBe($original->imageVersion);
    }
});
