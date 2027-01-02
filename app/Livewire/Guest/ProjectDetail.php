<?php

declare(strict_types = 1);

namespace App\Livewire\Guest;

use App\Actions\GitHub\GetGitHubRepositoryByNameAction;
use App\Actions\GitHub\GetGitHubRepositoryReadmeAction;
use App\Data\RepositoryData;
use Illuminate\Contracts\View\View;
use Livewire\Component;

final class ProjectDetail extends Component
{

    public string $name;

    private ?RepositoryData $initialProject = null;

    public function mount(string $name, ?RepositoryData $project = null): void
    {
        $this->name = $name;
        $this->initialProject = $project;
    }

    public function render(GetGitHubRepositoryByNameAction $getGitHubRepositoryByName, GetGitHubRepositoryReadmeAction $getGitHubRepositoryReadme): View
    {
        $repository = $this->initialProject ?? $getGitHubRepositoryByName($this->name);

        if (!$repository instanceof RepositoryData) {
            abort(404);
        }

        return view('livewire.guest.project-detail', [
            'readmeHtml' => $getGitHubRepositoryReadme($repository),
            'repository' => $repository,
        ]);
    }

}
