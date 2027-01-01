<?php

declare(strict_types = 1);

use App\Livewire\Guest\SkillsPage;
use Dom\HTMLDocument;
use Livewire\Livewire;

it('renders skills page component', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertStatus(200);
});

it('ends the skills article with six illustrated work steps', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('What I work with');
    $component->assertSeeInOrder(['Where does AI come in?', 'How I work']);
    $component->assertDontSee('My work in practice');
    $component->assertDontSee('All technologies and practices');
    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

    expect($document->querySelector('article figure')?->textContent)->toContain('Two submissions', 'One order')
        ->and($document->querySelectorAll('section[aria-labelledby="work-process"] ul:last-child > li'))->toHaveCount(6)
        ->and($document->querySelector('.career-timeline')?->textContent)->not->toMatch('~\d{2} /~')
        ->and($document->querySelectorAll('section[aria-labelledby="work-process"] li > img[alt=""]'))->toHaveCount(6)
        ->and($document->querySelector('section[aria-labelledby="work-process"]')?->nextElementSibling)->toBeNull();
});

it('displays back link', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('Back to home');
    $component->assertSeeHtml('href="' . route('home') . '"');
});
