# pekral.cz

## Test coverage

Use PHP 8.5 CLI with matching phpize and php-config, a C compiler, autoconf, make, curl and tar.

```sh
composer coverage:install
composer test:coverage
composer test-redundancy-fast
```

Run the installer once after checkout and again after changing the PHP ABI or the pinned TurboCov revision.
Set `PHPIZE_BIN` and `PHP_CONFIG_BIN` to the matching executables if another PHP version is first on PATH.
This example uses Homebrew on Apple Silicon.

```sh
PHPIZE_BIN=/opt/homebrew/opt/php@8.5/bin/phpize PHP_CONFIG_BIN=/opt/homebrew/opt/php@8.5/bin/php-config composer coverage:install
```

The installer verifies the source archive and builds TurboCov 0.2.0 under `build/turbocov/`.
The private CLI configuration also reaches test-redundancy workers. The extension registers as
`pcov` for compatibility with the coverage tools. The launcher checks the engine and a recorded
line before each run. It leaves the global PHP and web server configuration alone.

## Language URLs and search checks

Existing URLs remain canonical in English and serve as x-default. Czech pages use the same path under `/cs`. Direct requests ignore cookies and browser language. The language switch links directly to the counterpart, preserving blog pagination. Legacy `/locale/{locale}` links redirect to the corresponding static page or home. An article needs an English `article.md` and a Czech `article.cs.md` for a language pair. Shared images keep their original URLs. Both languages have their own RSS feed and llms.txt.

After deployment, inspect both homepages, both consulting pages and a translated article in Search Console. Run a live URL test, compare the selected canonical with the page URL and check sitemap discovery and indexing coverage. Request indexing for changed pages that pass. Record the previous 28 days of impressions and clicks by URL, language prefix and query group (Petr Král / pekral, AI engineering consultant, zavádění AI do vývoje, AI code review). Each week compare the last seven complete days with the preceding seven, separating brand and non-brand queries. Record indexing errors alongside the figures.
