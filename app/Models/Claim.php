<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ClaimHistory::class)->latest('created_at');
    }

    public function itemReturn(): HasOne
    {
        return $this->hasOne(ItemReturn::class);
    }
}
