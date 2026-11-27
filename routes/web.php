<?php

use App\Http\Controllers\Admin\AnalyticsDisposalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik & Pencarian Barang
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
Route::get('/laporan/{report}', [ReportController::class, 'show'])->whereNumber('report')->name('reports.show');

/*
|--------------------------------------------------------------------------
| Autentikasi Pengguna (Dengan Rate Limiter Anti Brute-Force)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Portal Pengguna Terautentikasi (Siswa / Guru — Dilindungi ReportPolicy)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/laporan/buat', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{report}/edit', [ReportController::class, 'edit'])->whereNumber('report')->name('reports.edit');
    Route::put('/laporan/{report}', [ReportController::class, 'update'])->whereNumber('report')->name('reports.update');
    Route::delete('/laporan/{report}', [ReportController::class, 'destroy'])->whereNumber('report')->name('reports.destroy');

    Route::post('/laporan/{report}/klaim', [ClaimController::class, 'store'])->whereNumber('report')->name('claims.store');
    Route::get('/aktivitas-saya', [ClaimController::class, 'myActivities'])->name('my.activities');
});

/*
|--------------------------------------------------------------------------
| Ruang Admin (Petugas Lost & Found SMK Wikrama)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/laporan/{report}/verifikasi', [DashboardController::class, 'verifyReport'])->whereNumber('report')->name('reports.verify');
    Route::post('/laporan/{report}/serah-terima-langsung', [DashboardController::class, 'recordDirectReturn'])->whereNumber('report')->name('reports.direct-return');
    Route::patch('/klaim/{claim}/review', [DashboardController::class, 'reviewClaim'])->whereNumber('claim')->name('claims.review');
    Route::post('/klaim/{claim}/serah-terima', [DashboardController::class, 'recordReturn'])->whereNumber('claim')->name('claims.return');

    // CRUD Data Master (Kategori Barang & Ruangan Sekolah)
    Route::get('/data-master', [MasterDataController::class, 'index'])->name('master.index');
    Route::post('/kategori', [MasterDataController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [MasterDataController::class, 'updateCategory'])->whereNumber('category')->name('categories.update');
    Route::delete('/kategori/{category}', [MasterDataController::class, 'destroyCategory'])->whereNumber('category')->name('categories.destroy');

    Route::post('/ruangan', [MasterDataController::class, 'storeRoom'])->name('rooms.store');
    Route::put('/ruangan/{room}', [MasterDataController::class, 'updateRoom'])->whereNumber('room')->name('rooms.update');
    Route::delete('/ruangan/{room}', [MasterDataController::class, 'destroyRoom'])->whereNumber('room')->name('rooms.destroy');

    // Analitik Hotspot & Penyaluran Barang Tak Bertuan
    Route::get('/analitik-penyaluran', [AnalyticsDisposalController::class, 'index'])->name('analytics.index');
    Route::post('/penyaluran', [AnalyticsDisposalController::class, 'storeDisposal'])->name('disposals.store');
});
