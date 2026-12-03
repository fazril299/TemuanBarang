<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel loss_analytics (rekap bulanan kategori/ruangan) -> diupdate & dibaca DisposalAnalyticsService
#[Fillable([
    'category_id',
    'room_id',
    'period_month',
    'total_lost',
    'total_found',
    'total_unclaimed',
])]
class LossAnalytic extends Model
{
    public const CREATED_AT = null;

    protected function casts(): array
    {
        return [
            'updated_at' => 'datetime',
        ];
    }

    // Kategori barang yang direkap
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Ruangan lokasi kejadian yang direkap
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
