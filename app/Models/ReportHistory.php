<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel report_histories (log ubah status laporan) -> dicatat lewat ReportService, ReturnService & DisposalAnalyticsService
#[Fillable(['report_id', 'changed_by_user_id', 'old_status', 'new_status', 'note'])]
class ReportHistory extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    // Laporan yang berubah statusnya
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    // Aktor (User/Admin) yang melakukan perubahan status
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
