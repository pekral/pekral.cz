<?php

use Carbon\CarbonImmutable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Yaml\Yaml;

return new class extends Migration
{
    public function up(): void
    {
        $importPath = config('blog.import_path');

        if (!is_string($importPath) || $importPath === '' || !is_dir($importPath)) {
            return;
        }

        $now = CarbonImmutable::now(config('app.timezone'));

        foreach (glob($importPath . '/*/article.md') ?: [] as $articleFile) {
            $directory = dirname($articleFile);
            $slug = basename($directory);

            if (DB::table('articles')->where('slug', $slug)->exists()) {
                continue;
            }

            $raw = (string) file_get_contents($articleFile);
            preg_match('/^---\R(.*?)\R---\R/s', $raw, $frontMatterMatch);
            $frontMatter = Yaml::parse($frontMatterMatch[1] ?? '') ?? [];
            $body = ltrim(substr($raw, strlen($frontMatterMatch[0] ?? '')));
            preg_match('/^#\s+(.+)\R/', $body, $titleMatch);
            $markdown = ltrim(substr($body, strlen($titleMatch[0] ?? '')));

            $imagePath = null;

            if (is_readable($directory . '/photo.jpg')) {
                $imagePath = 'articles/' . $slug . '.jpg';
                Storage::disk('local')->put($imagePath, (string) file_get_contents($directory . '/photo.jpg'));
            }

            $date = $frontMatter['date'] ?? $now->toDateString();

            DB::table('articles')->insert([
                'slug' => $slug,
                'title' => trim($titleMatch[1] ?? $slug),
                'description' => (string) ($frontMatter['description'] ?? ''),
                'markdown' => $markdown,
                'published_date' => is_int($date) ? CarbonImmutable::createFromTimestampUTC($date)->toDateString() : (string) $date,
                'published' => true,
                'image_path' => $imagePath,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
    }
};
