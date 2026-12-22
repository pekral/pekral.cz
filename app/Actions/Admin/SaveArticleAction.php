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
     * Creates the article when $article is null, otherwise updates it. A new image replaces the old one.
     *
     * @throws \Throwable
     */
    public function __invoke(?ArticleModel $article, ArticleInputData $input, ?UploadedFile $image = null, bool $removeImage = false): ArticleModel
    {
        $previousImagePath = $article?->image_path;
        $newImagePath = $image === null ? null : $this->articleModelManager->storeImage($image);
        $imagePath = $newImagePath ?? ($removeImage ? null : $previousImagePath);
        $attributes = [
            'slug' => $input->slug,
            'title' => $input->title,
            'description' => $input->description,
            'markdown' => $input->markdown,
            'published_date' => $input->published_date,
            'published' => $input->published,
            'image_path' => $imagePath,
        ];

        try {
            $saved = DB::transaction(function () use ($article, $attributes): ArticleModel {
                if ($article === null) {
                    return $this->articleModelManager->create($attributes);
                }

                $this->articleModelManager->update($article, $attributes);

                return $article;
            });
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
