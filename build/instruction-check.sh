#!/bin/sh
set -eu

version=0.1.0
case "$(uname -s)-$(uname -m)" in
    Darwin-arm64) platform=macos-aarch64; digest=ee30d5a20943b410896d1c700a7681ba75d8ec871f70c6dc077263774d659ec9 ;;
    Darwin-x86_64) platform=macos-x86_64; digest=68d2ab5d2cd8568c5645aa3db78721e5e22b455477a412d07519b04f79f0440c ;;
    Linux-aarch64) platform=linux-aarch64; digest=a841e02b02f684983c15d8d9c849537b3872cb69f5c13407c62bcbb5f73912c5 ;;
    Linux-x86_64) platform=linux-x86_64; digest=e1b40ea26bccd175653e29789ddcf03f3786f98a8cb9ef0085534595ed8eb3fc ;;
    *) echo "AI Instruction Checker requires macOS or Linux on ARM64 or x86_64." >&2; exit 1 ;;
esac

asset=ai-instruction-checker-$version-$platform
binary=vendor/bin/$asset
file=$binary
if [ ! -f "$binary" ]; then
    mkdir -p vendor/bin
    tmp=$(mktemp "$binary.XXXXXX")
    trap 'rm -f "$tmp"' EXIT
    curl -q -fsSL --proto '=https' -o "$tmp" \
        "https://github.com/agentic-vibes/ai-instruction-checker/releases/download/$version/$asset"
    file=$tmp
fi

if command -v sha256sum >/dev/null 2>&1; then
    actual=$(sha256sum "$file")
else
    actual=$(shasum -a 256 "$file")
fi
[ "${actual%% *}" = "$digest" ] || { echo "SHA-256 mismatch for $binary" >&2; exit 1; }
if [ "$file" != "$binary" ]; then
    chmod +x "$file"
    mv "$file" "$binary"
fi
exec "$binary" check . --profile all --config instruction-checker.toml --fail-on warning --format github
