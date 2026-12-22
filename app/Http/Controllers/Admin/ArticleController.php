<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\DeleteArticleAction;
use App\Actions\Admin\SaveArticleAction;
use App\Data\Admin\ArticleFormData;
use App\Data\Admin\ArticleListItemData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\ArticleModel;
use App\Repositories\Blog\ArticleRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ArticleController extends Controller
{

    public function index(ArticleRepository $articleRepository): Response
    {
        return Inertia::render('Articles/Index', [
            'articles' => $articleRepository->getAllNewestFirst()
                ->map(static fn (ArticleModel $article): ArticleListItemData => ArticleListItemData::fromModel($article)),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Articles/Edit', ['article' => null]);
    }

    public function store(ArticleRequest $request, SaveArticleAction $saveArticle): RedirectResponse
    {
        $article = $saveArticle(null, $request->toArticleInput(), $request->uploadedImage());

        return redirect()->route('admin.articles.edit', $article)->with('status', 'article-created');
    }

    public function edit(ArticleModel $article): Response
    {
        return Inertia::render('Articles/Edit', ['article' => ArticleFormData::fromModel($article)]);
    }

    public function update(ArticleRequest $request, ArticleModel $article, SaveArticleAction $saveArticle): RedirectResponse
    {
        $saveArticle($article, $request->toArticleInput(), $request->uploadedImage(), $request->shouldRemoveImage());

        return redirect()->route('admin.articles.edit', $article)->with('status', 'article-saved');
    }

    public function destroy(ArticleModel $article, DeleteArticleAction $deleteArticle): RedirectResponse
    {
        $deleteArticle($article);

        return redirect()->route('admin.articles.index')->with('status', 'article-deleted');
    }

    public function image(ArticleModel $article): StreamedResponse
    {
        if ($article->image_path === null || !Storage::disk('local')->exists($article->image_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($article->image_path, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

}
