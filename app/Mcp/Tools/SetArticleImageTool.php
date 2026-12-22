<?php

declare(strict_types = 1);

namespace App\Mcp\Tools;

use App\Actions\Admin\SaveArticleAction;
use App\Concerns\ArticleValidationRules;
use App\Data\ArticleInputData;
use App\Repositories\Blog\ArticleRepository;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;

#[Description(value: 'Set or remove the cover image of a blog article. Send the image as base64 (JPEG only, at most 5 MB), or remove=true to delete it.')]
final class SetArticleImageTool extends ArticleTool
{

    use ArticleValidationRules;

    private const int MAX_BASE64_LENGTH = 7_000_000;

    public function handle(Request $request, ArticleRepository $articleRepository, SaveArticleAction $saveArticle): Response
    {
        $this->authorizedUser($request);
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'image_base64' => ['required_without:remove', 'nullable', 'string', 'max:' . self::MAX_BASE64_LENGTH],
            'remove' => ['sometimes', 'boolean'],
        ]);
        $article = $articleRepository->findOneByParams(['id' => $validated['id']]);

        if (!$article instanceof Model) {
            return Response::error('Article not found.');
        }

        $base64 = $validated['image_base64'] ?? null;
        $image = is_string($base64) ? $this->decodeImage($base64) : null;

        if (is_string($base64) && !$image instanceof UploadedFile) {
            return Response::error('The image is not valid base64.');
        }

        validator(['image' => $image], self::articleImageRules())->validate();

        $input = ArticleInputData::from([
            'description' => $article->description,
            'markdown' => $article->markdown,
            'published' => $article->published,
            'published_date' => $article->published_date->toDateString(),
            'slug' => $article->slug,
            'title' => $article->title,
        ]);
        $saved = $saveArticle($article, $input, $image, removeImage: !$image instanceof UploadedFile && (bool) ($validated['remove'] ?? false));

        return Response::json($this->presentArticle($saved, withMarkdown: false));
    }

    /**
     * @return array<string, \Illuminate\JsonSchema\Types\Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->description('Id of the article.')->required(),
            'image_base64' => $schema->string()->description('Image bytes encoded as base64, without a data: prefix.'),
            'remove' => $schema->boolean()->description('true removes the current image.'),
        ];
    }

    private function decodeImage(string $base64): ?UploadedFile
    {
        $contents = base64_decode($base64, strict: true);

        if ($contents === false || $contents === '') {
            return null;
        }

        $path = tempnam(sys_get_temp_dir(), 'mcp-image-');
        assert(is_string($path));
        file_put_contents($path, $contents);

        return new UploadedFile($path, 'image', test: true);
    }

}
