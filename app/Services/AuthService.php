<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        // dipanggil AuthController@login (input udah divalidasi LoginRequest.php)
        $nis = trim((string) ($credentials['nis'] ?? ''));
        $throttleKey = Str::transliterate(Str::lower($nis).'|'.request()->ip());

        // cek udah gagal 5x belum dalam 60 detik (kalo udah, blokir sementara)
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'nis' => "Terlalu banyak percobaan login gagal. Silakan tunggu {$seconds} detik lagi.",
            ]);
        }

        // cocokin NIS & password ke table users (Model User.php)
        if (! Auth::attempt(['nis' => $nis, 'password' => $credentials['password']], $remember)) {
            RateLimiter::hit($throttleKey, 60);

            return false;
        }

        // login sukses: hapus hitungan gagal & bikin session baru
        RateLimiter::clear($throttleKey);
        request()->session()->regenerate();

        return true;
    }

    public function logout(): void
    {
        // dipanggil AuthController@logout -> hapus session login user
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
