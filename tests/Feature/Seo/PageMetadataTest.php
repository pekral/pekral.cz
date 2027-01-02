<?php

declare(strict_types = 1);

use App\Repositories\BlogContentRepository;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    Cache::flush();
    Http::fake([
        'api.github.com/*' => Http::response([], 200),
        'raw.githubusercontent.com/*' => Http::response([], 404),
    ]);
});

/**
 * Guards the rendered <head> of every public page: no raw translation key may
 * leak into a title or meta description, in any supported locale.
 */

/**
 * @return array<int, string>
 */
function publicPaths(): array
{
    return ['/', '/about', '/skills', '/ai-engineering', '/projects', '/blog', '/privacy-policy'];
}

test('blog index renders a localized title without a translation key', function (string $locale, string $expectedTitle): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get(($locale === 'cs' ? '/cs' : '') . '/blog');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertSee(sprintf('<title>%s</title>', $expectedTitle), escape: false);
    $response->assertDontSee('head.title.', escape: false);
    $response->assertDontSee('head.description.', escape: false);
})->with([
    ['en', 'PHP, Security and AI Articles | Petr Král'],
    ['cs', 'Články o PHP, bezpečnosti a AI | Petr Král'],
]);

test('public pages never render a raw translation key', function (string $locale): void {
    foreach (publicPaths() as $path) {
        /** @var \Tests\TestCase $this */
        $response = $this->get(($locale === 'cs' ? '/cs' : '') . $path);
        /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
        $response->assertSuccessful();
        $response->assertSeeHtml('rel="canonical" href="' . url(($locale === 'cs' ? '/cs' : '') . $path) . '"');
        $response->assertSeeHtml('hreflang="cs" href="' . url('/cs' . $path) . '"');
        $response->assertSeeHtml('hreflang="en" href="' . url($path) . '"');
        $response->assertSeeHtml('hreflang="x-default" href="' . url($path) . '"');
        $response->assertDontSee('head.title.', escape: false);
        $response->assertDontSee('head.description.', escape: false);
        $response->assertDontSee('head.meta.', escape: false);

        // Livewire snapshots legitimately contain component names such as
        // "guest.footer", so only two-level translation keys are a leak.
        foreach (array_keys((array) require lang_path('en/guest.php')) as $section) {
            $response->assertDontSee(sprintf('guest.%s.', $section), escape: false);
        }
    }
})->with(['en', 'cs']);

test('every public page has a unique title and meta description', function (string $locale): void {
    $titles = [];
    $descriptions = [];

    foreach (publicPaths() as $path) {
        /** @var \Tests\TestCase $this */
        $response = $this->get(($locale === 'cs' ? '/cs' : '') . $path);
        /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
        $html = $response->getContent();

        expect($html)->toBeString();
        /** @var string $html */
        expect(preg_match('~<title>(.*?)</title>~s', $html, $titleMatch))->toBe(1);
        expect(preg_match('~<meta name="description" content="(.*?)">~s', $html, $descriptionMatch))->toBe(1);

        $titles[$path] = $titleMatch[1] ?? '';
        $descriptions[$path] = $descriptionMatch[1] ?? '';
    }

    expect(array_unique($titles))->toHaveCount(count($titles));
    expect(array_unique($descriptions))->toHaveCount(count($descriptions));
})->with(['en', 'cs']);

test('structured data uses the current locale and correctly encoded name', function (string $locale, string $expectedLanguage): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get(($locale === 'cs' ? '/cs' : '') . '/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertSee(sprintf('"inLanguage": "%s"', $expectedLanguage), escape: false);
    $response->assertSee('"name": "Petr Král"', escape: false);
    $response->assertDontSee('Kr?l', escape: false);
    $response->assertSeeHtml('<title>Petr Král | AI Engineering Lead');
    $response->assertSeeHtml('<meta name="description" content="' . e(__('head.description.home')) . '">');
    $response->assertSeeHtml('"@type": "ProfilePage"');
    $response->assertSeeHtml('"jobTitle": "' . ($locale === 'cs' ? 'Senior PHP vývojář' : 'Senior PHP Developer') . '"');
    $response->assertSeeHtml('"@id": "' . url('/') . '#person"');
    $document = HTMLDocument::createFromString((string) $response->getContent(), LIBXML_NOERROR);
    expect($document->querySelector('h1')?->textContent)->toContain($locale === 'cs' ? 'Za kvalitu odpovídám já.' : 'Quality is my responsibility.');
})->with([
    ['en', 'en-US'],
    ['cs', 'cs-CZ'],
]);

test('the service page leads from navigation to the contact section', function (string $prefix, string $heading): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get($prefix . '/ai-engineering');
    $response->assertOk();
    $response->assertSeeHtml('"@type": "Service"');
    $articleUrl = url($prefix . '/blog/github-readme-generator-evidence-based-readmes');
    $document = HTMLDocument::createFromString((string) $response->getContent(), LIBXML_NOERROR);
    expect(trim((string) $document->querySelector('h1')?->textContent))->toBe($heading)
        ->and($document->querySelector('nav a[aria-current="page"]')?->getAttribute('href'))->toBe(url($prefix . '/ai-engineering'))
        ->and($document->querySelectorAll('main ul > li'))->toHaveCount(3)
        ->and($document->querySelector('main article a')?->getAttribute('href'))->toBe($articleUrl)
        ->and($document->querySelector('main a[href="#contact"]'))->toBeNull()
        ->and($document->querySelector('nav a[href="#contact"]'))->not->toBeNull()
        ->and($document->querySelector('#contact a[data-email-link]')?->getAttribute('href'))->toBe(url($prefix . '/privacy-policy') . '#contact-email');
})->with([
    ['/cs', 'Jak zapojit AI do práce ve firmě'],
    ['', 'Using AI in your business'],
]);

test('an English-only article has no Czech page or alternate', function (): void {
    $base = sys_get_temp_dir() . '/blog-test-' . uniqid();
    $directory = $base . '/english-only';
    mkdir($directory, 0755, recursive: true);
    file_put_contents($directory . '/article.md', '# English only');

    try {
        app()->instance(BlogContentRepository::class, new BlogContentRepository($base));
        /** @var \Tests\TestCase $this */
        $this->get('/blog/english-only')->assertOk()->assertDontSeeHtml('hreflang=');
        $this->get('/cs/blog/english-only')->assertNotFound();
        $this->get('/cs/blog')->assertDontSeeText('English only');
        $this->get('/sitemap.xml')->assertSeeHtml('<loc>' . url('/blog/english-only') . '</loc>')->assertDontSee('/cs/blog/english-only');
    } finally {
        unlink($directory . '/article.md');
        rmdir($directory);
        rmdir($base);
    }
});
