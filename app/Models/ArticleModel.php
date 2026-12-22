<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string $description
 * @property string $markdown
 * @property \Carbon\CarbonImmutable $published_date
 * @property bool $published
 * @property string|null $image_path
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 */
#[UseFactory(factoryClass: ArticleFactory::class)]
final class ArticleModel extends Model
{

    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;

    /**
     * @var string
     */
    #[Override]
    protected $table = 'articles';

    /**
     * @var list<string>
     */
    #[Override]
    protected $fillable = [
        'slug',
        'title',
        'description',
        'markdown',
        'published_date',
        'published',
        'image_path',
    ];

    public function hasImage(): bool
    {
        return $this->image_path !== null;
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder<self> $query
     */
    #[Scope]
    protected function visibleOn(Builder $query, string $date): void
    {
        $query->where('published', operator: true)->where('published_date', '<=', $date);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
            'published' => 'boolean',
            'published_date' => 'immutable_date',
            'updated_at' => 'immutable_datetime',
        ];
    }

}
