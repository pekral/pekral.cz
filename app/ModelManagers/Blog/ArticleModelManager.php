<?php

declare(strict_types = 1);

namespace App\ModelManagers\Blog;

use App\Models\ArticleModel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Pekral\Arch\ModelManager\Mysql\BaseModelManager;

/**
 * @extends \Pekral\Arch\ModelManager\Mysql\BaseModelManager<\App\Models\ArticleModel>
 */
final class ArticleModelManager extends BaseModelManager
{

    private const string IMAGE_DISK = 'local';

    private const string IMAGE_DIRECTORY = 'articles';

    public function storeImage(UploadedFile $image): string
    {
        return (string) $image->store(self::IMAGE_DIRECTORY, self::IMAGE_DISK);
    }

    public function deleteImage(string $path): void
    {
        Storage::disk(self::IMAGE_DISK)->delete($path);
    }

    protected function getModelClassName(): string
    {
        return ArticleModel::class;
    }

}
