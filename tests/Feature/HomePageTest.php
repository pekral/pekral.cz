<?php

declare(strict_types = 1);

use App\Actions\Blog\GetAllBlogArticlesAction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    Cache::flush();
    Http::fake([
        'api.github.com/users/pekral/repos*' => Http::response([
            [
                'name' => 'ai-olympus',
                'description' => 'Agentic AI framework for Laravel',
                'html_url' => 'https://github.com/pekral/ai-olympus',
                'language' => 'PHP',
                'stargazers_count' => 1,
                'topics' => ['claude-code'],
            ],
        ], 200),
        'raw.githubusercontent.com/*' => Http::response([], 404),
    ]);
});

test('homepage loads successfully', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertStatus(200);
});

test('homepage introduces Petr with one computer illustration', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Illuminate\Http\Response> $response */
    $response->assertSee('Petr Král');
    $response->assertSee('PHP Developer');
    $response->assertSeeHtml('href="' . route('about') . '"');
    expect(substr_count($response->content(), 'src="/assets/hello-computer.webp"'))->toBe(1);
    $response->assertDontSeeHtml('src="/assets/profile-photo.jpg"');
});

test('homepage contains navigation', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSee('pekral');
    $response->assertSee('about');
    $response->assertSee('skills');
    $response->assertSee('projects');
    $response->assertSee('contact');
});

test('homepage contains footer', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSee('Petr Král');
    $response->assertSee('PHP Developer');
});

test('homepage contains sitemap link in head', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertSee('<link rel="sitemap" type="application/xml" title="Sitemap" href="' . url('/sitemap.xml') . '">', escape: false);
});

test('homepage shows latest from the blog section when articles exist', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertSee('Latest from the blog');
    $response->assertSeeTextInOrder(['View all articles', 'Let\'s build something together']);
    $response->assertSee(route('blog.index'));
});

test('homepage shows at most three latest articles with links', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $articles = app(GetAllBlogArticlesAction::class)();

    foreach ($articles->take(3) as $article) {
        $response->assertSee(route('blog.show', $article->slug));
        $response->assertSee($article->title);
    }

    foreach ($articles->skip(3) as $article) {
        $response->assertDontSee(route('blog.show', $article->slug));
    }
});

test('homepage contains contact section with id and CTA', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertSee('id="contact"', escape: false);
    $response->assertSee('Let\'s build something together');
    $response->assertSee(route('home') . '#contact', escape: false);
});

test('homepage shows the open source repositories loaded from github', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertSee('My projects');
    $response->assertSee('ai-olympus');
    $response->assertSee('AI development team in Claude Code');
    $response->assertSee('href="' . route('projects.show', 'ai-olympus') . '"', escape: false);
    $response->assertSeeHtml('src="/assets/packages.webp"');
    $response->assertDontSeeHtml('src="' . route('projects.social-image', 'ai-olympus') . '"');
});

test('homepage presents four areas of work and the Agentic Vibes organization', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertSeeTextInOrder(['Web applications', 'Web application security', 'AI for business processes', 'AI in everyday life']);
    $response->assertSeeTextInOrder(['My projects', 'Agentic Vibes', 'Skill Checker', 'Personal repositories', 'ai-olympus']);
    $response->assertSeeHtml('href="https://github.com/agentic-vibes"');
    $response->assertSeeHtml('href="https://github.com/agentic-vibes/skill-checker"');
    $response->assertSeeHtml('href="https://github.com/orgs/agentic-vibes/repositories"');
});
