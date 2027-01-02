<?php

declare(strict_types = 1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

test('a project that becomes private disappears from every public entry point even with a warm cache', function (): void {
    /** @var \Tests\TestCase $this */
    Cache::flush();
    $project = ['id' => 1, 'name' => 'withdrawn-demo', 'description' => 'Withdrawn description', 'private' => false];
    $visible = ['id' => 2, 'name' => 'public-demo', 'description' => 'Public description', 'private' => false];
    Http::fake([
        'api.github.com/users/pekral/repos*' => Http::sequence()
            ->push([$project, $visible])
            ->whenEmpty(Http::response([['private' => true] + $project, $visible])),
        'raw.githubusercontent.com/pekral/withdrawn-demo/HEAD/README.md' => Http::response('# Withdrawn guide'),
        'raw.githubusercontent.com/*' => Http::response([], 404),
    ]);

    $this->get('/projects/withdrawn-demo')->assertOk()->assertSeeText('Withdrawn guide');
    $this->get('/projects/withdrawn-demo')->assertNotFound()->assertDontSee('Withdrawn guide');
    $this->get('/cs/projects/withdrawn-demo')->assertNotFound();
    $this->get('/projects/withdrawn-demo/social-image')->assertNotFound();

    foreach (['/', '/projects', '/cs/projects', '/sitemap.xml', '/llms.txt', '/cs/llms.txt'] as $path) {
        $this->get($path)->assertOk()->assertSee('public-demo')->assertDontSee(['withdrawn-demo', 'Withdrawn description']);
    }
});

test('non-public and unverified repositories never trigger a composer lookup', function (): void {
    /** @var \Tests\TestCase $this */
    Http::fake([
        'api.github.com/users/pekral/repos*' => Http::response([
            ['id' => 3, 'name' => 'internal-demo', 'private' => false, 'visibility' => 'internal', 'description' => 'Internal'],
            ['id' => 4, 'name' => 'unverified-demo', 'description' => 'Unknown'],
        ]),
        'raw.githubusercontent.com/*' => Http::response([], 404),
    ]);

    $this->get('/projects')->assertOk()->assertDontSee(['internal-demo', 'unverified-demo']);
    Http::assertNotSent(static fn (Request $request): bool => str_contains($request->url(), 'raw.githubusercontent.com'));
});

test('project and skills pages link to the localized case studies listed in the blog and feeds', function (string $prefix): void {
    /** @var \Tests\TestCase $this */
    Http::fake(['api.github.com/*' => Http::response([])]);
    $studies = [url($prefix . '/blog/skill-checker-missing-reference'), url($prefix . '/blog/codex-shadowed-instructions')];

    foreach ([$prefix . '/projects', $prefix . '/skills', $prefix . '/blog', $prefix . '/feed.xml', $prefix . '/llms.txt', '/sitemap.xml'] as $path) {
        $this->get($path)->assertOk()->assertSee($studies);
    }
})->with(['English' => '', 'Czech' => '/cs']);

test('reusing a repository name does not restore the former project readme or composer metadata', function (): void {
    /** @var \Tests\TestCase $this */
    $project = ['name' => 'reused-demo', 'description' => 'Sample repository', 'private' => false];
    Http::fake([
        'api.github.com/users/pekral/repos*' => Http::sequence()
            ->push([['id' => 11] + $project])
            ->push([['id' => 12] + $project]),
        'raw.githubusercontent.com/pekral/reused-demo/main/composer.json' => Http::sequence()
            ->push(['description' => 'Former package'])
            ->push(['description' => 'Current package']),
        'raw.githubusercontent.com/pekral/reused-demo/HEAD/README.md' => Http::sequence()
            ->push('# Former guide')
            ->push('# Current guide'),
    ]);

    $this->get('/projects/reused-demo')->assertOk()->assertSeeText(['Former guide', 'Former package']);
    $this->get('/projects/reused-demo')->assertOk()->assertSeeText(['Current guide', 'Current package'])->assertDontSee('Former');
});
