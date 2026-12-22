# Public website frontend (pekral.cz)

The public website is server-rendered. It uses Livewire 4 class components, Blade views, Alpine, and Tailwind CSS 4. Vue is used only in the admin (see the admin guideline).

## Structure

- A page is a Livewire class in `app/Livewire/Guest/` and a Blade view in `resources/views/livewire/guest/`. Do not add Volt single-file components.
- Every Livewire view has exactly one root element. A view that renders nothing in some state still keeps the root `<div>`.
- Shared pieces live in `resources/views/components/` (for example `x-article-row`, `x-section-heading`). Reuse them before writing new markup.
- Styles live in `resources/css/fe.css`. The colour tokens in its `@theme` block are the single source of the site palette; the admin copies the same tokens.

## Content and text

- Every user-visible string goes through `__()` with keys in `lang/en/*.php` and `lang/cs/*.php`. Add each new key to both locales.
- Blog articles are rows of the `articles` table, edited in the admin or through the admin MCP server. Never add Markdown files for new articles. The public site reads them only through `ArticleRepository` and the Blog Actions, and shows only published articles whose `published_date` is today or earlier.
- Article Markdown is rendered with raw HTML escaped and unsafe links dropped (`ArticleDataBuilder`). Do not loosen that.
- A cover image is a JPEG on the `local` disk, served by `BlogImageController` only for a published article.

## Testing

- Tests that render blog pages call `createBlogArticles()` from `tests/Pest.php` instead of relying on real content.
- Fake outbound HTTP (`Http::fake()`) in every test that renders a page with the GitHub sections.
