<?php

declare(strict_types = 1);

use App\Livewire\Guest\AboutPage;
use Dom\HTMLDocument;
use Livewire\Livewire;

it('renders about page component', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $component->assertStatus(200);
});

it('displays page title', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

    expect($document->querySelector('header h1')?->textContent)->toBe('Hi, I’m Petr')
        ->and($document->querySelector('header .eyebrow'))->toBeNull();
});

it('places one portrait alongside the personal introduction', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

    expect($document->querySelectorAll('img[src="/assets/profile-photo.jpg"]'))->toHaveCount(1)
        ->and($document->querySelector('header:has(img[src="/assets/profile-photo.jpg"])')?->textContent)->toContain('Senior PHP Developer');
});

it('displays back link', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $component->assertSee('Back to home');
    $component->assertSeeHtml('href="' . route('home') . '"');
});

it('displays experience section', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $component->assertSee('Experience');
    $component->assertSee('PHP Developer');
    $component->assertSee('Self-employed');
});

it('displays focus section', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $component->assertSee('What I Focus On');
    $component->assertSee('I build web applications that can handle peak traffic.');
});

it('displays the homepage contact section instead of the old social cards', function (): void {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/about');
    /** @var \Illuminate\Testing\TestResponse<\Symfony\Component\HttpFoundation\Response> $response */
    $response->assertSee('Let\'s build something together');
    $response->assertDontSee('Let\'s Connect');
    $document = HTMLDocument::createFromString($response->content(), LIBXML_NOERROR);

    expect($document->querySelectorAll('#contact'))->toHaveCount(1)
        ->and($document->querySelector('footer #contact a[data-email-link]')?->getAttribute('href'))->toBe(route('privacy-policy') . '#contact-email')
        ->and($document->querySelector('#contact a[href="https://github.com/pekral"]'))->not->toBeNull()
        ->and($document->querySelector('#contact a[href*="linkedin.com/"]'))->not->toBeNull();
});

it('keeps freelance work general and links Ecomail only in its own role', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $freelance = $document->querySelector('.career-item:first-child article');
    $company = $document->querySelector('.career-item a[href="https://ecomail.cz"]');

    expect($freelance?->textContent)->not->toContain('ECOMAIL.CZ');
    expect($freelance?->textContent)->toContain('Self-employed', 'web applications')
        ->and($freelance?->querySelector('a'))->toBeNull()
        ->and(trim((string) $company?->textContent))->toBe('ECOMAIL.CZ')
        ->and($company?->getAttribute('target'))->toBe('_blank')
        ->and($company?->getAttribute('rel'))->toBe('noopener noreferrer');
});
