<?php

declare(strict_types = 1);

use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    Http::fake([
        'api.github.com/*' => Http::response([], 200),
    ]);
});

test('sitemap returns valid xml response', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/sitemap.xml');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSuccessful();
    $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
});

test('sitemap has noindex header to prevent indexing', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/sitemap.xml');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertHeader('X-Robots-Tag', 'noindex');
});

test('sitemap contains all public pages', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/sitemap.xml');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $content = $response->getContent();

    expect($content)->toContain('<loc>' . url('/') . '</loc>');
    expect($content)->toContain('<loc>' . url('/about') . '</loc>');
    expect($content)->toContain('<loc>' . url('/skills') . '</loc>');
    expect($content)->toContain('<loc>' . url('/projects') . '</loc>');
    expect($content)->toContain('<loc>' . url('/blog') . '</loc>');
    expect($content)->toContain('<loc>' . url('/privacy-policy') . '</loc>');
    assert(is_string($content));
    $xml = simplexml_load_string($content);
    assert($xml !== false);
    $locations = [];

    foreach ($xml->url as $entry) {
        $locations[] = (string) $entry->loc;
        $links = $entry->children('xhtml', isPrefix: true);
        $targets = [];

        foreach ($links as $link) {
            $targets[(string) $link->attributes()->hreflang] = (string) $link->attributes()->href;
        }

        expect($targets['en'])->toBe($targets['x-default'])
            ->and($targets['cs'])->toBe(url('/cs' . parse_url($targets['en'], PHP_URL_PATH)))
            ->and((string) $entry->loc)->toBeIn([$targets['en'], $targets['cs']]);
    }

    expect($locations)->toContain(url('/cs/ai-engineering'), url('/ai-engineering'), url('/cs/blog/vibe-coding-with-ai-good-servant-bad-master'));
});

test('sitemap does not contain private pages', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/sitemap.xml');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertDontSee('/dashboard');
    $response->assertDontSee('/settings');
    $response->assertDontSee('/livewire');
});

test('sitemap has valid xml structure', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/sitemap.xml');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $content = $response->getContent();

    expect($content)->toContain('<?xml version="1.0" encoding="UTF-8"?>');
    expect($content)->toContain('urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"');
    expect($content)->toContain('xmlns:xhtml="http://www.w3.org/1999/xhtml"');
    expect($content)->toContain('</urlset>');
});

test('sitemap entries contain required elements', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/sitemap.xml');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $content = $response->getContent();

    expect($content)->toContain('<url>');
    expect($content)->toContain('<loc>');
    expect($content)->toContain('<lastmod>');
    expect($content)->toContain('<changefreq>');
    expect($content)->toContain('<priority>');
});

test('sitemap homepage has highest priority', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/sitemap.xml');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $content = $response->getContent();
    assert(is_string($content));
    $xml = simplexml_load_string($content);
    assert($xml !== false);
    $homeUrl = $xml->url[0];

    expect((string) $homeUrl->loc)->toBe(url('/'));
    expect((string) $homeUrl->priority)->toBe('1.0');
});
