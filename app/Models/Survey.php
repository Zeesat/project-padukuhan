<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SurveyResultVisibility;
use App\Enums\SurveyStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'purpose',
        'organizer',
        'status',
        'eligibility_rule',
        'allow_multiple_responses',
        'result_visibility',
        'starts_at',
        'ends_at',
        'created_by',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SurveyStatus::class,
            'result_visibility' => SurveyResultVisibility::class,
            'allow_multiple_responses' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Survey $survey): void {
            if (blank($survey->slug)) {
                $survey->slug = static::generateUniqueSlug($survey->title);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'survey-'.Str::lower(Str::random(6));
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(SurveyQuestion::class)->orderBy('display_order')->orderBy('id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(SurveyResponse::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(SurveyAuditLog::class)->latest('created_at');
    }

    public function scopeActiveNow(Builder $query): Builder
    {
        $now = now();

        return $query->where('status', SurveyStatus::Active->value)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    public function effectiveStatus(): SurveyStatus
    {
        if (in_array($this->status, [SurveyStatus::Draft, SurveyStatus::Archived, SurveyStatus::Closed], true)) {
            return $this->status;
        }

        $now = now();

        if ($this->starts_at !== null && $now->lt($this->starts_at)) {
            return SurveyStatus::Scheduled;
        }

        if ($this->ends_at !== null && $now->gt($this->ends_at)) {
            return SurveyStatus::Closed;
        }

        return $this->status;
    }

    public function isAcceptingResponses(): bool
    {
        return $this->effectiveStatus() === SurveyStatus::Active;
    }

    public function hasResponses(): bool
    {
        return $this->responses()->exists();
    }

    public function hasUserResponded(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $this->responses()->where('user_id', $user->id)->exists();
    }

    public function isUserEligible(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return match ($this->eligibility_rule) {
            'admin_only' => $user->isAdmin(),
            'all_authenticated' => true,
            default => $user->hasVerifiedEmail(),
        };
    }

    public function eligibilityLabel(): string
    {
        return match ($this->eligibility_rule) {
            'admin_only' => 'Khusus Pengurus / Administrator',
            'all_authenticated' => 'Seluruh Akun Warga Terdaftar',
            default => 'Warga Terdaftar & Terverifikasi Email',
        };
    }

    public function canShowPublicResults(): bool
    {
        return $this->result_visibility === SurveyResultVisibility::AggregatePublic
            && in_array($this->effectiveStatus(), [SurveyStatus::Active, SurveyStatus::Closed], true);
    }

    public function periodSummary(): string
    {
        $start = $this->starts_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i');
        $end = $this->ends_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i');

        if ($start && $end) {
            return $start.' – '.$end.' WIB';
        }
        if ($end) {
            return 'Berakhir '.$end.' WIB';
        }
        if ($start) {
            return 'Mulai '.$start.' WIB';
        }

        return 'Periode fleksibel';
    }
}
