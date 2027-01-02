<?php

declare(strict_types = 1);

namespace App\Http\Middleware;

use App\Repositories\BlogContentRepository;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class SetLocaleFromPath
{

    /**
     * @param \Closure(\Illuminate\Http\Request): \Symfony\Component\HttpFoundation\Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1) === 'cs' ? 'cs' : 'en';
        $request->setLocale($locale);
        app()->setLocale($locale);

        $route = $request->route();
        $name = Str::chopStart($route?->getName() ?? '', 'cs.');
        $urls = [];

        if (Route::has('cs.' . $name)) {
            $parameters = array_intersect_key($route?->parameters() ?? [], ['name' => true, 'slug' => true]);

            if ($name === 'blog.index' && $request->integer('page') > 1) {
                $parameters['page'] = $request->integer('page');
            }

            $urls['en'] = route($name, $parameters);

            if ($name !== 'blog.show' || app(BlogContentRepository::class)->hasCzechTranslation((string) $parameters['slug'])) {
                $urls['cs'] = route('cs.' . $name, $parameters);
            }
        }

        View::share('pagePrefix', $locale === 'cs' ? 'cs.' : '');
        View::share('pageUrls', $urls);

        return $next($request);
    }

}
