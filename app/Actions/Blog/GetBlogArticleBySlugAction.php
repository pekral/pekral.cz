<?php

declare(strict_types = 1);

namespace App\Actions\Blog;

use App\Data\ArticleData;
use App\Repositories\BlogContentRepository;
use Pekral\Arch\Action\ArchAction;

// @phpstan-ignore arch.simpleLogicAction (reused by BlogPost and the blog/{slug} route)
final readonly class GetBlogArticleBySlugAction implements ArchAction
{

    public function __construct(private BlogContentRepository $blogContentRepository) {}

    public function __invoke(string $slug): ?ArticleData
    {
        return $this->blogContentRepository->getBySlug($slug);
    }

}
