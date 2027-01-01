#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
revision=9c55c459f7808aaa935b3f3057f3265de9a63bdf
checksum=38f5edbf099fe8071cf7f72c496e0d3709721b04ebe4aa48d9a4e8f3369eb580
phpize_bin=${PHPIZE_BIN:-phpize}
config_bin=${PHP_CONFIG_BIN:-php-config}

if [[ "$(php -r 'echo PHP_MAJOR_VERSION, ".", PHP_MINOR_VERSION;')" != 8.5 || "$("$config_bin" --version)" != 8.5.* ]]; then
    echo 'Use PHP 8.5 with matching phpize and php-config (PHPIZE_BIN and PHP_CONFIG_BIN).' >&2
    exit 1
fi

mkdir -p build/turbocov
dir=$(mktemp -d "$PWD/build/turbocov/install.XXXXXXXX")
trap 'rm -rf "$dir"' EXIT
curl -fsSL --proto '=https' --tlsv1.2 "https://codeload.github.com/shipmonk-rnd/turbocov/tar.gz/$revision" -o "$dir/source.tar.gz"
if [[ "$(php -r 'echo hash_file("sha256", $argv[1]);' "$dir/source.tar.gz")" != "$checksum" ]]; then
    echo 'TurboCov source checksum mismatch.' >&2
    exit 1
fi

tar -xzf "$dir/source.tar.gz" --strip-components=1 -C "$dir"
(
    cd "$dir"
    "$phpize_bin"
    ./configure --enable-turbocov --enable-turbocov-impersonate-pcov --with-php-config="$(command -v "$config_bin")"
    make -j4
)

php -n -d "extension=$dir/modules/turbocov.so" -d pcov.directory=. build/verify-turbocov.php
mv "$dir/modules/turbocov.so" build/turbocov/turbocov.so
