<?php

declare(strict_types = 1);

namespace App\Livewire\Guest;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;
use Livewire\Component;

final class SkillsPage extends Component
{

    public const array CATEGORY_ORDER = ['languages', 'frameworks', 'tools', 'ai', 'practices'];

    /**
     * @var array<string, list<string>>
     */
    public array $skills = [
        'ai' => [
            'Claude Code',
            'OpenAI Codex',
            'Cursor',
            'AI skill authoring',
            'AI agent design',
            'AI SDK integration',
            'MCP',
        ],
        'frameworks' => [
            'Laravel',
            'Symfony',
            'Vue.js',
            'Tailwind CSS',
        ],
        'languages' => [
            'PHP',
            'JavaScript',
            'SQL',
            'HTML',
            'CSS',
        ],
        'practices' => [
            'Clean Code',
            'SOLID',
            'DDD',
            'TDD',
            'CI/CD',
        ],
        'tools' => [
            'Git',
            'Docker',
            'AWS',
            'DigitalOcean',
            'Laravel Forge',
            'Redis',
            'MySQL',
            'PostgreSQL',
            'Rector',
            'Pest',
            'PHPUnit',
            'PHPStan',
            'Pint',
        ],
    ];

    /**
     * @return array<string, list<string>>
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
        return view('livewire.guest.skills-page', [
            'examples' => [
                'attachments' => 'https://github.com/Ecomailcz/flexibee-client/pull/57',
                'instructions' => Config::string('social.agentic_vibes') . '/ai-instruction-checker/blob/0.2.0/docs/olympus-trial.md',
                'readme' => Config::string('social.github') . '/github-readme-generator/blob/master/docs/examples/README.md',
                'review' => Config::string('social.agentic_vibes') . '/ai-review-engine/issues/62',
            ],
        ]);
    }

}
