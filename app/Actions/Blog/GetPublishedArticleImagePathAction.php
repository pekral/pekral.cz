<?php

declare(strict_types = 1);

namespace App\Actions\Blog;

use App\Repositories\Blog\ArticleRepository;
use Illuminate\Support\Facades\Storage;
use Pekral\Arch\Action\ArchAction;

final readonly class GetPublishedArticleImagePathAction implements ArchAction
{

    public function __construct(private ArticleRepository $articleRepository) {}

    public function __invoke(string $slug): ?string
    {
        $imagePath = $this->articleRepository->findPublishedBySlug($slug)?->image_path;

        if ($imagePath === null || !Storage::disk('local')->exists($imagePath)) {
            return null;
        }

        return $imagePath;
    }

}
