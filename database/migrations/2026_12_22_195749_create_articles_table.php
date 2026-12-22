<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 120);
            $table->string('title', 200);
            $table->string('description', 500);
            $table->mediumText('markdown');
            $table->date('published_date');
            $table->boolean('published')->default(false);
            $table->string('image_path', 255)->nullable();
            $table->datetimes();
        });

        Schema::table('articles', function (Blueprint $table): void {
            $table->unique('slug', 'articles_slug_unique');
            $table->index(['published', 'published_date'], 'articles_listing');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
