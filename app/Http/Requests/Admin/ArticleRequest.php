<?php

declare(strict_types = 1);

namespace App\Http\Requests\Admin;

use App\Concerns\ArticleValidationRules;
use App\Data\ArticleInputData;
use App\Models\ArticleModel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

final class ArticleRequest extends FormRequest
{

    use ArticleValidationRules;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $article = $this->route('article');

        return [
            ...self::articleRules($article instanceof ArticleModel ? $article->id : null),
            ...self::articleImageRules(),
        ];
    }

    public function toArticleInput(): ArticleInputData
    {
        return ArticleInputData::from([
            ...$this->safe()->only(['slug', 'title', 'description', 'markdown', 'published_date']),
            'published' => $this->boolean('published'),
        ]);
    }

    public function uploadedImage(): ?UploadedFile
    {
        $image = $this->file('image');

        return $image instanceof UploadedFile ? $image : null;
    }

    public function shouldRemoveImage(): bool
    {
        return $this->boolean('remove_image');
    }

}
