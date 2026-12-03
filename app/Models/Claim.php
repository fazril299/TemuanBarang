<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

// tabel claims (pengajuan kepemilikan) -> dipake ClaimService, ReturnService, ClaimController & DashboardController
#[Fillable([
    'report_id',
    'user_id',
    'ownership_description',
    'proof_description',
    'proof_photo',
    'status',
])]
class Claim extends Model
{
    // Laporan barang temuan yang diklaim
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    // Siswa/Guru yang mengajukan klaim
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Riwayat verifikasi klaim (diajukan -> disetujui/ditolak)
    public function histories(): HasMany
    {
        return $this->hasMany(ClaimHistory::class)->latest('created_at');
    }

    // Berita acara serah terima fisik jika klaim sudah diselesaikan (1-to-1)
    public function itemReturn(): HasOne
    {
        return $this->hasOne(ItemReturn::class);
    }
}
