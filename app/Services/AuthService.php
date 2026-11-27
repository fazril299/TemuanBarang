<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Menangani seluruh logika autentikasi pengguna berbasis NIS
 * beserta proteksi Brute-Force (Rate Limiting) sesuai standar Secure Coding SSDLC.
 */
class AuthService
{
    /**
     * Memproses login menggunakan NIS (atau email jika diisi) dengan proteksi rate-limiting (5x/menit).
     *
     * @throws ValidationException
     */
    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        $identifier = trim((string) ($credentials['nis'] ?? $credentials['email'] ?? ''));
        $throttleKey = Str::transliterate(Str::lower($identifier).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'nis' => "Terlalu banyak percobaan login gagal. Silakan tunggu {$seconds} detik lagi.",
            ]);
        }

        $authField = str_contains($identifier, '@') ? 'email' : 'nis';

        if (! Auth::attempt([$authField => $identifier, 'password' => $credentials['password']], $remember)) {
            RateLimiter::hit($throttleKey, 60);

            return false;
        }

        RateLimiter::clear($throttleKey);
        request()->session()->regenerate();

        return true;
    }

    /**
     * Mengakhiri sesi pengguna dengan aman.
     */
    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
