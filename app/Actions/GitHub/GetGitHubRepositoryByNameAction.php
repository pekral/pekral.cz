<?php

declare(strict_types = 1);

namespace App\Actions\GitHub;

use App\Data\RepositoryData;
use Pekral\Arch\Action\ArchAction;

// @phpstan-ignore arch.simpleLogicAction (reused by ProjectDetail, RepositorySocialImageController and the projects/{name} route)
final readonly class GetGitHubRepositoryByNameAction implements ArchAction
{

    public function __construct(private GetGitHubRepositoriesAction $getGitHubRepositories)
    {
    }

    public function __invoke(string $name): ?RepositoryData
    {
        return ($this->getGitHubRepositories)()->first(static fn (RepositoryData $repository): bool => $repository->name === $name);
    }

}
