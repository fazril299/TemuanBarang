<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// tabel rooms -> diurus MasterDataService & dipake dropdown lokasi ruangan + rekap LossAnalytic
#[Fillable(['name', 'description', 'lost_count', 'found_count'])]
class Room extends Model
{
    // 1 ruangan dapat memiliki banyak laporan barang hilang/temuan
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // 1 ruangan memiliki rekap analitik bulanan di loss_analytics
    public function lossAnalytics(): HasMany
    {
        return $this->hasMany(LossAnalytic::class);
    }
}
