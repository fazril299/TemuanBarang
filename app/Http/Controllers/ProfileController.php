<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly ProfileService $profileService) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        // panggil ProfileService@getProfileSummary buat itung statistik akun
        $summary = $this->profileService->getProfileSummary($user);
        // ambil 4 laporan terbaru user lewat relasi reports() di User.php
        $recentReports = $user->reports()
            ->with(['category', 'room', 'primaryPhoto'])
            ->latest()
            ->take(4)
            ->get();

        // lempar ke view resources/views/halaman/profil.blade.php
        return view('halaman.profil', compact('user', 'summary', 'recentReports'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        // input divalidasi di UpdateProfileRequest.php -> simpan lewat ProfileService@updateProfile
        $this->profileService->updateProfile($request->user(), $request->validated());

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        // input divalidasi di UpdatePasswordRequest.php -> simpan lewat ProfileService@updatePassword
        $this->profileService->updatePassword($request->user(), $request->validated('password'));
        $request->session()->regenerate();

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
