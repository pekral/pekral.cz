<?php

declare(strict_types = 1);

namespace App\Actions\GitHub;

use App\Data\RepositoryData;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Pekral\Arch\Action\ArchAction;

final readonly class GetGitHubRepositoriesAction implements ArchAction
{

    private const int CACHE_TTL_SECONDS = 3_600 * 4;

    private const string FAILURE_CACHE_KEY = 'github_repositories_failed';

    private const int FAILURE_TTL_SECONDS = 600;

    private const string COMPOSER_FAILURE_CACHE_KEY = 'github_composer_json_failed';

    private const string REPOSITORIES_URL = 'https://api.github.com/users/pekral/repos';

    private const string COMPOSER_JSON_URL = 'https://raw.githubusercontent.com/pekral/%s/%s/composer.json';

    private const int REPOSITORIES_PER_PAGE = 50;

    private const int MAX_TOPICS = 3;

    /**
     * @return \Illuminate\Support\Collection<int, \App\Data\RepositoryData>|null
     */
    private function fetchRepositories(): ?Collection
    {
        $request = Http::timeout(10)->withoutRedirecting();
        $token = Config::get('services.github.public_token');

        if (is_string($token) && filled($token)) {
            $request->withToken($token);
        }

        try {
            $response = $request->get(self::REPOSITORIES_URL, [
                'per_page' => self::REPOSITORIES_PER_PAGE,
                'sort' => 'updated',
                'type' => 'owner',
            ]);
        } catch (ConnectionException) {
            return null;
        }

        $repositories = $response->successful() ? $response->json() : null;

        if (!is_array($repositories)) {
            return null;
        }

        $projects = [];

        foreach ($repositories as $repository) {
            $project = $this->toRepositoryData($repository);

            if ($project instanceof RepositoryData) {
                $projects[] = $project;
            }
        }

        return collect($projects)
            ->sortByDesc(static fn (RepositoryData $repository): int => $repository->stars)
            ->values();
    }

    private function toRepositoryData(mixed $repository): ?RepositoryData
    {
        if (!is_array($repository) || !is_int($repository['id'] ?? null)) {
            return null;
        }

        $name = $this->stringValue($repository, 'name');

        if ($this->isSkipped($repository, $name)) {
            return null;
        }

        $composerJson = $this->composerJson($name, $repository['id']);
        $description = $this->stringValue($repository, 'description');
        $composerDescription = $this->stringValue($composerJson, 'description');

        if (blank($description) && blank($composerDescription)) {
            return null;
        }

        return new RepositoryData(
            id: $repository['id'],
            name: $name,
            description: $description,
            url: $this->stringValue($repository, 'html_url'),
            language: $this->stringValue($repository, 'language', 'Other'),
            composerName: $this->stringValue($composerJson, 'name'),
            composerDescription: $composerDescription,
            phpVersion: $this->extractPhpVersion($composerJson),
            stars: $this->stars($repository),
            topics: $this->extractTopics($repository),
        );
    }

    /**
     * @param array<mixed> $repository
     */
    private function isSkipped(array $repository, string $name): bool
    {
        return ($repository['private'] ?? null) !== false
            || ($repository['visibility'] ?? 'public') !== 'public'
            || blank($name)
            || ($repository['fork'] ?? false) === true
            || $this->isExcluded($name);
    }

    /**
     * @param array<mixed> $values
     */
    private function stringValue(array $values, string $key, string $default = ''): string
    {
        $value = $values[$key] ?? null;

        return is_string($value) ? $value : $default;
    }

    /**
     * @param array<mixed> $repository
     */
    private function stars(array $repository): int
    {
        $stars = $repository['stargazers_count'] ?? null;

        return is_int($stars) ? $stars : 0;
    }

    private function isExcluded(string $name): bool
    {
        return in_array($name, Config::array('projects.excluded_repositories', []), strict: true);
    }

    /**
     * @return array<mixed>
     */
    private function composerJson(string $name, int $id): array
    {
        $key = 'github_composer_pekral_' . $name . '_' . $id;
        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        if (Cache::has(self::COMPOSER_FAILURE_CACHE_KEY)) {
            return [];
        }

        $composer = $this->fetchComposerJson($name);

        if ($composer === null) {
            return [];
        }

        Cache::put($key, $composer, self::CACHE_TTL_SECONDS);

        return $composer;
    }

    /**
     * @return array<mixed>|null
     */
    private function fetchComposerJson(string $name): ?array
    {
        foreach (['main', 'master'] as $branch) {
            try {
                $response = Http::timeout(5)->get(sprintf(self::COMPOSER_JSON_URL, $name, $branch));
            } catch (ConnectionException) {
                Cache::put(self::COMPOSER_FAILURE_CACHE_KEY, value: true, ttl: self::FAILURE_TTL_SECONDS);

                return null;
            }

            if ($response->successful()) {
                $json = $response->json();

                return is_array($json) ? $json : [];
            }
        }

        return [];
    }

    /**
     * @param array<mixed> $composerJson
     */
    private function extractPhpVersion(array $composerJson): string
    {
        $constraint = is_array($composerJson['require'] ?? null) ? $composerJson['require']['php'] ?? null : null;

        if (is_string($constraint) && preg_match('/(\d+\.\d+)/', $constraint, $matches) === 1) {
            return $matches[1];
        }

        return '';
    }

    /**
     * @param array<mixed> $repository
     * @return list<string>
     */
    private function extractTopics(array $repository): array
    {
        $topics = is_array($repository['topics'] ?? null) ? $repository['topics'] : [];

        return array_slice(array_values(array_filter($topics, is_string(...))), 0, self::MAX_TOPICS);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Data\RepositoryData>
     */
    public function __invoke(): Collection
    {
        /** @var list<\App\Data\RepositoryData> $empty */
        $empty = [];

        if (Cache::has(self::FAILURE_CACHE_KEY)) {
            return collect($empty);
        }

        $repositories = $this->fetchRepositories();

        if (!$repositories instanceof Collection) {
            Cache::put(self::FAILURE_CACHE_KEY, value: true, ttl: self::FAILURE_TTL_SECONDS);

            return collect($empty);
        }

        return $repositories;
    }

}
