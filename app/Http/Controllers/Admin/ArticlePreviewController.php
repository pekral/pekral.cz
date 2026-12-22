<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Admin;

use App\DataBuilders\Blog\ArticleDataBuilder;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PreviewArticleRequest;
use Illuminate\Http\JsonResponse;

final class ArticlePreviewController extends Controller
{

    public function __invoke(PreviewArticleRequest $request, ArticleDataBuilder $articleDataBuilder): JsonResponse
    {
        return response()->json(['html' => $articleDataBuilder->renderMarkdown($request->markdown())]);
    }

}
