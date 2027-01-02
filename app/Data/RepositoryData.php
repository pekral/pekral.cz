<?php

declare(strict_types = 1);

namespace App\Data;

use function is_string;

final readonly class RepositoryData
{

    /**
     * @param list<string> $topics
     */
    public function __construct(
        public int $id,
        public string $name,
        public string $description,
        public string $url,
        public string $language,
        public string $composerName,
        public string $composerDescription,
        public string $phpVersion,
        public int $stars,
        public array $topics,
    ) {}

    public function summary(): string
    {
        return filled($this->description) ? $this->description : $this->composerDescription;
    }

    public function localizedSummary(): string
    {
        if (app()->isLocale('cs')) {
            $summary = __('guest.projects.section_items')[$this->name] ?? null;

            if (is_string($summary)) {
                return $summary;
            }
        }

        return $this->summary();
    }

    public function hasDistinctComposerDescription(): bool
    {
        return filled($this->composerDescription) && $this->composerDescription !== $this->description;
    }

}
