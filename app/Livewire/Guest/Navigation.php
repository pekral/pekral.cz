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

        return [
            [
                'is_anchor' => false,
                'name' => 'services',
                'route' => route($prefix . 'ai-engineering'),
            ],
            [
                'is_anchor' => false,
                'name' => 'about',
                'route' => route($prefix . 'about'),
            ],
            [
                'is_anchor' => false,
                'name' => 'skills',
                'route' => route($prefix . 'skills'),
            ],
            [
                'is_anchor' => false,
                'name' => 'projects',
                'route' => route($prefix . 'projects'),
            ],
            [
                'is_anchor' => false,
                'name' => 'blog',
                'route' => route($prefix . 'blog.index'),
            ],
            [
                'is_anchor' => true,
                'name' => 'contact',
                'route' => '#contact',
            ],
        ];
    }

    public function render(): View
    {
        return view('livewire.guest.navigation', [
            'links' => $this->getLinks(),
        ]);
    }

}
