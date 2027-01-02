<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

use App\Actions\GitHub\GetGitHubRepositoryByNameAction;
use App\Actions\GitHub\GetRepositorySocialImagePathAction;
use App\Data\RepositoryData;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class RepositorySocialImageController extends Controller
{

    private const string FALLBACK_URL = 'https://opengraph.githubassets.com/pekral/pekral/%s';

    public function show(
        GetGitHubRepositoryByNameAction $getGitHubRepositoryByName,
        GetRepositorySocialImagePathAction $getRepositorySocialImagePath,
        string $name,
    ): BinaryFileResponse|RedirectResponse {
        $repository = $getGitHubRepositoryByName($name);

        if (!$repository instanceof RepositoryData) {
            abort(404);
        }

        $path = $getRepositorySocialImagePath($repository);

        if ($path === null) {
            return redirect()->away(sprintf(self::FALLBACK_URL, $name));
        }

        return new BinaryFileResponse($path, headers: [
            'Cache-Control' => 'private, no-store',
            'Content-Type' => 'image/webp',
        ], public: false);
    }

}
