<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'user_id',
        'nama_kegiatan',
        'slug',
        'deskripsi',
        'lokasi',
        'penyelenggara',
        'foto',
        'anggaran',
        'is_budget_public',
        'jenis_kegiatan',
        'tanggal_kegiatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'anggaran' => 'integer',
            'is_budget_public' => 'boolean',
            'tanggal_kegiatan' => 'date',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isUpcoming(): bool
    {
        if ($this->tanggal_kegiatan === null) {
            return true;
        }

        return $this->tanggal_kegiatan->endOfDay()->greaterThanOrEqualTo(now('Asia/Jakarta')->startOfDay());
    }

    protected static function booted(): void
    {
        static::creating(function (Kegiatan $kegiatan): void {
            if (blank($kegiatan->slug)) {
                $kegiatan->slug = static::generateUniqueSlug($kegiatan->nama_kegiatan);
            }
        });

        static::updating(function (Kegiatan $kegiatan): void {
            if ($kegiatan->isDirty('nama_kegiatan') && ! $kegiatan->isDirty('slug')) {
                $kegiatan->slug = static::generateUniqueSlug($kegiatan->nama_kegiatan, $kegiatan->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'kegiatan-'.Str::lower(Str::random(6));
        }

        $slug = $baseSlug;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public static function findBySlugOrId(string $identifier): self
    {
        $bySlug = static::query()->where('slug', $identifier)->first();
        if ($bySlug !== null) {
            return $bySlug;
        }

        if (ctype_digit($identifier)) {
            return static::query()->findOrFail((int) $identifier);
        }

        return static::query()->where('slug', $identifier)->firstOrFail();
    }
}
