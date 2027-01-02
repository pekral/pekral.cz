<?php

declare(strict_types = 1);

use App\Actions\Blog\GetAllBlogArticlesAction;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    Cache::flush();
    Http::fake([
        'api.github.com/users/pekral/repos*' => Http::response([
            [
                'name' => 'ai-olympus',
                'description' => 'Agentic AI framework for Laravel',
                'id' => 1,
                'private' => false,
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

test('homepage links to the blog without a latest articles section', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertDontSee('Latest from the blog');
    $response->assertSeeTextInOrder(['My projects', 'Let\'s build something together']);
    $response->assertSeeHtml('href="' . route('blog.index') . '"');
});

test('homepage omits article titles and detail links', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $articles = app(GetAllBlogArticlesAction::class)();

    foreach ($articles as $article) {
        $response->assertDontSee(route('blog.show', $article->slug));
        $response->assertDontSee($article->title);
    }
});

test('homepage contains contact section with id and CTA', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');
    /** @var \Illuminate\Testing\TestResponse<\Illuminate\Http\Response> $response */
    $response->assertSuccessful();
    $response->assertSee('id="contact"', escape: false);
    $response->assertSee('Let\'s build something together');
    $response->assertSeeHtml('href="#contact"');

    $response->assertDontSee('kral.petr.88@gmail.com');
    $document = HTMLDocument::createFromString($response->content(), LIBXML_NOERROR);

    expect($document->querySelectorAll('#contact'))->toHaveCount(1);

    foreach (['section[aria-labelledby="hero-heading"]', '#contact'] as $section) {
        $link = $document->querySelector($section . ' a[data-email-link]');

        expect($link?->getAttribute('href'))->toBe(route('privacy-policy') . '#contact-email');
    }

    $response->assertSeeHtml(base64_encode('kral.petr.88@gmail.com'));
    $response->assertSeeHtml('event.isTrusted');
    $response->assertSeeHtml('mailto:');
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
    $response->assertSeeTextInOrder(['Web applications', 'Web application security', 'AI agents in your development team', 'AI code review']);
    $response->assertSeeTextInOrder(['My projects', 'Agentic Vibes', 'Skill Checker', 'Personal repositories', 'ai-olympus']);
    $response->assertSeeHtml('href="https://github.com/agentic-vibes"');
    $response->assertSeeHtml('href="https://github.com/agentic-vibes/skill-checker"');
    $response->assertSeeHtml('href="https://github.com/agentic-vibes/ai-instruction-checker"');
    $content = $response->getContent();
    assert(is_string($content));
    expect(substr_count($content, 'href="https://github.com/agentic-vibes/'))->toBe(2);
    $response->assertSeeHtml('href="https://github.com/orgs/agentic-vibes/repositories"');
});
