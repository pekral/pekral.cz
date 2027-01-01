<?php

use App\Actions\Blog\GetAllBlogArticlesAction;
use App\Actions\Blog\GetBlogArticleBySlugAction;
use App\Actions\GitHub\GetGitHubRepositoriesAction;
use App\Actions\GitHub\GetGitHubRepositoryByNameAction;
use App\Data\RepositoryData;
use App\Http\Controllers\BlogImageController;
use App\Http\Controllers\CompanyFaviconController;
use App\Http\Controllers\RepositorySocialImageController;
use App\Http\Middleware\SetLocaleFromSession;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\View;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/locale/{locale}', function (string $locale) {
    $supported = config('app.supported_locales', ['en', 'cs']);
    if (!in_array($locale, $supported, true)) {
        abort(400, 'Unsupported locale');
    }
    session()->put('locale', $locale);

    return redirect()->back();
})->name('locale.switch')->whereIn('locale', ['en', 'cs']);

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/skills', function () {
    return view('skills');
})->name('skills');

Route::get('/projects', function () {
    return view('projects');
})->name('projects');

Route::get('/projects/{name}', function (string $name, GetGitHubRepositoryByNameAction $getGitHubRepositoryByName) {
    $project = $getGitHubRepositoryByName($name);
    if ($project === null) {
        abort(404);
    }
    View::share('project', $project);

    return view('projects.show', ['name' => $name]);
})->name('projects.show')->where('name', '[A-Za-z0-9._-]+');
Route::get('/projects/{name}/social-image', [RepositorySocialImageController::class, 'show'])
    ->name('projects.social-image')
    ->where('name', '[A-Za-z0-9._-]+')
    ->middleware('throttle:60,1')
    ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, SetLocaleFromSession::class, PreventRequestForgery::class]);
Route::get('/company-icon/{host}', [CompanyFaviconController::class, 'show'])
    ->name('company.icon')
    ->where('host', '[a-z0-9.-]+')
    ->middleware('throttle:60,1')
    ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, SetLocaleFromSession::class, PreventRequestForgery::class]);

Route::view('privacy-policy', 'gdpr-en')->name('privacy-policy');

Route::get('/blog', fn () => view('blog'))->name('blog.index');
Route::get('/blog/{slug}', function (string $slug, GetBlogArticleBySlugAction $getArticle) {
    $article = $getArticle($slug);
    if ($article === null) {
        abort(404);
    }
    View::share('article', $article);

    return view('blog.show', ['slug' => $slug]);
})->name('blog.show');
Route::get('/blog/{slug}/image', [BlogImageController::class, 'show'])->name('blog.image');

Route::get('robots.txt', function () {
    $sitemapUrl = url('/sitemap.xml');

    $robots = strtr(<<<'ROBOTS'
        # robots.txt for pekral.cz

        User-agent: *
        Allow: /
        Disallow: /dashboard
        Disallow: /settings
        Disallow: /livewire
        Disallow: /verify-email

        # Sitemap location
        Sitemap: :sitemapUrl
        ROBOTS, [
            ':sitemapUrl' => $sitemapUrl,
        ]);

    return response($robots, 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
        'X-Robots-Tag' => 'noindex',
    ]);
})->name('robots');

