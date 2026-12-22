<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

use App\Actions\Blog\GetPublishedArticleImagePathAction;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class BlogImageController extends Controller
{

    public function show(GetPublishedArticleImagePathAction $getPublishedArticleImagePath, string $slug): StreamedResponse
    {
        $imagePath = $getPublishedArticleImagePath($slug);

        if ($imagePath === null) {
            abort(404);
        }

        return Storage::disk('local')->response($imagePath, headers: [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

}
