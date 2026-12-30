<?php

declare(strict_types = 1);

use App\Livewire\Guest\HeroSection;
use Dom\HTMLDocument;
use Livewire\Livewire;

it('renders hero section component', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertStatus(200);
});

it('displays profile name', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('Petr Král');
});

it('displays role', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('PHP Developer');
    $component->assertDontSee('Laravel');
});

it('places the portrait in the introductory paragraph', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

    expect($document->querySelector('p:has(img[src="/assets/profile-photo.jpg"])')?->textContent)->toContain('Senior PHP Developer');
});

it('displays bio text', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('Senior PHP Developer');
    $component->assertSee('over 25 years of experience');
    $component->assertSee('secure web applications');
});

it('displays the headline without a separate profile card or terminal chrome', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('AI at work and at home.');
    $component->assertDontSee('Open Source Contributor | Backend Developer');
    $component->assertDontSeeHtml('id="about-txt-heading"');
    $component->assertDontSee('petr@portfolio');
});

it('links ECOMAIL.CZ in the facts strip and opens it in a new window', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSeeHtml(
        '<a href="https://ecomail.cz" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">ECOMAIL.CZ</a>',
    );
});
