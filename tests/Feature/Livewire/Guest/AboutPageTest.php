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

it('displays connect section', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $component->assertSee('Connect');
    $component->assertSee('github.com/pekral');
});

it('links company names in the timeline texts and opens them in a new window', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(AboutPage::class);
    $component->assertSeeHtml(
        '<a href="https://ecomail.cz" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">ECOMAIL.CZ</a>',
    );
    $component->assertSeeHtml('alongside my role at <a href="https://ecomail.cz"');
});
