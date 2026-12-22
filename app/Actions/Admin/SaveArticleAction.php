<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\Data\ArticleInputData;
use App\ModelManagers\Blog\ArticleModelManager;
use App\Models\ArticleModel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Pekral\Arch\Action\ArchAction;
use Throwable;

final readonly class SaveArticleAction implements ArchAction
{

    public function __construct(private ArticleModelManager $articleModelManager) {}

    /**
     * @param array<string, mixed> $attributes
     */
    private function persist(?ArticleModel $article, array $attributes): ArticleModel
    {
        if (!$article instanceof ArticleModel) {
            return $this->articleModelManager->create($attributes);
        }

        $this->articleModelManager->update($article, $attributes);

        return $article;
    }

    /**
     * Creates the article when $article is null, otherwise updates it. A new image replaces the old one.
     *
     * @throws \Throwable
     */
    public function __invoke(?ArticleModel $article, ArticleInputData $input, ?UploadedFile $image = null, bool $removeImage = false): ArticleModel
    {
        $previousImagePath = $article?->image_path;
        $newImagePath = !$image instanceof UploadedFile ? null : $this->articleModelManager->storeImage($image);
        $imagePath = $newImagePath ?? ($removeImage ? null : $previousImagePath);
        $attributes = [
            'description' => $input->description,
            'image_path' => $imagePath,
            'markdown' => $input->markdown,
            'published' => $input->published,
            'published_date' => $input->publishedDate,
            'slug' => $input->slug,
            'title' => $input->title,
        ];

        try {
            $saved = DB::transaction(fn (): ArticleModel => $this->persist($article, $attributes));
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                $this->articleModelManager->deleteImage($newImagePath);
            }

            throw $exception;
        }

        if ($previousImagePath !== null && $previousImagePath !== $imagePath) {
            $this->articleModelManager->deleteImage($previousImagePath);
        }

        return $saved;
    }

}
