<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

// tabel reports (inti laporan barang) -> dipake ReportService, ClaimService, ReturnService & DisposalAnalyticsService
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
    // Event Model: otomatis buat UUID unik di backend setiap kali laporan baru dibuat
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

    // Pembuat laporan (users.id)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Kategori barang (categories.id)
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Ruangan kejadian (rooms.id)
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    // Daftar seluruh foto barang (maks. 5)
    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class);
    }

    // Foto sampul utama (is_primary = true)
    public function primaryPhoto(): HasOne
    {
        return $this->hasOne(ReportPhoto::class)->where('is_primary', true);
    }

    // Daftar pengajuan klaim untuk barang temuan ini
    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    // Riwayat perubahan status laporan diurutkan terbaru
    public function histories(): HasMany
    {
        return $this->hasMany(ReportHistory::class)->latest('created_at');
    }

    // Catatan penyaluran / pemusnahan jika barang tak bertuan (1-to-1)
    public function disposal(): HasOne
    {
        return $this->hasOne(ItemDisposal::class);
    }

    // Laporan kehilangan asal yang tertaut (untuk mengunci klaim ke pemilik asal)
    public function linkedLostReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'linked_report_id');
    }

    // Laporan temuan yang dibuat dari laporan kehilangan ini
    public function linkedFoundReports(): HasMany
    {
        return $this->hasMany(Report::class, 'linked_report_id');
    }
}
