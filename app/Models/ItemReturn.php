<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel returns (berita acara serah terima) -> dibuat lewat ReturnService, dibaca ProfileService, ClaimController & DashboardController
#[Table('returns')]
#[Fillable([
    'claim_id',
    'returned_by_user_id',
    'received_by_user_id',
    'return_date',
    'notes',
])]
class ItemReturn extends Model
{
    protected $table = 'returns';

    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'return_date' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    // Klaim yang sudah diselesaikan serah terimanya
    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }

    // Petugas Admin BK yang menyerahkan barang
    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by_user_id');
    }

    // Siswa/Guru pemilik yang menerima barang
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }
}
