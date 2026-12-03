<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel report_photos -> disimpen & dihapus lewat ReportService (createReport / deleteReport)
#[Fillable(['report_id', 'photo_path', 'is_primary'])]
class ReportPhoto extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    // Foto milik 1 laporan barang
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
