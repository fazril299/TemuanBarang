<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// tabel categories -> diurus MasterDataService & dipake dropdown form laporan + filter pencarian
#[Fillable(['name', 'description', 'lost_count', 'found_count'])]
class Category extends Model
{
    // 1 kategori dapat dimiliki oleh banyak laporan barang
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // 1 kategori memiliki banyak baris rekap bulanan di loss_analytics
    public function lossAnalytics(): HasMany
    {
        return $this->hasMany(LossAnalytic::class);
    }
}
