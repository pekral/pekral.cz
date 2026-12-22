<?php

declare(strict_types = 1);

namespace App\Concerns;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

trait ArticleValidationRules
{

    /**
     * @return array<string, array<int, mixed>>
     */
    protected static function articleRules(?int $ignoreArticleId = null): array
    {
        return [
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('articles', 'slug')->ignore($ignoreArticleId)],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:500'],
            'markdown' => ['required', 'string', 'max:200000'],
            'published_date' => ['required', 'date_format:Y-m-d'],
            'published' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected static function articleImageRules(): array
    {
        return [
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg'])->max(5 * 1024)],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

}
