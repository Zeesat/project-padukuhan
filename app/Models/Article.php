<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles';

    protected $primaryKey = 'id_article';

    protected $fillable = [
        'user_id',
        'title',
        'artikel_seo',
        'author',
        'content',
        'date_published',
        'jumlah_dibaca',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'date_published' => 'datetime',
            'jumlah_dibaca' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected static function booted(): void
    {
        static::creating(function (Article $article): void {
            if (blank($article->artikel_seo)) {
                $article->artikel_seo = static::generateUniqueSlug($article->title);
            }
        });

        static::updating(function (Article $article): void {
            if ($article->isDirty('title') && ! $article->isDirty('artikel_seo')) {
                $article->artikel_seo = static::generateUniqueSlug($article->title, $article->id_article);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'artikel-'.Str::lower(Str::random(6));
        }

        $slug = $baseSlug;
        $suffix = 2;

        while (static::query()
            ->where('artikel_seo', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id_article', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
