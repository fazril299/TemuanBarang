<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

// tabel users -> dipake AuthService, ProfileService, DashboardController, EnsureUserIsAdmin & ReportPolicy
#[Fillable(['nis', 'name', 'email', 'password', 'role', 'phone', 'identity_label'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    // Konversi otomatis tipe kolom saat dibaca/disimpan ('hashed' otomatis meng-hash password baru)
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helper untuk mengecek apakah akun ini memiliki hak akses Admin Lost & Found
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relasi: 1 user dapat membuat banyak laporan barang (reports.user_id)
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // Relasi: 1 user dapat mengajukan banyak klaim kepemilikan (claims.user_id)
    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
}
