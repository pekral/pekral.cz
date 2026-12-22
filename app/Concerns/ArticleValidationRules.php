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
            'description' => ['required', 'string', 'max:500'],
            ...self::articleMarkdownRules(),
            'published' => ['required', 'boolean'],
            'published_date' => ['required', 'date_format:Y-m-d'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('articles', 'slug')->ignore($ignoreArticleId)],
            'title' => ['required', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected static function articleMarkdownRules(): array
    {
        return ['markdown' => ['required', 'string', 'max:200000']];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected static function articleImageRules(): array
    {
        return [
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg'])->max(5_120)],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

}
