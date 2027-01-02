<?php

declare(strict_types = 1);

use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    Http::fake([
        'api.github.com/*' => Http::response([], 200),
    ]);
});

test('the URL takes precedence over session and browser language', function (string $path, string $locale, string $other): void {
    /** @var \Tests\TestCase $this */
    $response = $this->withSession(['locale' => $other])->withHeader('Accept-Language', $other)->get($path);
    $response->assertOk();
    $response->assertSeeHtml('<html lang="' . $locale . '">');
    $response->assertSeeHtml('rel="canonical" href="' . url($path) . '"');
    $response->assertSeeHtml('hreflang="cs" href="' . url('/cs/blog?page=2') . '"');
    $response->assertSeeHtml('hreflang="en" href="' . url('/blog?page=2') . '"');
})->with([
    ['/cs/blog?page=2', 'cs', 'en'],
    ['/blog?page=2', 'en', 'cs'],
]);
