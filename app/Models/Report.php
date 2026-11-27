<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'unique_code',
    'linked_report_id',
    'user_id',
    'category_id',
    'room_id',
    'type',
    'item_name',
    'description',
    'location',
    'report_date',
    'storage_location',
    'status',
])]
class Report extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Report $report): void {
            if (empty($report->unique_code)) {
                $report->unique_code = (string) Str::uuid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class);
    }

    public function primaryPhoto(): HasOne
    {
        return $this->hasOne(ReportPhoto::class)->where('is_primary', true);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ReportHistory::class)->latest('created_at');
    }

    public function disposal(): HasOne
    {
        return $this->hasOne(ItemDisposal::class);
    }

    public function linkedLostReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'linked_report_id');
    }

    public function linkedFoundReports(): HasMany
    {
        return $this->hasMany(Report::class, 'linked_report_id');
    }
}
