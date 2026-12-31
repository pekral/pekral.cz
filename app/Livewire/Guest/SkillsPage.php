<?php

declare(strict_types = 1);

namespace App\Livewire\Guest;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class SkillsPage extends Component
{

    public function render(): View
    {
        return view('livewire.guest.skills-page');
    }

}
