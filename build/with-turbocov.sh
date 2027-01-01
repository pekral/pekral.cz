#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
module="$PWD/build/turbocov/turbocov.so"
if [[ ! -f "$module" ]]; then
    echo 'Missing TurboCov. Run composer coverage:install first.' >&2
    exit 1
fi

# PHP_BINARY workers inherit the same private configuration. Keep all other PHP modules.
ini=$(mktemp "${TMPDIR:-/tmp}/pekral-coverage.XXXXXXXX")
trap 'rm -f "$ini"' EXIT
php -r '
    if (PHP_MAJOR_VERSION !== 8 || PHP_MINOR_VERSION !== 5) {
        fwrite(STDERR, "PHP 8.5 is required.\n");
        exit(1);
    }
    $files = [php_ini_loaded_file(), ...preg_split("/,\\s*/", trim(php_ini_scanned_files() ?: ""))];
    foreach (array_filter($files) as $file) {
        $contents = file_get_contents($file);
        if ($contents === false) {
            exit(1);
        }
        echo preg_replace("~^\\h*(?:zend_)?extension\\h*=.*(?:pcov|xdebug|turbocov).*\$~mi", "", $contents), PHP_EOL;
    }
' > "$ini"
printf '\n[PHP]\nextension="%s"\nopcache.enable_cli=0\npcov.enabled=1\npcov.directory=.\npcov.exclude="~vendor~"\n' "$module" >> "$ini"
export PHPRC="$ini" PHP_INI_SCAN_DIR=/dev/null HERD_PHP_85_INI_SCAN_DIR=/dev/null XDEBUG_MODE=off
php build/verify-turbocov.php
php "$@"
