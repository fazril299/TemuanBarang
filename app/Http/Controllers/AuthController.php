<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    // 'private readonly' berarti $authService hanya bisa dipakai di dalam class ini dan nilainya tidak bisa diubah
    public function __construct(private readonly AuthService $authService) {}

    public function showLogin(): View
    {
        // buka halaman login: resources/views/halaman/masuk.blade.php
        return view('halaman.masuk');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        // input divalidasi dulu di LoginRequest.php, lalu ambil nis & passwordnya
        $credentials = $request->only('nis', 'password');
        $remember = $request->boolean('remember');

        // panggil AuthService@attemptLogin buat cek ke DB & rate limiter
        if (! $this->authService->attemptLogin($credentials, $remember)) {
            return back()
                ->withInput($request->only('nis'))
                ->withErrors(['nis' => 'NIS atau kata sandi tidak sesuai.']);
        }

        // cek role lewat User.php@isAdmin(): admin lempar ke route admin.dashboard, siswa ke home
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin.')
            : redirect()->route('home')->with('success', 'Berhasil masuk ke TemuBarang.');
    }

    public function logout(): RedirectResponse
    {
        // panggil AuthService@logout buat hapus session lalu balik ke home (routes/web.php)
        $this->authService->logout();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sesi.');
    }
}
