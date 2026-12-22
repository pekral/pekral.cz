<?php

declare(strict_types = 1);

namespace App\Http\Requests\Admin;

use App\Concerns\ArticleValidationRules;
use Illuminate\Foundation\Http\FormRequest;

final class PreviewArticleRequest extends FormRequest
{

    use ArticleValidationRules;

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return self::articleMarkdownRules();
    }

    public function markdown(): string
    {
        return $this->string('markdown')->toString();
    }

}
