<?php

declare(strict_types = 1);

namespace App\Livewire\Guest;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class SkillsPage extends Component
{

    public const array CATEGORY_ORDER = ['languages', 'frameworks', 'tools', 'ai', 'practices'];

    /**
     * @var array<string, array<int, array{name: string, group?: string, product?: bool}>>
     */
    public array $skills = [
        'ai' => [
            ['name' => 'Claude Code', 'product' => true],
            ['name' => 'OpenAI Codex', 'product' => true],
            ['name' => 'Cursor', 'product' => true],
            ['name' => 'AI skill authoring'],
            ['name' => 'AI agent design'],
            ['name' => 'AI SDK integration'],
            ['name' => 'MCP'],
        ],
        'frameworks' => [
            ['name' => 'Laravel'],
            ['name' => 'Symfony'],
            ['name' => 'Vue.js'],
            ['name' => 'Tailwind CSS'],
        ],
        'languages' => [
            ['name' => 'PHP'],
            ['name' => 'JavaScript'],
            ['name' => 'SQL'],
            ['name' => 'HTML'],
            ['name' => 'CSS'],
        ],
        'practices' => [
            ['name' => 'Clean Code'],
            ['name' => 'SOLID'],
            ['name' => 'DDD'],
            ['name' => 'TDD'],
            ['name' => 'CI/CD'],
        ],
        'tools' => [
            ['group' => 'delivery', 'name' => 'Git'],
            ['group' => 'delivery', 'name' => 'Docker'],
            ['group' => 'delivery', 'name' => 'AWS'],
            ['group' => 'delivery', 'name' => 'DigitalOcean'],
            ['group' => 'delivery', 'name' => 'Laravel Forge'],
            ['group' => 'data', 'name' => 'Redis'],
            ['group' => 'data', 'name' => 'MySQL'],
            ['group' => 'data', 'name' => 'PostgreSQL'],
            ['group' => 'quality', 'name' => 'Rector'],
            ['group' => 'quality', 'name' => 'Pest'],
            ['group' => 'quality', 'name' => 'PHPUnit'],
            ['group' => 'quality', 'name' => 'PHPStan'],
            ['group' => 'quality', 'name' => 'Pint'],
        ],
    ];

    /**
     * @return array<string, array<int, array{name: string, group?: string, product?: bool}>>
     */
    public function getSkillsByCategory(): array
    {
        $ordered = [];

        foreach (self::CATEGORY_ORDER as $key) {
            if (isset($this->skills[$key])) {
                $ordered[$key] = $this->skills[$key];
            }
        }

        return $ordered;
    }

    public function render(): View
    {
        return view('livewire.guest.skills-page');
    }

}