Route::get('sitemap.xml', function () {
    $supportedLocales = config('app.supported_locales', ['en', 'cs']);
    $defaultLocale = config('app.locale', 'en');

    $pages = [
        ['path' => '/', 'priority' => '1.0', 'changefreq' => 'monthly'],
        ['path' => '/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ['path' => '/skills', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ['path' => '/projects', 'priority' => '0.9', 'changefreq' => 'weekly'],
        ['path' => '/blog', 'priority' => '0.9', 'changefreq' => 'weekly'],
        ['path' => '/privacy-policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
    ];

    $staticUrls = collect($pages)->map(function (array $page) use ($supportedLocales, $defaultLocale): array {
        $viewFile = match ($page['path']) {
            '/' => resource_path('views/welcome.blade.php'),
            '/about' => resource_path('views/about.blade.php'),
            '/skills' => resource_path('views/skills.blade.php'),
            '/projects' => resource_path('views/projects.blade.php'),
            '/blog' => resource_path('views/blog.blade.php'),
            '/privacy-policy' => resource_path('views/gdpr-en.blade.php'),
            default => null,
        };

        $lastmod = $viewFile && file_exists($viewFile)
            ? date('Y-m-d', filemtime($viewFile))
            : now()->format('Y-m-d');

        $loc = url($page['path']);

        return [
            'loc' => $loc,
            'lastmod' => $lastmod,
            'changefreq' => $page['changefreq'],
            'priority' => $page['priority'],
            'alternates' => $supportedLocales,
            'default_locale' => $defaultLocale,
        ];
    });

    $getAllBlogArticles = app(GetAllBlogArticlesAction::class);
    $blogArticleUrls = $getAllBlogArticles()->map(fn ($article): array => [
        'loc' => url('/blog/' . $article->slug),
        'lastmod' => $article->date->format('Y-m-d'),
        'changefreq' => 'monthly',
        'priority' => '0.8',
        'alternates' => $supportedLocales,
        'default_locale' => $defaultLocale,
    ])->all();

    $projectUrls = app(GetGitHubRepositoriesAction::class)()->map(static fn (RepositoryData $repository): array => [
        'loc' => url('/projects/' . $repository->name),
        'lastmod' => now(config('app.timezone'))->format('Y-m-d'),
        'changefreq' => 'weekly',
        'priority' => '0.7',
        'alternates' => $supportedLocales,
        'default_locale' => $defaultLocale,
    ])->all();

    $urls = array_merge($staticUrls->all(), $blogArticleUrls, $projectUrls);

    $urlEntries = collect($urls)->map(function (array $url): string {
        $loc = $url['loc'];
        $locEscaped = e($loc);
        $defaultLocale = $url['default_locale'] ?? 'en';
        $alternates = $url['alternates'] ?? [];

        $alternateLinks = [];
        foreach ($alternates as $locale) {
            $alternateLinks[] = '<xhtml:link rel="alternate" hreflang="' . $locale . '" href="' . $locEscaped . '" />';
        }
        $alternateLinks[] = '<xhtml:link rel="alternate" hreflang="x-default" href="' . $locEscaped . '" />';

        $alternatesXml = $alternateLinks !== []
            ? "\n                " . implode("\n                ", $alternateLinks) . "\n            "
            : '';

        return strtr(<<<'XML'
            <url>
                <loc>:loc</loc>
                <lastmod>:lastmod</lastmod>
                <changefreq>:changefreq</changefreq>
                <priority>:priority</priority>:alternatesXml
            </url>
        XML, [
            ':loc' => $loc,
            ':lastmod' => $url['lastmod'],
            ':changefreq' => $url['changefreq'],
            ':priority' => $url['priority'],
            ':alternatesXml' => $alternatesXml,
        ]);
    })->implode("\n");

    $xml = strtr(<<<'XML'
        <?xml version="1.0" encoding="UTF-8"?>
        <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
        :urlEntries
        </urlset>
        XML, [
            ':urlEntries' => $urlEntries,
        ]);

    return response($xml, 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
        'X-Robots-Tag' => 'noindex',
    ]);
})->name('sitemap');

Route::get('feed.xml', function (GetAllBlogArticlesAction $getAllBlogArticles) {
    $articles = $getAllBlogArticles();
    $siteName = __('head.meta.site_name');
    $blogUrl = url('/blog');
    $feedUrl = url('/feed.xml');
    $feedDescription = e(__('head.description.blog.index'));
    $lastBuildDate = ($articles->first()?->date ?? now(config('app.timezone')))->toRfc2822String();

    $items = $articles->map(static function ($article): string {
        $articleUrl = url('/blog/' . $article->slug);
        $title = e($article->title);
        $description = e($article->description);
        $pubDate = $article->date->toRfc2822String();
        $enclosure = $article->imageVersion !== null
            ? sprintf('<enclosure url="%s" type="image/jpeg" length="0" />', e(route('blog.image', ['slug' => $article->slug, 'v' => $article->imageVersion])))
            : '';

        return strtr(<<<'XML'
                <item>
                    <title>:title</title>
                    <link>:articleUrl</link>
                    <guid isPermaLink="true">:articleUrl</guid>
                    <pubDate>:pubDate</pubDate>
                    <description>:description</description>
                    :enclosure
                </item>
            XML, [
                ':title' => $title,
                ':articleUrl' => $articleUrl,
                ':pubDate' => $pubDate,
                ':description' => $description,
                ':enclosure' => $enclosure,
            ]);
    })->implode("\n");

    $xml = strtr(<<<'XML'
        <?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
            <channel>
                <title>:siteName - Blog</title>
                <link>:blogUrl</link>
                <atom:link href=":feedUrl" rel="self" type="application/rss+xml" />
                <description>:feedDescription</description>
                <language>:language</language>
                <lastBuildDate>:lastBuildDate</lastBuildDate>
        :items
            </channel>
        </rss>
        XML, [
            ':siteName' => $siteName,
            ':blogUrl' => $blogUrl,
            ':feedUrl' => $feedUrl,
            ':feedDescription' => $feedDescription,
            ':language' => app()->getLocale(),
            ':lastBuildDate' => $lastBuildDate,
            ':items' => $items,
        ]);

    return response($xml, 200, [
        'Content-Type' => 'application/rss+xml; charset=UTF-8',
        'X-Robots-Tag' => 'noindex',
    ]);
})->name('feed');

Route::get('llms.txt', function (GetAllBlogArticlesAction $getAllBlogArticles, GetGitHubRepositoriesAction $getGitHubRepositories) {
    $pages = collect([
        ['/', 'head.title.home', 'head.description.home'],
        ['/about', 'head.title.about', 'head.description.about'],
        ['/skills', 'head.title.skills', 'head.description.skills'],
        ['/projects', 'head.title.projects', 'head.description.projects'],
        ['/blog', 'head.title.blog.index', 'head.description.blog.index'],
    ])->map(static fn (array $page): string => sprintf('- [%s](%s): %s', __($page[1]), url($page[0]), __($page[2])))->implode("\n");

    $articles = $getAllBlogArticles()
        ->map(static fn ($article): string => sprintf('- [%s](%s): %s', $article->title, url('/blog/' . $article->slug), $article->description))
        ->implode("\n");

    $projects = $getGitHubRepositories()
        ->map(static fn (RepositoryData $repository): string => sprintf('- [%s](%s): %s', $repository->name, url('/projects/' . $repository->name), $repository->localizedSummary()))
        ->implode("\n");

    $github = config('social.github');
    $linkedin = config('social.linkedin');
    $description = __('head.description.home');
    $sitemapUrl = url('/sitemap.xml');
    $feedUrl = url('/feed.xml');

    $text = strtr(<<<'MARKDOWN'
        # Petr Král - pekral.cz

        > :description

        ## :pagesLabel

        :pages

        ## :articlesLabel

        :articles

        ## :projectsLabel

        :projects
        - [:profileLabel](:github)
        - [LinkedIn](:linkedin)

        ## :resourcesLabel

        - :sitemapLabel: :sitemapUrl
        - :feedLabel: :feedUrl
        MARKDOWN, [
            ':description' => $description,
            ':pagesLabel' => __('guest.llms.pages'),
            ':articlesLabel' => __('guest.llms.articles'),
            ':projectsLabel' => __('guest.llms.projects'),
            ':profileLabel' => __('guest.llms.profile'),
            ':resourcesLabel' => __('guest.llms.resources'),
            ':sitemapLabel' => __('guest.llms.sitemap'),
            ':feedLabel' => __('guest.blog.feed'),
            ':pages' => $pages,
            ':articles' => $articles,
            ':projects' => $projects,
            ':github' => $github,
            ':linkedin' => $linkedin,
            ':sitemapUrl' => $sitemapUrl,
            ':feedUrl' => $feedUrl,
        ]);

    return response($text, 200, [
        'Content-Type' => 'text/markdown; charset=UTF-8',
        'X-Robots-Tag' => 'noindex',
    ]);
})->name('llms');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function (): void {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';

// Runs inside the "web" group so the 404 page is rendered in the visitor's locale.
Route::fallback(fn () => response()->view('errors.404', [], 404));
