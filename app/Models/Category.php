<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'lost_count', 'found_count'])]
class Category extends Model
{
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function lossAnalytics(): HasMany
    {
        return $this->hasMany(LossAnalytic::class);
    }
}
