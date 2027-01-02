<?php

declare(strict_types = 1);

namespace App\Livewire\Guest;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class Navigation extends Component
{

    /**
     * @return array<int, array{name: string, route: string, is_anchor: bool}>
     */
    public function getLinks(): array
    {
        $prefix = app()->isLocale('cs') ? 'cs.' : '';

        $pages = [
            'about' => 'about',
            'blog' => 'blog.index',
            'projects' => 'projects',
            'services' => 'ai-engineering',
            'skills' => 'skills',
        ];
        $links = [];

        foreach ($pages as $name => $route) {
            $links[] = [
                'is_anchor' => false,
                'name' => $name,
                'route' => route($prefix . $route),
            ];
        }

        $links[] = [
            'is_anchor' => true,
            'name' => 'contact',
            'route' => '#contact',
        ];

        return $links;
    }

    public function render(): View
    {
        return view('livewire.guest.navigation', [
            'links' => $this->getLinks(),
        ]);
    }

}
