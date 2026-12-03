<?php

use App\Http\Controllers\Admin\AnalyticsDisposalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// jalur URL web utama -> didaftarin lewat bootstrap/app.php

// publik tanpa login -> HomeController@index & ReportController@index/@show
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
// whereNumber biar {report} cuma nerima ID angka & ga tabrakan sama /laporan/buat
Route::get('/laporan/{report}', [ReportController::class, 'show'])->whereNumber('report')->name('reports.show');

// login khusus yg belum masuk (middleware guest) -> AuthController.php
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // throttle:10,1 nahan maksimal 10x hit/menit sblm dicek AuthService.php (5x gagal)
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

// logout wajib POST (CSRF) & udah login -> AuthController@logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// halaman siswa/guru yg udah login (dicek auth + ReportPolicy.php)
Route::middleware('auth')->group(function () {
    // CRUD laporan barang -> ReportController.php
    Route::get('/laporan/buat', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{report}/edit', [ReportController::class, 'edit'])->whereNumber('report')->name('reports.edit');
    Route::put('/laporan/{report}', [ReportController::class, 'update'])->whereNumber('report')->name('reports.update');
    Route::delete('/laporan/{report}', [ReportController::class, 'destroy'])->whereNumber('report')->name('reports.destroy');

    // ngajuin klaim & pantau aktivitas -> ClaimController.php
    Route::post('/laporan/{report}/klaim', [ClaimController::class, 'store'])->whereNumber('report')->name('claims.store');
    Route::get('/aktivitas-saya', [ClaimController::class, 'myActivities'])->name('my.activities');

    // profil & ganti password (link di components/navbar.blade.php) -> ProfileController.php
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// area khusus Admin BK -> dicek EnsureUserIsAdmin.php (alias 'admin' dr bootstrap/app.php)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // pusat kendali verifikasi, klaim & serah terima -> DashboardController.php
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/laporan/{report}/verifikasi', [DashboardController::class, 'verifyReport'])->whereNumber('report')->name('reports.verify');
    Route::post('/laporan/{report}/serah-terima-langsung', [DashboardController::class, 'recordDirectReturn'])->whereNumber('report')->name('reports.direct-return');
    Route::patch('/klaim/{claim}/review', [DashboardController::class, 'reviewClaim'])->whereNumber('claim')->name('claims.review');
    Route::post('/klaim/{claim}/serah-terima', [DashboardController::class, 'recordReturn'])->whereNumber('claim')->name('claims.return');

    // CRUD kategori & ruangan -> MasterDataController.php
    Route::get('/data-master', [MasterDataController::class, 'index'])->name('master.index');
    Route::post('/kategori', [MasterDataController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [MasterDataController::class, 'updateCategory'])->whereNumber('category')->name('categories.update');
    Route::delete('/kategori/{category}', [MasterDataController::class, 'destroyCategory'])->whereNumber('category')->name('categories.destroy');

    Route::post('/ruangan', [MasterDataController::class, 'storeRoom'])->name('rooms.store');
    Route::put('/ruangan/{room}', [MasterDataController::class, 'updateRoom'])->whereNumber('room')->name('rooms.update');
    Route::delete('/ruangan/{room}', [MasterDataController::class, 'destroyRoom'])->whereNumber('room')->name('rooms.destroy');

    // analitik hotspot & penyaluran barang lama -> AnalyticsDisposalController.php
    Route::get('/analitik-penyaluran', [AnalyticsDisposalController::class, 'index'])->name('analytics.index');
    Route::post('/penyaluran', [AnalyticsDisposalController::class, 'storeDisposal'])->name('disposals.store');
});
