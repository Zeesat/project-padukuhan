<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CitizenReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'user_id',
        'category',
        'title',
        'description',
        'location',
        'status',
        'priority',
        'assigned_to',
        'rejection_reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
            'priority' => ReportPriority::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CitizenReport $report): void {
            if (blank($report->reference_number)) {
                $report->reference_number = static::generateUniqueReferenceNumber();
            }
        });
    }

    public static function generateUniqueReferenceNumber(): string
    {
        $year = now('Asia/Jakarta')->format('Y');

        do {
            $token = Str::upper(bin2hex(random_bytes(4)));
            $candidate = sprintf('LPR-%s-%s', $year, $token);
        } while (static::query()->where('reference_number', $candidate)->exists());

        return $candidate;
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class, 'citizen_report_id')->latest();
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class, 'citizen_report_id')->orderBy('created_at')->orderBy('id');
    }

    public function residentVisibleUpdates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class, 'citizen_report_id')
            ->select(['id', 'citizen_report_id', 'actor_id', 'from_status', 'to_status', 'resident_message', 'created_at', 'updated_at'])
            ->where(function ($query): void {
                $query->whereNotNull('resident_message')
                    ->orWhereColumn('from_status', '!=', 'to_status')
                    ->orWhereNull('from_status');
            })
            ->orderBy('created_at')
            ->orderBy('id');
    }
}
