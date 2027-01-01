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
