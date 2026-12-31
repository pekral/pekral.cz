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

it('presents the article, six work steps and examples before the technology index', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('What I work with');
    $component->assertSeeInOrder(['Where does AI come in?', 'How I work', 'My work in practice', 'All technologies and practices']);
    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

    expect($document->querySelector('article figure')?->textContent)->toContain('Two submissions', 'One order')
        ->and($document->querySelectorAll('section[aria-labelledby="work-process"] ol > li'))->toHaveCount(6)
        ->and($document->querySelectorAll('section[aria-labelledby="work-process"] li > img[alt=""]'))->toHaveCount(6)
        ->and($document->querySelectorAll('section[aria-labelledby="work-examples"] a[href^="https://github.com/"]'))->toHaveCount(4)
        ->and($document->querySelectorAll('article details:not([open]) dt'))->toHaveCount(5);
});

it('displays back link', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('Back to home');
    $component->assertSeeHtml('href="' . route('home') . '"');
});

it('displays languages section', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('Languages');
    $component->assertSee('PHP');
    $component->assertSee('JavaScript');
});

it('displays frameworks section', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('Frameworks');
    $component->assertSee('Laravel');
    $component->assertSee('Symfony');
});

it('displays tools section', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('Tools');
    $component->assertSee('Git');
    $component->assertSee('Docker');
    $component->assertSee('Rector');
    $component->assertSee('Pest');
});

it('displays practices section', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('Practices');
    $component->assertSee('Clean Code');
    $component->assertSee('SOLID');
});

it('displays skills in category order languages then frameworks then tools then practices', function (): void {
    $component = Livewire::test(SkillsPage::class);
    $html = $component->html();
    $langPos = strpos($html, 'Languages');
    $fwPos = strpos($html, 'Frameworks');
    $toolsPos = strpos($html, 'Tools');
    $practicesPos = strpos($html, 'Practices');
    expect($langPos)->not->toBeFalse()
        ->and($fwPos)->not->toBeFalse()
        ->and($toolsPos)->not->toBeFalse()
        ->and($practicesPos)->not->toBeFalse();
    $lang = (int) $langPos;
    $fw = (int) $fwPos;
    $tools = (int) $toolsPos;
    $practices = (int) $practicesPos;
    expect($lang)->toBeLessThan($fw)
        ->and($fw)->toBeLessThan($tools)
        ->and($tools)->toBeLessThan($practices);
});

it('returns skills by category in defined order', function (): void {
    $page = new SkillsPage();
    $skillsByCategory = $page->getSkillsByCategory();
    expect(array_keys($skillsByCategory))->toBe(SkillsPage::CATEGORY_ORDER);
});

it('lists the ai tooling skills', function (): void {
    /** @var \Livewire\Features\SupportTesting\Testable<\Livewire\Component> $component */
    $component = Livewire::test(SkillsPage::class);
    $component->assertSee('AI & agents');
    $component->assertSee('Claude Code');
    $component->assertSee('OpenAI Codex');
    $component->assertSee('Cursor');
    $component->assertSee('AI skill authoring');
    $component->assertSee('AI agent design');
    $component->assertSee('AI SDK integration');
});
