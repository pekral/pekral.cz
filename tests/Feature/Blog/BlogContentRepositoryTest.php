<?php

declare(strict_types = 1);

use App\Repositories\BlogContentRepository;

test('returns image path for slug with photo', function (): void {
    $path = app(BlogContentRepository::class)->getImagePath('vibe-coding-with-ai-good-servant-bad-master');

    expect($path)->not->toBeNull();
    assert($path !== null);
    expect($path)->toContain('vibe-coding-with-ai-good-servant-bad-master');
    expect($path)->toEndWith('photo.jpg');
    expect(file_exists($path))->toBeTrue();
});

test('returns null image path for non-existent slug', function (): void {
    expect(app(BlogContentRepository::class)->getImagePath('non-existent'))->toBeNull();
});

test('returns null image path for invalid slug', function (): void {
    $repository = app(BlogContentRepository::class);
    expect($repository->getImagePath(''))->toBeNull();
    expect($repository->getImagePath('foo/bar'))->toBeNull();
});

test('returns null image path when article directory has no photo', function (): void {
    $base = sys_get_temp_dir() . '/blog-test-' . uniqid();
    $slug = 'no-image-article';
    $articleDir = $base . '/' . $slug;
    mkdir($articleDir, 0755, recursive: true);
    file_put_contents($articleDir . '/article.md', "---\ndate: 2020-01-01\ndescription: Test\n---\n# No Image");

    try {
        expect(new BlogContentRepository($base)->getImagePath($slug))->toBeNull();
    } finally {
        unlink($articleDir . '/article.md');
        rmdir($articleDir);
        rmdir($base);
    }
});

test('returns array of slugs from content directory', function (): void {
    $slugs = app(BlogContentRepository::class)->getSlugs();

    expect($slugs)->toBeArray();
    expect($slugs)->toContain('vibe-coding-with-ai-good-servant-bad-master');
});

test('returns empty array of slugs when content path does not exist', function (): void {
    $repository = new BlogContentRepository(__DIR__ . '/../../../non-existent-blog-path-' . uniqid());

    expect($repository->getSlugs())->toBe([]);
});

test('returns only directories that contain article.md as slugs', function (): void {
    $base = sys_get_temp_dir() . '/blog-test-' . uniqid();
    mkdir($base, 0755, recursive: true);
    file_put_contents($base . '/.gitkeep', '');
    $slug = 'valid-article';
    $articleDir = $base . '/' . $slug;
    mkdir($articleDir, 0755, recursive: true);
    file_put_contents($articleDir . '/article.md', "---\ndate: 2020-01-01\ndescription: D\n---\n# Valid");

    try {
        expect(new BlogContentRepository($base)->getSlugs())->toBe([$slug]);
    } finally {
        unlink($articleDir . '/article.md');
        rmdir($articleDir);
        unlink($base . '/.gitkeep');
        rmdir($base);
    }
});
