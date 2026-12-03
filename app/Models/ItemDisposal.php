<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel disposals (penyaluran/hibah barang tak bertuan) -> dibuat lewat DisposalAnalyticsService@recordDisposal
#[Fillable([
    'report_id',
    'action_type',
    'recipient_or_destination',
    'notes',
])]
class ItemDisposal extends Model
{
    protected $table = 'disposals';

    // Barang temuan yang disalurkan / didonasikan / dibuang
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
