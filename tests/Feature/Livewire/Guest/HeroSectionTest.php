<?php

declare(strict_types = 1);

use App\Livewire\Guest\HeroSection;
use Livewire\Livewire;

it('renders hero section component', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertStatus(200);
});

it('introduces Petr without a duplicate name and role label', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('Hi, I’m Petr');
    $component->assertDontSee('Petr Král');
    $component->assertDontSeeHtml('hud-label');
});

it('displays role', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('PHP Developer');
    $component->assertDontSee('Laravel');
});

it('displays bio text', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('Senior PHP Developer');
    $component->assertSee('over 25 years of experience');
    $component->assertSee('secure web applications');
    $component->assertSee('open-source tools');
    $component->assertSee('weakening a test');
});

it('displays the headline without a separate profile card or terminal chrome', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(HeroSection::class);
    $component->assertSee('I code with AI.');
    $component->assertSee('Quality is my responsibility.');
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
