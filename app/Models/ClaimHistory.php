<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel claim_histories (log ubah status klaim) -> dicatat lewat ClaimService@submitClaim & @reviewClaim
#[Fillable(['claim_id', 'changed_by_user_id', 'old_status', 'new_status', 'note'])]
class ClaimHistory extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    // Klaim yang dicatat riwayatnya
    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }

    // User/Admin yang mengubah status klaim
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
