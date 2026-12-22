<?php

declare(strict_types = 1);

namespace App\Actions\Admin;

use App\ModelManagers\Blog\ArticleModelManager;
use App\Models\ArticleModel;
use Pekral\Arch\Action\ArchAction;

final readonly class DeleteArticleAction implements ArchAction
{

    public function __construct(private ArticleModelManager $articleModelManager) {}

    public function __invoke(ArticleModel $article): void
    {
        $imagePath = $article->image_path;

        $this->articleModelManager->delete($article);

        if ($imagePath !== null) {
            $this->articleModelManager->deleteImage($imagePath);
        }
    }

}
