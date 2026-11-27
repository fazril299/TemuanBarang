<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('nis', 'email', 'password');
        $remember = $request->boolean('remember');

        if (! $this->authService->attemptLogin($credentials, $remember)) {
            return back()
                ->withInput($request->only('nis', 'email'))
                ->withErrors(['nis' => 'NIS atau kata sandi tidak sesuai.']);
        }

        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin.')
            : redirect()->route('home')->with('success', 'Berhasil masuk ke TemuBarang.');
    }

    public function logout(): RedirectResponse
    {
        $this->authService->logout();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sesi.');
    }
}
