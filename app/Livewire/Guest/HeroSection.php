<?php

declare(strict_types = 1);

namespace App\Livewire\Guest;

use App\Actions\Company\GetCompanyWebsitesAction;
use Illuminate\Contracts\View\View;
use Livewire\Component;

final class HeroSection extends Component
{

    public function render(GetCompanyWebsitesAction $getCompanyWebsites): View
    {
        return view('livewire.guest.hero-section', ['companyLinks' => $getCompanyWebsites()]);
    }

}
